<?php
/* Visitor counter for the status bar of index.php.
   POST counts the visitor and returns {"visitors": N}. GET only returns the number.
   The same IP address is counted again only after WINDOW seconds.
   The web server must be allowed to write in DATA_DIR. */
const DATA_DIR = __DIR__ . '/data';
const WINDOW   = 3600;

/* The data file starts with this line, so opening it in a browser shows nothing. */
const GUARD = "<?php http_response_code(404); exit; ?>\n";

header('Content-Type: application/json');
header('Cache-Control: no-store');

function fail(string $why): never {
    error_log('visitor counter: ' . $why);
    http_response_code(500);
    exit('{"error":"counter unavailable"}');
}

/* One IPv6 connection owns a whole /64 block, so only the first half identifies it. */
function visitorAddress(): string {
    $ip = @inet_pton($_SERVER['REMOTE_ADDR'] ?? '');
    if ($ip === false) return 'unknown';
    return bin2hex(strlen($ip) === 16 ? substr($ip, 0, 8) : $ip);
}

$file = DATA_DIR . '/visitors.php';
$f = @fopen($file, 'c+');
if (!$f) fail("cannot write $file");
if (!flock($f, LOCK_EX)) fail("cannot lock $file");

$raw = stream_get_contents($f);
if ($raw === '') {
    $d = ['visitors' => 0, 'salt' => bin2hex(random_bytes(16)), 'recent' => []];
} else {
    $d = json_decode(substr($raw, strlen(GUARD)), true);
    /* Never start again from 0 over a file that cannot be read. */
    if (!isset($d['visitors'], $d['salt'], $d['recent'])) fail("$file is damaged");
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $now = time();
    $d['recent'] = array_filter($d['recent'], fn($t) => $t > $now - WINDOW);
    /* Only a salted hash is stored, not the address itself. */
    $who = substr(hash_hmac('sha256', visitorAddress(), $d['salt']), 0, 24);
    if (!isset($d['recent'][$who])) {
        $d['visitors']++;
        $d['recent'][$who] = $now;
        $new = GUARD . json_encode($d);
        rewind($f);
        if (fwrite($f, $new) !== strlen($new) || !ftruncate($f, strlen($new)) || !fflush($f)) fail("cannot write $file");
    }
}
flock($f, LOCK_UN);
echo json_encode(['visitors' => $d['visitors']]);
