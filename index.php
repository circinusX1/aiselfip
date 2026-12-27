<!doctype html>
<html lang="en" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AI Demos</title>
<meta name="claude:viewport-fit-sides" content="cover">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@400;500&display=swap">
<style>
/* Layout: sticky tab bar over one reading column. Each tab is a stack of lesson sections:
   explanation on the page background, working demos inside surface cards.
   To add a tab: add a button[role=tab][data-tab] in the nav and a matching section[role=tabpanel][data-panel]. */
:root{
  --bg:#f3f5f8; --surface:#ffffff; --fg:#13161b; --muted:#566070; --line:#d8dde5;
  --accent:#2b55f5; --accent-ink:#ffffff; --accent-soft:#e7edff;
  --neg:#e2570b; --good:#14804f;
  --pix-on:#0d0e11; --pix-off:#f7f7f5;
  --font-display:'Bricolage Grotesque','Inter',system-ui,sans-serif;
  --font-body:'IBM Plex Sans',system-ui,-apple-system,'Segoe UI',sans-serif;
  --font-mono:'IBM Plex Mono',ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;
}
@media (prefers-color-scheme: dark){
  :root:not([data-theme="light"]){
    --bg:#0e1116; --surface:#161a21; --fg:#e7eaf0; --muted:#97a0ae; --line:#2a313c;
    --accent:#7b97ff; --accent-ink:#0b0f1a; --accent-soft:#1f2a4d;
    --neg:#ff8f45; --good:#4fc58b; color-scheme:dark;
  }
}
:root[data-theme="dark"]{
  --bg:#0e1116; --surface:#161a21; --fg:#e7eaf0; --muted:#97a0ae; --line:#2a313c;
  --accent:#7b97ff; --accent-ink:#0b0f1a; --accent-soft:#1f2a4d;
  --neg:#ff8f45; --good:#4fc58b; color-scheme:dark;
}
*{box-sizing:border-box}
body{
  font-family:var(--font-body); font-size:18px; line-height:1.55;
  background:var(--bg); color:var(--fg);
  padding-block:0 72px;
  padding-left:max(16px,env(safe-area-inset-left,0px));
  padding-right:max(16px,env(safe-area-inset-right,0px));
}
body::before{content:"";position:fixed;inset:0 0 auto;height:env(safe-area-inset-top,0px);background:var(--bg);z-index:10}
.wrap{max-width:none;width:100%;margin:0 auto;padding-left:max(20px,env(safe-area-inset-left,0px));padding-right:max(20px,env(safe-area-inset-right,0px));}
.topbar{position:sticky;top:env(safe-area-inset-top,0px);z-index:9;background:var(--surface);box-shadow:0 0 0 100vmax var(--surface);clip-path:inset(0 -100vmax);border-bottom:1px solid var(--line)}
.topbar .wrap{display:flex;align-items:center;gap:28px;flex-wrap:wrap}
.brand{font-family:var(--font-display);font-weight:700;font-size:20px;letter-spacing:-.01em;padding:12px 0}
[role=tablist]{display:flex;gap:22px;overflow-x:auto}
[role=tab]{font:inherit;font-weight:500;color:var(--muted);background:none;border:0;border-bottom:2px solid transparent;padding:14px 0 12px;cursor:pointer;white-space:nowrap;text-transform:uppercase;letter-spacing:.06em;font-size:18.75px}
[role=tab][aria-selected=true]{color:var(--accent);border-bottom-color:var(--accent)}
[role=tab]:hover{color:var(--fg)}
:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
[role=tabpanel]{padding-top:40px}
h1,h2,h3{font-family:var(--font-display);letter-spacing:-.02em;text-wrap:balance;margin:0}
h1{font-size:clamp(34px,6vw,52px);line-height:1.02;font-weight:700}
h2{font-size:clamp(24px,3.6vw,30px);line-height:1.12;font-weight:700}
h3{font-size:19px;font-weight:600;letter-spacing:-.01em}
p{margin:0}
.lead{font-size:20px;color:var(--muted);max-width:62ch;margin-top:16px}
.sec{padding-top:56px;display:grid;gap:16px}
.sec>p{max-width:66ch;color:var(--muted)}
.sec>p b,.sec>p strong{color:var(--fg);font-weight:600}
.eyebrow{font-family:var(--font-mono);font-size:14px;letter-spacing:.09em;text-transform:uppercase;color:var(--accent)}
.card{background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:18px;display:grid;gap:18px;min-width:0}
.mono{font-family:var(--font-mono)}
.small{font-size:15.5px;color:var(--muted)}
.btn{font:inherit;font-weight:500;font-size:17px;padding:8px 14px;border-radius:8px;border:1px solid var(--line);background:var(--surface);color:var(--fg);cursor:pointer}
.btn:hover{border-color:var(--muted)}
.btn.primary{background:var(--accent);border-color:var(--accent);color:var(--accent-ink)}
.btn:disabled{opacity:.4;cursor:default}
.controls{display:flex;flex-wrap:wrap;gap:10px 18px;align-items:center}
.controls label{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--muted)}
.controls output{font-family:var(--font-mono);color:var(--fg);min-width:3ch}
input[type=range]{accent-color:var(--accent);width:130px}
select{font:inherit;font-size:13.5px;background:var(--surface);color:var(--fg);border:1px solid var(--line);border-radius:6px;padding:5px 8px}
.stats{margin-left:auto;font-family:var(--font-mono);font-size:15.5px;color:var(--muted)}
.stats b{color:var(--fg);font-weight:500}

/* bitmaps: each pixel is a 20x20 square */
.bm{--cell:20px;display:grid;grid-template-columns:repeat(5,var(--cell));grid-auto-rows:var(--cell);width:max-content;background:var(--pix-off);outline:1px solid var(--fg);flex:none}
.bm i{display:block;background:var(--pix-off)}
.bm.sm{--cell:12px}
.bm.xs{--cell:5px;outline-width:.5px}
.bm.edit i{box-shadow:inset 0 0 0 .5px color-mix(in srgb,var(--fg) 18%,transparent);cursor:pointer}
.bm.edit{touch-action:none;user-select:none;-webkit-user-select:none}
.bm i.hot{box-shadow:inset 0 0 0 2px var(--accent)}
.bm i.unk{background:repeating-linear-gradient(45deg,var(--line) 0 2px,transparent 2px 6px)}
.bm i.hl{box-shadow:inset 0 0 0 2px var(--accent)}
.bm i.ph{background:repeating-linear-gradient(45deg,var(--line) 0 1px,transparent 1px 5px)}

.bits{display:flex;flex-wrap:wrap;gap:6px 8px}
.bgrp{display:flex}
.bit{width:20px;height:26px;display:grid;place-items:center;font-family:var(--font-mono);font-size:15.5px;line-height:1}
.bit.on{background:var(--pix-on);color:var(--pix-off)}
.bit.off{background:var(--pix-off);color:var(--pix-on);box-shadow:inset 0 0 0 .5px var(--muted)}
.bit.hot{outline:2px solid var(--accent);outline-offset:1px;position:relative}

.ed{display:flex;flex-wrap:wrap;gap:22px 32px;align-items:flex-start}
.ed .side{display:grid;gap:12px;min-width:0}
.verdict{font-family:var(--font-mono);font-size:15.5px;color:var(--muted)}
.verdict b{color:var(--good);font-weight:500}

.tiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
.tile{font:inherit;color:inherit;text-align:left;background:var(--surface);border:1px solid var(--line);border-radius:10px;padding:14px;display:grid;gap:10px;cursor:pointer;justify-items:start;min-width:0}
.tile:hover{border-color:var(--accent)}
.tile .nm{font-family:var(--font-display);font-weight:600;font-size:20px;letter-spacing:-.01em}
.tile code{font-family:var(--font-mono);font-size:11px;color:var(--muted);word-break:break-all;line-height:1.35}

canvas#net{display:block;width:100%;height:auto}
.legend{font-size:15px;color:var(--muted)}
.legend i{display:inline-block;width:18px;height:3px;vertical-align:middle;margin:0 5px 2px 0;border-radius:2px}
.phases{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:8px;list-style:none;padding:0;margin:0}
.phases li{border:1px solid var(--line);border-radius:8px;padding:8px 10px;font-size:13.5px;font-weight:500;color:var(--muted);display:flex;gap:8px;align-items:baseline}
.phases li b{font-family:var(--font-mono);font-weight:500;font-size:12px}
.phases li.on{border-color:var(--accent);background:var(--accent-soft);color:var(--fg)}
.phtext{min-height:3.1em;font-size:14.5px}
.cols{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:18px}
.panel{display:grid;gap:12px;align-content:start;min-width:0}
.trio{display:flex;flex-wrap:wrap;gap:14px 18px}
.trio figure{margin:0;display:grid;gap:6px;justify-items:start}
.trio figcaption{font-size:15px;color:var(--muted)}
.minis{display:flex;flex-wrap:wrap;gap:12px 14px}
.minis figure{margin:0;display:grid;gap:4px;justify-items:start}
.minis figcaption{font-family:var(--font-mono);font-size:11px;color:var(--muted)}
svg.loss{width:100%;height:auto;display:block}
svg.loss text{font-family:var(--font-mono);font-size:9.5px;fill:var(--muted)}
svg.loss .gl{stroke:var(--line);stroke-width:.6}
svg.loss .ln{fill:none;stroke:var(--accent);stroke-width:1.8;stroke-linejoin:round}
svg.loss circle{fill:var(--accent)}
.formula{font-family:var(--font-mono);font-size:15px;background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:10px 12px;overflow-x:auto;white-space:pre;color:var(--fg);line-height:1.6}
.explain{display:grid;gap:12px}
.idcard{overflow-x:auto;width:max-content;max-width:100%;padding:10px 18px}
.ids{border-collapse:collapse;font-size:17px}
.ids th{text-align:left;font-weight:500;font-size:15px;color:var(--muted);padding:4px 28px 6px 0}
.ids td{border-top:1px solid var(--line);padding:5px 28px 5px 0}
.ids th:last-child,.ids td:last-child{padding-right:0}
.ids td+td{font-family:var(--font-mono);font-size:15.5px}
.ids td:last-child{color:var(--muted);white-space:nowrap;word-spacing:.35em}
.ids td b{color:var(--accent);font-weight:500}
.howto{margin:0;padding-left:22px;max-width:66ch;display:grid;gap:8px;color:var(--muted)}
.howto b{color:var(--fg);font-weight:600}
.howto .mono{color:var(--fg);font-size:15.5px;white-space:nowrap}
.explain p{max-width:66ch}
.explain p b{font-weight:600}

.seg{display:flex;flex-wrap:wrap;gap:8px}
.chip{font:inherit;color:var(--fg);display:flex;align-items:center;gap:9px;padding:6px 11px 6px 8px;border:1px solid var(--line);border-radius:8px;background:var(--surface);cursor:pointer;font-size:17px;font-weight:500}
.chip:hover{border-color:var(--muted)}
.chip[aria-pressed=true]{border-color:var(--accent);box-shadow:inset 0 0 0 1px var(--accent);background:var(--accent-soft)}
.modeseg{display:inline-flex;border:1px solid var(--line);border-radius:8px;overflow:hidden}
.modeseg button{font:inherit;font-size:13.5px;font-weight:500;border:0;background:var(--surface);color:var(--muted);padding:8px 13px;cursor:pointer}
.modeseg button[aria-pressed=true]{background:var(--accent);color:var(--accent-ink)}
.note{font-size:13.5px;color:var(--neg);display:none}
.note.show{display:block}
.flow{display:flex;flex-wrap:wrap;gap:20px 40px;align-items:flex-start}
.flow .stage{display:grid;gap:8px;align-content:start}
.flow h4{margin:0;font-family:var(--font-mono);font-weight:500;font-size:14px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.flow ul{list-style:none;margin:0;padding:0;display:grid;gap:3px}
.flow li.in{display:flex;justify-content:space-between;gap:18px;font-family:var(--font-mono);font-size:15.5px;color:var(--muted);padding:2px 8px;border-radius:5px;min-width:130px}
.flow li.in.on{background:var(--accent);color:var(--accent-ink)}
.hrow{display:grid;grid-template-columns:26px 120px 42px;align-items:center;gap:6px;font-family:var(--font-mono);font-size:14px;color:var(--muted);height:20px}
.htrack{position:relative;height:10px;background:var(--bg);border-radius:2px}
.htrack::before{content:"";position:absolute;left:50%;top:-2px;bottom:-2px;width:1px;background:var(--muted)}
.hbar{position:absolute;top:0;bottom:0;border-radius:2px}
.hv{text-align:right}
.gtext{min-height:3.2em;font-size:14.5px;max-width:70ch}
.gtext .mono{font-size:12px;color:var(--muted);display:block;margin-top:4px;overflow-wrap:anywhere}
.result{display:flex;flex-wrap:wrap;gap:16px 28px;align-items:center;border-top:1px solid var(--line);padding-top:18px}
.result[hidden]{display:none}
.result .meta{display:grid;gap:8px;min-width:0}
.result .big{font-family:var(--font-display);font-weight:700;font-size:20px;letter-spacing:-.01em}
.arch{display:flex;flex-wrap:wrap;gap:8px 10px;align-items:center;font-family:var(--font-mono);font-size:12px}
.arch .blk{border:1px solid var(--line);border-radius:6px;padding:5px 10px;background:var(--bg);color:var(--muted)}
.arch .blk.in{border-color:var(--accent);color:var(--fg)}
.arch .blk.out{border-color:var(--neg);color:var(--fg)}
.arch .blk.mid{color:var(--fg)}
.arch .arr{color:var(--muted)}
.eq{display:flex;flex-wrap:wrap;gap:12px 16px;align-items:center}
.eq figure{margin:0;display:grid;gap:6px;justify-items:start}
.eq figcaption{font-size:15px;color:var(--muted);max-width:130px}
.eq .op{font-family:var(--font-mono);font-size:15.5px;color:var(--muted);text-align:center}
.eq .op b{color:var(--fg);font-weight:500}
.strip{display:flex;flex-wrap:wrap;gap:8px}
.sfig{font:inherit;color:var(--muted);background:none;border:1px solid transparent;border-radius:6px;padding:4px;display:grid;gap:4px;justify-items:center;cursor:pointer;font-family:var(--font-mono);font-size:11px}
.sfig:hover{border-color:var(--line)}
.sfig.cur{border-color:var(--accent);color:var(--fg);background:var(--accent-soft)}
.sfig.static{cursor:default}
.sfig.static:hover{border-color:transparent}
.sfig.static.cur:hover{border-color:var(--accent)}
.mix{display:grid;gap:6px;min-width:200px;max-width:320px;flex:1}
.mixrow{display:grid;grid-template-columns:62px 1fr 38px;gap:8px;align-items:center;font-size:15px;color:var(--muted)}
.mixrow .track{height:8px;background:var(--bg);border-radius:2px;position:relative}
.mixrow .fill{position:absolute;left:0;top:0;bottom:0;border-radius:2px}
.mixrow span:last-child{font-family:var(--font-mono);text-align:right;color:var(--fg)}
@media (max-width:760px){
  .cols{grid-template-columns:minmax(0,1fr)}
  .phases{grid-template-columns:repeat(2,minmax(0,1fr))}
  .stats{margin-left:0;width:100%}
}
@media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}

/* The page is always dark: data-theme="dark" on <html>. Remove it to follow the system setting. */

/* ---- LLM1 tab ---- */
:root{--g0:#566070;--g1:#2b55f5;--g2:#e2570b;--g3:#14804f;--g4:#8b3fd9;--g5:#a8780a}
@media (prefers-color-scheme: dark){
  :root:not([data-theme="light"]){--g0:#97a0ae;--g1:#7b97ff;--g2:#ff8f45;--g3:#4fc58b;--g4:#c792ff;--g5:#e5b94a}
}
:root[data-theme="dark"]{--g0:#97a0ae;--g1:#7b97ff;--g2:#ff8f45;--g3:#4fc58b;--g4:#c792ff;--g5:#e5b94a}

.mat{border-collapse:separate;border-spacing:1px;font-family:var(--font-mono);font-size:10px;line-height:1}
.mat th{font-weight:500;color:var(--muted);padding:0 4px;white-space:nowrap;text-align:right;font-size:10.5px}
.mat tr:first-child th{text-align:center}
.mat td{min-width:26px;height:22px;text-align:center;padding:0;color:var(--fg);border-radius:2px}
.mat td.bl{background:repeating-linear-gradient(45deg,var(--line) 0 1px,transparent 1px 5px);color:transparent}
.mat td.mk{background:repeating-linear-gradient(45deg,var(--line) 0 1px,transparent 1px 5px)}
.mat td.tg{outline:2px solid var(--accent);outline-offset:-2px;font-weight:600}
.mat.pick tr[data-r]{cursor:pointer}
.mat.pick tr[data-r]:hover th{color:var(--fg)}
.mat tr.sel th{color:var(--accent);font-weight:600}
.mat tr.sel td{box-shadow:inset 0 0 0 1.5px var(--accent)}
.matbox{display:grid;gap:6px;justify-items:start;align-content:start;min-width:0;max-width:100%;overflow-x:auto}
.matbox h4{margin:0;font-family:var(--font-mono);font-weight:500;font-size:14px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.matbox .cap{font-size:15px;color:var(--muted);max-width:56ch;line-height:1.45}
.matbox .lab{font-family:var(--font-mono);font-size:11px;color:var(--muted);margin-top:4px}
.matbox .lab b{color:var(--fg);font-weight:500}
.l1qkv{display:grid;grid-template-columns:repeat(auto-fit,minmax(272px,1fr));gap:22px 20px}
.l1row{display:flex;flex-wrap:wrap;gap:22px 30px;align-items:flex-start}
.sub{border-top:1px solid var(--line);padding-top:18px;display:grid;gap:14px;min-width:0}
.sub>h3{display:flex;gap:10px;align-items:baseline}
.sub>h3 span{font-family:var(--font-mono);font-weight:500;font-size:14px;color:var(--muted);letter-spacing:.04em}
.phases.five{grid-template-columns:repeat(5,minmax(0,1fr))}
.seqtab{border-collapse:separate;border-spacing:4px 4px}
.seqtab th{font-family:var(--font-mono);font-weight:500;font-size:11px;color:var(--muted);text-align:right;padding-right:6px;white-space:nowrap}
.seqtab td{font-family:var(--font-mono);font-size:15.5px;padding:5px 10px;border:1px solid var(--line);border-radius:6px;background:var(--bg);text-align:center;min-width:44px}
.seqtab td.tgt{border-color:var(--accent);background:var(--accent-soft)}
.seqtab td.e{border-color:transparent;background:none}
.cmp{border-collapse:collapse;font-family:var(--font-mono);font-size:12px}
.cmp th{font-weight:500;color:var(--muted);text-align:left;padding:3px 14px 3px 0;font-size:11px}
.cmp td{padding:3px 14px 3px 0;color:var(--fg)}
.cmp tr.tot td{border-top:1px solid var(--line);font-weight:600}
.legend2{display:flex;flex-wrap:wrap;gap:4px 14px;font-size:12px;color:var(--muted)}
.legend2 i{display:inline-block;width:9px;height:9px;border-radius:50%;margin-right:5px}
svg.map{width:100%;height:auto;display:block;max-width:440px}
svg.map text{font-family:var(--font-body);font-size:10.5px;fill:var(--fg)}
svg.map .pt{cursor:pointer}
svg.map .ax{stroke:var(--line);stroke-width:.6}
.nb{font-size:13.5px;min-height:3.4em}
.nb .mono{display:block;font-size:14px;color:var(--muted);margin-top:4px;overflow-wrap:anywhere}
.sents{display:flex;flex-wrap:wrap;gap:6px;max-height:210px;overflow:auto}
.sents span{font-family:var(--font-mono);font-size:12px;padding:3px 8px;border:1px solid var(--line);border-radius:6px;background:var(--bg);white-space:nowrap}
.logbox{max-height:250px;overflow:auto;border:1px solid var(--line);border-radius:8px}
.logt{width:100%;border-collapse:collapse;font-family:var(--font-mono);font-size:12px}
.logt th{position:sticky;top:0;background:var(--surface);text-align:left;font-weight:500;color:var(--muted);padding:6px 10px;border-bottom:1px solid var(--line);font-size:11px}
.logt td{padding:4px 10px;border-bottom:1px solid var(--line);color:var(--fg);white-space:nowrap}
.logt tr:last-child td{border-bottom:0}
.logt td.m{color:var(--muted)}
.chat{display:grid;gap:12px}
.msgs{display:grid;gap:10px;align-content:start;height:340px;overflow-y:auto;padding:4px 2px;scroll-behavior:smooth}
.msg{max-width:min(560px,88%);padding:9px 13px;border-radius:12px;font-size:14.5px;line-height:1.45;min-width:0}
.msg.me{justify-self:end;background:var(--accent);color:var(--accent-ink);border-bottom-right-radius:3px}
.msg.bot{justify-self:start;background:var(--bg);border:1px solid var(--line);border-bottom-left-radius:3px}
.msg .gen{color:var(--accent);font-weight:600}
.msg .why{margin-top:8px;font-size:15px;color:var(--muted)}
.msg .why summary{cursor:pointer}
.msg .why table{border-collapse:collapse;margin-top:6px;font-family:var(--font-mono);font-size:11.5px}
.msg .why td,.msg .why th{padding:2px 12px 2px 0;text-align:left;font-weight:400;color:var(--fg);white-space:nowrap}
.msg .why th{color:var(--muted);font-weight:500}
.chatrow{display:flex;gap:8px}
.chatrow input[type=text]{flex:1;min-width:0;font:inherit;font-size:14.5px;background:var(--surface);color:var(--fg);border:1px solid var(--line);border-radius:8px;padding:9px 12px}
.chatrow input[type=text]:focus-visible{outline:2px solid var(--accent);outline-offset:1px}
#vae-3d{display:block;width:100%;height:clamp(340px,62vh,620px);background:var(--bg);border:1px solid var(--line);border-radius:8px;cursor:grab;touch-action:pan-y}
#vae-3d.drag{cursor:grabbing}
.nfwrap{overflow-x:auto;min-width:0}
#df-nf{display:block;width:100%;min-width:760px;max-width:1160px;margin:0 auto}
.words{display:flex;flex-wrap:wrap;gap:24px 40px;align-items:flex-start}
.words figure{margin:0;display:grid;gap:6px;justify-items:start}
.words figcaption{font-size:15px;color:var(--muted)}
.wgrid{display:grid;grid-template-columns:repeat(4,max-content);gap:20px 32px}
.wgrid figcaption b{color:var(--fg);font-weight:500;display:block}
.wgrid figcaption span{font-family:var(--font-mono);font-size:12px}
@media (max-width:760px){.wgrid{grid-template-columns:repeat(2,max-content)}}
@media (max-width:760px){
  .phases.five{grid-template-columns:repeat(2,minmax(0,1fr))}
}

/* ---- THEORY tab ---- */
#panel-theory sub{line-height:0;font-size:.72em}
#panel-theory .card{grid-template-columns:minmax(0,1fr)}
#panel-theory .card>p{max-width:70ch}
#panel-theory .sec>h3{margin-top:10px}
.th-scroll{overflow-x:auto;min-width:0;max-width:100%}
svg.th-svg{display:block;width:100%;height:auto;margin:0 auto}
svg.th-svg text{font-family:var(--font-body);font-size:14px;fill:var(--fg)}
svg.th-svg text.m{font-family:var(--font-mono);font-size:13px}
svg.th-svg text.q{fill:var(--muted);font-size:13px}
svg.th-svg text.halo{paint-order:stroke;stroke:var(--surface);stroke-width:5px;stroke-linejoin:round}
svg.th-svg .nd{fill:var(--bg);stroke:var(--muted);stroke-width:1.4}
svg.th-svg .ax{stroke:var(--line);stroke-width:1}
.th-tab{border-collapse:collapse;font-size:16px;line-height:1.45}
.th-tab th{text-align:left;font-weight:500;font-size:15px;color:var(--muted);padding:4px 26px 8px 0;white-space:nowrap}
.th-tab td{border-top:1px solid var(--line);padding:8px 26px 8px 0;vertical-align:top}
.th-tab .mono{font-size:15px;white-space:nowrap}
.th-tab tr.on td{background:var(--accent-soft)}
.th-eqs{border-collapse:collapse;font-family:var(--font-mono);font-size:15px;line-height:1.5}
.th-eqs td{padding:6px 24px 6px 0;white-space:nowrap;border-top:1px solid var(--line)}
.th-eqs tr:first-child td{border-top:0}
.th-eqs td.n{color:var(--muted)}
.th-eqs td.r{color:var(--accent);font-weight:500;padding-right:0}
#th-live{font-size:14px}
#th-live td{padding-right:14px}
.th-frac{display:flex;align-items:center;gap:12px;width:max-content;font-family:var(--font-mono);font-size:16px}
.th-frac span{display:grid;justify-items:center;line-height:1.5}
.th-frac span i{font-style:normal;padding:0 6px 3px}
.th-frac span i+i{border-top:1px solid var(--fg);padding:3px 6px 0}
.th-frac span.d{border-bottom:1px solid var(--good);padding:0 4px 3px;position:relative}
.th-frac span.d::after{content:"this part is δ";position:absolute;top:100%;margin-top:4px;font-size:13px;color:var(--good);white-space:nowrap}
.th-row{display:flex;flex-wrap:wrap;gap:24px 40px;align-items:flex-start}
.th-row>*{min-width:0}
.th-row .grow{flex:1 1 340px}
.th-sl{display:grid;grid-template-columns:auto 1fr auto;gap:10px 12px;align-items:center;font-size:15.5px;color:var(--muted);min-width:250px}
.th-sl input{width:100%}
.th-sl output{font-family:var(--font-mono);color:var(--fg);min-width:5ch;text-align:right}
.th-map{display:block;width:260px;height:260px}
.th-mx{display:flex;flex-wrap:wrap;gap:10px 12px;align-items:center;font-family:var(--font-mono);font-size:16px}
.th-mx figure{margin:0;display:grid;gap:6px;justify-items:center}
.th-mx figcaption{font-size:14px;color:var(--muted)}
.th-mx .mx{display:grid;gap:4px 16px;padding:5px 11px;border:solid var(--muted);border-width:0 1.5px;border-radius:7px;text-align:right}
.phases.th-ph{grid-template-columns:repeat(7,minmax(0,1fr))}
.th-tabs{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:14px}
.th-tabs .card{align-content:start;gap:10px}
.th-tabs p{font-size:16.5px;color:var(--muted)}
.th-tabs .btn{justify-self:start;align-self:end}
@media (max-width:1100px){.phases.th-ph{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media (max-width:760px){.phases.th-ph{grid-template-columns:repeat(2,minmax(0,1fr))}}
#th-s-parts .th-tab td:last-child{min-width:230px}

/* ---- status bar, shown under every tab ---- */
.statusbar{position:fixed;left:0;right:0;bottom:0;z-index:9;background:var(--surface);border-top:1px solid var(--line);color:var(--muted);font-size:15px;line-height:1.3;text-align:center;padding:8px 16px calc(8px + env(safe-area-inset-bottom,0px))}
</style>
<style>
/* ---- CNN to MIXTURE OF EXPERTS tabs: longer tutorials ---- */
.xp .card{grid-template-columns:minmax(0,1fr)}
.xp .card>p,.xp .panel>p{max-width:70ch}
.xp .controls label,.xp select{font-size:15px}
.xp .phtext{min-height:1.6em;font-size:16px}
.xp .phases li{font-size:15px}
.xp sub,.xp sup{line-height:0;font-size:.72em}
.xp svg.loss text{font-size:11px}
.xp .mat{font-size:12.5px}
.xp .mat th{font-size:12.5px;padding:0 6px}
.xp .mat td{min-width:44px;height:27px}
.xg{display:grid;gap:1px;width:max-content;background:var(--line);border:1px solid var(--line);flex:none;touch-action:manipulation}
.xg i{display:grid;place-items:center;background:var(--bg);font:500 11px/1 var(--font-mono);font-style:normal;color:var(--fg)}
.xg i.o{box-shadow:inset 0 0 0 2px var(--accent)}
.xg i.w{box-shadow:inset 0 0 0 2px var(--neg)}
.xg.xed i{cursor:pointer}
.xfigs{display:flex;flex-wrap:wrap;gap:18px 30px;align-items:flex-start}
.xfigs figure{margin:0;min-width:0;max-width:100%;overflow-x:auto;display:grid;gap:7px;justify-items:start}
.xfigs figcaption{font-size:15px;color:var(--muted);max-width:30ch;line-height:1.4}
.xker{display:grid;grid-template-columns:repeat(3,58px);gap:4px}
.xker input{font:500 15px var(--font-mono);width:58px;height:40px;text-align:center;background:var(--bg);color:var(--fg);border:1px solid var(--line);border-radius:6px}
canvas.xc{display:block;width:100%;height:auto;background:var(--bg);border:1px solid var(--line);border-radius:8px}
.xbar{display:grid;grid-template-columns:minmax(90px,max-content) minmax(60px,1fr) minmax(62px,max-content);gap:5px 12px;align-items:center;font-size:15.5px}
.xbar .t{height:10px;background:var(--bg);border-radius:3px}
.xbar .t div{height:100%;border-radius:3px;background:var(--accent)}
.xbar .v{white-space:nowrap;font-family:var(--font-mono);font-size:15px;text-align:right}
.xkey{display:flex;flex-wrap:wrap;gap:4px 18px;font-size:15px;color:var(--muted)}
.xkey i{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:6px;vertical-align:-1px}
.qz{border:1px solid var(--line);border-radius:10px;background:var(--surface);padding:12px 18px;max-width:78ch}
.qz summary{cursor:pointer;font-weight:500}
.qz p{color:var(--muted);margin-top:8px}
.xp .th-tab td{max-width:46ch}
.xp .controls label{min-width:0;max-width:100%}
.xp select{max-width:100%;min-width:0}
@media (min-width:761px){.xwide{grid-template-columns:minmax(0,3fr) minmax(0,2fr)}}
@media (max-width:760px){.xp .th-tab td{min-width:130px}}
</style>
<style>
/* ---- LOOK: colours, type and layout for the whole page. No behaviour lives here; remove this block to get the plain look back. ---- */
:root,:root[data-theme="dark"]{
  --bg:#0b1024; --surface:#151c3a; --fg:#f3f5ff; --muted:#adb7d9; --line:#2c376a;
  --accent:#86a1ff; --accent-ink:#0b1024; --accent-soft:#263377;
  --neg:#ff9650; --good:#55d69c;
  --brand:#3454f5; --brand-2:#2440d6;
  --font-display:'Figtree',system-ui,-apple-system,'Segoe UI',sans-serif;
  --font-body:'Figtree',system-ui,-apple-system,'Segoe UI',sans-serif;
  --gut:max(20px,calc((100vw - 1280px)/2),env(safe-area-inset-left,0px),env(safe-area-inset-right,0px));
}
body{margin:0;padding-left:0;padding-right:0;overflow-x:clip;-webkit-font-smoothing:antialiased}
.wrap{padding-left:var(--gut);padding-right:var(--gut)}
main.wrap{min-width:0}
/* title and tabs */
.topbar{top:calc(env(safe-area-inset-top,0px) - 70px);background:var(--bg);box-shadow:none;clip-path:none;border-bottom:0}
.topbar .wrap{display:block;padding-bottom:12px}
.brand{display:flex;align-items:center;gap:14px;height:70px;padding:0;font-size:32px;font-weight:800;letter-spacing:-.035em}
.brand::before{content:"";width:36px;height:36px;border-radius:10px;background:
  linear-gradient(#fff,#fff) 8px 8px/8px 8px,linear-gradient(#fff,#fff) 20px 8px/8px 8px,linear-gradient(#ffa766,#ffa766) 14px 14px/8px 8px,linear-gradient(#fff,#fff) 8px 20px/8px 8px,linear-gradient(#fff,#fff) 20px 20px/8px 8px,var(--brand);background-repeat:no-repeat}
[role=tablist]{flex-wrap:wrap;gap:6px;overflow:visible}
[role=tab]{font-weight:700;font-size:17px;letter-spacing:0;line-height:1.2;color:var(--muted);padding:10px 15px;border:0;border-radius:999px;background:var(--surface);transition:background-color .15s,color .15s}
[role=tab]:hover{background:var(--accent-soft);color:#fff}
[role=tab][aria-selected=true]{background:#fff;color:#0b1024}
/* opening band of every tab */
[role=tabpanel]{padding-top:0}
.hero{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,420px);gap:20px 56px;align-items:center;margin-inline:calc(var(--gut)*-1);padding:clamp(30px,4vw,56px) var(--gut);background:linear-gradient(115deg,var(--brand),var(--brand-2))}
.hero h1{color:#fff;font-size:clamp(36px,5.2vw,66px);font-weight:800;line-height:1.02;letter-spacing:-.04em}
.hero .lead{color:#e4eaff;font-size:clamp(18px,1.6vw,21px);line-height:1.5;margin-top:20px}
.hero .lead b{color:#fff}
.hero::after{content:"";aspect-ratio:4/3;background:var(--art) center/contain no-repeat}
/* sections */
.sec{margin-inline:calc(var(--gut)*-1);padding:clamp(44px,5vw,76px) var(--gut);gap:18px;grid-template-columns:minmax(0,1fr)}
.sec:nth-of-type(odd){background:#0f1631}
.eyebrow{justify-self:start;font-family:var(--font-body);font-size:15px;font-weight:700;letter-spacing:0;text-transform:none;color:#c9d5ff;background:var(--accent-soft);border-radius:999px;padding:5px 14px}
h2{font-size:clamp(28px,3.6vw,44px);font-weight:800;line-height:1.08;letter-spacing:-.032em}
h3{font-size:21px;font-weight:700;letter-spacing:-.015em}
.sec>p,.howto{font-size:18.5px}
/* cards and tiles */
.card{border:0;border-radius:20px;padding:clamp(18px,2vw,28px);gap:22px;box-shadow:inset 0 1px 0 #ffffff14,0 18px 40px -22px #000000b0}
.tile{border:1px solid transparent;border-radius:16px;padding:18px;background:var(--surface);transition:border-color .15s,transform .15s}
.card .tile{background:var(--bg)}
.tile:hover{transform:translateY(-2px)}
.formula{border:0;border-radius:12px;padding:14px 16px}
.phases li{border:0;background:var(--bg);border-radius:12px;padding:11px 14px}
.phases li.on{background:var(--accent-soft)}
.matbox h4,.flow h4{font-family:var(--font-body);font-weight:700;letter-spacing:0;text-transform:none;font-size:15.5px;color:var(--fg)}
/* nothing inside a card may push the page wider than the screen */
.card>*,.sub>*,.cols>*,.l1row>*{min-width:0;max-width:100%}
.tiles{grid-template-columns:repeat(auto-fill,minmax(150px,1fr))}
/* controls */
.btn{border:0;border-radius:999px;font-weight:700;font-size:16.5px;padding:10px 19px;background:#2b366c;color:#fff;transition:background-color .15s}
.btn:hover{background:#3a4789}
.btn.primary{background:var(--brand);color:#fff}
.btn.primary:hover{background:#4a68ff}
select{border-radius:10px;padding:8px 11px;background:var(--bg);border-color:var(--line)}
.controls label,select{font-size:15.5px}
.chip{border-radius:999px;padding:7px 15px 7px 11px;background:var(--bg)}
.modeseg{border-radius:999px}.modeseg button{background:var(--bg);font-size:15px;font-weight:700;padding:9px 16px}
.modeseg button[aria-pressed=true]{background:var(--brand);color:#fff}
.msg.me{background:var(--brand);color:#fff}
.chatrow input[type=text]{border-radius:999px;padding:11px 18px;background:var(--bg)}
.msgs{padding:4px 6px}
canvas.xc,#vae-3d{border:0;border-radius:14px}
.qz{border:0;border-radius:14px;padding:16px 20px}.qz summary{font-weight:700}
.statusbar{display:flex;align-items:center;justify-content:space-between;gap:8px 24px;background:#080c1c;border-top:0;color:#c3cce8;font-size:15px;padding:9px var(--gut) calc(9px + env(safe-area-inset-bottom,0px))}
.sb-links{display:flex;align-items:center;gap:6px 22px;min-width:0}
.sb-links>*,.sb-pay a{white-space:nowrap}
.statusbar a{color:#fff;text-underline-offset:3px;text-decoration-color:#6f86e8}
.statusbar a:hover{text-decoration-color:#fff}
#visitors b{color:#fff;font-variant-numeric:tabular-nums}
.sb-pay{display:flex;gap:10px;flex:none}
.sb-pay a{font-weight:700;text-decoration:none;color:#2b1a05;padding:8px 16px;border-radius:10px;background:linear-gradient(#ffc48f,#ff9d52);text-shadow:0 1px 0 #ffffff80;box-shadow:inset 0 1px 0 #ffffffb0,inset 0 -2px 0 #b3591a90,0 3px 0 #9c4b14,0 6px 12px -2px #000000a0}
.sb-pay a:hover{background:linear-gradient(#ffd0a5,#ffaa66)}
.sb-pay a:active{transform:translateY(2px);box-shadow:inset 0 2px 3px #9c4b14a0,0 1px 0 #9c4b14}
body{padding-bottom:62px}
@media (max-width:1280px){
  .statusbar{flex-direction:column;align-items:stretch}
  .sb-links{overflow-x:auto;scrollbar-width:none;padding:2px 0}
  .sb-pay a{flex:1;text-align:center}
  body{padding-bottom:104px}
}
@media (max-width:600px){
  .sb-links{flex-wrap:wrap;overflow:visible;gap:5px 14px;font-size:13.5px}
  body{padding-bottom:132px}
}
#th-s-next>h3{font-size:25px;font-weight:800;color:var(--fg)}
@media (max-width:900px){
  .hero{grid-template-columns:minmax(0,1fr)}
  .hero::after{aspect-ratio:auto;height:190px;background-position:left center}
}
@media (max-width:760px){
  .topbar{top:calc(env(safe-area-inset-top,0px) - 60px)}
  .topbar .wrap{padding-right:0;padding-bottom:10px}
  .brand{height:60px;font-size:27px}
  [role=tablist]{flex-wrap:nowrap;overflow-x:auto;padding-right:20px;scrollbar-width:none}
  [role=tab]{flex:none;font-size:16px}
}
#panel-theory{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Cline x1='50' y1='60' x2='210' y2='35' stroke='%23ffa766' stroke-width='5' opacity='0.9' stroke-linecap='round'/%3E%3Cline x1='50' y1='60' x2='210' y2='112' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='60' x2='210' y2='188' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='60' x2='210' y2='265' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='150' x2='210' y2='35' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='150' x2='210' y2='112' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='150' x2='210' y2='188' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='150' x2='210' y2='265' stroke='%23ffa766' stroke-width='5' opacity='0.9' stroke-linecap='round'/%3E%3Cline x1='50' y1='240' x2='210' y2='35' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='240' x2='210' y2='112' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='50' y1='240' x2='210' y2='188' stroke='%23ffa766' stroke-width='5' opacity='0.9' stroke-linecap='round'/%3E%3Cline x1='50' y1='240' x2='210' y2='265' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='35' x2='370' y2='105' stroke='%23ffa766' stroke-width='5' opacity='0.9' stroke-linecap='round'/%3E%3Cline x1='210' y1='35' x2='370' y2='195' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='112' x2='370' y2='105' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='112' x2='370' y2='195' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='188' x2='370' y2='105' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='188' x2='370' y2='195' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='265' x2='370' y2='105' stroke='%23a9bdff' stroke-width='3' opacity='0.5' stroke-linecap='round'/%3E%3Cline x1='210' y1='265' x2='370' y2='195' stroke='%23ffa766' stroke-width='5' opacity='0.9' stroke-linecap='round'/%3E%3Ccircle cx='50' cy='60' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='50' cy='60' r='20' fill='%23ffffff' opacity='1'/%3E%3Ccircle cx='50' cy='150' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='50' cy='150' r='20' fill='%23ffffff' opacity='1'/%3E%3Ccircle cx='50' cy='240' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='50' cy='240' r='20' fill='%23ffffff' opacity='1'/%3E%3Ccircle cx='210' cy='35' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='210' cy='35' r='20' fill='%23a9bdff' opacity='1'/%3E%3Ccircle cx='210' cy='112' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='210' cy='112' r='20' fill='%23ffa766' opacity='1'/%3E%3Ccircle cx='210' cy='188' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='210' cy='188' r='20' fill='%23a9bdff' opacity='1'/%3E%3Ccircle cx='210' cy='265' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='210' cy='265' r='20' fill='%23a9bdff' opacity='1'/%3E%3Ccircle cx='370' cy='105' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='370' cy='105' r='20' fill='%23ffffff' opacity='1'/%3E%3Ccircle cx='370' cy='195' r='26' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='370' cy='195' r='20' fill='%23ffffff' opacity='1'/%3E%3C/svg%3E")}
#panel-generative-ai{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Crect x='85' y='20' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='137' y='20' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='189' y='20' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='241' y='20' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='293' y='20' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='85' y='72' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='137' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='189' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='241' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='293' y='72' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='85' y='124' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='137' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='189' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='241' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='293' y='124' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='85' y='176' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='137' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='189' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='241' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='293' y='176' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='85' y='228' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='137' y='228' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='189' y='228' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='241' y='228' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='293' y='228' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3C/svg%3E")}
#panel-diffusion{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Crect x='4' y='90' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.60'/%3E%3Crect x='28' y='90' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.62'/%3E%3Crect x='52' y='90' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.73'/%3E%3Crect x='76' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.91'/%3E%3Crect x='100' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.65'/%3E%3Crect x='4' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.67'/%3E%3Crect x='28' y='114' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.60'/%3E%3Crect x='52' y='114' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.97'/%3E%3Crect x='76' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.91'/%3E%3Crect x='100' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.64'/%3E%3Crect x='4' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.83'/%3E%3Crect x='28' y='138' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.93'/%3E%3Crect x='52' y='138' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.59'/%3E%3Crect x='76' y='138' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.85'/%3E%3Crect x='100' y='138' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.63'/%3E%3Crect x='4' y='162' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.59'/%3E%3Crect x='28' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.94'/%3E%3Crect x='52' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.69'/%3E%3Crect x='76' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.81'/%3E%3Crect x='100' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.93'/%3E%3Crect x='4' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.74'/%3E%3Crect x='28' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.74'/%3E%3Crect x='52' y='186' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.69'/%3E%3Crect x='76' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.57'/%3E%3Crect x='100' y='186' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.83'/%3E%3Crect x='146' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.79'/%3E%3Crect x='170' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.70'/%3E%3Crect x='194' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.64'/%3E%3Crect x='218' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.64'/%3E%3Crect x='242' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.67'/%3E%3Crect x='146' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.89'/%3E%3Crect x='170' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.80'/%3E%3Crect x='194' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.60'/%3E%3Crect x='218' y='114' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.65'/%3E%3Crect x='242' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.83'/%3E%3Crect x='146' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.70'/%3E%3Crect x='170' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.76'/%3E%3Crect x='194' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.86'/%3E%3Crect x='218' y='138' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.98'/%3E%3Crect x='242' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.98'/%3E%3Crect x='146' y='162' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.68'/%3E%3Crect x='170' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.90'/%3E%3Crect x='194' y='162' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.97'/%3E%3Crect x='218' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.92'/%3E%3Crect x='242' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.64'/%3E%3Crect x='146' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.61'/%3E%3Crect x='170' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.98'/%3E%3Crect x='194' y='186' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.55'/%3E%3Crect x='218' y='186' width='21' height='21' rx='4' fill='%23ffffff' opacity='0.63'/%3E%3Crect x='242' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='0.71'/%3E%3Crect x='288' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='312' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='336' y='90' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='360' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='384' y='90' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='288' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='312' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='336' y='114' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='360' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='384' y='114' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='288' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='312' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='336' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='360' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='384' y='138' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='288' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='312' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='336' y='162' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='360' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='384' y='162' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='288' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='312' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='336' y='186' width='21' height='21' rx='4' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='360' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Crect x='384' y='186' width='21' height='21' rx='4' fill='%231a2a86' opacity='1.00'/%3E%3Cpath d='M20 245H392M378 233L394 245L378 257' fill='none' stroke='%23ffa766' stroke-width='5' opacity='1' stroke-linecap='round'/%3E%3C/svg%3E")}
#panel-llm1{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Crect x='8' y='205' width='70' height='46' rx='12' fill='%23ffffff'/%3E%3Crect x='92' y='205' width='54' height='46' rx='12' fill='%23ffffff'/%3E%3Crect x='160' y='205' width='96' height='46' rx='12' fill='%23ffffff'/%3E%3Crect x='270' y='205' width='60' height='46' rx='12' fill='%23ffffff'/%3E%3Crect x='344' y='205' width='70' height='46' rx='12' fill='%23ffa766'/%3E%3Cpath d='M43.0 196C43.0 40 379 40 379 196' fill='none' stroke='%23a9bdff' stroke-width='3' opacity='0.7' stroke-linecap='round'/%3E%3Cpath d='M119.0 196C119.0 68 379 68 379 196' fill='none' stroke='%23a9bdff' stroke-width='3' opacity='0.7' stroke-linecap='round'/%3E%3Cpath d='M208.0 196C208.0 96 379 96 379 196' fill='none' stroke='%23ffa766' stroke-width='8' opacity='1' stroke-linecap='round'/%3E%3Cpath d='M300.0 196C300.0 124 379 124 379 196' fill='none' stroke='%23a9bdff' stroke-width='3' opacity='0.7' stroke-linecap='round'/%3E%3C/svg%3E")}
#panel-vae{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Cpath d='M20 30L175 115V185L20 270z' fill='%23a9bdff' opacity='.55'/%3E%3Cpath d='M400 30L245 115V185L400 270z' fill='%23ffffff' opacity='.9'/%3E%3Ccircle cx='210' cy='120' r='10' fill='%23ffa766' opacity='1'/%3E%3Ccircle cx='210' cy='150' r='10' fill='%23ffa766' opacity='1'/%3E%3Ccircle cx='210' cy='180' r='10' fill='%23ffa766' opacity='1'/%3E%3C/svg%3E")}
#panel-cnn{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Crect x='20' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='122' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='156' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='190' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='224' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='14' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='48' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='48' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='48' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='122' y='48' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='156' y='48' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='190' y='48' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='224' y='48' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='48' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='82' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='82' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='82' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='122' y='82' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='156' y='82' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='190' y='82' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='224' y='82' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='82' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='116' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='116' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='116' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='122' y='116' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='156' y='116' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='190' y='116' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='224' y='116' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='116' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='150' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='150' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='150' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='122' y='150' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='156' y='150' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='190' y='150' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='224' y='150' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='150' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='184' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='184' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='184' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='122' y='184' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='156' y='184' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='190' y='184' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='224' y='184' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='184' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='218' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='218' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='218' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='122' y='218' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='156' y='218' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='190' y='218' width='30' height='30' rx='5' fill='%23ffffff' opacity='1'/%3E%3Crect x='224' y='218' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='218' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='20' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='54' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='88' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='122' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='156' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='190' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='224' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='258' y='252' width='30' height='30' rx='5' fill='%231a2a86' opacity='.5'/%3E%3Crect x='118' y='44' width='106' height='106' rx='10' fill='none' stroke='%23ffa766' stroke-width='7'/%3E%3Cpath d='M232 98C290 98 290 150 330 150' fill='none' stroke='%23ffa766' stroke-width='4' opacity='1' stroke-linecap='round'/%3E%3Crect x='338' y='126' width='48' height='48' rx='8' fill='%23ffa766' opacity='1.00'/%3E%3C/svg%3E")}
#panel-gan{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Crect x='0' y='62' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='36' y='62' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='72' y='62' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='108' y='62' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='144' y='62' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='0' y='98' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='36' y='98' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='72' y='98' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='108' y='98' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='144' y='98' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='0' y='134' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='36' y='134' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='72' y='134' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='108' y='134' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='144' y='134' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='0' y='170' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='36' y='170' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='72' y='170' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='108' y='170' width='32' height='32' rx='8' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='144' y='170' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='0' y='206' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='36' y='206' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='72' y='206' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='108' y='206' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='144' y='206' width='32' height='32' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='238' y='62' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='274' y='62' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='310' y='62' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='346' y='62' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='382' y='62' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='238' y='98' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='274' y='98' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='310' y='98' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='346' y='98' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='382' y='98' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='238' y='134' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='274' y='134' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='310' y='134' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='346' y='134' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='382' y='134' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='238' y='170' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='274' y='170' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='310' y='170' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='346' y='170' width='32' height='32' rx='8' transform='rotate(0)' fill='%231a2a86' opacity='0.55'/%3E%3Crect x='382' y='170' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='238' y='206' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='274' y='206' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='310' y='206' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='346' y='206' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Crect x='382' y='206' width='32' height='32' rx='8' transform='rotate(0)' fill='%23ffa766' opacity='1.00'/%3E%3Cpath d='M186 34C196 14 226 14 236 34M186 262C196 282 226 282 236 262' fill='none' stroke='%23ffffff' stroke-width='5' opacity='1' stroke-linecap='round'/%3E%3C/svg%3E")}
#panel-flow{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Cpath d='M20 20C170 20 210 78 392 78' fill='none' stroke='%23a9bdff' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='20' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 46C170 46 210 78 392 78' fill='none' stroke='%23a9bdff' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='46' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 72C170 72 210 78 392 78' fill='none' stroke='%23a9bdff' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='72' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 98C170 98 210 78 392 78' fill='none' stroke='%23a9bdff' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='98' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 124C170 124 210 78 392 78' fill='none' stroke='%23a9bdff' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='124' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 150C170 150 210 222 392 222' fill='none' stroke='%23ffa766' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='150' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 176C170 176 210 222 392 222' fill='none' stroke='%23ffa766' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='176' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 202C170 202 210 222 392 222' fill='none' stroke='%23ffa766' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='202' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 228C170 228 210 222 392 222' fill='none' stroke='%23ffa766' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='228' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 254C170 254 210 222 392 222' fill='none' stroke='%23ffa766' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='254' r='6' fill='%23ffffff' opacity='1'/%3E%3Cpath d='M20 280C170 280 210 222 392 222' fill='none' stroke='%23ffa766' stroke-width='3.5' opacity='0.85' stroke-linecap='round'/%3E%3Ccircle cx='20' cy='280' r='6' fill='%23ffffff' opacity='1'/%3E%3Ccircle cx='392' cy='78' r='17' fill='%23ffffff' opacity='1'/%3E%3Ccircle cx='392' cy='222' r='17' fill='%23ffa766' opacity='1'/%3E%3C/svg%3E")}
#panel-seq{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Cline x1='40' y1='170' x2='125' y2='170' stroke='%23ffa766' stroke-width='6' opacity='1' stroke-linecap='round'/%3E%3Cline x1='40' y1='170' x2='40' y2='82' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Crect x='16' y='34' width='48' height='48' rx='12' fill='%23ffffff' opacity='1.00'/%3E%3Ccircle cx='40' cy='170' r='27' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='40' cy='170' r='21' fill='%23ffa766' opacity='1.0'/%3E%3Cline x1='40' y1='197' x2='40' y2='256' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Cline x1='125' y1='170' x2='210' y2='170' stroke='%23ffa766' stroke-width='6' opacity='1' stroke-linecap='round'/%3E%3Cline x1='125' y1='170' x2='125' y2='82' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Crect x='101' y='34' width='48' height='48' rx='12' fill='%23a9bdff' opacity='1.00'/%3E%3Ccircle cx='125' cy='170' r='27' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='125' cy='170' r='21' fill='%23ffa766' opacity='0.83'/%3E%3Cline x1='125' y1='197' x2='125' y2='256' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Cline x1='210' y1='170' x2='295' y2='170' stroke='%23ffa766' stroke-width='6' opacity='1' stroke-linecap='round'/%3E%3Cline x1='210' y1='170' x2='210' y2='82' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Crect x='186' y='34' width='48' height='48' rx='12' fill='%23a9bdff' opacity='1.00'/%3E%3Ccircle cx='210' cy='170' r='27' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='210' cy='170' r='21' fill='%23ffa766' opacity='0.66'/%3E%3Cline x1='210' y1='197' x2='210' y2='256' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Cline x1='295' y1='170' x2='380' y2='170' stroke='%23ffa766' stroke-width='6' opacity='1' stroke-linecap='round'/%3E%3Cline x1='295' y1='170' x2='295' y2='82' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Crect x='271' y='34' width='48' height='48' rx='12' fill='%23ffffff' opacity='1.00'/%3E%3Ccircle cx='295' cy='170' r='27' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='295' cy='170' r='21' fill='%23ffa766' opacity='1.0'/%3E%3Cline x1='295' y1='197' x2='295' y2='256' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Cline x1='380' y1='170' x2='380' y2='82' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3Crect x='356' y='34' width='48' height='48' rx='12' fill='%23a9bdff' opacity='1.00'/%3E%3Ccircle cx='380' cy='170' r='27' fill='%231a2a86' opacity='1'/%3E%3Ccircle cx='380' cy='170' r='21' fill='%23ffa766' opacity='0.83'/%3E%3Cline x1='380' y1='197' x2='380' y2='256' stroke='%23a9bdff' stroke-width='4' opacity='0.8' stroke-linecap='round'/%3E%3C/svg%3E")}
#panel-multimodal{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Crect x='85' y='20' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='137' y='20' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.46'/%3E%3Crect x='189' y='20' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.62'/%3E%3Crect x='241' y='20' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.38'/%3E%3Crect x='293' y='20' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.54'/%3E%3Crect x='85' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.30'/%3E%3Crect x='137' y='72' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='189' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.62'/%3E%3Crect x='241' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.38'/%3E%3Crect x='293' y='72' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.54'/%3E%3Crect x='85' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.30'/%3E%3Crect x='137' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.46'/%3E%3Crect x='189' y='124' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='241' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.38'/%3E%3Crect x='293' y='124' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.54'/%3E%3Crect x='85' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.30'/%3E%3Crect x='137' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.46'/%3E%3Crect x='189' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.62'/%3E%3Crect x='241' y='176' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Crect x='293' y='176' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.54'/%3E%3Crect x='85' y='228' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.30'/%3E%3Crect x='137' y='228' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.46'/%3E%3Crect x='189' y='228' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.62'/%3E%3Crect x='241' y='228' width='46' height='46' rx='8' fill='%231a2a86' opacity='0.38'/%3E%3Crect x='293' y='228' width='46' height='46' rx='8' fill='%23ffffff' opacity='1.00'/%3E%3Ccircle cx='52' cy='43' r='11' fill='%23a9bdff' opacity='1'/%3E%3Crect x='98' y='-14' width='20' height='20' rx='5' fill='%23ffa766' opacity='1.00'/%3E%3Ccircle cx='52' cy='95' r='11' fill='%23a9bdff' opacity='1'/%3E%3Crect x='150' y='-14' width='20' height='20' rx='5' fill='%23ffa766' opacity='1.00'/%3E%3Ccircle cx='52' cy='147' r='11' fill='%23a9bdff' opacity='1'/%3E%3Crect x='202' y='-14' width='20' height='20' rx='5' fill='%23ffa766' opacity='1.00'/%3E%3Ccircle cx='52' cy='199' r='11' fill='%23a9bdff' opacity='1'/%3E%3Crect x='254' y='-14' width='20' height='20' rx='5' fill='%23ffa766' opacity='1.00'/%3E%3Ccircle cx='52' cy='251' r='11' fill='%23a9bdff' opacity='1'/%3E%3Crect x='306' y='-14' width='20' height='20' rx='5' fill='%23ffa766' opacity='1.00'/%3E%3C/svg%3E")}
#panel-moe{--art:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='-6 -18 432 324'%3E%3Cline x1='70' y1='150' x2='300' y2='40' stroke='%23a9bdff' stroke-width='3' opacity='0.45' stroke-linecap='round'/%3E%3Cline x1='70' y1='150' x2='300' y2='113' stroke='%23ffa766' stroke-width='8' opacity='1' stroke-linecap='round'/%3E%3Cline x1='70' y1='150' x2='300' y2='187' stroke='%23ffa766' stroke-width='8' opacity='1' stroke-linecap='round'/%3E%3Cline x1='70' y1='150' x2='300' y2='260' stroke='%23a9bdff' stroke-width='3' opacity='0.45' stroke-linecap='round'/%3E%3Crect x='28' y='108' width='84' height='84' rx='20' fill='%23ffffff' transform='rotate(45 70 150)'/%3E%3Crect x='290' y='13' width='112' height='54' rx='14' fill='%231a2a86' opacity='0.7'/%3E%3Crect x='290' y='86' width='112' height='54' rx='14' fill='%23ffa766' opacity='1'/%3E%3Crect x='290' y='160' width='112' height='54' rx='14' fill='%23ffa766' opacity='1'/%3E%3Crect x='290' y='233' width='112' height='54' rx='14' fill='%231a2a86' opacity='0.7'/%3E%3C/svg%3E")}
</style>
<style>
/* ---- EN / RO switch, top right ---- */
.topbar .wrap{position:relative}
#lang-switch{position:absolute;top:18px;right:16px;display:flex;border:1px solid var(--line);border-radius:8px;overflow:hidden;background:var(--surface)}
#lang-switch button{font:inherit;font-size:14px;font-weight:700;letter-spacing:.06em;color:var(--muted);background:none;border:0;padding:6px 12px;cursor:pointer}
#lang-switch button[aria-pressed=true]{background:var(--accent);color:var(--bg)}
#lang-switch button:focus-visible{outline-offset:-3px}
</style>
</head>
<body>

<header class="topbar">
  <div class="wrap">
    <div class="brand">AI Demos</div>
    <div id="lang-switch" role="group" aria-label="Language / Limba">
      <button type="button" data-lang="en" aria-pressed="true">EN</button>
      <button type="button" data-lang="ro" aria-pressed="false">RO</button>
    </div>
    <nav role="tablist" aria-label="Demos">
      <button role="tab" id="tab-theory" data-tab="theory" aria-controls="panel-theory" aria-selected="true">THEORY</button>
      <button role="tab" id="tab-generative-ai" data-tab="generative-ai" aria-controls="panel-generative-ai" aria-selected="false">CLASSIC-AI</button>
      <button role="tab" id="tab-diffusion" data-tab="diffusion" aria-controls="panel-diffusion" aria-selected="false">DIFFUSION-MODELS</button>
      <button role="tab" id="tab-llm1" data-tab="llm1" aria-controls="panel-llm1" aria-selected="false">LARGE LANGUAGE MODELS</button>
      <button role="tab" id="tab-vae" data-tab="vae" aria-controls="panel-vae" aria-selected="false">VARIABLE AUTO ENCODERS - VAE</button>
      <button role="tab" id="tab-cnn" data-tab="cnn" aria-controls="panel-cnn" aria-selected="false">CNN</button>
      <button role="tab" id="tab-gan" data-tab="gan" aria-controls="panel-gan" aria-selected="false">GAN</button>
      <button role="tab" id="tab-flow" data-tab="flow" aria-controls="panel-flow" aria-selected="false">FLOW MATCHING</button>
      <button role="tab" id="tab-seq" data-tab="seq" aria-controls="panel-seq" aria-selected="false">SEQUENCE / SSM</button>
      <button role="tab" id="tab-multimodal" data-tab="multimodal" aria-controls="panel-multimodal" aria-selected="false">MULTIMODAL / CLIP</button>
      <button role="tab" id="tab-moe" data-tab="moe" aria-controls="panel-moe" aria-selected="false">MIXTURE OF EXPERTS</button>
    </nav>
  </div>
</header>

<main class="wrap">
<section role="tabpanel" id="panel-theory" data-panel="theory" aria-labelledby="tab-theory">

  <div class="hero"><div><h1>How a neural network works</h1>
  <p class="lead">Every model on this page is built from one small part, the artificial neuron. Here we take one neuron apart, join a few into a two-layer network, and then calculate by hand how it answers and how it learns.</p></div></div>

  <!-- 1. NEURON -->
  <div class="sec" id="th-s-neuron">
    <div class="eyebrow">1 / The neuron</div>
    <h2>A neuron turns many numbers into one</h2>
    <p>An artificial neuron is a small calculation. It takes some <b>input numbers</b>, multiplies each one by its own <b>weight</b>, adds everything up together with a <b>bias</b>, and passes the sum through an <b>activation function</b>. The result is one number, its <b>output</b>.</p>
    <div class="card">
      <div class="th-scroll">
        <svg class="th-svg" viewBox="0 0 860 270" style="min-width:680px;max-width:980px" role="img" aria-label="A neuron: three inputs are multiplied by weights, summed with a bias, and passed through an activation function to give one output">
          <g stroke="var(--accent)" stroke-width="2" fill="none"><path d="M96 60L352 128M96 135H346M96 210L352 142"/><path d="M430 135H530M640 135H730"/></g>
          <path d="M390 52V91" stroke="var(--neg)" stroke-width="2"/>
          <circle class="nd" cx="72" cy="60" r="24"/><circle class="nd" cx="72" cy="135" r="24"/><circle class="nd" cx="72" cy="210" r="24"/>
          <text x="72" y="65" text-anchor="middle">x₁</text><text x="72" y="140" text-anchor="middle">x₂</text><text x="72" y="215" text-anchor="middle">x₃</text>
          <rect x="187" y="80" width="46" height="21" fill="var(--surface)"/><text x="210" y="95" text-anchor="middle">× w₁</text><rect x="187" y="125" width="46" height="21" fill="var(--surface)"/><text x="210" y="140" text-anchor="middle">× w₂</text><rect x="187" y="170" width="46" height="21" fill="var(--surface)"/><text x="210" y="185" text-anchor="middle">× w₃</text>
          <circle class="nd" cx="390" cy="135" r="43"/><text x="390" y="144" text-anchor="middle" style="font-size:26px">Σ</text>
          <text x="390" y="42" text-anchor="middle">bias b</text>
          <text x="480" y="124" text-anchor="middle">z</text>
          <rect class="nd" x="531" y="95" width="109" height="80" rx="10"/><path d="M550 158C592 158 580 112 622 112" stroke="var(--good)" stroke-width="2.5" fill="none"/>
          <circle class="nd" cx="757" cy="135" r="27"/><text x="757" y="140" text-anchor="middle">a</text>
          <text class="q" x="72" y="258" text-anchor="middle">inputs</text><text class="q" x="210" y="258" text-anchor="middle">links with weights</text><text class="q" x="390" y="258" text-anchor="middle">sum</text><text class="q" x="586" y="258" text-anchor="middle">activation f</text><text class="q" x="757" y="258" text-anchor="middle">output</text>
        </svg>
      </div>
      <div class="formula">weighted sum   z = w<sub>1</sub>·x<sub>1</sub> + w<sub>2</sub>·x<sub>2</sub> + w<sub>3</sub>·x<sub>3</sub> + b
output         a = f(z)</div>
    </div>
    <p><b>Where the name comes from.</b> A brain cell receives signals through many connections, some stronger than others, and fires when the total is high enough. The artificial neuron borrows that idea and nothing more. It is arithmetic, not biology.</p>
    <p><b>Perceptron or neuron?</b> The perceptron, from the late 1950s, was an early version of this. Its activation was a hard switch: output 1 if the sum is above 0, otherwise 0. A modern neuron keeps the same sum but usually swaps the switch for a smooth curve such as sigmoid. Section 6 shows why: learning needs a slope, and a hard switch has none.</p>
  </div>

  <!-- 2. LINKS, BIAS, ACTIVATION -->
  <div class="sec" id="th-s-parts">
    <div class="eyebrow">2 / Links, bias, activation</div>
    <h2>What each part does</h2>
    <ol class="howto">
      <li><b>The links (weights)</b> say how much each input matters. A large positive weight means “this input pushes me up”. A negative weight means “this input pushes me down”. A weight near 0 means “ignore it”.</li>
      <li><b>The bias</b> is a number added to the sum whatever the inputs are. It sets how easily the neuron switches on. With b = −9 the weighted inputs must add up to more than 9 before z is positive.</li>
      <li><b>The activation function</b> shapes the sum into the output. Sigmoid squeezes any number into the range 0 to 1. Linear leaves the sum as it is.</li>
    </ol>
    <p>Try it. Move the sliders and watch the sum z, the point on the curve and the map change together.</p>
    <div class="card">
      <div class="controls">
        <div class="seg" id="th-act" role="group" aria-label="Activation function"></div>
      </div>
      <div class="th-row">
        <div class="th-sl" id="th-sliders" style="flex:0 1 300px"></div>
        <div class="grow th-scroll"><svg class="th-svg" id="th-neuron" viewBox="0 0 620 250" style="min-width:520px;max-width:760px" role="img" aria-label="The neuron with the current weights"></svg></div>
      </div>
      <div class="th-scroll"><table class="th-eqs" id="th-neq"></table></div>
      <div class="th-row">
        <div class="grow" style="display:grid;gap:8px;max-width:520px">
          <h3 id="th-curveT">Activation</h3>
          <svg class="th-svg" id="th-curve" viewBox="0 0 420 230" role="img" aria-label="Activation curve with the current point"></svg>
          <p class="small" id="th-actNote"></p>
        </div>
        <div style="display:grid;gap:8px">
          <h3>Output for every x₁, x₂</h3>
          <canvas class="th-map" id="th-nmap" role="img" aria-label="Map of the neuron output for all inputs"></canvas>
        </div>
        <div style="display:grid;gap:10px;flex:1 1 230px;align-content:start">
          <h3>Try these settings</h3>
          <div class="seg" id="th-presets"></div>
          <p class="small"><span style="color:var(--accent)">Blue</span> is a positive output, <span style="color:var(--neg)">orange</span> a negative one. The dashed line is where z = 0. The weights turn that line and the bias slides it.</p>
          <p class="small" id="th-presetNote"></p>
        </div>
      </div>
    </div>
    <h3>The common activation functions</h3>
    <div class="card th-scroll">
      <table class="th-tab">
        <thead><tr><th scope="col">Name</th><th scope="col">Formula</th><th scope="col">Output range</th><th scope="col">Slope f′(z)</th><th scope="col">Where it is used</th></tr></thead>
        <tbody>
          <tr><td>Step</td><td class="mono">1 if z &gt; 0, else 0</td><td class="mono">0 or 1</td><td class="mono">0</td><td>The original perceptron</td></tr>
          <tr><td>Linear</td><td class="mono">z</td><td class="mono">any number</td><td class="mono">1</td><td>Outputs that can be any value, like the predicted noise in DIFFUSION-MODELS</td></tr>
          <tr><td>Sigmoid</td><td class="mono">1 / (1 + e<sup style="line-height:0">−z</sup>)</td><td class="mono">0 to 1</td><td class="mono">a·(1 − a)</td><td>Outputs that mean yes or no, like the pixels in CLASSIC-AI</td></tr>
          <tr><td>Tanh</td><td class="mono">tanh(z)</td><td class="mono">−1 to 1</td><td class="mono">1 − a²</td><td>Hidden layers in CLASSIC-AI, DIFFUSION-MODELS and the VAE</td></tr>
          <tr><td>ReLU</td><td class="mono">max(0, z)</td><td class="mono">0 and up</td><td class="mono">0 or 1</td><td>Hidden layers of large networks, and the small network in the LLM tab</td></tr>
        </tbody>
      </table>
    </div>
    <p><b>Why not use linear everywhere?</b> Because stacking linear layers gains nothing. Doubling a number and then tripling it is the same as multiplying by 6 once. In the same way, two linear layers always collapse into a single one. The bend in sigmoid, tanh or ReLU is what lets extra layers do something new.</p>
  </div>

  <!-- 3. LAYER -->
  <div class="sec" id="th-s-layer">
    <div class="eyebrow">3 / A layer</div>
    <h2>Many neurons side by side</h2>
    <p>A <b>layer</b> is a group of neurons that all read the same inputs. Each neuron has its own weights and its own bias, so each one gives a different answer. With two inputs and two neurons we calculate two sums:</p>
    <div class="formula">z<sub>1</sub> = w<sub>11</sub>·x<sub>1</sub> + w<sub>12</sub>·x<sub>2</sub> + b<sub>1</sub>        h<sub>1</sub> = f(z<sub>1</sub>)
z<sub>2</sub> = w<sub>21</sub>·x<sub>1</sub> + w<sub>22</sub>·x<sub>2</sub> + b<sub>2</sub>        h<sub>2</sub> = f(z<sub>2</sub>)</div>
    <p>Read w<sub>12</sub> as “the weight <b>into</b> neuron 1 <b>from</b> input 2”. Writing one line per neuron gets long, so we put the weights in a grid, a <b>matrix</b>. Each row holds the weights of one neuron. The whole layer is then one short formula:</p>
    <div class="formula">h = f( W·x + b )</div>
    <div class="card">
      <h3>The same thing with numbers</h3>
      <div class="th-scroll"><div class="th-mx" id="th-mx"></div></div>
      <p class="small">Take a row of W, multiply it with x number by number, add the results, then add the bias from the same row. That gives z. Here f is sigmoid, applied to each z on its own.</p>
    </div>
    <p><b>How many numbers is that?</b> A layer with n inputs and m neurons has m × n weights and m biases. The CLASSIC-AI network goes 7 → 12 → 25. Its first layer has 12 × 7 + 12 = 96 numbers and its second has 25 × 12 + 25 = 325, which makes 421 in total. Those 421 numbers are everything it knows.</p>
  </div>

  <!-- 4. TWO LAYERS -->
  <div class="sec" id="th-s-two">
    <div class="eyebrow">4 / Two layers</div>
    <h2>The output of one layer is the input of the next</h2>
    <p>One neuron can only split its inputs with a <b>single straight line</b>. Many problems do not fit that. The classic example is <b>XOR</b>: answer 1 when exactly one of the two inputs is 1. No straight line separates the 1s from the 0s, which you can check with the sliders above.</p>
    <p>So we add a layer. Two <b>hidden</b> neurons each draw their own line, and an <b>output</b> neuron combines them. “Hidden” only means that it sits between the input and the output.</p>
    <div class="card">
      <div class="th-row">
        <div class="grow th-scroll"><svg class="th-svg" id="th-net0" viewBox="0 0 700 330" style="min-width:560px;max-width:820px" role="img" aria-label="Two inputs, two hidden neurons and one output neuron, with weight names"></svg></div>
        <div style="display:grid;gap:8px;align-content:start">
          <h3>XOR, the four examples</h3>
          <table class="th-tab"><thead><tr><th scope="col">x₁</th><th scope="col">x₂</th><th scope="col">target t</th></tr></thead>
          <tbody><tr><td class="mono">1</td><td class="mono">1</td><td class="mono">0</td></tr><tr><td class="mono">1</td><td class="mono">0</td><td class="mono">1</td></tr><tr><td class="mono">0</td><td class="mono">1</td><td class="mono">1</td></tr><tr><td class="mono">0</td><td class="mono">0</td><td class="mono">0</td></tr></tbody></table>
        </div>
      </div>
      <div class="formula">layer 1, hidden    z = W·x + b        h = sigmoid(z)
layer 2, output    z<sub>y</sub> = V·h + c       y = sigmoid(z<sub>y</sub>)

in one line        y = sigmoid( V · sigmoid( W·x + b ) + c )</div>
      <p class="small">W and b belong to the hidden layer, V and c to the output layer. That is 6 + 3 = 9 numbers to learn. The CLASSIC-AI tab calls the same things W1, b1, W2 and b2. A deeper network repeats the pattern with more layers.</p>
    </div>
  </div>

  <!-- 5. FORWARD -->
  <div class="sec" id="th-s-forward">
    <div class="eyebrow">5 / Forward propagation</div>
    <h2>Calculating the answer, left to right</h2>
    <p><b>Forward propagation</b> means putting the inputs in and calculating layer by layer until the output comes out. Nothing is learned here, no weight changes. It is also all a trained network does when you use it.</p>
    <p>We start with small random weights, shown in the picture, and put in <b>x₁ = 1, x₂ = 1</b>. For XOR the right answer is <b>t = 0</b>.</p>
    <div class="card">
      <div class="th-scroll"><svg class="th-svg" id="th-net1" viewBox="0 0 700 330" style="min-width:560px;max-width:820px" role="img" aria-label="The network with its starting weights and the values calculated in the forward pass"></svg></div>
      <h3>Layer 1, the hidden layer</h3>
      <div class="th-scroll"><table class="th-eqs" id="th-f1"></table></div>
      <h3>Layer 2, the output layer</h3>
      <div class="th-scroll"><table class="th-eqs" id="th-f2"></table></div>
      <p class="small">Layer 2 never sees x₁ and x₂. It only sees h₁ and h₂. Numbers are shown rounded, the calculation uses the full values.</p>
    </div>
  </div>

  <!-- 6. BACKWARD -->
  <div class="sec" id="th-s-back">
    <div class="eyebrow">6 / Loss and back propagation</div>
    <h2>Finding out which weights to blame, right to left</h2>
    <p><b>First, measure the mistake.</b> The <b>loss</b> is one number that says how wrong the output is. Here we use half the squared difference between the output y and the target t. A perfect answer has loss 0.</p>
    <div class="card"><div class="th-scroll"><table class="th-eqs" id="th-b0"></table></div></div>
    <p><b>Does each layer have its own loss?</b> No. There is one loss, measured at the output, because that is the only place where we know the right answer. What each layer gets is its <b>share of the blame</b>, written <b>δ</b> (delta). It says how much the loss would change if that neuron’s sum z changed a little. <b>Back propagation</b> calculates δ for the output layer first and then passes it back to the layer before it.</p>
    <p><b>The rule behind it</b> is the chain rule. A weight changes z, z changes the output, and the output changes the loss. To get the effect of the weight on the loss, multiply the effects along that path:</p>
    <div class="card th-scroll" style="padding-bottom:32px"><div class="th-frac"><span><i>∂L</i><i>∂v<sub>1</sub></i></span>=<span><i>∂L</i><i>∂y</i></span>×<span><i>∂y</i><i>∂z<sub>y</sub></i></span>×<span><i>∂z<sub>y</sub></i><i>∂v<sub>1</sub></i></span>=<span class="d">(y − t) × y·(1 − y)</span>× h<sub style="margin-left:-12px;align-self:flex-end;padding-bottom:20px">1</sub></div></div>
    <p>The result is the <b>gradient</b> of that weight. If it is positive, a larger weight means a larger loss, so the weight should go down. If it is negative, the weight should go up.</p>
    <div class="card">
      <h3>Layer 2: its blame and its gradients</h3>
      <div class="th-scroll"><table class="th-eqs" id="th-b2"></table></div>
      <p class="small">Each gradient is the neuron’s blame times whatever came in through that link. The bias has no input, so its gradient is the blame itself.</p>
      <h3>Layer 1: blame passed back through the links</h3>
      <div class="th-scroll"><table class="th-eqs" id="th-b1"></table></div>
      <p class="small">A hidden neuron is blamed according to the weight that connects it to the output. With several output neurons, it adds up the blame from all of them.</p>
      <h3>Update: one training step</h3>
      <p class="small">Every number moves a little against its gradient. The <b>learning rate η</b> sets how far. Here η = 1. Too small is slow, too large overshoots.</p>
      <div class="formula">new weight = old weight − η × gradient</div>
      <div class="th-scroll"><table class="th-tab" id="th-up"></table></div>
      <p id="th-check"></p>
    </div>
    <h3>The same rules for any network</h3>
    <div class="card th-scroll"><table class="th-tab"><tbody>
      <tr><td>Forward, every layer, first to last</td><td class="mono">z = W·input + b</td><td class="mono">output = f(z)</td></tr>
      <tr><td>Blame, last layer</td><td class="mono">δ = (y − t) ⊙ f′(z)</td><td class="mono"></td></tr>
      <tr><td>Blame, every earlier layer</td><td class="mono">δ = (W<sub>next</sub>ᵀ · δ<sub>next</sub>) ⊙ f′(z)</td><td class="mono"></td></tr>
      <tr><td>Gradients</td><td class="mono">∂L/∂W = δ · inputᵀ</td><td class="mono">∂L/∂b = δ</td></tr>
      <tr><td>Update</td><td class="mono">W ← W − η·∂L/∂W</td><td class="mono">b ← b − η·∂L/∂b</td></tr>
    </tbody></table></div>
    <p>⊙ means multiply number by number, and ᵀ means the matrix is turned on its side so that it carries values backwards. Notice the f′(z), the slope of the activation. A step function has slope 0, so every gradient would be 0 and nothing could learn.</p>
  </div>

  <!-- 7. TRAIN -->
  <div class="sec" id="th-s-train">
    <div class="eyebrow">7 / Training</div>
    <h2>Repeat until it works</h2>
    <p>One step fixes very little. Training repeats the same loop over all the examples, many times. One pass over all four examples is called an <b>epoch</b>. <b>Step</b> goes through one example in seven stages with the real numbers. <b>Run</b> trains continuously until the network has learned XOR.</p>
    <div class="card" id="th-trainer">
      <div class="controls">
        <button class="btn" id="th-step">Step</button>
        <button class="btn primary" id="th-run">Run</button>
        <button class="btn" id="th-reset">Reset</button>
        <button class="btn" id="th-rand">Random start</button>
        <label>Speed <select id="th-speed"><option value="slow">Slow</option><option value="normal" selected>Normal</option><option value="fast">Fast</option></select></label>
        <label>Learning rate η <input type="range" id="th-lr" min="0.1" max="4" step="0.1" value="1"><output id="th-lrOut">1.0</output></label>
        <div class="stats" id="th-stats"></div>
      </div>
      <ol class="phases th-ph" id="th-phases">
        <li data-p="1"><b>1</b>Pick example</li>
        <li data-p="2"><b>2</b>Forward: hidden</li>
        <li data-p="3"><b>3</b>Forward: output</li>
        <li data-p="4"><b>4</b>Loss</li>
        <li data-p="5"><b>5</b>Back: output</li>
        <li data-p="6"><b>6</b>Back: hidden</li>
        <li data-p="7"><b>7</b>Update</li>
      </ol>
      <p class="phtext" id="th-text"></p>
      <div class="th-row">
        <div class="grow th-scroll" style="flex-basis:520px"><svg class="th-svg" id="th-net2" viewBox="0 0 700 330" style="min-width:560px;max-width:820px" role="img" aria-label="The network being trained, with its current weights"></svg></div>
        <div class="grow th-scroll" style="min-height:315px"><table class="th-eqs" id="th-live"></table></div>
      </div>
      <div class="legend"><i style="background:var(--accent)"></i>positive weight <i style="background:var(--neg);margin-left:12px"></i>negative weight <i style="background:var(--good);margin-left:12px"></i>blame flowing back. Thicker means stronger.</div>
      <div class="th-row">
        <div class="grow" style="display:grid;gap:8px;max-width:560px">
          <h3>Average loss per epoch</h3>
          <svg class="loss" id="th-loss" viewBox="0 0 400 150" role="img" aria-label="Average loss per epoch"></svg>
        </div>
        <div style="display:grid;gap:8px">
          <h3>All four examples now</h3>
          <table class="th-tab" id="th-four"></table>
        </div>
        <div style="display:grid;gap:8px">
          <h3>Output for every x₁, x₂</h3>
          <canvas class="th-map" id="th-map2" role="img" aria-label="Map of the network output for all inputs, with the lines drawn by the two hidden neurons"></canvas>
          <p class="small" style="max-width:260px">The dashed lines belong to the two hidden neurons. Filled dots should be 1, hollow dots 0.</p>
        </div>
      </div>
      <p class="small"><b>Random start</b> gives new starting weights. Most starts learn XOR, but roughly one in five gets stuck with only some answers right. That is normal for a network this small, and one reason real networks use many more neurons than the minimum.</p>
    </div>
  </div>

  <!-- 8. OTHER TABS -->
  <div class="sec" id="th-s-next">
    <div class="eyebrow">8 / What comes next</div>
    <h2>The other AI techniques, and where they are applied</h2>
    <p>All of them are built from the neurons and the training loop you just saw. What changes is how the neurons are connected, what goes in, what comes out and how the loss is measured. The ten other tabs fall into four groups.</p>
    <h3 style="margin-top:14px">1. Learn from examples and recognize</h3>
    <p>These are the basic networks. They learn from examples that come with the right answer.</p>
    <div class="th-tabs">
      <div class="card"><h3>CLASSIC-AI</h3><p>A plain network of connected layers, the direct next step after this tab. Every input has a weight to every neuron. It learns from examples with known answers.</p><p><b style="color:var(--fg)">Where it is applied:</b> predicting prices and demand, credit scoring, spotting fraud, reading sensor values, and as a building block inside almost every larger model.</p><button class="btn" data-go="generative-ai">Open CLASSIC-AI</button></div>
      <div class="card"><h3>CNN</h3><p>A small filter slides over the picture and looks for the same pattern everywhere. Stacked layers go from edges to shapes to whole objects.</p><p><b style="color:var(--fg)">Where it is applied:</b> medical scans, quality checks in factories, face and license plate recognition, cameras in cars, and reading handwriting.</p><button class="btn" data-go="cnn">Open CNN</button></div>
    </div>
    <h3 style="margin-top:26px">2. Create new pictures and data</h3>
    <p>Four ways to turn random numbers into something new. They differ in how the network learns what looks real.</p>
    <div class="th-tabs">
      <div class="card"><h3>VAE</h3><p>One network squeezes a picture into a few numbers and a second one rebuilds it. Nearby numbers give similar pictures, so you can pick a new point and draw it.</p><p><b style="color:var(--fg)">Where it is applied:</b> compressing pictures inside image generators, finding unusual parts or readings, and exploring new molecules.</p><button class="btn" data-go="vae">Open VAE</button></div>
      <div class="card"><h3>GAN</h3><p>Two networks compete. One makes fakes and the other tries to catch them, until the fakes look real. A result is made in a single step.</p><p><b style="color:var(--fg)">Where it is applied:</b> sharpening and enlarging photos, realistic faces, turning sketches into pictures, and extra training data where real data is rare.</p><button class="btn" data-go="gan">Open GAN</button></div>
      <div class="card"><h3>DIFFUSION-MODELS</h3><p>The network learns to find the noise in a noisy picture. To create, it starts from pure static and cleans it up step by step, guided by words.</p><p><b style="color:var(--fg)">Where it is applied:</b> image generators such as Stable Diffusion, photo editing and repair, video, sound, and the design of proteins.</p><button class="btn" data-go="diffusion">Open DIFFUSION-MODELS</button></div>
      <div class="card"><h3>FLOW MATCHING</h3><p>The network learns in which direction to move each point so that noise becomes data, along paths that are as straight as possible. This can need fewer steps than diffusion.</p><p><b style="color:var(--fg)">Where it is applied:</b> newer image generators such as Stable Diffusion 3 and FLUX, speech, video, and the shapes of molecules.</p><button class="btn" data-go="flow">Open FLOW MATCHING</button></div>
    </div>
    <h3 style="margin-top:26px">3. Understand language and sequences</h3>
    <p>Here the order matters. The network has to use what came before to decide what comes next.</p>
    <div class="th-tabs">
      <div class="card"><h3>LARGE LANGUAGE MODELS</h3><p>A transformer guesses the next word. Attention lets each word look at all the words before it and pick out the ones that matter.</p><p><b style="color:var(--fg)">Where it is applied:</b> chat assistants, translation, summaries, search, and writing program code.</p><button class="btn" data-go="llm1">Open LARGE LANGUAGE MODELS</button></div>
      <div class="card"><h3>SEQUENCE / SSM</h3><p>Instead of looking back at everything, the model keeps a short memory of fixed size and updates it with each new piece. The cost per piece stays the same however long the input is.</p><p><b style="color:var(--fg)">Where it is applied:</b> very long texts, speech and sound, DNA, machine and health sensors, and small devices with little memory.</p><button class="btn" data-go="seq">Open SEQUENCE / SSM</button></div>
    </div>
    <h3 style="margin-top:26px">4. Combine and scale up</h3>
    <p>These techniques connect different kinds of data, or let a model grow without making every answer more expensive.</p>
    <div class="th-tabs">
      <div class="card"><h3>MULTIMODAL / CLIP</h3><p>One network reads pictures and another reads text. Both are trained to give matching numbers for a picture and its caption, so the two can be compared.</p><p><b style="color:var(--fg)">Where it is applied:</b> searching photos with words, sorting pictures without extra training, steering image generators, and giving chat assistants the ability to see.</p><button class="btn" data-go="multimodal">Open MULTIMODAL / CLIP</button></div>
      <div class="card"><h3>MIXTURE OF EXPERTS</h3><p>A layer holds many smaller networks, the experts. A router picks a few of them for each token, so most of the model rests at any moment.</p><p><b style="color:var(--fg)">Where it is applied:</b> large language models such as Mixtral and DeepSeek-V3, which store a lot and use only a part for each word.</p><button class="btn" data-go="moe">Open MIXTURE OF EXPERTS</button></div>
    </div>
  </div>

</section>

<section role="tabpanel" id="panel-generative-ai" data-panel="generative-ai" aria-labelledby="tab-generative-ai">

  <div class="hero"><div><h1>Teach a network to draw</h1>
  <p class="lead">A generative model makes new data when you ask for it. Here is the smallest one we could build: a network that draws a 5×5 black and white picture on request. You will see the pictures, train the network, and then ask it to generate.</p></div></div>

  <!-- 1. BITMAP -->
  <div class="sec" id="s-bitmap">
    <div class="eyebrow">1 / Bitmap</div>
    <h2>A picture is a list of 25 numbers</h2>
    <p>A 5×5 bitmap has 25 pixels. Each one is <b>black (1)</b> or <b>white (0)</b>. Read them left to right, top to bottom and the picture unwraps into a string of 25 digits. Click or drag on the grid to draw. Hover a pixel to see which digit it is.</p>
    <div class="card">
      <div class="ed">
        <div class="side">
          <div class="bm edit" id="editor" aria-label="Editable 5 by 5 bitmap"></div>
          <div class="controls">
            <button class="btn" id="edClear">Clear</button>
            <button class="btn" id="edInvert">Invert</button>
          </div>
        </div>
        <div class="side" style="flex:1;min-width:240px">
          <h3>Unwrapped</h3>
          <div class="bits" id="edBits"></div>
          <div class="mono small" id="edStr"></div>
          <div class="verdict" id="edVerdict"></div>
          <p class="small">There are 2<sup>25</sup> = 33,554,432 possible 5×5 bitmaps. Almost all of them look like static.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. WORLD -->
  <div class="sec" id="s-world">
    <div class="eyebrow">2 / Our world</div>
    <h2>Seven kinds of picture</h2>
    <p>Our world is tiny, the way a pet shop might only have cats and dogs. It contains exactly seven pictures. Everything the network learns comes from these. Click a tile to load it into the editor above.</p>
    <div class="tiles" id="tiles"></div>
  </div>

  <!-- 3. TRAIN -->
  <div class="sec" id="s-train">
    <div class="eyebrow">3 / Training</div>
    <h2>Train the network</h2>
    <p>The network is a small decoder. The <b>request</b> goes in as 7 numbers with a single 1 for the picture you want. A <b>hidden layer</b> of 12 units mixes them. The <b>output</b> is 25 numbers, one darkness value per pixel.</p>
    <p><b>What the 7 numbers mean.</b> A network cannot read the word "square", it only takes numbers. So every word gets an identifier from 0 to 6, and that identifier says which of the 7 inputs is switched to 1. The other six stay 0. This is called one-hot encoding.</p>
    <div class="card idcard">
      <table class="ids">
        <thead><tr><th scope="col">Word</th><th scope="col">Identifier</th><th scope="col">The 7 numbers that go in</th></tr></thead>
        <tbody id="idRows"></tbody>
      </table>
    </div>
    <p><b>What training does.</b> The network starts with random weights, so its first drawings are noise. Training corrects that one example at a time. Take identifier 0, the word "square":</p>
    <ol class="howto">
      <li>We pass in <span class="mono">1 0 0 0 0 0 0</span>. We already know the right answer, so we <b>expect a square</b>.</li>
      <li>The network draws its 25 pixels. At the start they are a noisy grey mess, not a square.</li>
      <li>We compare that noisy output with the real square, pixel by pixel. The <b>loss</b> is one number that says how far apart they are: large for noise, close to 0 for a good square.</li>
      <li>We send the error backwards through the network, from the pixels to the hidden layer to the input. This is <b>backpropagation</b>. It tells us which way to move each weight to lower the loss, and we nudge each one a little that way.</li>
    </ol>
    <p>Then we do the same with the next word and its picture. After many passes over all seven, asking for 0 gives a square, asking for 1 gives an x, and so on. Press <b>Step</b> below to watch one example go through these stages.</p>
    <div class="card" id="trainer">
      <div class="controls">
        <button class="btn" id="btnStep">Step</button>
        <button class="btn primary" id="btnRun">Run</button>
        <button class="btn" id="btnReset">Reset</button>
        <label>Speed
          <select id="speed"><option value="slow">Slow, one example at a time</option><option value="normal" selected>Normal</option><option value="fast">Fast</option></select>
        </label>
        <label>Learning rate <input type="range" id="lr" min="0.02" max="0.8" step="0.02" value="0.1"><output id="lrOut">0.10</output></label>
        <div class="stats" id="stats"></div>
      </div>
      <canvas id="net" aria-label="Diagram of the network: request, hidden layer, picture"></canvas>
      <div class="legend"><i style="background:var(--accent)"></i>positive weight <i style="background:var(--neg);margin-left:12px"></i>negative weight <i style="background:var(--good);margin-left:12px"></i>just changed. Thicker means stronger. Hidden units are colored by how active they are for the current request.</div>

      <ol class="phases" id="phases">
        <li data-p="1"><b>1</b>Pick an example</li>
        <li data-p="2"><b>2</b>Draw</li>
        <li data-p="3"><b>3</b>Compare</li>
        <li data-p="4"><b>4</b>Nudge</li>
      </ol>
      <p class="phtext" id="phtext" aria-live="polite"></p>

      <div class="cols">
        <div class="panel">
          <h3 id="exName">One training example</h3>
          <div class="trio">
            <figure><div class="bm" id="bmTarget"></div><figcaption>Target</figcaption></figure>
            <figure><div class="bm" id="bmDrawn"></div><figcaption>Network drew</figcaption></figure>
            <figure><div class="bm" id="bmErr"></div><figcaption>Error (drawn − target)</figcaption></figure>
          </div>
          <p class="small"><span style="color:var(--neg)">Orange</span> pixels were drawn too dark, <span style="color:var(--accent)">blue</span> pixels too light.</p>
        </div>
        <div class="panel">
          <h3>Loss, per pass over all 7 pictures</h3>
          <svg class="loss" id="loss" viewBox="0 0 400 150" role="img" aria-label="Loss over epochs"></svg>
          <h3>What it draws for each request right now</h3>
          <div class="minis" id="minis"></div>
        </div>
      </div>
    </div>

    <div class="explain">
      <h3>How the network learns</h3>
      <p><b>1. Pick an example.</b> One of the seven pictures is chosen. Its request is a one-hot vector (a single 1 in a row of seven zeros). The target is the exact 25-bit pattern for that shape.</p>
      <p><b>2. Draw (forward pass).</b> The request is multiplied by the first weight matrix and biased, then passed through <span class="mono">tanh</span> to produce the 12 hidden activations. Those are multiplied by the second weight matrix and biased, then squashed with <span class="mono">sigmoid</span> so every output pixel is a number between 0 (white) and 1 (black). At the start the weights are random, so the drawing is pure noise.</p>
      <p><b>3. Compare.</b> For every pixel the error is (network output − target). The loss is the average binary cross-entropy; it is large when the network is confidently wrong on a pixel and small when it is already close.</p>
      <p><b>4. Nudge (back-propagation).</b> The error is walked backwards through the layers. For every weight the algorithm computes the exact direction and magnitude that would reduce the loss. Each weight is then moved a tiny step in that direction (size controlled by the learning rate). Only the weights that were used by the current request change on that step — 349 of the 421 numbers in the network.</p>
      <p><b>5. Repeat.</b> After a few hundred passes over the seven pictures the weights have memorized every pattern. At inference time a request simply selects its column of weights; the hidden layer mixes them and the output layer paints the matching picture.</p>
      <div class="formula">picture   p = sigmoid( W2 · tanh( W1 · request + b1 ) + b2 )
loss      L = − mean over pixels of [ t·ln(p) + (1−t)·ln(1−p) ]
update    w ← w − learning_rate × ∂L/∂w</div>
    </div>
  </div>

  <!-- 4. GENERATE -->
  <div class="sec" id="s-generate">
    <div class="eyebrow">4 / Inference</div>
    <h2>Ask it to draw</h2>
    <p>Pick a picture and the trained network generates it from the request alone. Use <b>Automatic</b> to watch it run through the layers, or <b>Step by step</b> to advance one stage at a time. Raise the randomness to add noise to the pixel scores and see the network slip.</p>
    <div class="card" id="gen">
      <div class="note" id="untrained">The network is untrained, so it can only make noise. Run the training above first, then come back.</div>
      <div class="seg" id="classSeg" role="group" aria-label="What to generate"></div>
      <div class="controls">
        <div class="modeseg" id="modeSeg" role="group" aria-label="Mode">
          <button data-mode="auto" aria-pressed="true">Automatic</button>
          <button data-mode="step" aria-pressed="false">Step by step</button>
        </div>
        <label>Randomness <input type="range" id="noise" min="0" max="8" step="0.5" value="0"><output id="noiseOut">0</output></label>
        <button class="btn primary" id="btnGen">Generate again</button>
        <button class="btn" id="btnNext" disabled>Next step</button>
      </div>
      <div class="flow">
        <div class="stage"><h4>Request</h4><ul id="inList"></ul></div>
        <div class="stage"><h4>Hidden layer</h4><div id="hidList"></div></div>
        <div class="stage"><h4>Picture</h4><div class="bm" id="outBm"></div></div>
      </div>
      <p class="gtext" id="gtext" aria-live="polite"></p>
      <div class="result" id="result" hidden>
        <div class="bm" id="resBm"></div>
        <div class="meta">
          <div class="big" id="resTitle"></div>
          <div class="bits" id="resBits"></div>
          <div class="small" id="resNote"></div>
        </div>
      </div>
    </div>
  </div>

</section>

<section role="tabpanel" id="panel-diffusion" data-panel="diffusion" aria-labelledby="tab-diffusion">

  <div class="hero"><div><h1>Draw by removing noise</h1>
  <p class="lead">A diffusion model makes a picture by starting from pure static and cleaning it up a little at a time. This is how most modern image generators work. It uses the same seven 5×5 pictures as the first tab, so you can compare the two approaches.</p></div></div>

  <!-- 1. FORWARD -->
  <div class="sec" id="df-s-forward">
    <div class="eyebrow">1 / Adding noise</div>
    <h2>First, destroy the pictures</h2>
    <p>Training starts by wrecking a picture on purpose. At each step a little more random noise is mixed in, until nothing of the picture is left. Choose a picture and drag the step slider. Pixels here run from −1 (white) to +1 (black), so noise can push them past either end.</p>
    <div class="card">
      <div class="seg" id="df-fwSeg" role="group" aria-label="Picture to destroy"></div>
      <div class="controls">
        <label>Noise step <input type="range" id="df-fwT" min="0" max="10" step="1" value="4"><output id="df-fwTOut">4</output></label>
        <button class="btn" id="df-fwPlay">Play</button>
        <button class="btn" id="df-fwNew">New noise</button>
      </div>
      <div class="eq">
        <figure><div class="bm" id="df-fwX0"></div><figcaption>Picture</figcaption></figure>
        <span class="op">× <b id="df-fwK">1.00</b><br>+</span>
        <figure><div class="bm" id="df-fwEps"></div><figcaption>Random noise, the same at every step</figcaption></figure>
        <span class="op">× <b id="df-fwN">0.00</b><br>=</span>
        <figure><div class="bm" id="df-fwXt"></div><figcaption id="df-fwCap">Noisy picture</figcaption></figure>
        <div class="mix">
          <div class="mixrow"><span>picture</span><div class="track"><div class="fill" id="df-barK" style="background:var(--accent)"></div></div><span id="df-pctK"></span></div>
          <div class="mixrow"><span>noise</span><div class="track"><div class="fill" id="df-barN" style="background:var(--neg)"></div></div><span id="df-pctN"></span></div>
        </div>
      </div>
      <div>
        <div class="small" style="margin-bottom:6px">All 11 steps for this picture. Click one to jump to it.</div>
        <div class="strip" id="df-fwStrip"></div>
      </div>
      <div class="formula">noisy picture at step t = √ᾱ(t) × picture + √(1 − ᾱ(t)) × noise</div>
    </div>
    <h3>What training does with that noisy picture</h3>
    <p>Each noisy picture is a training question. We know exactly which noise we mixed in, so we can ask the network to find it and check the answer. This is the real network from the next section, working on the picture, step and noise you chose above. Change them and watch it react.</p>
    <div class="card">
      <div class="controls">
        <button class="btn primary" id="df-nfOne">Train on this picture</button>
        <button class="btn" id="df-nfMany">Train 100 updates on random pictures</button>
        <div class="stats" id="df-nfStats"></div>
      </div>
      <div class="nfwrap"><canvas id="df-nf" role="img" aria-label="Part of the network: noisy picture, step and word go in, predicted noise comes out and is compared with the true noise"></canvas></div>
      <div class="legend"><i style="background:var(--accent)"></i>positive weight <i style="background:var(--neg);margin-left:12px"></i>negative weight <i style="background:var(--good);margin-left:12px"></i>just changed by training. Only 12 of the 128 units in each hidden layer are drawn.</div>
      <p class="phtext" id="df-nfText" aria-live="polite"></p>
    </div>
  </div>

  <!-- 2. TRAIN -->
  <div class="sec" id="df-s-train">
    <div class="eyebrow">2 / Training</div>
    <h2>Teach a network to find the noise</h2>
    <p>The network learns the reverse job. It is shown a noisy picture, the step number and, most of the time, which picture was requested. Its task is to <b>predict the noise that was added</b>. If it can name the noise it can subtract it.</p>
    <p><b>There are two noises, and training compares them.</b></p>
    <ol class="howto">
      <li><b>The true noise</b> does not come from the network. A random number generator draws 25 numbers, one per pixel, mostly between −2 and +2. We mix them into the picture and keep a copy. That copy is the right answer.</li>
      <li><b>The predicted noise</b> does come from the network. It never sees the true noise, only the noisy picture, the step and the word. Its 25 outputs are its guess of the 25 numbers we added. With random starting weights the guess is meaningless.</li>
      <li><b>The noise difference</b> is predicted minus true, pixel by pixel. We square the 25 differences and average them. That one number is the <b>loss</b>: about 1 for a network that has learned nothing, close to 0 when it finds the noise.</li>
      <li><b>Backpropagation</b> sends that difference back through the layers and nudges every weight so the next guess lands closer to the true noise.</li>
    </ol>
    <p>The noise is new every time, so the network cannot memorize it. The only way to get better is to learn what our seven pictures look like, because whatever does not fit the picture must be noise. Every training example is made on the spot from a random picture, a random step and fresh noise. About 6000 training steps takes around 15 seconds.</p>
    <div class="card" id="df-trainer">
      <div class="controls">
        <button class="btn" id="df-btnStep">Step</button>
        <button class="btn primary" id="df-btnRun">Run</button>
        <button class="btn" id="df-btnReset">Reset</button>
        <label>Speed
          <select id="df-speed"><option value="slow">Slow, one update at a time</option><option value="normal" selected>Normal</option><option value="fast">Fast</option></select>
        </label>
        <label>Learning rate <input type="range" id="df-lr" min="0.001" max="0.006" step="0.0005" value="0.003"><output id="df-lrOut" style="min-width:5ch">0.0030</output></label>
        <div class="stats" id="df-stats"></div>
      </div>
      <div class="arch" aria-label="Network layout">
        <span class="blk in">noisy picture · 25</span><span class="arr">+</span>
        <span class="blk in">step t, one-hot · 10</span><span class="arr">+</span>
        <span class="blk in">request, or none · 7</span><span class="arr">→</span>
        <span class="blk mid">hidden · 128</span><span class="arr">→</span>
        <span class="blk mid">hidden · 128</span><span class="arr">→</span>
        <span class="blk out">predicted noise · 25</span>
      </div>
      <ol class="phases" id="df-phases">
        <li data-p="1"><b>1</b>Make an example</li>
        <li data-p="2"><b>2</b>Predict</li>
        <li data-p="3"><b>3</b>Compare</li>
        <li data-p="4"><b>4</b>Nudge</li>
      </ol>
      <p class="phtext" id="df-phtext" aria-live="polite"></p>
      <div class="cols">
        <div class="panel">
          <h3 id="df-exName">One training example</h3>
          <div class="trio">
            <figure><div class="bm" id="df-bX0"></div><figcaption>Picture</figcaption></figure>
            <figure><div class="bm" id="df-bEps"></div><figcaption>True noise</figcaption></figure>
            <figure><div class="bm" id="df-bXt"></div><figcaption id="df-bXtCap">Noisy picture (the input)</figcaption></figure>
          </div>
          <div class="trio">
            <figure><div class="bm" id="df-bPred"></div><figcaption>Predicted noise</figcaption></figure>
            <figure><div class="bm" id="df-bErr"></div><figcaption>Error (predicted − true)</figcaption></figure>
            <figure><div class="bm" id="df-bGuess"></div><figcaption>Guess of the clean picture</figcaption></figure>
          </div>
          <p class="small"><span style="color:var(--neg)">Orange</span> pixels were over-predicted, <span style="color:var(--accent)">blue</span> pixels under-predicted.</p>
        </div>
        <div class="panel">
          <h3>Loss while training</h3>
          <svg class="loss" id="df-loss" viewBox="0 0 400 150" role="img" aria-label="Training loss"></svg>
          <h3>What it generates right now</h3>
          <div class="minis" id="df-minis"></div>
          <p class="small">Each picture starts from the same fixed noise every time, so you can watch it turn into a picture as training goes on. The last one is "any", with no request.</p>
        </div>
      </div>
    </div>

    <div class="explain">
      <h3>How diffusion training works</h3>
      <p><b>1. Make a training example.</b> A picture is chosen, a random noise level (step t) is picked, and fresh Gaussian noise is mixed in according to the schedule. The network receives the noisy picture, the step number (one-hot), and usually the request for which picture it was.</p>
      <p><b>2. Predict the noise.</b> The network (two 128-unit layers) outputs a 25-number guess of the noise that was added. Predicting noise is easier than predicting the clean picture directly because the noise distribution is the same at every step.</p>
      <p><b>3. Compare.</b> The loss is the squared difference between predicted and true noise, averaged over the 25 pixels. Nothing else is scored, not even the picture itself.</p>
      <p><b>4. Nudge.</b> Back-propagation turns the error into a gradient for every one of the ~25 000 weights. The Adam optimizer takes a small adaptive step. Updates are averaged over a mini-batch of 16 random examples for stability.</p>
      <p><b>Why predict the noise?</b> The noise is the same kind of thing at every step, plain random numbers, while the picture changes with the step. Once the network knows the noise, the clean picture follows: subtract the noise part and divide by the picture share. That is the "guess of the clean picture" above.</p>
      <p><b>Why does it work from nothing?</b> At the highest step almost no picture is left, so the network can only lean on the request and on what it learned about our seven pictures. That is where a picture appears out of static. At low steps the picture is mostly there and the network only polishes it.</p>
      <p><b>The nudge.</b> The error is predicted minus true noise. Backpropagation turns it into a direction for every one of the 25,241 weights, and an optimizer called Adam takes a small step in each. Each update averages 16 examples at once, which keeps it steady.</p>
      <p><b>Request or no request.</b> In 15% of examples the request is hidden. That teaches the network to draw something plausible even when nobody tells it what to draw.</p>
      <div class="formula">training    predicted noise = network( noisy picture, step t, request )
loss        mean of ( predicted noise − true noise )²
update      each weight takes a small step that lowers the loss</div>
    </div>
  </div>

  <!-- 3. WORDS -->
  <div class="sec" id="df-s-words">
    <div class="eyebrow">3 / Words</div>
    <h2>How a picture gets tied to its word</h2>
    <p>Nobody tells the network what "square" means. It learns the link because, in training, <b>each picture arrives together with its word</b>.</p>
    <ol class="howto">
      <li><b>The word becomes numbers.</b> Each word has an identifier, the same as in the first tab. "square" is 0, so it goes in as <span class="mono">1 0 0 0 0 0 0</span>, next to the 25 noisy pixels and the step.</li>
      <li><b>The word is a clue.</b> In a very noisy picture you cannot see what is underneath. But if the word says "square", the border should be black and the middle white, so anything else must be noise. Using the word gives a smaller loss.</li>
      <li><b>The link is stored in the weights.</b> Every time a noisy square comes with the word "square", backpropagation adjusts the weights leaving that input, along with the layers they feed. After thousands of examples, switching that input on pulls the prediction toward a square. No picture is saved anywhere.</li>
      <li><b>Sometimes we hide the word.</b> In 15% of examples all 7 numbers are 0. The network then learns to work without a word too, which is the "any" choice.</li>
    </ol>
    <p>You can see the link here. All eight boxes start from the <b>same static</b> and are cleaned up in the same 10 steps. Only the word changes. Before training the word makes no useful difference. After training each word pulls its own picture out of the same static.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="df-wdNew">New static</button>
        <div class="stats" id="df-wdStats"></div>
      </div>
      <div class="words">
        <figure class="wsrc"><div class="bm" id="df-wdX"></div><figcaption>The static they all get</figcaption></figure>
        <div class="wgrid" id="df-wdGrid"></div>
      </div>
      <p class="small">The 7 numbers under each word are what the network receives. "any" is all zeros, so the network has no clue and may land on a grey mix. The next section shows the 10 steps one by one.</p>
    </div>
    <p>Large image generators use the same idea with whole sentences. A text model turns the caption into lists of numbers, and the network looks at those numbers while it removes noise. It learns from a huge collection of images with captions, where we have seven pictures with one word each.</p>
  </div>

  <!-- 4. GENERATE -->
  <div class="sec" id="df-s-generate">
    <div class="eyebrow">4 / Generating</div>
    <h2>Start from static, clean it up</h2>
    <p>Generation runs the process backwards. It starts from a picture of pure random noise and applies the network 10 times. Each time the network predicts the noise, and the picture moves part of the way toward its guess of the finished picture, with a little fresh randomness added. Choose <b>any</b> to give no request and let the network pick what to draw. Use <b>Automatic</b> to watch the run or <b>Step by step</b> to advance one step yourself.</p>
    <div class="card" id="df-gen">
      <div class="note" id="df-untrained">The network is barely trained, so the results will be mush. Run the training above first.</div>
      <div class="seg" id="df-gSeg" role="group" aria-label="What to generate"></div>
      <div class="controls">
        <div class="modeseg" id="df-modeSeg" role="group" aria-label="Mode">
          <button data-mode="auto" aria-pressed="true">Automatic</button>
          <button data-mode="step" aria-pressed="false">Step by step</button>
        </div>
        <button class="btn primary" id="df-btnGen">Generate again</button>
        <button class="btn" id="df-btnNext" disabled>Next step</button>
      </div>
      <div class="eq">
        <figure><div class="bm" id="df-gCur"></div><figcaption id="df-gCurCap">Noisy picture</figcaption></figure>
        <span class="op">network<br>→</span>
        <figure><div class="bm" id="df-gEps"></div><figcaption>Predicted noise</figcaption></figure>
        <span class="op">→</span>
        <figure><div class="bm" id="df-gX0"></div><figcaption>Guess of the finished picture</figcaption></figure>
        <span class="op">→</span>
        <figure><div class="bm" id="df-gNext"></div><figcaption>Next picture, a bit cleaner</figcaption></figure>
      </div>
      <div>
        <div class="small" style="margin-bottom:6px">The whole trip, from pure noise (t = 10) to the finished picture (t = 0).</div>
        <div class="strip" id="df-gStrip"></div>
      </div>
      <p class="gtext" id="df-gtext" aria-live="polite"></p>
      <div class="result" id="df-result" hidden>
        <div class="bm" id="df-resBm"></div>
        <div class="meta">
          <div class="big" id="df-resTitle"></div>
          <div class="bits" id="df-resBits"></div>
          <div class="small" id="df-resNote"></div>
        </div>
      </div>
    </div>
  </div>

</section>

<section role="tabpanel" id="panel-llm1" data-panel="llm1" aria-labelledby="tab-llm1">

  <div class="hero"><div><h1>Teach a network to write</h1>
  <p class="lead">A large language model does one thing: it guesses the next word, again and again. This is the smallest real one we could build, a one-layer transformer with a 16-word vocabulary. Watch its word vectors, its attention matrices Q, K and V, and every training update, then chat with it.</p></div></div>

  <!-- 1. WORDS -->
  <div class="sec" id="l1-s-vocab">
    <div class="eyebrow">1 / Words</div>
    <h2>Every word is a row of 8 numbers</h2>
    <p>The network never sees letters. Each of the 16 words, plus the full stop <b>.</b> that marks the start and end of a sentence, gets an id and a row of 8 numbers called its <b>embedding</b>. They start random. Training changes them so that words used in similar ways end up with similar rows. The table and the map are live, so come back after training. Click a word.</p>
    <div class="card">
      <div class="ed">
        <div class="side" style="flex:1;min-width:340px">
          <div class="matbox" id="l1-emb"></div>
          <p class="small">Blue is positive, orange is negative, and the number is the exact value. The word <b>are</b> never appears in the sentences, so its row is never trained.</p>
        </div>
        <div class="side" style="flex:1;min-width:300px">
          <h3>Word map</h3>
          <div id="l1-map"></div>
          <div class="legend2" id="l1-legend"></div>
          <div class="nb" id="l1-nb" aria-live="polite"></div>
          <p class="small">The map squashes the 8 numbers down to 2 so we can see them (principal component analysis). Hollow means never seen in training.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- 2. WORLD -->
  <div class="sec" id="l1-s-world">
    <div class="eyebrow">2 / Our world</div>
    <h2><span id="l1-nSent">61</span> sentences to learn from</h2>
    <p>The text you gave repeats the same block three times, so the model only needs the <b id="l1-nSent2">61</b> different sentences. They are used exactly as written, including the odd grammar (“he see”, “you see I”). Each one is wrapped as <span class="mono">. sentence .</span> and the model reads it one word at a time, always trying to guess the next word. Many sentences start alike (“I see …” can continue with “a”, “the” or “you”), so no model can be right every time. On this text the best possible average loss is <b id="l1-floor">0.78</b>.</p>
    <div class="card"><div class="sents" id="l1-sents"></div></div>
  </div>

  <!-- 3. MODEL -->
  <div class="sec" id="l1-s-model">
    <div class="eyebrow">3 / The model</div>
    <h2>How a transformer reads a sentence</h2>
    <p>For every word the network builds three vectors from its embedding. The <b>query (Q)</b> says what this word is looking for. The <b>key (K)</b> says what this word offers to others. The <b>value (V)</b> is the content it hands over when someone looks at it. A word compares its query with the keys of the words before it. A high match means “pay attention here”. A word may not look at later words, because it has to guess them. In the grids that is the hatched area, the <b>mask</b>. The matches become percentages (softmax), the percentages mix the values, and a small network turns the result into odds for the next word.</p>
    <div class="card">
      <div class="arch" aria-label="Model layout">
        <span class="blk in">word ids</span><span class="arr">→</span>
        <span class="blk mid">embedding + position · 8</span><span class="arr">→</span>
        <span class="blk mid">Q, K, V · 8 each</span><span class="arr">→</span>
        <span class="blk mid">masked attention</span><span class="arr">→</span>
        <span class="blk mid">+ residual</span><span class="arr">→</span>
        <span class="blk mid">small network · 16</span><span class="arr">→</span>
        <span class="blk out">odds for 17 words</span>
      </div>
      <div class="formula">X       = embedding[word] + position[where]
Q, K, V = X·Wq,  X·Wk,  X·Wv
scores  = Q·Kᵀ / √8          (later words masked out)
weights = softmax(scores)    (each row adds up to 1)
mixed   = weights · V
H       = X + mixed·Wo
H2      = H + relu(H·W1 + b1)·W2 + b2
odds    = softmax(H2·U + bu)
loss    = average of −ln(odds[real next word])</div>
      <p class="small">All of it is <span id="l1-nPar">881</span> numbers: the embeddings, the position vectors, Wq, Wk, Wv, Wo, the small network and the output layer.</p>
    </div>
  </div>

  <!-- 4. TRAIN -->
  <div class="sec" id="l1-s-train">
    <div class="eyebrow">4 / Training</div>
    <h2>Train it, one update at a time</h2>
    <p>Each update takes 8 random sentences, scores how well the model guessed every next word, and nudges all the numbers to guess a little better. <b>Step</b> walks through one update in five stages and shows the matrices as they are computed. <b>Run</b> trains continuously and the panels show a fresh sentence each frame. About 2,500 updates is enough.</p>
      <p><b>1. Pick a sentence.</b> Eight random training sentences are drawn. Each is wrapped with a special start/end token so the model always knows where a sentence begins and ends.</p>
      <p><b>2. Look up.</b> Every word id is replaced by its 8-number embedding row and a learned position vector is added. The result is the matrix X (one row per token).</p>
      <p><b>3. Attend.</b> From X the model builds Query, Key and Value matrices. Attention scores are Q·Kᵀ / √8; future positions are masked so a word cannot look ahead. Softmax turns the scores into weights that mix the Value vectors. A residual connection and a small feed-forward network follow.</p>
      <p><b>4. Compare.</b> The final layer produces odds over the 17 possible next words. Cross-entropy loss is the average of −ln(odds of the true next word). The dashed line on the loss chart is the best any model could achieve on this tiny text (0.78).</p>
      <p><b>5. Nudge.</b> Gradients flow back through the attention, the embeddings and the output layer. All 881 parameters are updated with a small Adam step. After enough updates the embeddings of words that play similar roles move closer together and the model can continue simple sentences.</p>
    <div class="card" id="l1-trainer">
      <div class="controls">
        <button class="btn" id="l1-btnStep">Step</button>
        <button class="btn primary" id="l1-btnRun">Run</button>
        <button class="btn" id="l1-btnReset">Reset</button>
        <label>Speed
          <select id="l1-speed"><option value="slow">Slow, one update at a time</option><option value="normal" selected>Normal</option><option value="fast">Fast</option></select>
        </label>
        <label>Learning rate <input type="range" id="l1-lr" min="0.005" max="0.05" step="0.005" value="0.02"><output id="l1-lrOut" style="min-width:5ch">0.020</output></label>
        <div class="stats" id="l1-stats"></div>
      </div>

      <ol class="phases five" id="l1-phases">
        <li data-p="1"><b>1</b>Pick a sentence</li>
        <li data-p="2"><b>2</b>Look up</li>
        <li data-p="3"><b>3</b>Attend</li>
        <li data-p="4"><b>4</b>Compare</li>
        <li data-p="5"><b>5</b>Nudge</li>
      </ol>
      <p class="phtext" id="l1-phtext" aria-live="polite"></p>

      <div class="cols">
        <div class="panel">
          <h3>Loss while training</h3>
          <svg class="loss" id="l1-loss" viewBox="0 0 400 150" role="img" aria-label="Training loss"></svg>
          <p class="small">The dashed line is the best any model could do on these sentences.</p>
        </div>
        <div class="panel">
          <h3>Word map right now</h3>
          <div id="l1-map2"></div>
        </div>
      </div>

      <div class="sub">
        <h3>This sentence <span id="l1-exName"></span></h3>
        <div class="matbox"><div id="l1-seq"></div></div>
      </div>

      <div class="sub">
        <h3>Look up <span>X = embedding + position</span></h3>
        <div class="matbox" id="l1-x"></div>
      </div>

      <div class="sub">
        <h3>Query, key, value <span>Q = X·Wq &nbsp; K = X·Wk &nbsp; V = X·Wv</span></h3>
        <div class="l1qkv" id="l1-qkv"></div>
      </div>

      <div class="sub">
        <h3>Attention <span>scores = Q·Kᵀ/√8 → softmax → mix the values</span></h3>
        <div class="l1row" id="l1-att"></div>
      </div>

      <div class="sub">
        <h3>Next-word odds <span>after attention and the small network, in %</span></h3>
        <div class="l1row">
          <div class="matbox" id="l1-out"></div>
          <div class="matbox" id="l1-cmp"></div>
        </div>
      </div>

      <div class="sub">
        <h3>Every update so far <span>newest first</span></h3>
        <div class="logbox" id="l1-log"></div>
      </div>
    </div>
  </div>

  <!-- 5. CHAT -->
  <div class="sec" id="l1-s-chat">
    <div class="eyebrow">5 / Chat</div>
    <h2>Talk to it</h2>
    <p>This model can only continue sentences, so it cannot answer questions. Give it the start of a sentence and it writes the rest, one word at a time, with the same odds you saw above. <b>Randomness</b> 0 always picks the most likely word. Higher values make it take more chances. Open “how it chose” under a reply to see the odds at every step.</p>
    <div class="card">
      <div class="note" id="l1-untrained">The model is barely trained, so it will mostly write nonsense. Run the training above first.</div>
      <div class="chat">
        <div class="msgs" id="l1-msgs" aria-live="polite"></div>
        <div class="seg" id="l1-ex" role="group" aria-label="Example starts"></div>
        <form class="chatrow" id="l1-form" autocomplete="off">
          <input type="text" id="l1-in" placeholder="Start a sentence, e.g. the dog is" aria-label="Start of a sentence" maxlength="80">
          <button class="btn primary" type="submit">Send</button>
        </form>
        <div class="controls">
          <label>Randomness <input type="range" id="l1-temp" min="0" max="2" step="0.1" value="0.7"><output id="l1-tempOut" style="min-width:3ch">0.7</output></label>
          <button class="btn" id="l1-clear" type="button">Clear chat</button>
          <span class="small">Known words: the, a, I, you, he, she, is, are, like, see, have, dog, cat, big, small, happy. Up to 6 words.</span>
        </div>
      </div>
    </div>
  </div>

</section>

<section role="tabpanel" id="panel-vae" data-panel="vae" aria-labelledby="tab-vae" hidden>
  <div class="hero"><div><h1>Variable Autoencoders</h1>
  <p class="lead">A Variational Autoencoder (VAE) compresses pictures into a small continuous latent space, then reconstructs them. Once trained, you can sample any point in that space to generate a new picture. We train it on six shapes from the first tab: square, plus, minus, X, full white, and full black.</p></div></div>

  <!-- 1. SHAPES -->
  <div class="sec">
    <div class="eyebrow">1 / Shapes</div>
    <h2>Six pictures to learn</h2>
    <p>The VAE only ever sees these six 5×5 bitmaps. Everything it learns about “what a shape looks like” comes from them.</p>
    <div class="card">
      <div class="tiles" id="vae-tiles"></div>
    </div>
  </div>

  <!-- 2. ARCHITECTURE -->
  <div class="sec">
    <div class="eyebrow">2 / Architecture</div>
    <h2>Encoder → latent space → decoder</h2>
    <p>The encoder turns 25 pixels into mean and variance parameters of a Gaussian distribution. A sample is drawn from that Gaussian — that is the latent vector z. The decoder turns z back into 25 pixel values. Training pushes the reconstructed picture to match the original while keeping the latent distribution close to a unit normal (the KL term).</p>
    <div class="card">
      <div class="formula">encoder: 25 → 12 (tanh) → μ (10) , logσ² (10)
reparameterize: z = μ + σ · ε , ε ~ N(0,1)
decoder: 10 → 12 (tanh) → 25 (sigmoid)
loss = binary cross-entropy(recon, target) + β · KL(q(z|x) || N(0,1))</div>
      <canvas id="vae-net" aria-label="Diagram of the VAE network with weights" style="width:100%;height:auto;max-width:720px;margin:12px auto;display:block;background:var(--surface)"></canvas>
      <p class="small">Lines show weights (blue positive, orange negative; thicker = larger magnitude). Nodes light up with current activations during training steps.</p>
      <p class="small">Latent size is 10 (matching the 25-pixel input better). The map shows the first two dimensions; clicking sets those and zeros the rest.</p>
    </div>
  </div>

  <!-- 3. TRAINING -->
  <div class="sec">
    <div class="eyebrow">3 / Training</div>
    <h2>Watch the layers learn</h2>
    <p>Each step picks one of the six shapes at random, runs it through the encoder and decoder, measures the reconstruction error plus the KL penalty, then nudges every weight. The diagram shows the current activations and how the latent space organizes the shapes.</p>
    <div class="card" id="vae-train">
      <div class="controls">
        <button class="btn" id="vae-step">Step</button>
        <button class="btn primary" id="vae-run">Run</button>
        <button class="btn" id="vae-reset">Reset</button>
        <span class="stats" id="vae-stats">steps: 0 · loss: —</span>
      </div>
      <ol class="phases five" id="vae-phases">
        <li data-ph="1"><b>1</b> Pick shape</li>
        <li data-ph="2"><b>2</b> Encode</li>
        <li data-ph="3"><b>3</b> Sample z</li>
        <li data-ph="4"><b>4</b> Decode & compare</li>
        <li data-ph="5"><b>5</b> Nudge</li>
      </ol>
      <p class="phtext" id="vae-phtext"></p>
      <div class="cols">
        <div class="panel">
          <h3>One training example</h3>
          <div class="trio">
            <figure><div class="bm" id="vae-tgt"></div><figcaption>Target</figcaption></figure>
            <figure><div class="bm" id="vae-rec"></div><figcaption>Reconstructed</figcaption></figure>
            <figure><div class="bm" id="vae-err"></div><figcaption>Error</figcaption></figure>
          </div>
          <div class="small" id="vae-latents">μ = — · logσ² = — · z = —</div>
        </div>
        <div class="panel">
          <h3>Loss</h3>
          <svg class="loss" id="vae-loss" viewBox="0 0 400 150"></svg>
          <h3>Latent space so far</h3>
          <svg class="map" id="vae-latent" viewBox="0 0 220 180" style="max-width:260px"></svg>
        </div>
      </div>
      <div class="explain">
        <h3>How a VAE learns</h3>
        <p><b>Encode.</b> The 25 pixels are multiplied by weights, summed and passed through tanh to produce a 12-unit hidden state. Two small heads read that state and emit μ and logσ².</p>
        <p><b>Sample.</b> The reparameterization trick lets us draw z = μ + exp(0.5·logσ²)·ε while still being able to back-propagate through the sampling step.</p>
        <p><b>Decode.</b> z is expanded by another 12-unit layer and then a sigmoid layer that produces pixel probabilities between 0 and 1.</p>
        <p><b>Nudge.</b> Binary cross-entropy measures how wrong each pixel is. The KL term pushes μ toward 0 and σ toward 1 so the latent space stays well-behaved. Backpropagation moves every weight a little to lower the total loss.</p>
      </div>
    </div>
  </div>

  <!-- 4. GENERATE -->
  <div class="sec">
    <div class="eyebrow">4 / Generate</div>
    <h2>Draw from the latent space</h2>
    <p>Click anywhere in the 2-D latent map to decode that point into a picture. The six colored dots are the average latent locations of the training shapes. You can also jump straight to one of them.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" data-shape="square">Square</button>
        <button class="btn" data-shape="plus">Plus</button>
        <button class="btn" data-shape="minus">Minus</button>
        <button class="btn" data-shape="x">X</button>
        <button class="btn" data-shape="white">White</button>
        <button class="btn" data-shape="black">Black</button>
        <button class="btn primary" id="vae-sample">Random sample</button>
      </div>
      <div class="cols">
        <div>
          <svg class="map" id="vae-genmap" viewBox="0 0 220 180" style="max-width:320px;cursor:crosshair"></svg>
          <p class="small">Click the map to generate. Coordinates are in latent units.</p>
        </div>
        <div>
          <div class="bm" id="vae-genpic" style="--cell:28px"></div>
          <div class="small" id="vae-gencoords">z = —</div>
        </div>
      </div>
    </div>
    <h3>The same space in 3D</h3>
    <p>The encoder does not give a shape one exact point. It gives a <b>probability cloud</b>: a center μ and a spread σ. The bright middle is where z is most likely to land, and the edges are less likely. Each small dot is one sampled z. Where two clouds overlap, the decoder can confuse the shapes. The latent space has 10 dimensions, so this view projects it onto the 3 directions that separate the six shapes best. That is why positions differ from the 2-D map, which shows only the first two dimensions.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="vae-3dspin">Pause rotation</button>
        <button class="btn" id="vae-3din" aria-label="Zoom in">+</button>
        <button class="btn" id="vae-3dout" aria-label="Zoom out">−</button>
        <button class="btn" id="vae-3dhome">Reset view</button>
      </div>
      <canvas id="vae-3d" tabindex="0" role="img" aria-label="Rotating 3D view of the latent space with one probability cloud per shape. Arrow keys rotate, plus and minus zoom."></canvas>
      <p class="small" id="vae-3dinfo"></p>
      <p class="small">Drag to rotate, use the mouse wheel to zoom. The cross marks the point you generated last.</p>
    </div>
  </div>
</section>


<!-- ==================== 6. CNN ==================== -->
<section role="tabpanel" class="xp" id="panel-cnn" data-panel="cnn" aria-labelledby="tab-cnn" hidden>
  <div class="hero"><div><h1>See patterns with convolutions</h1>
  <p class="lead">A Convolutional Neural Network (CNN) looks at a picture through a small window. It slides the same 3×3 filter over every position, so an edge or a corner is found wherever it appears. Here you calculate a convolution by hand, build your own filter, and then train a small CNN next to an ordinary network.</p></div></div>

  <div class="sec">
    <div class="eyebrow">1 / The problem</div>
    <h2>A flat list forgets where the pixels were</h2>
    <p>In the CLASSIC-AI tab a picture was a list of numbers, and every input had its own weights. That works when the shape is always in the same place. Real pictures are not like that: a cat can be on the left or on the right.</p>
    <p>Move the plus and count the inputs that change. To you it is the same plus. To a network that reads a flat list, it is a <b>very different list of numbers</b>, and the weights it learned for the old place do not help with the new one.</p>
    <div class="card">
      <div class="controls"><label>Move right by <input type="range" id="cx-shift" min="0" max="5" value="1"><output id="cx-shiftO"></output></label></div>
      <div class="xfigs">
        <figure><div id="cx-fa"></div><figcaption>The plus it learned</figcaption></figure>
        <figure><div id="cx-fb"></div><figcaption>The moved plus. Outlined pixels changed.</figcaption></figure>
      </div>
      <p id="cx-shiftT"></p>
    </div>
  </div>

  <div class="sec">
    <div class="eyebrow">2 / The sliding kernel</div>
    <h2>One small filter, many positions</h2>
    <p>A <b>kernel</b> (also called a filter) is a small grid of weights, here 3×3. Put it on the top left corner of the picture. Multiply each of the 9 pixels by the weight on top of it, add the 9 results, and write the sum down. Then move one pixel to the right and do it again. The grid of answers is the <b>feature map</b>.</p>
    <p>This is the neuron from the THEORY tab with 9 inputs, used once at every position. The last step is <b>ReLU</b>, which replaces negative sums with 0. The map then says "found it, this strongly" or "not here".</p>
    <div class="card">
      <div class="controls">
        <label>Shape <select id="cnn-shape"></select></label>
        <label>Kernel
          <select id="cnn-kernel">
            <option value="vert">Vertical edge</option>
            <option value="horiz">Horizontal edge</option>
            <option value="center">Center / dot</option>
            <option value="diag">Diagonal</option>
          </select>
        </label>
        <button class="btn" id="cnn-step">Step window</button>
        <button class="btn primary" id="cnn-all">Show all</button>
      </div>
      <div class="eq">
        <figure><div class="bm" id="cnn-in" style="--cell:32px"></div><figcaption>Input (5×5)</figcaption></figure>
        <span class="op">∗<br>conv</span>
        <figure><div id="cnn-kgrid" style="display:grid;grid-template-columns:repeat(3,40px);gap:3px"></div><figcaption>3×3 kernel</figcaption></figure>
        <span class="op">=<br>ReLU</span>
        <figure><div id="cnn-out" style="display:grid;grid-template-columns:repeat(3,40px);gap:3px"></div><figcaption>Feature map (3×3)</figcaption></figure>
      </div>
      <p class="phtext" id="cnn-text"></p>
      <div class="formula" id="cnn-arith"></div>
      <div class="formula">feature[r, c] = ReLU( Σ<sub>i,j</sub> input[r+i, c+j] · kernel[i, j] + bias )      (bias is 0 in this demo)</div>
    </div>
    <h3>Why these numbers find a vertical edge</h3>
    <p>The vertical edge kernel has −1 on the left, 0 in the middle and +1 on the right. On an area with one flat color the left and right sides cancel, so the sum is 0. When the right side is darker than the left, the sum is large. When the left is darker, the sum is negative and ReLU removes it. A CNN needs a second filter with the signs swapped to see that other side.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">3 / Kernel lab</div>
    <h2>Draw a picture, change the weights</h2>
    <p>Click pixels to draw and type your own weights. Blue results are positive and orange results are negative. Two settings change the size of the result:</p>
    <ol class="howto">
      <li><b>Padding</b> adds a border of zeros around the picture. With padding 1, a 3×3 kernel gives a map of the same size as the input. Without it the map loses one pixel on each side.</li>
      <li><b>Stride</b> is how far the window jumps. Stride 2 skips every other position, so the map is half as wide and half as tall.</li>
    </ol>
    <div class="card">
      <div class="controls">
        <label>Preset <select id="cx-pre"></select></label>
        <label>Padding <select id="cx-pad"><option>0</option><option selected>1</option></select></label>
        <label>Stride <select id="cx-str"><option>1</option><option>2</option></select></label>
        <label><input type="checkbox" id="cx-relu"> Apply ReLU</label>
        <button class="btn" id="cx-clear">Clear picture</button>
        <button class="btn" id="cx-house">Draw a house</button>
      </div>
      <div class="xfigs">
        <figure><div id="cx-pic"></div><figcaption>Your picture, 12×12</figcaption></figure>
        <figure><div class="xker" id="cx-ker"></div><figcaption>Kernel weights</figcaption></figure>
        <figure><div id="cx-map"></div><figcaption id="cx-mapC"></figcaption></figure>
      </div>
      <div class="formula" id="cx-size"></div>
    </div>
    <p>Things to try: use "Blur" and see that each result is an average of its neighbors. Use "Outline" and see that flat areas turn to 0. Then set all nine weights to 0 except the center, and the picture comes back unchanged.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">4 / Weight sharing and pooling</div>
    <h2>Move the shape and the answer moves with it</h2>
    <p>The same 9 weights are used at every position. This is called <b>weight sharing</b>, and it has two results. The network needs far fewer weights, and a pattern learned in one place is known in all places.</p>
    <p>Move the shape below. The feature map shows the same marks, moved by the same amount. Then comes <b>max pooling</b>: keep only the largest number in each area. Pooling over 2×2 areas makes the map smaller and forgives small moves. Pooling over the <b>whole map</b> gives one number that answers "is this pattern anywhere in the picture?".</p>
    <div class="card">
      <div class="controls">
        <label>Shape <select id="cx-mvS"></select></label>
        <button class="btn" data-mv="0,-1" aria-label="Move left">←</button>
        <button class="btn" data-mv="0,1" aria-label="Move right">→</button>
        <button class="btn" data-mv="-1,0" aria-label="Move up">↑</button>
        <button class="btn" data-mv="1,0" aria-label="Move down">↓</button>
      </div>
      <div class="xfigs">
        <figure><div id="cx-mvA"></div><figcaption>Picture, 10×10</figcaption></figure>
        <figure><div id="cx-mvB"></div><figcaption>Feature map, 8×8, from the vertical edge kernel</figcaption></figure>
        <figure><div id="cx-mvC"></div><figcaption>After 2×2 max pooling, 4×4</figcaption></figure>
        <figure><div id="cx-mvD"></div><figcaption>Maximum of the whole map</figcaption></figure>
      </div>
      <p id="cx-mvT"></p>
      <div class="formula">ordinary layer, 25 pixels → 9 outputs:   25 × 9 = 225 weights
3×3 kernel,     25 pixels → 9 outputs:    3 × 3 =   9 weights, the same 9 at every position</div>
    </div>
    <p>There are two words for this. The convolution is <b>equivariant</b>: move the input and the output moves too. The maximum over the whole map is <b>invariant</b>: move the input and the output stays the same. The maximum can still change a little when a shape touches the border, because the window cannot see what lies outside.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">5 / Stacking layers</div>
    <h2>Small windows add up to a large view</h2>
    <p>One 3×3 filter sees 9 pixels, which is enough for an edge and not for a face. The solution is to put a second convolution on top of the first. It looks at a 3×3 area of the <b>feature map</b>, and each of those numbers already covers 3×3 pixels. The area of the picture that one number depends on is its <b>receptive field</b>.</p>
    <p>Click a cell in any map to see what it depends on.</p>
    <div class="card">
      <div class="xfigs" id="cx-rf"></div>
      <p id="cx-rfT"></p>
      <div class="formula">receptive field after n layers of 3×3, stride 1:  1 + 2·n      →  3, 5, 7, 9 …
pooling or stride 2 in between makes it grow about twice as fast from there on</div>
    </div>
    <p>In a trained deep CNN the first layers usually respond to edges and colors, the middle layers to textures and corners, and the last layers to whole parts such as wheels or eyes. Nobody programs this. Each layer combines what the layer before it found.</p>
    <h3>Depth: many filters in one layer</h3>
    <p>A layer has many filters, and each one makes its own map. The maps are stacked and called <b>channels</b>. A color picture already starts with 3 channels: red, green and blue. A filter in the next layer has one 3×3 grid for every incoming channel. So 16 filters that read 8 channels have (3 × 3 × 8 + 1) × 16 = 1,168 weights, where the 1 is the bias.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">6 / Training</div>
    <h2>Train a CNN against an ordinary network</h2>
    <p>So far we picked the kernels. In a real CNN the kernel weights start random and are <b>learned</b> with the same loop as in every other tab: forward, loss, backward, update. A shared weight collects the blame from all positions where it was used.</p>
    <p>Both networks below get the same noisy 10×10 pictures of five shapes. The catch is that during training a shape only ever starts in one of the <b>3 left columns</b>. We then test shapes that start in columns 4 to 6, <b>further right</b> than either network has ever seen.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="cx-tStep">Step</button>
        <button class="btn primary" id="cx-tRun">Run</button>
        <button class="btn" id="cx-tReset">Reset</button>
        <div class="stats" id="cx-tStats"></div>
      </div>
      <div class="cols">
        <div class="panel">
          <h3>Score on the test pictures</h3>
          <div class="th-scroll" id="cx-tTab"></div>
          <h3>Correct at the new positions, never seen in training</h3>
          <svg class="loss" id="cx-tSvg" viewBox="0 0 400 150" role="img" aria-label="Accuracy at new positions over training for both networks"></svg>
          <div class="xkey"><span><i style="background:var(--accent)"></i>CNN</span><span><i style="background:var(--neg)"></i>Ordinary network</span></div>
        </div>
        <div class="panel">
          <h3>One test picture</h3>
          <div class="xfigs"><figure><div id="cx-tPic"></div><figcaption id="cx-tCap"></figcaption></figure><div style="flex:1 1 200px"><div class="xbar" id="cx-tBars"></div></div></div>
          <button class="btn" id="cx-tNew" style="justify-self:start">Another test picture</button>
        </div>
      </div>
      <h3>The 8 filters it is learning, and where each one fires on this picture</h3>
      <div class="xfigs" id="cx-tFil"></div>
      <div class="formula">CNN:       8 filters × (9 weights + 1 bias) = 80   →  max of each map  →  5 scores: 8 × 5 + 5 = 45     total 125
ordinary:  100 pixels × 16 + 16 = 1,616            →  16 hidden        →  5 scores: 16 × 5 + 5 = 85    total 1,701</div>
    </div>
    <p>After a few hundred steps both networks are nearly perfect at the positions they trained on. At the new positions the CNN stays nearly perfect, while the ordinary network gets about half of them right, sometimes less. Guessing would give 20%. The ordinary network has almost 14 times more weights, and those that read the columns on the far right never saw a shape to learn from.</p>
    <p>Look at the filters after training. They are often not neat edges. They are whatever small patterns separate these five shapes, and they differ after every reset because the random start is different.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">7 / Real networks</div>
    <h2>From this demo to a full CNN</h2>
    <p>A classic CNN repeats the same block: convolution, ReLU, pooling. The picture gets smaller and the number of channels grows. This is a small network for 28×28 handwritten digits:</p>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th>Layer</th><th>Output size</th><th>Weights</th><th>What it does</th></tr>
      <tr><td>Input</td><td class="mono">28 × 28 × 1</td><td class="mono">0</td><td>One gray picture</td></tr>
      <tr><td>Conv 3×3, 8 filters, padding 1</td><td class="mono">28 × 28 × 8</td><td class="mono">(9·1 + 1)·8 = 80</td><td>Finds edges and strokes</td></tr>
      <tr><td>Max pool 2×2</td><td class="mono">14 × 14 × 8</td><td class="mono">0</td><td>Halves the size</td></tr>
      <tr><td>Conv 3×3, 16 filters, padding 1</td><td class="mono">14 × 14 × 16</td><td class="mono">(9·8 + 1)·16 = 1,168</td><td>Combines strokes into corners and curves</td></tr>
      <tr><td>Max pool 2×2</td><td class="mono">7 × 7 × 16</td><td class="mono">0</td><td>Halves it again</td></tr>
      <tr><td>Ordinary layer</td><td class="mono">10</td><td class="mono">784·10 + 10 = 7,850</td><td>Turns features into 10 scores, one per digit</td></tr>
      <tr class="on"><td>Total</td><td></td><td class="mono">9,098</td><td></td></tr>
    </table></div></div>
    <ol class="howto">
      <li><b>Very deep networks need shortcuts.</b> ResNet adds the input of a block to its output. The blame can then flow straight back through the addition, so networks with 50 or more layers can be trained.</li>
      <li><b>CNNs also produce pictures.</b> A U-Net shrinks a picture and grows it again. Many diffusion models use one to predict the noise, the job a simpler network does in the DIFFUSION-MODELS tab.</li>
      <li><b>Vision transformers</b> cut the picture into patches and use attention. They usually need more data, because they are not told that nearby pixels belong together. A CNN has that built in.</li>
      <li><b>What a CNN does not get for free.</b> It handles moved shapes. Rotated, much larger or mirrored shapes are new patterns, so training pictures are often rotated, scaled and flipped on purpose.</li>
    </ol>
    <h3>Check yourself</h3>
    <details class="qz"><summary>A 32×32 picture goes through a 5×5 kernel with no padding and stride 1. How large is the map?</summary><p>28×28. The window has 32 − 5 + 1 = 28 positions in each direction.</p></details>
    <details class="qz"><summary>Why does the number of weights in a convolution not depend on the picture size?</summary><p>The same kernel is used at every position. A larger picture means more positions and more calculation, and still the same weights.</p></details>
    <details class="qz"><summary>What would happen in the training demo if the shapes appeared everywhere during training?</summary><p>The ordinary network would do much better, because it would get to learn every position separately. It would need more examples to get there than the CNN.</p></details>
  </div>
</section>

<!-- ==================== 7. GAN ==================== -->
<section role="tabpanel" class="xp" id="panel-gan" data-panel="gan" aria-labelledby="tab-gan" hidden>
  <div class="hero"><div><h1>Train two networks against each other</h1>
  <p class="lead">A Generative Adversarial Network (GAN) learns to create by competition. A <b>Generator (G)</b> makes fakes from random numbers. A <b>Discriminator (D)</b>, the critic, tries to tell fakes from real examples. Each one gets better because the other does.</p></div></div>

  <div class="sec">
    <div class="eyebrow">1 / The idea</div>
    <h2>A forger and a detective</h2>
    <p>In the CLASSIC-AI tab every request had one correct picture, so the loss could compare pixel by pixel. If you ask for "a new face", there is no correct answer to compare with. A GAN solves this by replacing the fixed loss with a second network that <b>learns</b> what looks wrong.</p>
    <p>The forger never sees a real painting. It only hears how the detective judged its fakes, and which change would have made the detective more convinced.</p>
    <div class="card">
      <div class="th-scroll"><svg class="th-svg" viewBox="0 0 900 250" style="min-width:680px;max-width:980px" role="img" aria-label="Noise goes into the generator, which makes a fake. The discriminator sees real and fake examples and gives a score. The blame flows back to both networks.">
        <defs><marker id="gx-ar" viewBox="0 0 8 8" refX="7" refY="4" markerWidth="8" markerHeight="8" orient="auto"><path d="M0 0L8 4L0 8z" fill="var(--muted)"/></marker><marker id="gx-ab" viewBox="0 0 8 8" refX="7" refY="4" markerWidth="8" markerHeight="8" orient="auto"><path d="M0 0L8 4L0 8z" fill="var(--neg)"/></marker></defs>
        <g fill="var(--bg)" stroke="var(--line)" stroke-width="1.5"><rect x="10" y="130" width="120" height="56" rx="8"/><rect x="190" y="130" width="150" height="56" rx="8" stroke="var(--neg)"/><rect x="400" y="130" width="120" height="56" rx="8"/><rect x="400" y="30" width="120" height="56" rx="8"/><rect x="590" y="80" width="160" height="56" rx="8" stroke="var(--accent)"/><rect x="800" y="80" width="90" height="56" rx="8"/></g>
        <g text-anchor="middle"><text x="70" y="155">Noise z</text><text class="q" x="70" y="174">random numbers</text><text x="265" y="155">Generator G</text><text class="q" x="265" y="174">makes a fake</text><text x="460" y="163">Fake</text><text x="460" y="63">Real example</text><text x="670" y="105">Discriminator D</text><text class="q" x="670" y="124">real or fake?</text><text x="845" y="105">Score</text><text class="q" x="845" y="124">0 to 1</text><text class="q" x="560" y="232">the blame flows back through D into G</text></g>
        <g fill="none" stroke="var(--muted)" stroke-width="1.6" marker-end="url(#gx-ar)"><path d="M130 158H188"/><path d="M340 158H398"/><path d="M520 158C560 158 555 118 588 116"/><path d="M520 58C560 58 555 98 588 100"/><path d="M750 108H798"/></g>
        <path d="M845 138V210H265V190" fill="none" stroke="var(--neg)" stroke-width="1.6" stroke-dasharray="5 4" marker-end="url(#gx-ab)"/>
      </svg></div>
      <div class="th-scroll"><table class="th-tab">
        <tr><th></th><th>Generator G</th><th>Discriminator D</th></tr>
        <tr><td>Goes in</td><td>Random numbers z</td><td>One example, real or fake</td></tr>
        <tr><td>Comes out</td><td>A fake example</td><td>One number: 1 means "surely real", 0 means "surely fake"</td></tr>
        <tr><td>Wants</td><td>D(fake) close to 1</td><td>D(real) close to 1 and D(fake) close to 0</td></tr>
        <tr><td>After training</td><td>This is the part you keep</td><td>Usually thrown away</td></tr>
      </table></div>
    </div>
    <p><b>Why the random numbers?</b> A network gives the same output for the same input. The noise z is what makes each result different. After training, every z is one possible picture, and moving z slowly changes the picture smoothly.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">2 / The two losses</div>
    <h2>Calculate who is winning</h2>
    <p>Both losses are built from −log(score). It is 0 when the score is 1 and grows fast when the score gets close to 0. The critic pays when it doubts a real example or believes a fake. The generator pays when its fake is recognized.</p>
    <div class="card">
      <div class="controls">
        <label>D(real) <input type="range" id="gx-r" min="0.01" max="0.99" step="0.01" value="0.9"><output id="gx-rO"></output></label>
        <label>D(fake) <input type="range" id="gx-f" min="0.01" max="0.99" step="0.01" value="0.1"><output id="gx-fO"></output></label>
      </div>
      <div class="cols">
        <div class="panel"><div class="formula" id="gx-calc"></div><p id="gx-say"></p></div>
        <div class="panel">
          <h3>How strongly the generator is pushed</h3>
          <svg class="loss" id="gx-push" viewBox="0 0 400 170" role="img" aria-label="Push on the generator against the score of the fake, for two versions of the loss"></svg>
          <div class="xkey"><span><i style="background:var(--accent)"></i>−log D(fake), used in practice</span><span><i style="background:var(--neg)"></i>log(1 − D(fake)), the first idea</span></div>
        </div>
      </div>
    </div>
    <p>The chart explains a famous trick. The original idea was that G should make the critic's loss as large as possible, which means lowering log(1 − D(fake)). At the start every fake is obvious, D(fake) is near 0, and that version gives <b>almost no push</b> exactly when G needs it most. Using −log D(fake) has the same goal and a strong push at the start.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">3 / What the critic learns</div>
    <h2>The best possible critic compares two crowds</h2>
    <p>Imagine each example is a single number. The real numbers form one hill and the fakes form another. At any position, the best critic asks how much of what is found here is real:</p>
    <div class="card">
      <div class="controls">
        <label>Center of the fakes <input type="range" id="gx-m" min="-3" max="3" step="0.1" value="-1.5"><output id="gx-mO"></output></label>
        <label>Spread of the fakes <input type="range" id="gx-s" min="0.4" max="2" step="0.1" value="0.7"><output id="gx-sO"></output></label>
        <button class="btn" id="gx-match">Make them match</button>
      </div>
      <svg class="loss" id="gx-opt" viewBox="0 0 800 230" role="img" aria-label="Real and fake hills with the best critic score at every position"></svg>
      <div class="xkey"><span><i style="background:var(--good)"></i>Real examples</span><span><i style="background:var(--neg)"></i>Fakes</span><span><i style="background:var(--accent)"></i>Best critic score D(x)</span></div>
      <div class="formula">best D(x) = real(x) / ( real(x) + fake(x) )</div>
      <p id="gx-optT"></p>
    </div>
    <p>The slope of the blue line tells G which way to move. When the hills match, the line is flat at <b>0.5</b>. The critic can only guess, there is nothing left to learn from it, and both networks can rest. That is the goal of the game, and it is why a perfect GAN has D(real) = D(fake) = 0.5, and not a loss of 0.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">4 / First try</div>
    <h2>The smallest GAN: one picture</h2>
    <p>Start with a toy version. The generator here is only 25 adjustable numbers plus a little noise, and the critic is a single neuron with 25 weights. One press of <b>Step</b> does all four phases once.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="gan-step">Step</button>
        <button class="btn primary" id="gan-run">Run</button>
        <button class="btn" id="gan-reset">Reset</button>
        <label>Target <select id="gan-target"></select></label>
        <div class="stats" id="gan-stats"></div>
      </div>
      <ol class="phases" id="gan-phases">
        <li data-p="1"><b>1</b>Take a real and a fake</li>
        <li data-p="2"><b>2</b>Score both with D</li>
        <li data-p="3"><b>3</b>Update D: real up, fake down</li>
        <li data-p="4"><b>4</b>Update G: fake up</li>
      </ol>
      <p class="phtext" id="gan-text"></p>
      <div class="cols">
        <div class="panel">
          <h3>Real vs generator output</h3>
          <div class="trio">
            <figure><div class="bm" id="gan-real" style="--cell:28px"></div><figcaption>Real target</figcaption></figure>
            <figure><div class="bm" id="gan-fake" style="--cell:28px"></div><figcaption>G(z) fake</figcaption></figure>
          </div>
          <p class="small" id="gan-scores"></p>
        </div>
        <div class="panel">
          <h3>D loss (blue) vs G loss (orange)</h3>
          <svg class="loss" id="gan-loss" viewBox="0 0 400 150"></svg>
        </div>
      </div>
      <div class="formula">D tries to maximize:  log D(real) + log(1 − D(G(z)))
G tries to maximize:  log D(G(z))</div>
    </div>
    <p>G is never shown the target. It only follows the critic's 25 weights: where a weight is positive, more ink looks more real. Watch the two losses pull against each other. They do not both fall to zero as in ordinary training, because one network's success is the other's loss.</p>
    <p>With only one real picture, copying it is the whole job. The interesting case is when the real data has <b>variety</b>.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">5 / A real GAN</div>
    <h2>Watch a crowd of fakes learn a shape</h2>
    <p>Here both players are proper networks with two hidden layers. To make everything visible, one "example" is just a point with two numbers. Green points are real. Orange points are fakes, each made from its own random z. The background is the critic's opinion of every position: <b>blue means "looks real"</b>.</p>
    <ol class="howto">
      <li><b>Critic's turn.</b> It gets 48 real points and 48 fakes and updates its weights to separate them. The blue area moves toward the green points.</li>
      <li><b>Generator's turn.</b> It makes 48 new fakes. The blame goes back through the critic, whose weights are kept fixed, and into the generator. The orange points move toward blue.</li>
      <li><b>Repeat.</b> When too many fakes gather in one place, the critic marks that place as fake and they are pushed elsewhere.</li>
    </ol>
    <div class="card">
      <div class="controls">
        <button class="btn" id="gx-step">One round</button>
        <button class="btn primary" id="gx-run">Run</button>
        <button class="btn" id="gx-reset">Reset</button>
        <label>Real data <select id="gx-kind"><option value="one">One cloud</option><option value="two">Two clouds</option><option value="ring" selected>Ring of 8 clouds</option></select></label>
        <label>Balance <select id="gx-bal"><option value="even">Even</option><option value="g">Generator too fast</option><option value="d">Critic too strong</option></select></label>
        <div class="stats" id="gx-stats"></div>
      </div>
      <div class="cols">
        <div class="panel"><canvas class="xc" id="gx-cv" role="img" aria-label="Real points, fake points and the critic's opinion"></canvas>
          <div class="xkey"><span><i style="background:var(--good)"></i>Real</span><span><i style="background:var(--neg)"></i>Fake</span><span><i style="background:var(--accent)"></i>Critic says "real"</span></div></div>
        <div class="panel">
          <h3>D loss (blue) and G loss (orange)</h3>
          <svg class="loss" id="gx-loss" viewBox="0 0 400 150"></svg>
          <h3>How the fakes are shared between the clouds</h3>
          <div class="xbar" id="gx-share"></div>
          <p id="gx-note"></p>
        </div>
      </div>
    </div>
    <p>With the ring and an even balance, the fakes usually start as one lump, stretch out, and reach most or all of the 8 clouds after about 2,000 rounds. The dotted line in the loss chart is 0.69, which is −log(0.5): the value both losses have when the critic can only guess. For this chart the critic's loss is the average of its two parts, so that it can be compared with the generator's.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">6 / What goes wrong</div>
    <h2>Why GANs are hard to train</h2>
    <p>Change <b>Balance</b> in the demo above, reset, and run it again. There is no loss that simply goes down, so you have to look at the results to know how training is going.</p>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th>Problem</th><th>What you see</th><th>Why</th><th>What helps</th></tr>
      <tr><td>Mode collapse</td><td>All fakes look alike. In the demo they sit on one or two clouds and may jump from one to another.</td><td>One convincing fake is enough to fool the critic right now. Nothing directly asks for variety.</td><td>Slower generator, showing the critic whole groups of fakes at once, a Wasserstein loss</td></tr>
      <tr><td>Critic too strong</td><td>G loss stays high and the fakes stop improving or never reach some clouds.</td><td>The critic is certain everywhere, so its opinion hardly changes from place to place and gives little direction.</td><td>Fewer or smaller critic updates, limits on how steep the critic may be (gradient penalty, spectral normalization)</td></tr>
      <tr><td>Going in circles</td><td>Losses swing up and down without settling.</td><td>Each player reacts to the other's last move instead of moving to a shared goal.</td><td>Lower learning rates, averaging the generator's weights over time</td></tr>
    </table></div></div>
  </div>

  <div class="sec">
    <div class="eyebrow">7 / In practice</div>
    <h2>Where GANs fit today</h2>
    <p>For pictures, both players are convolutional networks: the critic is a normal CNN and the generator is a CNN that grows a small grid into a large picture. Give both of them a label or another picture as an extra input and you get a <b>conditional GAN</b>, which can turn a sketch into a photo or a small picture into a sharp large one.</p>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th></th><th>GAN</th><th>VAE</th><th>Diffusion and flow matching</th></tr>
      <tr><td>Learns by</td><td>Fooling a critic</td><td>Rebuilding its input through a narrow middle</td><td>Removing noise, or following a direction</td></tr>
      <tr><td>Steps to make one picture</td><td>1, very fast</td><td>1, very fast</td><td>Several to many</td></tr>
      <tr><td>Typical look</td><td>Sharp</td><td>Often a little blurry</td><td>Sharp</td></tr>
      <tr><td>Variety</td><td>May miss some kinds</td><td>Covers the data well</td><td>Covers the data well</td></tr>
      <tr><td>Training</td><td>Unstable, needs care</td><td>Stable</td><td>Stable, more calculation when used</td></tr>
    </table></div></div>
    <p>Most new image generators use diffusion or flow matching. The critic idea is still in use: to sharpen the picture decoder inside many of those systems, and to train fast versions that need only a few steps.</p>
    <h3>Check yourself</h3>
    <details class="qz"><summary>D(real) = 0.5 and D(fake) = 0.5. Is that good or bad?</summary><p>It is the goal, if the critic is well trained. It means the fakes cannot be told apart from real examples. With an untrained critic the same numbers mean nothing.</p></details>
    <details class="qz"><summary>During the generator's turn the blame flows through the critic. Why are the critic's weights not changed?</summary><p>That would teach the critic to like fakes, which is cheating. In that turn the critic is only used to find out in which direction a fake should change.</p></details>
    <details class="qz"><summary>The fakes look perfect and they are all the same. What happened?</summary><p>Mode collapse. The generator found one safe answer and ignores its random input z.</p></details>
  </div>
</section>

<!-- ==================== 8. FLOW MATCHING ==================== -->
<section role="tabpanel" class="xp" id="panel-flow" data-panel="flow" aria-labelledby="tab-flow" hidden>
  <div class="hero"><div><h1>Draw along straight paths</h1>
  <p class="lead"><b>Flow Matching</b> turns noise into data by moving it. Connect a random start <b>x₀</b> to a real example <b>x₁</b> with a straight line, and teach a network the direction to move in. To create something new, start at random and follow the directions.</p></div></div>

  <div class="sec">
    <div class="eyebrow">1 / The path</div>
    <h2>Drag time t from 0 (noise) to 1 (picture)</h2>
    <p>Time t runs from 0 to 1. At t = 0 we have pure noise, at t = 1 the finished picture. In between, every pixel is a mix: at t = 0.25 it is 75% noise and 25% picture. Each pixel changes at a <b>constant speed</b>, its velocity v = x₁ − x₀.</p>
    <div class="card">
      <div class="controls">
        <label>Shape <select id="fl-shape"></select></label>
        <label>Time t <input type="range" id="fl-t" min="0" max="1" step="0.05" value="0.5"><output id="fl-tOut">0.50</output></label>
        <label>Pictures in the strip <select id="fl-steps"><option value="1">2</option><option value="2">3</option><option value="4" selected>5</option><option value="8">9</option></select></label>
        <button class="btn" id="fl-new">New noise</button>
        <button class="btn primary" id="fl-play">Play</button>
      </div>
      <div class="eq">
        <figure><div class="bm" id="fl-x0" style="--cell:24px"></div><figcaption>Noise x₀ (t=0)</figcaption></figure>
        <span class="op">+ t · v<br>→</span>
        <figure><div class="bm" id="fl-xt" style="--cell:28px"></div><figcaption id="fl-cap">x<sub>t</sub></figcaption></figure>
        <span class="op">target<br>→</span>
        <figure><div class="bm" id="fl-x1" style="--cell:24px"></div><figcaption>Data x₁ (t=1)</figcaption></figure>
      </div>
      <div class="strip" id="fl-strip"></div>
      <div class="formula">path:      x<sub>t</sub> = (1 − t)·x₀ + t·x₁
velocity:  v = x₁ − x₀</div>
    </div>
    <p>No network is involved yet. We know the target here, so we can draw the line ourselves. This is how the <b>training examples</b> are made. When creating something new there is no target, and the network has to supply the direction.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">2 / By hand</div>
    <h2>Follow one pixel with a calculator</h2>
    <p>Moving along a velocity in small jumps is called <b>Euler's method</b>. Take where you are, add the velocity times the length of the time step, and repeat.</p>
    <div class="card">
      <div class="controls">
        <label>Start x₀ <input type="range" id="fx-a" min="-1" max="1" step="0.1" value="0.2"><output id="fx-aO"></output></label>
        <label>End x₁ <input type="range" id="fx-b" min="-1" max="1" step="0.1" value="1"><output id="fx-bO"></output></label>
        <label>Steps <select id="fx-n"><option>1</option><option>2</option><option selected>4</option><option>5</option></select></label>
      </div>
      <div class="th-scroll" id="fx-tab"></div>
      <p id="fx-say"></p>
    </div>
    <p>Because the velocity is constant, the number of steps makes no difference here. One big jump lands in the same place as many small ones. That is the attraction of straight paths. The next section shows why it is not quite that easy with a real network.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">3 / Crossing paths</div>
    <h2>The network can only give one answer per place</h2>
    <p>Suppose the data has two possible values, one at the top and one at the bottom. Every random start is paired with a random target, so the lines <b>cross</b>. At a crossing, some lines go up and some go down. The network sees only the position and the time. It does not know which line it is on.</p>
    <p>Trained with squared error, the best it can do is answer with the <b>average velocity</b> of all lines through that place. Switch the view to see where those averages lead.</p>
    <div class="card">
      <div class="controls">
        <span class="modeseg"><button id="fx-vA" aria-pressed="true">Training lines</button><button id="fx-vB" aria-pressed="false">Average flow</button></span>
        <label>Time t <input type="range" id="fx-t" min="0.02" max="0.95" step="0.01" value="0.4"><output id="fx-tO"></output></label>
        <label>Position x <input type="range" id="fx-x" min="-2" max="2" step="0.05" value="0.3"><output id="fx-xO"></output></label>
      </div>
      <canvas class="xc" id="fx-cross" role="img" aria-label="Paths from random starts on the left to two targets on the right"></canvas>
      <div class="formula" id="fx-crossF"></div>
      <p id="fx-crossT"></p>
    </div>
    <p>Two things are worth noticing in the average flow. The paths <b>never cross</b>, because each place has only one direction. And they <b>bend</b>: near the middle they hesitate, then turn to one side. Each start still ends on a real target, and over many starts half go up and half go down. It has been proven that these averages lead to the right mix of results.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">4 / Training</div>
    <h2>Teach a network the directions</h2>
    <p>Now a real network with two hidden layers of 48. Its input is a position (two numbers) and the time. Its output is a velocity (two numbers). Each training example is made in four steps:</p>
    <ol class="howto">
      <li><b>Pick a real point x₁</b> from the data and a random start <b>x₀</b>.</li>
      <li><b>Pick a random time t</b> and calculate the place on the line, x<sub>t</sub> = (1 − t)·x₀ + t·x₁.</li>
      <li><b>Ask the network</b> for the velocity at that place and time.</li>
      <li><b>Compare</b> it with x₁ − x₀, and update the weights to make the squared difference smaller.</li>
    </ol>
    <div class="card">
      <div class="controls">
        <button class="btn" id="fx-step">10 updates</button>
        <button class="btn primary" id="fx-run">Run</button>
        <button class="btn" id="fx-reset">Reset</button>
        <label>Data <select id="fx-kind"><option value="ring">Ring</option><option value="two">Two clouds</option><option value="x">X</option></select></label>
        <label>Show time t <input type="range" id="fx-ft" min="0" max="1" step="0.05" value="0.5"><output id="fx-ftO"></output></label>
        <button class="btn" id="fx-play">Play</button>
        <div class="stats" id="fx-stats"></div>
      </div>
      <div class="cols">
        <div class="panel"><canvas class="xc" id="fx-field" role="img" aria-label="Arrows show the velocity the network predicts. Orange points follow them."></canvas>
          <div class="xkey"><span><i style="background:var(--good)"></i>Real data</span><span><i style="background:var(--neg)"></i>Points moved by the network up to time t</span><span><i style="background:var(--accent)"></i>Predicted velocity at time t</span></div></div>
        <div class="panel"><h3>Loss</h3><svg class="loss" id="fx-loss" viewBox="0 0 400 150"></svg><p id="fx-note"></p></div>
      </div>
    </div>
    <p><b>The loss does not go to 0, and that is correct.</b> The lines cross, so even a perfect network, which answers with the average, is off for each single line. What counts is where the points end up.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">5 / Fewer steps</div>
    <h2>One step, twenty steps, and straightening the paths</h2>
    <p>To create new points we start at random and take Euler steps with the network. More steps follow the bends more closely, and each step costs one full run of the network. This uses the network you trained above.</p>
    <div class="card">
      <div class="controls">
        <label>Euler steps <select id="fx-en"><option>1</option><option>2</option><option selected>4</option><option>20</option></select></label>
        <button class="btn" id="fx-enew">New random starts</button>
        <button class="btn primary" id="fx-reflow">Straighten the paths (reflow)</button>
        <div class="stats" id="fx-estats"></div>
      </div>
      <div class="cols">
        <div class="panel"><canvas class="xc" id="fx-gen" role="img" aria-label="Paths from random starts to generated points"></canvas>
          <div class="xkey"><span><i style="background:var(--muted)"></i>Random start</span><span><i style="background:var(--neg)"></i>Result</span><span><i style="background:var(--good)"></i>Real data</span></div></div>
        <div class="panel"><h3>Average distance from the data shape</h3><div class="xbar" id="fx-miss"></div><p id="fx-missT"></p></div>
      </div>
    </div>
    <p>Set the steps to 1 with the ring. All results land near the <b>center</b>, where there is no data at all. At t = 0 a random start says nothing about its target, so the average direction points to the average of all data, and that is the middle of the ring.</p>
    <p><b>Reflow</b> repairs this. Let the trained network carry 1,500 random starts to their ends in 20 steps. Those start and end points are new pairs, and since the flow never crosses itself, their straight lines hardly cross either. Train again on these pairs and the paths become almost straight, so one or two steps are enough. The method is known as <b>Rectified Flow</b>.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">6 / Compared with diffusion</div>
    <h2>The same family with a simpler recipe</h2>
    <p>Diffusion also mixes data with noise and trains a network on the mix. The differences are in how much noise is used at each moment, and in what the network is asked for.</p>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th></th><th>Diffusion (as in that tab)</th><th>Flow matching</th></tr>
      <tr><td>The mix</td><td class="mono">√ᾱ·picture + √(1−ᾱ)·noise</td><td class="mono">t·picture + (1−t)·noise</td></tr>
      <tr><td>Network predicts</td><td>The noise</td><td>The velocity, picture minus noise</td></tr>
      <tr><td>Path of one example</td><td>A curve, set by a noise schedule</td><td>A straight line</td></tr>
      <tr><td>Creating a picture</td><td>Remove some noise, often add a little new noise</td><td>Follow the velocity, nothing random after the start</td></tr>
      <tr><td>Loss</td><td>Squared error</td><td>Squared error</td></tr>
    </table></div></div>
    <p>The two are closely related. If you know the mixed picture and the time, the predicted velocity can be calculated from the predicted noise and the other way around. Be careful when you read papers: some count time in the other direction and put the noise at t = 1.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">7 / In practice</div>
    <h2>From points to pictures</h2>
    <ol class="howto">
      <li><b>A picture is one point</b> in a space with one direction per number. Our points have 2 numbers. A 5×5 picture has 25. The recipe and the loss are exactly the same.</li>
      <li><b>Large systems work on compressed pictures.</b> A VAE first squeezes the picture into a smaller grid of numbers. The flow runs there, and the VAE's decoder draws the final picture.</li>
      <li><b>Words steer the flow.</b> The text is given to the network as an extra input, so the velocity points toward pictures that fit it. To make the effect stronger, the velocity is calculated with and without the text and the difference is increased. This is called <b>classifier-free guidance</b>.</li>
      <li><b>Where it is used.</b> Stable Diffusion 3 and FLUX create pictures with rectified flow. The same method is also used for speech, video and the shapes of molecules.</li>
    </ol>
    <h3>Check yourself</h3>
    <details class="qz"><summary>x₀ = −0.4 and x₁ = 0.6. What are the velocity and the value at t = 0.3?</summary><p>The velocity is 0.6 − (−0.4) = 1.0. The value is −0.4 + 0.3 × 1.0 = −0.1.</p></details>
    <details class="qz"><summary>If the training lines are straight, why are the generated paths curved?</summary><p>The network returns the average of all lines through a place. That average changes as time passes, because the closer you get to one target, the more likely it is the right one.</p></details>
    <details class="qz"><summary>Why is a network with fewer steps cheaper to use?</summary><p>Each step runs the whole network once. Four steps cost a fifth of twenty.</p></details>
  </div>
</section>

<!-- ==================== 9. SEQUENCE & SUB-QUADRATIC ==================== -->
<section role="tabpanel" class="xp" id="panel-seq" data-panel="seq" aria-labelledby="tab-seq" hidden>
  <div class="hero"><div><h1>Remember with a fixed-size state</h1>
  <p class="lead">Text, sound and sensor readings arrive one piece at a time. Attention keeps every piece and compares them all. <b>Recurrent networks (RNNs)</b> and <b>State Space Models (SSMs)</b> such as Mamba keep a short summary, the <b>state</b>, and update it with each new piece.</p></div></div>

  <div class="sec">
    <div class="eyebrow">1 / The cost of looking back</div>
    <h2>Compare everything, or keep a summary</h2>
    <p>In the LARGE LANGUAGE MODELS tab each word looks at every word before it. That works very well, and the number of comparisons grows with the <b>square</b> of the length. Twice as much text means four times as many comparisons. A state has a fixed size, so each new token costs the same no matter how long the text already is.</p>
    <div class="card">
      <div class="controls"><label>Sequence length N <input type="range" id="sq-n" min="4" max="256" step="4" value="32"><output id="sq-nOut">32</output></label></div>
      <div id="sq-bars" style="display:grid;gap:10px"></div>
      <p id="sq-ratio"></p>
      <div class="formula">attention, all pairs:              N × N
attention, only looking back:      N × (N + 1) / 2     half as many, still grows with the square
state:                             N updates</div>
    </div>
    <p>The bars count comparisons and state updates, which are not equally expensive. The point is how they <b>grow</b>. At a few hundred tokens attention is no problem. At a million tokens the full grid would have a trillion cells.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">2 / One number of memory</div>
    <h2>Update a state by hand</h2>
    <p>The simplest state is one number h. At each step, keep a part <b>a</b> of the old state and add a part <b>b</b> of the new input. Here b = 1 − a, so h is a running average that favors recent inputs.</p>
    <div class="card">
      <div class="controls">
        <label>Keep a <input type="range" id="sq-a" min="0.1" max="0.95" step="0.05" value="0.7"><output id="sq-aOut">0.70</output></label>
        <button class="btn primary" id="sq-one">Feed a 1</button>
        <button class="btn" id="sq-zero">Feed a 0</button>
        <button class="btn" id="sq-step">Feed a random token</button>
        <button class="btn" id="sq-reset">Reset state</button>
      </div>
      <div class="cols">
        <div class="panel"><h3>Inputs (bars) and state h<sub>t</sub> (line)</h3><svg class="loss" id="sq-svg" viewBox="0 0 400 150"></svg><p id="sq-text"></p></div>
        <div class="panel"><h3>The last steps, calculated</h3><div class="th-scroll" id="sq-calc"></div></div>
      </div>
      <div class="formula">h<sub>t</sub> = a·h<sub>t−1</sub> + b·x<sub>t</sub>          only h is stored, the old inputs are gone</div>
    </div>
    <p>Feed a single 1 and then several 0s. The 1 fades: after each step only the part a is left. Move the slider with the same inputs. A small a reacts quickly and forgets quickly. A large a remembers longer and reacts slowly.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">3 / How long it remembers</div>
    <h2>Several memories with different speeds</h2>
    <p>After k steps an input has been multiplied by a exactly k times, so <b>a<sup>k</sup></b> of it is left. A useful measure is the half-life: the number of steps until half is gone.</p>
    <div class="card">
      <div class="controls"><label>Your a <input type="range" id="qx-a" min="0.3" max="0.995" step="0.005" value="0.9"><output id="qx-aO"></output></label>
        <label>Steps back k <input type="range" id="qx-k" min="1" max="100" value="20"><output id="qx-kO"></output></label></div>
      <svg class="loss" id="qx-dec" viewBox="0 0 800 220" role="img" aria-label="How much of an input is left after k steps for several values of a"></svg>
      <div class="xkey" id="qx-key"></div>
      <div class="formula" id="qx-half"></div>
    </div>
    <p>One number cannot be fast and slow at the same time, so real models keep a <b>list</b> of numbers, each with its own a. Some follow the last few tokens and others hold on for hundreds. The next layer reads all of them together.</p>
    <h3>Why old RNNs forgot</h3>
    <p>The curve also explains a training problem. The blame travels back through the same steps and is multiplied each time. If the factor is below 1, the blame from 100 steps ago is almost zero and nothing is learned from it: the <b>vanishing gradient</b>. If the factor is above 1, it explodes. LSTM and GRU networks added gates that can hold the factor close to 1. SSMs choose their values of a carefully from the start.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">4 / The full equations</div>
    <h2>From one number to a state space model</h2>
    <p>Replace the single numbers with matrices and you have the standard form. The state is a list of numbers, and three sets of weights decide what happens to it.</p>
    <div class="card">
      <div class="formula">h<sub>t</sub> = A·h<sub>t−1</sub> + B·x<sub>t</sub>       update the state
y<sub>t</sub> = C·h<sub>t</sub>                  read the answer from the state</div>
      <div class="th-scroll"><table class="th-tab">
        <tr><th>Part</th><th>Question it answers</th><th>In our small example</th></tr>
        <tr><td class="mono">A</td><td>What do I keep, and how fast does it fade?</td><td>a = 0.7</td></tr>
        <tr><td class="mono">B</td><td>What do I write down from the new token?</td><td>b = 0.3</td></tr>
        <tr><td class="mono">C</td><td>What do I tell the next layer?</td><td>1, we look at h directly</td></tr>
      </table></div>
    </div>
    <p>A classic RNN puts an activation function around the update: h<sub>t</sub> = tanh(A·h<sub>t−1</sub> + B·x<sub>t</sub>). An SSM leaves it out. The update is then only multiplying and adding, which looks weaker and makes the fast calculation in section 6 possible. The activation functions are placed <b>between the layers</b> instead, so the whole network is not limited to straight lines.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">5 / Choosing what to remember</div>
    <h2>Train a memory that decides for itself</h2>
    <p>With a fixed a, every token fades at the same speed, whether it matters or not. <b>Mamba</b> calculates how much to keep and how much to write <b>from the token itself</b>. This is called a selective state space model.</p>
    <p>Here is a task that needs it. Each token has a value, +1 or −1, and some tokens carry a mark. The answer at every step is <b>the value of the last marked token</b>. Everything unmarked is a distraction. Both models start untrained and learn from the same examples.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="qx-step">One update</button>
        <button class="btn primary" id="qx-run">Run</button>
        <button class="btn" id="qx-reset">Reset</button>
        <button class="btn" id="qx-new">New test sequence</button>
        <div class="stats" id="qx-stats"></div>
      </div>
      <div class="th-scroll" id="qx-tab"></div>
      <div class="cols">
        <div class="panel"><h3>Loss</h3><svg class="loss" id="qx-loss" viewBox="0 0 400 150"></svg><div class="xkey"><span><i style="background:var(--accent)"></i>Selective state</span><span><i style="background:var(--neg)"></i>Fixed state</span></div></div>
        <div class="panel"><h3>What the selective model learned</h3><div class="formula" id="qx-w"></div><p id="qx-say"></p></div>
      </div>
    </div>
    <p>The fixed model has 5 weights and the selective one has 3, so size is not the reason. The fixed model can only add the mark to the state. It cannot use the mark to <b>decide</b> whether the value should be written. That decision is a multiplication between two parts of the input, and the gate provides it.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">6 / Fast training</div>
    <h2>A chain of steps that can be done in parallel</h2>
    <p>A state seems to force you to go one token at a time, which is slow on a graphics card that wants to do thousands of things at once. For an SSM there is a way out. One step has the form "multiply by A, add B". Two steps in a row have <b>the same form</b>, so they can be merged into one before the state is known:</p>
    <div class="card">
      <div class="formula">first (A₁, B₁), then (A₂, B₂)   =   ( A₂·A₁ ,  A₂·B₁ + B₂ )</div>
      <div class="controls"><label>Keep a <input type="range" id="qx-pa" min="0.1" max="0.9" step="0.1" value="0.5"><output id="qx-paO"></output></label><button class="btn primary" id="qx-pnext">Next round</button><button class="btn" id="qx-pnew">New inputs</button></div>
      <div class="th-scroll"><svg class="th-svg" id="qx-tree" viewBox="0 0 960 314" style="min-width:760px;max-width:1100px" role="img" aria-label="Eight steps merged in three rounds"></svg></div>
      <p id="qx-treeT"></p>
    </div>
    <p>Eight tokens need 3 rounds instead of 8 steps, and a million tokens need about 20. A little more work of the same kind gives the state at every position and not only at the end. With a tanh in the update, two steps cannot be merged like this. That is why classic RNNs are slow to train on long sequences.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">7 / In practice</div>
    <h2>Which one to use</h2>
    <p>When a transformer writes text it stores the keys and values of all earlier tokens, so its memory grows with every word. An SSM only carries its state along.</p>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th></th><th>RNN, LSTM, GRU</th><th>SSM, Mamba</th><th>Attention</th></tr>
      <tr><td>Training on N tokens</td><td>One after the other</td><td>In parallel, cost grows with N</td><td>In parallel, cost grows with N²</td></tr>
      <tr><td>Cost of one more token</td><td>Always the same</td><td>Always the same</td><td>Grows with the text so far</td></tr>
      <tr><td>Memory while writing</td><td>Fixed</td><td>Fixed</td><td>Grows with the text so far</td></tr>
      <tr><td>Quoting an exact earlier detail</td><td>Weak</td><td>Limited by the size of the state</td><td>Strong, everything is still there</td></tr>
      <tr><td>Good for</td><td>Small devices, short signals</td><td>Very long text, sound, DNA, sensor data</td><td>Most language models</td></tr>
    </table></div></div>
    <p>A fixed-size state cannot hold an unlimited past, so something is always lost. For this reason several models are <b>hybrids</b>: mostly Mamba layers with an attention layer now and then to look up exact details. Jamba is one example.</p>
    <h3>Check yourself</h3>
    <details class="qz"><summary>a = 0.5, b = 0.5, h starts at 0, and the inputs are 1, 0, 1. What is h?</summary><p>0.5, then 0.25, then 0.5 × 0.25 + 0.5 = 0.625.</p></details>
    <details class="qz"><summary>A gate is 0 for a certain token. What happens to the state?</summary><p>Nothing. The old state is kept completely and the token is ignored. With a gate of 1 the old state is replaced.</p></details>
    <details class="qz"><summary>Why can attention repeat a phone number from 10,000 tokens ago more reliably?</summary><p>The number is still stored and can be looked up directly. A state had to compress it together with everything that came later.</p></details>
  </div>
</section>

<!-- ==================== 10. MULTIMODAL / CLIP ==================== -->
<section role="tabpanel" class="xp" id="panel-multimodal" data-panel="multimodal" aria-labelledby="tab-multimodal" hidden>
  <div class="hero"><div><h1>Align words and pictures in one space</h1>
  <p class="lead">A multimodal model such as <b>CLIP</b> has two encoders, one for pictures and one for text. Both produce the same kind of list of numbers. Training makes a picture and its caption land close together, so you can compare a photo with a sentence.</p></div></div>

  <div class="sec">
    <div class="eyebrow">1 / One shared space</div>
    <h2>Compare anything by its direction</h2>
    <p>An ordinary classifier has a fixed list of answers. If "zebra" was not on the list, it can never say zebra. CLIP turns the question around: put the picture somewhere in a space, put <b>any text</b> in the same space, and measure how close they are.</p>
    <p>The list of numbers for one item is its <b>embedding</b>. Closeness is measured with <b>cosine similarity</b>, which looks only at the direction of two arrows and ignores their length. It is 1 for the same direction, 0 for a right angle and −1 for opposite directions.</p>
    <div class="card">
      <div class="controls">
        <label>Picture angle <input type="range" id="mx-a" min="0" max="360" step="5" value="35"><output id="mx-aO"></output></label>
        <label>Text angle <input type="range" id="mx-b" min="0" max="360" step="5" value="80"><output id="mx-bO"></output></label>
        <label>Text length <input type="range" id="mx-l" min="0.3" max="1.5" step="0.1" value="1.2"><output id="mx-lO"></output></label>
      </div>
      <div class="th-row">
        <svg class="th-svg" id="mx-cos" viewBox="0 0 300 300" style="width:300px;flex:none" role="img" aria-label="Two arrows and the angle between them"></svg>
        <div class="grow panel"><div class="formula" id="mx-calc"></div><p id="mx-say"></p></div>
      </div>
    </div>
    <p>We draw 2 numbers because that fits on a screen. Real CLIP models use 512 or more, which leaves room for very many separate directions.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">2 / The similarity matrix</div>
    <h2>Diagonal high, off-diagonal low</h2>
    <p>Take 4 pictures with their 4 captions and compare every picture with every caption. This gives a 4×4 table. The <b>diagonal</b> holds the matching pairs and should be high. All other cells are wrong pairs and should be low.</p>
    <p>The nice part is that nobody has to label the wrong pairs. Each caption in the group serves as a wrong answer for all the other pictures. This is called <b>contrastive learning</b>.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="mm-step">Train 1 step</button>
        <button class="btn primary" id="mm-run">Run</button>
        <button class="btn" id="mm-reset">Reset</button>
        <div class="stats" id="mm-stats"></div>
      </div>
      <div class="cols">
        <div class="panel">
          <h3>Image × text cosine similarity</h3>
          <div id="mm-mat" class="th-scroll"></div>
          <div class="formula" id="mm-cell"></div>
        </div>
        <div class="panel">
          <h3>Loss (contrastive)</h3>
          <svg class="loss" id="mm-loss" viewBox="0 0 400 150"></svg>
          <p class="small" id="mm-text"></p>
        </div>
      </div>
      <div class="formula">sim(i, j) = (img<sub>i</sub> · txt<sub>j</sub>) / (‖img<sub>i</sub>‖ ‖txt<sub>j</sub>‖)
loss      = cross-entropy pushing the diagonal (i == j) up and the rest of the row down</div>
    </div>
    <p>To keep this first version simple there are no encoders yet. The 8 lists of 4 numbers are moved directly. Click a cell to see its calculation. In section 4 the numbers come from networks that look at pixels and words.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">3 / The loss by hand</div>
    <h2>A multiple-choice question in both directions</h2>
    <p>Each row is a question: "Which of these captions belongs to this picture?" Each column asks the opposite: "Which picture belongs to this caption?" We multiply the similarities by a <b>scale</b>, turn them into odds with softmax, and look at the odds of the right answer. The loss is −log of those odds, averaged over all questions.</p>
    <div class="card">
      <div class="controls"><label>Scale <input type="range" id="mx-s" min="1" max="50" step="1" value="10"><output id="mx-sO"></output></label></div>
      <div class="xfigs" id="mx-loss"></div>
      <div class="formula" id="mx-lossF"></div>
      <p id="mx-lossT"></p>
    </div>
    <p>Why is a scale needed? A cosine is never larger than 1. Without scaling, even a perfect match gets poor odds, because softmax sees only small differences. With a very large scale only the most similar wrong answer matters. CLIP <b>learns</b> the scale during training. Papers often write it as a temperature, which is 1 divided by the scale.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">4 / Training two encoders</div>
    <h2>Pixels on one side, words on the other</h2>
    <p>Now the real thing in small. There are 5 shapes, each dark on light or light on dark, which gives 10 pictures with captions such as "dark square". New noise is added every time a picture is used.</p>
    <ol class="howto">
      <li><b>Picture encoder:</b> 25 pixels → 32 hidden → 8 numbers.</li>
      <li><b>Text encoder:</b> a table with 8 numbers for each of the 7 words. A caption is the sum of its words. Real models use a transformer here.</li>
      <li><b>Compare:</b> scale both to length 1 and calculate all similarities.</li>
      <li><b>Update both:</b> the blame flows into the picture network and into the word table at the same time.</li>
    </ol>
    <div class="card">
      <div class="controls">
        <button class="btn" id="mx-step">One update</button>
        <button class="btn primary" id="mx-run">Run</button>
        <button class="btn" id="mx-reset">Reset</button>
        <label><input type="checkbox" id="mx-hide"> Never show "light plus" in training</label>
        <div class="stats" id="mx-stats"></div>
      </div>
      <div class="cols xwide">
        <div class="panel"><h3>Similarity of every picture and caption</h3><div class="th-scroll" id="mx-mat"></div></div>
        <div class="panel"><h3>Loss</h3><svg class="loss" id="mx-lsvg" viewBox="0 0 400 150"></svg><p id="mx-note"></p></div>
      </div>
    </div>
    <p>Look at the cells away from the diagonal after training. Wrong pairs do not all end up equally far apart. Pairs that share a word, such as "dark square" and "light square", are often closer than pairs that share nothing. The space organizes itself.</p>
    <p>Then tick the box and train again. The model knows "light" from other pictures and "plus" from the dark one, and could in theory combine them. In our tests this small model did not manage it. It had no reason to place a picture it never saw. Real CLIP does better because it has seen an enormous variety, and unusual combinations are still a known weakness.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">5 / Using it</div>
    <h2>Classify and search without extra training</h2>
    <p>With the trained encoders two useful tools come for free. <b>Zero-shot classification:</b> write the possible answers as captions and take the closest one. <b>Search:</b> write a sentence and take the closest pictures. If you have not trained the model above, press the button first.</p>
    <div class="card">
      <div class="controls"><button class="btn primary" id="mx-quick">Train it now</button><span class="small" id="mx-ready"></span></div>
      <div class="cols">
        <div class="panel"><h3>Draw, and rank the captions</h3>
          <div class="controls"><label>Start from <select id="mx-dsel"></select></label><button class="btn" id="mx-inv">Invert</button></div>
          <div class="xfigs"><div id="mx-draw"></div><div style="flex:1 1 220px"><div class="xbar" id="mx-rank"></div></div></div>
          <p class="small">Click pixels to change them. Small mistakes in the drawing are usually fine.</p></div>
        <div class="panel"><h3>Pick a caption, and rank the pictures</h3>
          <div class="controls"><label>Caption <select id="mx-csel"></select></label></div>
          <div class="xfigs" id="mx-find"></div></div>
      </div>
    </div>
    <p>Note that the model always picks something, also for a scribble that fits no caption. The odds only compare the captions you offered. They do not say "none of these".</p>
  </div>

  <div class="sec">
    <div class="eyebrow">6 / In practice</div>
    <h2>What CLIP is used for, and its limits</h2>
    <p>The original CLIP was trained on 400 million pictures with captions from the internet, in groups of 32,768 pairs at a time. Large groups help, because every picture then has more than 32,000 wrong captions to be told apart from.</p>
    <ol class="howto">
      <li><b>Steering image generators.</b> The first Stable Diffusion versions use CLIP's text encoder to turn your prompt into numbers. The 7 input switches in the DIFFUSION-MODELS tab play the same role.</li>
      <li><b>Giving a language model eyes.</b> Models such as LLaVA take the output of a CLIP picture encoder, adapt it with a small network, and feed it to a language model as if it were words.</li>
      <li><b>Search and sorting.</b> Embeddings of millions of pictures can be stored once and compared with any new sentence very quickly.</li>
    </ol>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th>Weak at</th><th>Why</th></tr>
      <tr><td>Counting, "three cups"</td><td>Captions rarely depend on the exact number, so the loss hardly rewards it</td></tr>
      <tr><td>Who does what, "a dog chasing a man"</td><td>Spotting dog and man is often enough to find the right caption in a group</td></tr>
      <tr><td>Two captions that both fit</td><td>Pairs from the same group count as wrong even when they are fine</td></tr>
      <tr><td>Bias</td><td>It repeats the habits and prejudices of captions on the internet</td></tr>
    </table></div></div>
    <h3>Check yourself</h3>
    <details class="qz"><summary>Two arrows are [3, 4] and [6, 8]. What is their cosine similarity?</summary><p>1. The second is the first made twice as long, so the direction is the same. In numbers: (18 + 32) / (5 × 10) = 1.</p></details>
    <details class="qz"><summary>A group has 8 pairs. How many right and wrong pairs does the model learn from?</summary><p>8 right pairs on the diagonal and 8 × 8 − 8 = 56 wrong ones.</p></details>
    <details class="qz"><summary>How do you add a new class to a CLIP classifier?</summary><p>Write its name in a caption and encode it. No new training is needed, as long as the model knows the concept from its training data.</p></details>
  </div>
</section>

<!-- ==================== 11. MIXTURE OF EXPERTS ==================== -->
<section role="tabpanel" class="xp" id="panel-moe" data-panel="moe" aria-labelledby="tab-moe" hidden>
  <div class="hero"><div><h1>Route each token to a few experts</h1>
  <p class="lead">A <b>Mixture-of-Experts (MoE)</b> layer replaces one large network with several smaller <b>experts</b> and a <b>router</b> that picks a few of them for each token. The model can store much more, while the work per token stays small.</p></div></div>

  <div class="sec">
    <div class="eyebrow">1 / The idea</div>
    <h2>Big total capacity, small active compute</h2>
    <p>A transformer block has two parts: attention, which mixes information between tokens, and a <b>feed-forward network (FFN)</b>, which processes each token on its own. In large models the FFN usually holds most of the weights. In an ordinary model every token uses all of them. A comma gets as much calculation as a difficult technical term.</p>
    <p>An MoE layer keeps several copies of the FFN, each with its own weights, and uses only the best <b>k</b> for each token. Choose the numbers and compare what is stored with what is used.</p>
    <div class="card">
      <div class="controls">
        <label>Token size d <select id="ox-d"><option>1024</option><option selected>4096</option></select></label>
        <label>Experts <input type="range" id="ox-e" min="1" max="64" value="8"><output id="ox-eO"></output></label>
        <label>Used per token, k <select id="ox-k"><option>1</option><option selected>2</option><option>4</option></select></label>
      </div>
      <div class="xbar" id="ox-bars"></div>
      <div class="formula" id="ox-calc"></div>
      <p id="ox-say"></p>
    </div>
    <p><b>It saves calculation and not memory.</b> The router may pick any expert for the next token, so all of them have to be loaded and ready.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">2 / The router</div>
    <h2>Score, choose, mix</h2>
    <p>The router is a very small layer: one row of weights per expert. It gives each expert a score, softmax turns the scores into shares, and only the largest k are kept. Their shares are then scaled up so that they add up to 100% again.</p>
    <div class="card">
      <div class="controls">
        <label>Token
          <select id="moe-tok">
            <option value="0">dog (noun)</option>
            <option value="1">cat (noun)</option>
            <option value="2">see (verb)</option>
            <option value="3">like (verb)</option>
            <option value="4">big (adj)</option>
            <option value="5">happy (adj)</option>
          </select>
        </label>
        <label>Top-k <select id="moe-k"><option value="1">1</option><option value="2" selected>2</option><option value="4">4 (all of them)</option></select></label>
        <button class="btn primary" id="moe-route">Re-route with noise</button>
      </div>
      <div id="moe-bars" style="display:grid;gap:10px"></div>
      <p class="phtext" id="moe-text"></p>
      <div class="th-scroll" id="moe-calc"></div>
      <div class="formula">share = softmax( W<sub>gate</sub> · x )          keep the k largest, divide them by their sum → g
y     = Σ<sub>e in top-k</sub> g<sub>e</sub> · Expert<sub>e</sub>(x)</div>
    </div>
    <p>The scores in this demo are written by hand to make the idea clear. In a trained model nobody assigns subjects. The experts divide the work in whatever way lowers the loss, and it is often about word endings, punctuation or position rather than topics a person would name.</p>
    <p><b>Why add noise?</b> During training a little randomness in the scores lets an expert that is never chosen get a turn now and then. Press the button a few times and watch the second place change. The first place is a clear winner and rarely moves.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">3 / A whole sentence</div>
    <h2>Tokens queue up for popular experts</h2>
    <p>A graphics card works on many tokens at once, and each expert needs room reserved for its share. This room is the <b>capacity</b>. If too many tokens choose the same expert, the extra ones are not processed by it. They skip that expert, and only the shortcut around the layer carries them on.</p>
    <div class="card">
      <div class="controls">
        <label>Sentence <select id="ox-sent"><option value="0 2 1 3 4 5 0 2">mixed: dog see cat like big happy dog see</option><option value="0 1 0 1 0 2 1 0">mostly nouns: dog cat dog cat dog see cat dog</option><option value="4 5 4 5 4 0 5 4">mostly adjectives: big happy big happy big dog happy big</option></select></label>
        <label>Capacity factor <input type="range" id="ox-cap" min="1" max="4" step="0.5" value="1.5"><output id="ox-capO"></output></label>
      </div>
      <div class="th-scroll" id="ox-route"></div>
      <div class="formula" id="ox-capF"></div>
      <p id="ox-capT"></p>
    </div>
    <p>A higher capacity factor drops fewer tokens and leaves more reserved room empty. The better solution is a router that spreads tokens more evenly, and that has to be learned.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">4 / Load balancing</div>
    <h2>The rich get richer</h2>
    <p>Left alone, a router tends to pick favorites. An expert that is slightly better at the start gets more tokens, learns from them, and gets even better. The others are never chosen, so they never learn. They become <b>dead experts</b>: weights you pay for and never use.</p>
    <p>The usual cure is a second loss that is small when the load is even. For each expert take the part of tokens it received, f, and its average share from the router, P. Multiply them, add them up, and multiply by the number of experts:</p>
    <div class="card">
      <div class="formula">balance loss = E · Σ<sub>e</sub> f<sub>e</sub> · P<sub>e</sub>            total loss = task loss + λ · balance loss</div>
      <div class="th-scroll"><table class="th-tab">
        <tr><th>Load of 4 experts (take f = P)</th><th>Calculation</th><th>Balance loss</th></tr>
        <tr class="on"><td class="mono">25%, 25%, 25%, 25%</td><td class="mono">4 · (4 · 0.25²)</td><td class="mono">1.00, the lowest</td></tr>
        <tr><td class="mono">40%, 30%, 20%, 10%</td><td class="mono">4 · (0.16 + 0.09 + 0.04 + 0.01)</td><td class="mono">1.20</td></tr>
        <tr><td class="mono">70%, 10%, 10%, 10%</td><td class="mono">4 · (0.49 + 0.01 + 0.01 + 0.01)</td><td class="mono">2.08</td></tr>
        <tr><td class="mono">100%, 0%, 0%, 0%</td><td class="mono">4 · 1</td><td class="mono">4.00, the highest</td></tr>
      </table></div>
    </div>
    <p>The factor λ is small. Its job is to keep every expert alive. If it is too large, the router spreads tokens evenly even when one expert is clearly the right one.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">5 / Training</div>
    <h2>Watch the experts divide the work</h2>
    <p>Each expert here is as simple as possible: a straight line. The task is to follow a zigzag curve, which no single straight line can do. The router sees the position x and picks 2 of the 4 experts. Nobody tells it who should do what.</p>
    <p>The router starts with a strong preference for experts 1 and 2. Run it <b>without</b> the balance loss first, then reset and run it with the box ticked.</p>
    <div class="card">
      <div class="controls">
        <button class="btn" id="ox-step">10 updates</button>
        <button class="btn primary" id="ox-run">Run</button>
        <button class="btn" id="ox-reset">Reset</button>
        <label><input type="checkbox" id="ox-lam"> Use the balance loss (λ = 0.1)</label>
        <div class="stats" id="ox-stats"></div>
      </div>
      <div class="cols">
        <div class="panel">
          <h3>Target curve and the model's answer</h3>
          <svg class="loss" id="ox-fit" viewBox="0 0 400 200" role="img" aria-label="Target curve, model answer and the four expert lines"></svg>
          <p class="small">Wide gray line: target. White line: the model. Dashed lines: the experts in use.</p>
          <h3>Who is chosen at each position</h3>
          <svg class="loss" id="ox-gate" viewBox="0 0 400 90" role="img" aria-label="Share of each expert at every position"></svg>
          <div class="xkey" id="ox-key"></div>
        </div>
        <div class="panel">
          <h3>Load of each expert</h3><div class="xbar" id="ox-load"></div>
          <h3>Task loss</h3><svg class="loss" id="ox-loss" viewBox="0 0 400 150"></svg>
          <p id="ox-note"></p>
        </div>
      </div>
    </div>
    <p>Each expert becomes a specialist for a part of the curve, and where two shares meet, the model blends from one line to the next. Without the balance loss, one expert often ends up with almost no work. It differs from run to run, because the random start is different. In this small task three experts can be enough for a good answer. In a large model every dead expert is wasted memory.</p>
  </div>

  <div class="sec">
    <div class="eyebrow">6 / In practice</div>
    <h2>Models that work this way</h2>
    <div class="card"><div class="th-scroll"><table class="th-tab">
      <tr><th>Model</th><th>Experts</th><th>Stored weights</th><th>Used per token</th></tr>
      <tr><td>Switch Transformer</td><td>Many, k = 1</td><td>Up to 1.6 trillion</td><td>One expert per layer</td></tr>
      <tr><td>Mixtral 8x7B</td><td>8 per layer, k = 2</td><td>About 47 billion</td><td>About 13 billion</td></tr>
      <tr><td>DeepSeek-V3</td><td>256 small ones per layer, k = 8, plus 1 that is always used</td><td>671 billion</td><td>About 37 billion</td></tr>
    </table></div></div>
    <ol class="howto">
      <li><b>"8x7B" is not 8 × 7 = 56 billion.</b> Only the feed-forward parts exist 8 times. Attention and the word table are shared.</li>
      <li><b>The choice is made per token and per layer.</b> One sentence uses many different combinations of experts. There is no single "math expert" that answers math questions.</li>
      <li><b>Many small experts</b> allow finer combinations than a few large ones. A shared expert that always runs takes care of the common knowledge, so the others do not all have to learn it.</li>
      <li><b>The price.</b> The model needs a lot of memory, experts on different cards have to exchange tokens, and training is harder to keep stable.</li>
    </ol>
    <h3>Check yourself</h3>
    <details class="qz"><summary>A layer has 16 experts and k = 2. Which part of the expert weights does one token use?</summary><p>2 of 16, which is 12.5%. All 16 still have to be in memory.</p></details>
    <details class="qz"><summary>The router's shares are 50%, 30%, 15% and 5%, and k = 2. What are the final shares?</summary><p>50 / 80 = 62.5% and 30 / 80 = 37.5%. The other two experts are not run at all.</p></details>
    <details class="qz"><summary>Why can an expert that is never chosen not improve?</summary><p>It produces no output, so it gets no blame and its weights are not updated. Noise in the router or a balance loss gives it a chance.</p></details>
  </div>
</section>
</main>

<footer class="statusbar">
  <div class="sb-links">
    <span>a program by O-Marius Chincisan, Gemini &amp; Claude</span>
    <span>A subdomain of <a href="https://ghitara.com/" target="_blank" rel="noopener noreferrer">ghitara.com</a></span>
    <a href="https://github.com/circinusX1/ghitara.com" target="_blank" rel="noopener noreferrer">GitHub</a>
    <a href="https://lastsongs.podzone.org/" target="_blank" rel="noopener noreferrer">Last Songs</a>
    <a href="https://top20.podzone.org/" target="_blank" rel="noopener noreferrer">Top 20</a>
    <span id="visitors" hidden>Visitors: <b></b></span>
  </div>
  <div class="sb-pay">
    <a href="https://www.paypal.com/paypalme/ghitara106" target="_blank" rel="noopener noreferrer">PayPal.Me</a>
    <a href="https://www.paypal.com/ncp/payment/UY6RJK9AQ6HVC" target="_blank" rel="noopener noreferrer">Pay with PayPal</a>
  </div>
</footer>

<script>
(function(){
'use strict';
var $=function(s,r){return (r||document).querySelector(s)};
var $$=function(s,r){return Array.prototype.slice.call((r||document).querySelectorAll(s))};

// ==== NN CORE ====
var NAMES=['square','x','minus','plus','white','black','dot'];
var ROWS={
  square:['11111','10001','10001','10001','11111'],
  x:['10001','01010','00100','01010','10001'],
  minus:['00000','00000','11111','00000','00000'],
  plus:['00100','00100','11111','00100','00100'],
  white:['00000','00000','00000','00000','00000'],
  black:['11111','11111','11111','11111','11111'],
  dot:['00000','00000','00100','00000','00000']
};
var PAT=NAMES.map(function(n){return ROWS[n].join('').split('').map(Number)});
var NI=7,NH=12,NO=25;
function rng(a){return function(){a|=0;a=a+0x6D2B79F5|0;var t=Math.imul(a^a>>>15,1|a);t=t+Math.imul(t^t>>>7,61|t)^t;return((t^t>>>14)>>>0)/4294967296}}
function makeNet(seed){
  var r=rng(seed);
  var gauss=function(){var u=0,v;while(!u)u=r();v=r();return Math.sqrt(-2*Math.log(u))*Math.cos(2*Math.PI*v)};
  var net={W1:new Float64Array(NH*NI),b1:new Float64Array(NH),W2:new Float64Array(NO*NH),b2:new Float64Array(NO),d1:new Float64Array(NH*NI),d2:new Float64Array(NO*NH)};
  for(var i=0;i<net.W1.length;i++)net.W1[i]=gauss()*0.5;
  for(var k=0;k<net.W2.length;k++)net.W2[k]=gauss()*0.5;
  return net;
}
function forward(net,c,noise){
  var h=new Float64Array(NH),z=new Float64Array(NO),p=new Float64Array(NO);
  for(var j=0;j<NH;j++)h[j]=Math.tanh(net.W1[j*NI+c]+net.b1[j]);
  for(var o=0;o<NO;o++){
    var s=net.b2[o];
    for(var j2=0;j2<NH;j2++)s+=net.W2[o*NH+j2]*h[j2];
    if(noise)s+=noise[o];
    z[o]=s;p[o]=1/(1+Math.exp(-s));
  }
  return {h:h,z:z,p:p};
}
function trainStep(net,c,lr){
  var f=forward(net,c),t=PAT[c],dz=new Float64Array(NO),dh=new Float64Array(NH),loss=0,o,j;
  for(o=0;o<NO;o++){
    var p=Math.min(1-1e-7,Math.max(1e-7,f.p[o]));
    loss-=t[o]*Math.log(p)+(1-t[o])*Math.log(1-p);
    dz[o]=f.p[o]-t[o];
  }
  loss/=NO;
  net.d1.fill(0);net.d2.fill(0);
  for(o=0;o<NO;o++)for(j=0;j<NH;j++)dh[j]+=net.W2[o*NH+j]*dz[o];
  for(o=0;o<NO;o++){
    for(j=0;j<NH;j++){var d=-lr*dz[o]*f.h[j];net.W2[o*NH+j]+=d;net.d2[o*NH+j]=d}
    net.b2[o]-=lr*dz[o];
  }
  for(j=0;j<NH;j++){
    var g=dh[j]*(1-f.h[j]*f.h[j]),dd=-lr*g;
    net.W1[j*NI+c]+=dd;net.d1[j*NI+c]=dd;net.b1[j]+=dd;
  }
  return {h:f.h,z:f.z,p:f.p,loss:loss};
}
// ==== END NN CORE ====

/* ---------- helpers ---------- */
function shuffle(a){for(var i=a.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1));var t=a[i];a[i]=a[j];a[j]=t}return a}
function randn(){var u=0,v;while(!u)u=Math.random();v=Math.random();return Math.sqrt(-2*Math.log(u))*Math.cos(2*Math.PI*v)}
function gray(p){p=Math.max(0,Math.min(1,p));return 'rgb('+Math.round(247-p*234)+','+Math.round(247-p*233)+','+Math.round(245-p*228)+')'}
function mkBm(el){el.innerHTML='';for(var i=0;i<25;i++){var c=document.createElement('i');c.dataset.i=i;el.appendChild(c)}return el}
function paintBm(el,arr){var cs=el.children;for(var i=0;i<25;i++){cs[i].className='';cs[i].style.background=gray(arr[i])}}
function placeholder(el,cls){var cs=el.children;for(var i=0;i<25;i++){cs[i].className=cls||'ph';cs[i].style.background=''}}
function renderBits(el,arr){
  el.innerHTML='';
  for(var g=0;g<5;g++){
    var grp=document.createElement('div');grp.className='bgrp';
    for(var k=0;k<5;k++){var i=g*5+k;var b=document.createElement('span');b.className='bit '+(arr[i]?'on':'off');b.dataset.i=i;b.textContent=arr[i]?'1':'0';grp.appendChild(b)}
    el.appendChild(grp);
  }
}
function bitStr(arr){return arr.join('')}
function themeColors(){
  var cs=getComputedStyle(document.documentElement);
  var g=function(n){return cs.getPropertyValue(n).trim()};
  return {fg:g('--fg'),muted:g('--muted'),line:g('--line'),accent:g('--accent'),neg:g('--neg'),good:g('--good'),surface:g('--surface')};
}
function rgba(hex,a){
  hex=hex.replace('#','');if(hex.length===3)hex=hex.split('').map(function(x){return x+x}).join('');
  var n=parseInt(hex,16);return 'rgba('+(n>>16&255)+','+(n>>8&255)+','+(n&255)+','+a+')';
}

window.DemoKit={$:$,$$:$$,PAT:PAT,NAMES:NAMES,rng:rng,gray:gray,mkBm:mkBm,paintBm:paintBm,placeholder:placeholder,renderBits:renderBits,shuffle:shuffle,randn:randn};

/* ---------- tabs ---------- */
var tabs=$$('[role=tab]'),panels=$$('[role=tabpanel]');
function showTab(){
  var id=(location.hash||'').slice(1);
  if(!tabs.some(function(t){return t.dataset.tab===id}))id=tabs[0].dataset.tab;
  tabs.forEach(function(t){t.setAttribute('aria-selected',String(t.dataset.tab===id))});
  panels.forEach(function(p){p.hidden=p.dataset.panel!==id});
}
tabs.forEach(function(t){t.addEventListener('click',function(){location.hash=t.dataset.tab})});
window.addEventListener('hashchange',showTab);showTab();

/* ---------- 1. bitmap editor ---------- */
var ed={bits:PAT[0].slice()};
var editor=mkBm($('#editor'));
function edPaint(){
  for(var i=0;i<25;i++)editor.children[i].style.background=ed.bits[i]?'var(--pix-on)':'var(--pix-off)';
  renderBits($('#edBits'),ed.bits);
  $('#edStr').textContent=bitStr(ed.bits);
  var m=-1;for(var c=0;c<7;c++)if(bitStr(PAT[c])===bitStr(ed.bits))m=c;
  $('#edVerdict').innerHTML=m>=0?'This is our <b>'+NAMES[m]+'</b>.':'Not one of our seven pictures.';
}
editor.classList.add('edit');
var painting=false,paintVal=1;
function cellAt(x,y){var e=document.elementFromPoint(x,y);return e&&e.parentNode===editor?+e.dataset.i:null}
editor.addEventListener('pointerdown',function(e){
  var i=cellAt(e.clientX,e.clientY);if(i===null)return;
  e.preventDefault();painting=true;paintVal=ed.bits[i]?0:1;ed.bits[i]=paintVal;
  try{editor.setPointerCapture(e.pointerId)}catch(_){}
  edPaint();
});
editor.addEventListener('pointermove',function(e){
  if(!painting)return;var i=cellAt(e.clientX,e.clientY);
  if(i!==null&&ed.bits[i]!==paintVal){ed.bits[i]=paintVal;edPaint()}
});
['pointerup','pointercancel'].forEach(function(n){editor.addEventListener(n,function(){painting=false})});
function hot(i,on){
  var c=editor.children[i];if(c)c.classList.toggle('hot',on);
  var b=$('#edBits .bit[data-i="'+i+'"]');if(b)b.classList.toggle('hot',on);
}
editor.addEventListener('mouseover',function(e){if(e.target.dataset&&e.target.dataset.i!==undefined)hot(+e.target.dataset.i,true)});
editor.addEventListener('mouseout',function(e){if(e.target.dataset&&e.target.dataset.i!==undefined)hot(+e.target.dataset.i,false)});
$('#edBits').addEventListener('mouseover',function(e){if(e.target.dataset&&e.target.dataset.i!==undefined)hot(+e.target.dataset.i,true)});
$('#edBits').addEventListener('mouseout',function(e){if(e.target.dataset&&e.target.dataset.i!==undefined)hot(+e.target.dataset.i,false)});
$('#edClear').addEventListener('click',function(){ed.bits=new Array(25).fill(0);edPaint()});
$('#edInvert').addEventListener('click',function(){ed.bits=ed.bits.map(function(b){return 1-b});edPaint()});
edPaint();

/* ---------- 2. world tiles ---------- */
var tilesEl=$('#tiles');
NAMES.forEach(function(n,c){
  var b=document.createElement('button');b.className='tile';b.type='button';
  b.innerHTML='<span class="nm"></span><div class="bm"></div><code></code>';
  b.querySelector('.nm').textContent=n;
  var bm=mkBm(b.querySelector('.bm'));
  for(var i=0;i<25;i++)bm.children[i].style.background=PAT[c][i]?'var(--pix-on)':'var(--pix-off)';
  b.querySelector('code').textContent=bitStr(PAT[c]);
  b.addEventListener('click',function(){ed.bits=PAT[c].slice();edPaint();$('#s-bitmap').scrollIntoView({behavior:'smooth',block:'start'})});
  tilesEl.appendChild(b);
});

/* ---------- 3. training ---------- */
$('#idRows').innerHTML=NAMES.map(function(n,c){
  return '<tr><td>'+n+'</td><td>'+c+'</td><td>'+NAMES.map(function(_,i){return i===c?'<b>1</b>':'0'}).join(' ')+'</td></tr>';
}).join('');
var T={net:null,seed:7,epoch:0,queue:shuffle([0,1,2,3,4,5,6]),qi:0,epochLoss:0,hist:[],cur:0,phase:0,mode:'idle',view:null,errLoss:null,
  running:false,lr:0.1,speed:'normal',lastT:0,doneFlag:false,flash:null,converged:false};
T.net=makeNet(T.seed);
var bmTarget=mkBm($('#bmTarget')),bmDrawn=mkBm($('#bmDrawn')),bmErr=mkBm($('#bmErr'));
var minis=$('#minis'),miniBms=[];
NAMES.forEach(function(n){
  var f=document.createElement('figure'),b=document.createElement('div');b.className='bm sm';mkBm(b);
  var cap=document.createElement('figcaption');cap.textContent=n;f.appendChild(b);f.appendChild(cap);minis.appendChild(f);miniBms.push(b);
});

function processExample(c){
  var r=trainStep(T.net,c,T.lr);
  T.epochLoss+=r.loss;T.cur=c;T.view={c:c,p:r.p,h:r.h};T.errLoss=r.loss;
  T.flash={t0:performance.now(),d1:Float64Array.from(T.net.d1),d2:Float64Array.from(T.net.d2)};
  var m1=0,m2=0,i;for(i=0;i<T.flash.d1.length;i++)m1=Math.max(m1,Math.abs(T.flash.d1[i]));for(i=0;i<T.flash.d2.length;i++)m2=Math.max(m2,Math.abs(T.flash.d2[i]));
  T.flash.m1=m1||1e-9;T.flash.m2=m2||1e-9;
  T.qi++;
  if(T.qi>=7){T.hist.push(T.epochLoss/7);T.epoch++;T.epochLoss=0;T.qi=0;T.queue=shuffle([0,1,2,3,4,5,6])}
}
function nextC(){return T.queue[T.qi]}

var PHTEXT={
  0:'Step walks through one training example slowly. Run trains continuously.',
  1:function(){return 'Pick an example. This time the request is "'+NAMES[T.cur]+'". Its target picture is on the left. The network has not tried yet.'},
  2:function(){return 'Draw. The network turns the request "'+NAMES[T.cur]+'" into 25 darkness values. Grey means it is unsure, which is all it can be at the start.'},
  3:function(){return 'Compare. Error is drawn minus target for every pixel. The loss for this one example is '+(T.errLoss===null?'':T.errLoss.toFixed(3))+'.'},
  4:function(){return T.mode==='run'?'Running. The panels show the latest example. The row of small pictures shows what the network draws for each request right now.':'Nudge. Backpropagation moved 349 of the 421 numbers a small step to shrink that error. The green flashes in the diagram show the changes. Next Step picks a new example.'}
};
function renderStep(){
  var ph=T.phase,c=T.cur;
  $$('#phases li').forEach(function(li){li.classList.toggle('on',+li.dataset.p===ph)});
  var t=PHTEXT[ph];$('#phtext').textContent=typeof t==='function'?t():t;
  $('#exName').textContent=ph>=1?'Example: '+NAMES[c]:'One training example';
  if(ph>=1)paintBm(bmTarget,PAT[c]);else placeholder(bmTarget);
  if(ph>=2&&T.view){paintBm(bmDrawn,T.view.p)}else placeholder(bmDrawn);
  if(ph>=3&&T.view){
    for(var i=0;i<25;i++){
      var e=T.view.p[i]-PAT[c][i],a=Math.round(Math.min(1,Math.abs(e))*100);
      bmErr.children[i].className='';
      bmErr.children[i].style.background='color-mix(in srgb, var('+(e>0?'--neg':'--accent')+') '+a+'%, var(--surface))';
    }
  }else placeholder(bmErr);
}
function renderStats(){
  var last=T.hist.length?T.hist[T.hist.length-1].toFixed(3):'–';
  $('#stats').innerHTML='epoch <b>'+T.epoch+'</b> · example <b>'+T.qi+'/7</b> · loss <b>'+last+'</b>'+(T.converged?' · <span style="color:var(--good)">trained</span>':'');
  $('#btnRun').textContent=T.running?'Pause':'Run';
  $('#untrained').classList.toggle('show',T.epoch<15);
}
function renderMinis(){for(var c=0;c<7;c++)paintBm(miniBms[c],forward(T.net,c).p)}
function renderLoss(){
  var W=400,H=150,L=34,R=8,Tm=8,B=22,svg=$('#loss'),h=T.hist,n=h.length;
  var yMin=-3,yMax=0;
  var Y=function(v){return Tm+(1-(Math.log10(Math.max(0.001,Math.min(1,v)))-yMin)/(yMax-yMin))*(H-Tm-B)};
  var out='';
  [1,0.1,0.01,0.001].forEach(function(v){var y=Y(v);out+='<line class="gl" x1="'+L+'" x2="'+(W-R)+'" y1="'+y+'" y2="'+y+'"/><text x="'+(L-5)+'" y="'+(y+3)+'" text-anchor="end">'+v+'</text>'});
  if(n<1){out+='<text x="'+(W/2)+'" y="'+(H/2)+'" text-anchor="middle">Press Run or Step. The curve appears here.</text>'}
  else{
    var step=Math.max(1,Math.ceil(n/300)),pts=[],X=function(i){return L+(n<2?0:i/(n-1))*(W-L-R)};
    for(var i=0;i<n;i+=step)pts.push(X(i).toFixed(1)+','+Y(h[i]).toFixed(1));
    if((n-1)%step!==0)pts.push(X(n-1).toFixed(1)+','+Y(h[n-1]).toFixed(1));
    out+='<polyline class="ln" points="'+pts.join(' ')+'"/><circle cx="'+X(n-1)+'" cy="'+Y(h[n-1])+'" r="3"/>';
    out+='<text x="'+L+'" y="'+(H-6)+'">epoch 1</text><text x="'+(W-R)+'" y="'+(H-6)+'" text-anchor="end">epoch '+n+'</text>';
  }
  svg.innerHTML=out;
}

/* network diagram */
var cv=$('#net'),ctx=cv.getContext('2d'),LW=480,LH=300,cscale=1,dpr=1;
function fitCanvas(){
  var w=cv.clientWidth||LW;dpr=window.devicePixelRatio||1;cscale=w/LW;
  cv.width=Math.round(w*dpr);cv.height=Math.round(w*LH/LW*dpr);cv.style.height=(w*LH/LW)+'px';
}
var inX=74,hidX=240,outX0=372,outDX=22;
function inY(i){return 34+i*37}
function hidY(j){return 32+j*22.5}
function outP(o){return [outX0+(o%5)*outDX,106+Math.floor(o/5)*outDX]}
function drawNet(){
  ctx.setTransform(dpr*cscale,0,0,dpr*cscale,0,0);ctx.clearRect(0,0,LW,LH);
  var C=themeColors(),net=T.net,c=T.cur,i,j,o,m1=1e-9,m2=1e-9;
  for(i=0;i<net.W1.length;i++)m1=Math.max(m1,Math.abs(net.W1[i]));
  for(i=0;i<net.W2.length;i++)m2=Math.max(m2,Math.abs(net.W2[i]));
  var showAct=T.phase!==1,f=forward(net,c);
  ctx.lineCap='round';
  for(j=0;j<NH;j++)for(i=0;i<NI;i++){
    var w=net.W1[j*NI+i],a=Math.min(1,Math.abs(w)/m1),sel=i===c;
    ctx.strokeStyle=rgba(w>=0?C.accent:C.neg,sel?0.2+0.7*a:0.03+0.12*a);ctx.lineWidth=sel?0.6+1.8*a:0.6;
    ctx.beginPath();ctx.moveTo(inX,inY(i));ctx.lineTo(hidX,hidY(j));ctx.stroke();
  }
  for(o=0;o<NO;o++){var op=outP(o);for(j=0;j<NH;j++){
    var w2=net.W2[o*NH+j],a2=Math.min(1,Math.abs(w2)/m2);
    ctx.strokeStyle=rgba(w2>=0?C.accent:C.neg,0.02+0.3*a2);ctx.lineWidth=0.5+0.9*a2;
    ctx.beginPath();ctx.moveTo(hidX,hidY(j));ctx.lineTo(op[0],op[1]);ctx.stroke();
  }}
  var fl=T.flash,age=fl?performance.now()-fl.t0:1e9;
  if(fl&&age<1000&&!matchMedia('(prefers-reduced-motion: reduce)').matches&&T.phase!==3&&T.phase!==2){
    var fa=1-age/1000;
    for(j=0;j<NH;j++)for(i=0;i<NI;i++){var d=Math.abs(fl.d1[j*NI+i])/fl.m1;if(d>0.2){ctx.strokeStyle=rgba(C.good,fa*Math.min(1,d));ctx.lineWidth=2.2;ctx.beginPath();ctx.moveTo(inX,inY(i));ctx.lineTo(hidX,hidY(j));ctx.stroke()}}
    for(o=0;o<NO;o++){var q=outP(o);for(j=0;j<NH;j++){var d2=Math.abs(fl.d2[o*NH+j])/fl.m2;if(d2>0.3){ctx.strokeStyle=rgba(C.good,fa*Math.min(1,d2)*0.8);ctx.lineWidth=1.6;ctx.beginPath();ctx.moveTo(hidX,hidY(j));ctx.lineTo(q[0],q[1]);ctx.stroke()}}}
  }
  ctx.font='11.5px "IBM Plex Sans",system-ui,sans-serif';ctx.textBaseline='middle';
  for(i=0;i<NI;i++){
    var on=i===c;
    ctx.beginPath();ctx.arc(inX,inY(i),6.5,0,7);ctx.fillStyle=on?C.accent:C.surface;ctx.fill();ctx.strokeStyle=on?C.accent:C.muted;ctx.lineWidth=1;ctx.stroke();
    ctx.fillStyle=on?C.fg:C.muted;ctx.textAlign='right';ctx.fillText(NAMES[i],inX-13,inY(i));
  }
  for(j=0;j<NH;j++){
    var hv=showAct?f.h[j]:0,al=Math.min(1,Math.abs(hv));
    ctx.beginPath();ctx.arc(hidX,hidY(j),6.5,0,7);ctx.fillStyle=C.surface;ctx.fill();
    ctx.fillStyle=rgba(hv>=0?C.accent:C.neg,0.15+0.85*al);if(showAct)ctx.fill();
    ctx.strokeStyle=C.muted;ctx.lineWidth=1;ctx.stroke();
  }
  for(o=0;o<NO;o++){
    var pp=outP(o);ctx.beginPath();ctx.rect(pp[0]-8.5,pp[1]-8.5,17,17);
    ctx.fillStyle=showAct?gray(f.p[o]):C.surface;ctx.fill();ctx.strokeStyle=C.muted;ctx.lineWidth=.8;ctx.stroke();
  }
  ctx.fillStyle=C.muted;ctx.font='500 10.5px "IBM Plex Mono",ui-monospace,monospace';ctx.textAlign='center';
  ctx.fillText('REQUEST',inX-26,10);ctx.fillText('HIDDEN (12)',hidX,10);ctx.fillText('PICTURE (5×5)',outX0+44,10);
}
function flashing(){return T.flash&&performance.now()-T.flash.t0<1000}
function renderAll(){renderStep();renderStats();renderMinis();renderLoss();drawNet()}

var raf=0;
function kick(){if(!raf)raf=requestAnimationFrame(loop)}
function runBatch(k){for(var i=0;i<k;i++)processExample(nextC());T.phase=4;T.mode='run'}
function loop(ts){
  raf=0;
  if(T.running){
    if(T.speed==='slow'){if(ts-T.lastT>=110){T.lastT=ts;runBatch(1)}}
    else runBatch(T.speed==='fast'?21:3);
    if(!T.doneFlag&&T.hist.length&&T.hist[T.hist.length-1]<0.01){T.doneFlag=true;T.converged=true;T.running=false}
    renderAll();
  }else{renderStats();drawNet()}
  if(T.running||flashing())kick();
}
$('#btnRun').addEventListener('click',function(){
  T.running=!T.running;T.lastT=0;if(T.running){T.mode='run'}
  renderAll();kick();
});
$('#btnStep').addEventListener('click',function(){
  T.running=false;T.mode='step';
  if(T.phase===4||T.phase===0)T.phase=1;else T.phase++;
  if(T.phase===1){T.cur=nextC();T.view=null;T.errLoss=null}
  else if(T.phase===2){var f=forward(T.net,T.cur);T.view={c:T.cur,p:f.p,h:f.h}}
  else if(T.phase===3){var t=PAT[T.cur],l=0;for(var i=0;i<NO;i++){var p=Math.min(1-1e-7,Math.max(1e-7,T.view.p[i]));l-=t[i]*Math.log(p)+(1-t[i])*Math.log(1-p)}T.errLoss=l/NO}
  else if(T.phase===4){processExample(T.cur);T.phase=4;T.mode='step'}
  if(!T.doneFlag&&T.hist.length&&T.hist[T.hist.length-1]<0.01){T.doneFlag=true;T.converged=true}
  renderAll();kick();
});
$('#btnReset').addEventListener('click',function(){
  T.running=false;T.seed=Math.floor(Math.random()*100000)+1;T.net=makeNet(T.seed);T.epoch=0;T.queue=shuffle([0,1,2,3,4,5,6]);T.qi=0;T.epochLoss=0;
  T.hist=[];T.cur=0;T.phase=0;T.mode='idle';T.view=null;T.errLoss=null;T.doneFlag=false;T.converged=false;T.flash=null;
  renderAll();
});
$('#speed').addEventListener('change',function(e){T.speed=e.target.value});
$('#lr').addEventListener('input',function(e){T.lr=+e.target.value;$('#lrOut').textContent=T.lr.toFixed(2)});
if(window.ResizeObserver)new ResizeObserver(function(){fitCanvas();drawNet()}).observe(cv.parentNode);
window.addEventListener('resize',function(){fitCanvas();drawNet()});
try{matchMedia('(prefers-color-scheme: dark)').addEventListener('change',function(){drawNet()})}catch(_){}
new MutationObserver(function(){drawNet()}).observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']});
fitCanvas();renderAll();

/* ---------- 4. generation ---------- */
var G={c:null,mode:'auto',stage:-1,f:null,timer:0};
var classSeg=$('#classSeg');
NAMES.forEach(function(n,c){
  var b=document.createElement('button');b.type='button';b.className='chip';b.setAttribute('aria-pressed','false');
  var bm=document.createElement('div');bm.className='bm xs';mkBm(bm);
  for(var i=0;i<25;i++)bm.children[i].style.background=PAT[c][i]?'var(--pix-on)':'var(--pix-off)';
  b.appendChild(bm);b.appendChild(document.createTextNode(n));
  b.addEventListener('click',function(){startGen(c)});
  classSeg.appendChild(b);
});
var inList=$('#inList');
NAMES.forEach(function(n){var li=document.createElement('li');li.className='in';li.innerHTML='<span></span><b></b>';li.firstChild.textContent=n;inList.appendChild(li)});
var hidList=$('#hidList'),hrows=[];
for(var jj=0;jj<NH;jj++){
  var row=document.createElement('div');row.className='hrow';
  row.innerHTML='<span>h'+(jj+1)+'</span><div class="htrack"><div class="hbar"></div></div><span class="hv">·</span>';
  hidList.appendChild(row);hrows.push(row);
}
var outBm=mkBm($('#outBm')),resBm=mkBm($('#resBm'));
var LAST=6;
function startGen(c){
  clearTimeout(G.timer);
  G.c=c;
  var sigma=+$('#noise').value,noise=null;
  if(sigma>0){noise=new Float64Array(NO);for(var i=0;i<NO;i++)noise[i]=randn()*sigma}
  G.f=forward(T.net,c,noise);G.stage=0;
  renderGen();
  if(G.mode==='auto')G.timer=setTimeout(advance,700);
}
function advance(){
  if(G.c===null||G.stage>=LAST)return;
  G.stage++;renderGen();
  if(G.mode==='auto'&&G.stage<LAST)G.timer=setTimeout(advance,G.stage===1?850:600);
}
function renderGen(){
  var s=G.stage,c=G.c,f=G.f;
  $$('#classSeg .chip').forEach(function(b,i){b.setAttribute('aria-pressed',String(i===c))});
  $$('#inList li').forEach(function(li,i){var on=c!==null&&i===c;li.classList.toggle('on',on);li.lastChild.textContent=on?'1':'0'});
  for(var j=0;j<NH;j++){
    var bar=hrows[j].querySelector('.hbar'),val=hrows[j].querySelector('.hv');
    if(s>=1){
      var v=f.h[j];
      if(v>=0){bar.style.left='50%';bar.style.width=(v*50)+'%';bar.style.background='var(--accent)'}
      else{bar.style.left=(50+v*50)+'%';bar.style.width=(-v*50)+'%';bar.style.background='var(--neg)'}
      val.textContent=(v>=0?'+':'')+v.toFixed(2);
    }else{bar.style.width='0';val.textContent='·'}
  }
  var rows=Math.max(0,s-1);
  for(var o=0;o<NO;o++){
    var r=Math.floor(o/5),cell=outBm.children[o];
    if(s>=2&&r<rows){cell.className=(r===rows-1&&s<LAST)?'hl':'';cell.style.background=gray(f.p[o])}
    else{cell.className='unk';cell.style.background=''}
  }
  var txt='Pick something to generate.',extra='';
  if(s===0)txt='Request: "'+NAMES[c]+'". The network receives 7 numbers with a single 1 in the "'+NAMES[c]+'" position.';
  else if(s===1)txt='Hidden layer. Each of the 12 units adds up the weights it holds for this request and squashes the sum with tanh, giving a value from −1 to +1.';
  else if(s>=2){
    var rr=s-2,parts=[];
    for(var k=0;k<5;k++){var z=f.z[rr*5+k],p=f.p[rr*5+k];parts.push((z>=0?'+':'')+z.toFixed(1)+' → '+p.toFixed(2))}
    txt='Picture, row '+(rr+1)+' of 5. Each pixel takes a weighted sum of the 12 hidden values (the score z), then a sigmoid turns it into a darkness from 0 (white) to 1 (black).';
    extra=parts.join('   ');
  }
  var g=$('#gtext');g.textContent=txt;
  if(extra){var sp=document.createElement('span');sp.className='mono';sp.textContent='z → darkness:  '+extra;g.appendChild(sp)}
  var res=$('#result');
  if(s===LAST){
    var bits=[],i2;for(i2=0;i2<NO;i2++)bits.push(f.p[i2]>0.5?1:0);
    for(i2=0;i2<NO;i2++)resBm.children[i2].style.background=bits[i2]?'var(--pix-on)':'var(--pix-off)';
    renderBits($('#resBits'),bits);
    var best=-1,bd=99;
    for(var q=0;q<7;q++){var d=0;for(i2=0;i2<NO;i2++)if(PAT[q][i2]!==bits[i2])d++;if(d<bd){bd=d;best=q}}
    var asked=0;for(i2=0;i2<NO;i2++)if(PAT[c][i2]!==bits[i2])asked++;
    $('#resTitle').textContent='Generated: '+NAMES[c];
    $('#resNote').textContent=asked===0?'A perfect "'+NAMES[c]+'". All 25 pixels match our world.':asked+' of 25 pixels differ from "'+NAMES[c]+'"'+(best!==c?', and it is closest to "'+NAMES[best]+'" ('+bd+' differ).':'.');
    res.hidden=false;
  }else res.hidden=true;
  $('#btnNext').disabled=!(G.mode==='step'&&c!==null&&s<LAST);
  $('#btnGen').disabled=c===null;
}
$('#btnGen').addEventListener('click',function(){if(G.c!==null)startGen(G.c)});
$('#btnNext').addEventListener('click',advance);
$('#noise').addEventListener('input',function(e){$('#noiseOut').textContent=e.target.value});
$$('#modeSeg button').forEach(function(b){b.addEventListener('click',function(){
  G.mode=b.dataset.mode;
  $$('#modeSeg button').forEach(function(x){x.setAttribute('aria-pressed',String(x===b))});
  clearTimeout(G.timer);
  if(G.mode==='auto'&&G.c!==null&&G.stage<LAST)G.timer=setTimeout(advance,500);
  renderGen();
})});
renderGen();

/* ---------- 4. VAE ---------- */
(function(){
  var SHAPES = [
    {name:'square', bits: PAT[0], color:'var(--accent)'},
    {name:'plus',   bits: PAT[3], color:'var(--neg)'},
    {name:'minus',  bits: PAT[2], color:'var(--good)'},
    {name:'x',      bits: PAT[1], color:'var(--g4)'},
    {name:'white',  bits: PAT[4], color:'var(--g5)'},
    {name:'black',  bits: PAT[5], color:'var(--fg)'}
  ];

  var tiles = $('#vae-tiles');
  SHAPES.forEach(function(s){
    var d = document.createElement('div'); d.className = 'tile';
    var bm = document.createElement('div'); bm.className = 'bm';
    for(var p = 0; p < 25; p++){
      var el = document.createElement('i');
      el.style.background = s.bits[p] ? 'var(--pix-on)' : 'var(--pix-off)';
      bm.appendChild(el);
    }
    d.appendChild(bm);
    var nm = document.createElement('div'); nm.className = 'nm'; nm.textContent = s.name;
    d.appendChild(nm);
    tiles.appendChild(d);
  });

  // VAE: 25 -> 12 -> mu(10), logvar(10) -> z(10) -> 12 -> 25
  var EH = 12, DH = 12, LAT = 10, BETA = 0.015;

  function makeVAE(seed){
    var r = rng(seed || 1);
    var g = function(){
      var u = 0, v;
      while(!u) u = r();
      v = r();
      return Math.sqrt(-2 * Math.log(u)) * Math.cos(2 * Math.PI * v);
    };
    function init(n, sc){
      var a = new Float64Array(n);
      for(var i = 0; i < n; i++) a[i] = g() * sc;
      return a;
    }
    return {
      We: init(EH * 25, 0.35), be: new Float64Array(EH),
      Wmu: init(LAT * EH, 0.25), bmu: new Float64Array(LAT),
      Wlv: init(LAT * EH, 0.25), blv: new Float64Array(LAT),
      Wd: init(DH * LAT, 0.35), bd: new Float64Array(DH),
      Wo: init(25 * DH, 0.35), bo: new Float64Array(25)
    };
  }

  function tanh(x){ return Math.tanh(x); }
  function dtanh(y){ return 1 - y * y; }
  function sigmoid(x){ return 1 / (1 + Math.exp(-Math.max(-30, Math.min(30, x)))); }

  function encode(m, x){
    var h = new Float64Array(EH);
    for(var j = 0; j < EH; j++){
      var s = m.be[j];
      for(var i = 0; i < 25; i++) s += m.We[j * 25 + i] * x[i];
      h[j] = tanh(s);
    }
    var mu = new Float64Array(LAT), lv = new Float64Array(LAT);
    for(var k = 0; k < LAT; k++){
      var sm = m.bmu[k], sl = m.blv[k];
      for(var j = 0; j < EH; j++){
        sm += m.Wmu[k * EH + j] * h[j];
        sl += m.Wlv[k * EH + j] * h[j];
      }
      mu[k] = sm;
      lv[k] = Math.max(-6, Math.min(4, sl));
    }
    return {h: h, mu: mu, lv: lv};
  }

  function decode(m, z){
    var h = new Float64Array(DH);
    for(var j = 0; j < DH; j++){
      var s = m.bd[j];
      for(var k = 0; k < LAT; k++) s += m.Wd[j * LAT + k] * z[k];
      h[j] = tanh(s);
    }
    var p = new Float64Array(25);
    for(var o = 0; o < 25; o++){
      var s = m.bo[o];
      for(var j = 0; j < DH; j++) s += m.Wo[o * DH + j] * h[j];
      p[o] = sigmoid(s);
    }
    return {h: h, p: p};
  }

  function sampleZ(mu, lv){
    var z = new Float64Array(LAT), eps = new Float64Array(LAT);
    for(var k = 0; k < LAT; k++){
      var e = randn();
      eps[k] = e;
      z[k] = mu[k] + Math.exp(0.5 * lv[k]) * e;
    }
    return {z: z, eps: eps};
  }

  function bce(p, t){
    var l = 0;
    for(var i = 0; i < 25; i++){
      var pi = Math.min(1 - 1e-7, Math.max(1e-7, p[i]));
      l += -(t[i] * Math.log(pi) + (1 - t[i]) * Math.log(1 - pi));
    }
    return l / 25;
  }

  function kl(mu, lv){
    var k = 0;
    for(var i = 0; i < LAT; i++) k += 0.5 * (Math.exp(lv[i]) + mu[i] * mu[i] - 1 - lv[i]);
    return k;
  }

  function trainOne(m, bits, lr){
    var x = Float64Array.from(bits);
    var enc = encode(m, x);
    var sam = sampleZ(enc.mu, enc.lv);
    var dec = decode(m, sam.z);
    var recon = bce(dec.p, x), K = kl(enc.mu, enc.lv), loss = recon + BETA * K;

    // 1. Decoder output layer: d(BCE)/d(logit) = (p - x) / 25
    var dh_d = new Float64Array(DH);
    for(var o = 0; o < 25; o++){
      var g = (dec.p[o] - x[o]) / 25;
      for(var j = 0; j < DH; j++){
        var wOld = m.Wo[o * DH + j];
        dh_d[j] += g * wOld;
        m.Wo[o * DH + j] -= lr * g * dec.h[j];
      }
      m.bo[o] -= lr * g;
    }

    // 2. Decoder hidden layer
    for(var j = 0; j < DH; j++) dh_d[j] *= dtanh(dec.h[j]);
    var dz = new Float64Array(LAT);
    for(var j = 0; j < DH; j++){
      for(var k = 0; k < LAT; k++){
        var wOld = m.Wd[j * LAT + k];
        dz[k] += dh_d[j] * wOld;
        m.Wd[j * LAT + k] -= lr * dh_d[j] * sam.z[k];
      }
      m.bd[j] -= lr * dh_d[j];
    }

    // 3. Reparameterization + KL divergence gradients
    var dmu = new Float64Array(LAT), dlv = new Float64Array(LAT);
    for(var k = 0; k < LAT; k++){
      var sigma = Math.exp(0.5 * enc.lv[k]);
      dmu[k] = dz[k] + BETA * enc.mu[k];
      dlv[k] = dz[k] * 0.5 * sigma * sam.eps[k] + BETA * 0.5 * (sigma * sigma - 1);
    }

    // 4. Encoder heads (mu & logvar)
    var dhe = new Float64Array(EH);
    for(var k = 0; k < LAT; k++){
      for(var j = 0; j < EH; j++){
        var wMuOld = m.Wmu[k * EH + j], wLvOld = m.Wlv[k * EH + j];
        dhe[j] += dmu[k] * wMuOld + dlv[k] * wLvOld;
        m.Wmu[k * EH + j] -= lr * dmu[k] * enc.h[j];
        m.Wlv[k * EH + j] -= lr * dlv[k] * enc.h[j];
      }
      m.bmu[k] -= lr * dmu[k];
      m.blv[k] -= lr * dlv[k];
    }

    // 5. Encoder hidden layer
    for(var j = 0; j < EH; j++) dhe[j] *= dtanh(enc.h[j]);
    for(var j = 0; j < EH; j++){
      for(var i = 0; i < 25; i++) m.We[j * 25 + i] -= lr * dhe[j] * x[i];
      m.be[j] -= lr * dhe[j];
    }

    return {
      loss: loss, recon: recon, kl: K,
      enc: enc, sam: sam, dec: dec, bits: bits,
      act: {bits: bits, enc: enc.h, z: sam.z, dec: dec.h, p: dec.p}
    };
  }

  var model = makeVAE(42), steps = 0, hist = [], last = null, running = false, timer = null;
  var stepPhase = 0, staged = null;
  var lossSvg = $('#vae-loss'), latentSvg = $('#vae-latent'), genmap = $('#vae-genmap');
  var vaeCv = $('#vae-net');
  var vaeCtx = vaeCv ? vaeCv.getContext('2d') : null;

  var PH_TEXT = {
    0: 'Click Step to walk through one training update stage-by-stage, or Run to train continuously.',
    1: function(s){ return '1. Pick shape: selected "' + s.name + '" (25 binary pixels) as the training target.'; },
    2: function(s){ return '2. Encode: the 25 pixels pass through the 12-unit encoder to produce mean μ and log-variance logσ².'; },
    3: function(s){ return '3. Sample z: drew Gaussian noise ε ~ N(0,1) and computed latent vector z = μ + σ·ε.'; },
    4: function(s){ return '4. Decode & compare: reconstructed the 25 pixels from z. Loss = ' + s.res.loss.toFixed(3) + ' (recon ' + s.res.recon.toFixed(3) + ' + KL ' + s.res.kl.toFixed(3) + ').'; },
    5: function(s){ return '5. Nudge: backpropagated the error through decoder, reparameterization, and encoder to update all weights.'; }
  };

  function setPhase(ph, info){
    stepPhase = ph;
    $$('#vae-phases li').forEach(function(li){
      li.classList.toggle('on', +li.dataset.ph === ph);
    });
    var t = PH_TEXT[ph];
    $('#vae-phtext').textContent = typeof t === 'function' ? t(info) : t;
  }

  function paintBmEl(el, bits, err){
    el.innerHTML = '';
    for(var i = 0; i < 25; i++){
      var c = document.createElement('i');
      if(err){
        var e = err[i];
        c.style.background = e > 0.15 ? 'var(--neg)' : e < -0.15 ? 'var(--accent)' : 'var(--pix-off)';
      } else {
        c.style.background = gray(bits[i]);
      }
      el.appendChild(c);
    }
  }

  function drawLoss(){
    var W = 400, H = 150, L = 32, B = 18, R = 8, T = 8;
    var h = hist.slice(-120), n = h.length || 1;
    var max = Math.max(0.5, Math.max.apply(null, h.concat([0.8])));
    var pts = h.map(function(v, i){
      return (L + (i / (n - 1 || 1)) * (W - L - R)).toFixed(1) + ',' + (H - B - (v / max) * (H - B - T)).toFixed(1);
    }).join(' ');
    lossSvg.innerHTML =
      '<rect width="100%" height="100%" fill="none"/>' +
      '<line class="gl" x1="' + L + '" x2="' + (W - R) + '" y1="' + T + '" y2="' + T + '"/>' +
      '<line class="gl" x1="' + L + '" x2="' + (W - R) + '" y1="' + (H - B) + '" y2="' + (H - B) + '"/>' +
      '<text x="' + (L - 4) + '" y="' + (T + 6) + '" text-anchor="end">' + max.toFixed(1) + '</text>' +
      '<text x="' + (L - 4) + '" y="' + (H - B) + '" text-anchor="end">0.0</text>' +
      (h.length > 1 ? '<polyline class="ln" points="' + pts + '"/>' : '') +
      '<text x="' + L + '" y="' + (H - 3) + '">step ' + Math.max(0, steps - h.length) + '</text>' +
      '<text x="' + (W - R) + '" y="' + (H - 3) + '" text-anchor="end">step ' + steps + '</text>';
  }

  var pickedZ = null, view3d = null;

  function drawLatent(svg, clickable){
    var pts = SHAPES.map(function(s){
      var enc = encode(model, Float64Array.from(s.bits));
      return {name: s.name, mu: enc.mu, color: s.color};
    });
    var maxR = 1.5;
    pts.forEach(function(p){
      maxR = Math.max(maxR, Math.abs(p.mu[0]) * 1.25, Math.abs(p.mu[1]) * 1.25);
    });
    var cx = 110, cy = 90, scale = 75 / maxR;
    svg._mapState = {cx: cx, cy: cy, scale: scale, pts: pts};

    var h = '<rect width="100%" height="100%" fill="var(--bg)" stroke="var(--line)"/>' +
            '<line x1="' + cx + '" y1="10" x2="' + cx + '" y2="170" stroke="var(--line)"/>' +
            '<line x1="10" y1="' + cy + '" x2="210" y2="' + cy + '" stroke="var(--line)"/>';
    pts.forEach(function(p){
      var x = cx + p.mu[0] * scale, y = cy - p.mu[1] * scale;
      h += '<circle cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) + '" r="5.5" fill="' + p.color + '" stroke="var(--surface)" stroke-width="1.2"/>' +
           '<text x="' + (x + 7).toFixed(1) + '" y="' + (y + 3).toFixed(1) + '">' + p.name + '</text>';
    });
    if(clickable && pickedZ){
      var px = cx + pickedZ[0] * scale, py = cy - pickedZ[1] * scale;
      h += '<circle cx="' + px.toFixed(1) + '" cy="' + py.toFixed(1) + '" r="6" fill="none" stroke="var(--fg)" stroke-width="1.5"/>' +
           '<line x1="' + (px - 9).toFixed(1) + '" y1="' + py.toFixed(1) + '" x2="' + (px + 9).toFixed(1) + '" y2="' + py.toFixed(1) + '" stroke="var(--fg)" stroke-width="1.2"/>' +
           '<line x1="' + px.toFixed(1) + '" y1="' + (py - 9).toFixed(1) + '" x2="' + px.toFixed(1) + '" y2="' + (py + 9).toFixed(1) + '" stroke="var(--fg)" stroke-width="1.2"/>';
    }
    svg.innerHTML = h;
  }

  function pickFromMap(ev){
    var st = genmap._mapState;
    if(!st) return;
    var pt = genmap.createSVGPoint();
    pt.x = ev.clientX;
    pt.y = ev.clientY;
    var ctm = genmap.getScreenCTM();
    if(!ctm) return;
    var loc = pt.matrixTransform(ctm.inverse());

    var z0 = (loc.x - st.cx) / st.scale;
    var z1 = -(loc.y - st.cy) / st.scale;

    // Interpolate z[2..9] from the 6 shape means using inverse-distance weighting in 2D
    var z = new Float64Array(LAT);
    z[0] = z0;
    z[1] = z1;
    var wSum = 0;
    st.pts.forEach(function(p){
      var dx = z0 - p.mu[0], dy = z1 - p.mu[1];
      var w = 1 / (dx * dx + dy * dy + 0.02);
      wSum += w;
      for(var k = 2; k < LAT; k++) z[k] += w * p.mu[k];
    });
    for(var k = 2; k < LAT; k++) z[k] /= wSum;

    pickedZ = z;
    var dec = decode(model, z);
    generateFrom(z);
    drawLatent(genmap, true);
    drawVAENet({z: z, dec: dec.h, p: dec.p});
  }

  var mapDragging = false;
  genmap.addEventListener('pointerdown', function(ev){
    ev.preventDefault();
    mapDragging = true;
    try{ genmap.setPointerCapture(ev.pointerId); }catch(_){}
    pickFromMap(ev);
  });
  genmap.addEventListener('pointermove', function(ev){
    if(mapDragging) pickFromMap(ev);
  });
  ['pointerup', 'pointercancel'].forEach(function(evt){
    genmap.addEventListener(evt, function(){ mapDragging = false; });
  });

  function generateFrom(z){
    var zz = new Float64Array(LAT);
    for(var i = 0; i < Math.min(z.length, LAT); i++) zz[i] = z[i];
    var dec = decode(model, zz);
    if(view3d) view3d.mark(zz);
    paintBmEl($('#vae-genpic'), dec.p);
    $('#vae-gencoords').textContent = 'z = [' + Array.from(zz).slice(0, 4).map(function(v){ return v.toFixed(2); }).join(', ') + ', …]';
  }

  function showExample(res){
    paintBmEl($('#vae-tgt'), res.bits);
    paintBmEl($('#vae-rec'), res.dec.p);
    var err = res.dec.p.map(function(p, i){ return p - res.bits[i]; });
    paintBmEl($('#vae-err'), null, err);
    $('#vae-latents').textContent =
      'μ[0..1]=[' + res.enc.mu[0].toFixed(2) + ', ' + res.enc.mu[1].toFixed(2) +
      '] · logσ²[0..1]=[' + res.enc.lv[0].toFixed(2) + ', ' + res.enc.lv[1].toFixed(2) +
      '] · z[0..1]=[' + res.sam.z[0].toFixed(2) + ', ' + res.sam.z[1].toFixed(2) + ']';
  }

  function fitVaeCanvas(){
    if(!vaeCv) return;
    var w = vaeCv.clientWidth || 640, dpr = window.devicePixelRatio || 1;
    vaeCv.width = Math.round(w * dpr);
    vaeCv.height = Math.round(w * 0.44 * dpr);
    vaeCv.style.height = (w * 0.44) + 'px';
  }

  function drawVAENet(act){
    if(!vaeCtx) return;
    fitVaeCanvas();
    var dpr = window.devicePixelRatio || 1, W = vaeCv.width / dpr, H = vaeCv.height / dpr;
    vaeCtx.setTransform(dpr, 0, 0, dpr, 0, 0);
    vaeCtx.clearRect(0, 0, W, H);
    var C = themeColors();
    var mWe = 1e-9, mWd = 1e-9, mWo = 1e-9;
    for(var i = 0; i < model.We.length; i++) mWe = Math.max(mWe, Math.abs(model.We[i]));
    for(var i = 0; i < model.Wd.length; i++) mWd = Math.max(mWd, Math.abs(model.Wd[i]));
    for(var i = 0; i < model.Wo.length; i++) mWo = Math.max(mWo, Math.abs(model.Wo[i]));

    var inX = W * 0.11, encX = W * 0.31, latX = W * 0.50, decX = W * 0.69, outX = W * 0.89;
    var cell = Math.min(16, W * 0.024);
    function inPos(i){ var r = Math.floor(i / 5), c = i % 5; return [inX + (c - 2) * cell, H / 2 + (r - 2) * cell]; }
    function encY(j){ return 28 + j * (H - 64) / (EH - 1 || 1); }
    function latY(k){ return 28 + k * (H - 64) / (LAT - 1 || 1); }
    function decY(j){ return 28 + j * (H - 64) / (DH - 1 || 1); }
    function outPos(o){ var r = Math.floor(o / 5), c = o % 5; return [outX + (c - 2) * cell, H / 2 + (r - 2) * cell]; }

    vaeCtx.lineCap = 'round';
    for(var j = 0; j < EH; j++) for(var i = 0; i < 25; i++){
      var w = model.We[j * 25 + i], a = Math.min(1, Math.abs(w) / mWe);
      vaeCtx.strokeStyle = (w >= 0 ? C.accent : C.neg);
      vaeCtx.globalAlpha = 0.03 + 0.2 * a;
      vaeCtx.lineWidth = 0.4 + a;
      var ip = inPos(i);
      vaeCtx.beginPath(); vaeCtx.moveTo(ip[0], ip[1]); vaeCtx.lineTo(encX, encY(j)); vaeCtx.stroke();
    }
    for(var j = 0; j < DH; j++) for(var k = 0; k < LAT; k++){
      var w = model.Wd[j * LAT + k], a = Math.min(1, Math.abs(w) / mWd);
      vaeCtx.strokeStyle = (w >= 0 ? C.accent : C.neg);
      vaeCtx.globalAlpha = 0.06 + 0.35 * a;
      vaeCtx.lineWidth = 0.5 + 1.2 * a;
      vaeCtx.beginPath(); vaeCtx.moveTo(latX, latY(k)); vaeCtx.lineTo(decX, decY(j)); vaeCtx.stroke();
    }
    for(var o = 0; o < 25; o++) for(var j = 0; j < DH; j++){
      var w = model.Wo[o * DH + j], a = Math.min(1, Math.abs(w) / mWo);
      vaeCtx.strokeStyle = (w >= 0 ? C.accent : C.neg);
      vaeCtx.globalAlpha = 0.03 + 0.2 * a;
      vaeCtx.lineWidth = 0.4 + a;
      var op = outPos(o);
      vaeCtx.beginPath(); vaeCtx.moveTo(decX, decY(j)); vaeCtx.lineTo(op[0], op[1]); vaeCtx.stroke();
    }
    vaeCtx.globalAlpha = 1;

    vaeCtx.font = '11px "IBM Plex Sans",system-ui,sans-serif';
    vaeCtx.textAlign = 'center';
    vaeCtx.textBaseline = 'middle';

    for(var i = 0; i < 25; i++){
      var p = inPos(i), on = act && act.bits && act.bits[i] > 0.5;
      vaeCtx.beginPath(); vaeCtx.arc(p[0], p[1], cell * 0.32, 0, 7);
      vaeCtx.fillStyle = on ? C.accent : C.surface; vaeCtx.fill();
      vaeCtx.strokeStyle = C.muted; vaeCtx.lineWidth = 1; vaeCtx.stroke();
    }
    vaeCtx.fillStyle = C.muted; vaeCtx.fillText('input 25', inX, H - 12);

    for(var j = 0; j < EH; j++){
      var al = act && act.enc ? Math.min(1, Math.abs(act.enc[j]) * 0.85 + 0.15) : 0.25;
      vaeCtx.beginPath(); vaeCtx.arc(encX, encY(j), 5.5, 0, 7);
      vaeCtx.fillStyle = C.accent; vaeCtx.globalAlpha = al; vaeCtx.fill(); vaeCtx.globalAlpha = 1;
      vaeCtx.strokeStyle = C.fg; vaeCtx.lineWidth = 1; vaeCtx.stroke();
    }
    vaeCtx.fillStyle = C.muted; vaeCtx.fillText('enc ' + EH, encX, H - 12);

    for(var k = 0; k < LAT; k++){
      var zv = act && act.z ? Math.min(1, Math.abs(act.z[k]) * 0.5 + 0.3) : 0.7;
      vaeCtx.beginPath(); vaeCtx.arc(latX, latY(k), 6, 0, 7);
      vaeCtx.fillStyle = C.good; vaeCtx.globalAlpha = zv; vaeCtx.fill(); vaeCtx.globalAlpha = 1;
      vaeCtx.strokeStyle = C.fg; vaeCtx.lineWidth = 1; vaeCtx.stroke();
    }
    vaeCtx.fillStyle = C.muted; vaeCtx.fillText('latent ' + LAT, latX, H - 12);

    for(var j = 0; j < DH; j++){
      var al = act && act.dec ? Math.min(1, Math.abs(act.dec[j]) * 0.85 + 0.15) : 0.25;
      vaeCtx.beginPath(); vaeCtx.arc(decX, decY(j), 5.5, 0, 7);
      vaeCtx.fillStyle = C.accent; vaeCtx.globalAlpha = al; vaeCtx.fill(); vaeCtx.globalAlpha = 1;
      vaeCtx.strokeStyle = C.fg; vaeCtx.lineWidth = 1; vaeCtx.stroke();
    }
    vaeCtx.fillStyle = C.muted; vaeCtx.fillText('dec ' + DH, decX, H - 12);

    for(var o = 0; o < 25; o++){
      var p = outPos(o), val = act && act.p ? act.p[o] : 0;
      vaeCtx.beginPath(); vaeCtx.arc(p[0], p[1], cell * 0.32, 0, 7);
      vaeCtx.fillStyle = act && act.p ? gray(val) : C.surface; vaeCtx.fill();
      vaeCtx.strokeStyle = C.muted; vaeCtx.lineWidth = 1; vaeCtx.stroke();
    }
    vaeCtx.fillStyle = C.muted; vaeCtx.fillText('output 25', outX, H - 12);
  }

  function fullStep(){
    var s = SHAPES[Math.floor(Math.random() * SHAPES.length)];
    last = trainOne(model, s.bits, 0.25);
    steps++;
    hist.push(last.loss);
    $('#vae-stats').textContent = 'steps: ' + steps + ' · loss: ' + last.loss.toFixed(3) + ' (recon ' + last.recon.toFixed(3) + ' + kl ' + last.kl.toFixed(3) + ')';
    showExample(last);
    drawLoss();
    drawLatent(latentSvg);
    drawLatent(genmap, true);
    drawVAENet(last.act);
    view3d.modelChanged();
    setPhase(5, {name: s.name, res: last});
  }

  function singlePhaseStep(){
    if(running) toggleRun();
    if(stepPhase === 0 || stepPhase === 5){
      var s = SHAPES[Math.floor(Math.random() * SHAPES.length)];
      staged = {shape: s, res: null};
      paintBmEl($('#vae-tgt'), s.bits);
      placeholder($('#vae-rec'));
      placeholder($('#vae-err'));
      $('#vae-latents').textContent = 'μ = — · logσ² = — · z = —';
      drawVAENet({bits: s.bits});
      setPhase(1, {name: s.name});
    } else if(stepPhase === 1){
      var enc = encode(model, Float64Array.from(staged.shape.bits));
      staged.enc = enc;
      $('#vae-latents').textContent = 'μ[0..1]=[' + enc.mu[0].toFixed(2) + ', ' + enc.mu[1].toFixed(2) + '] · logσ²[0..1]=[' + enc.lv[0].toFixed(2) + ', ' + enc.lv[1].toFixed(2) + '] · z = —';
      drawVAENet({bits: staged.shape.bits, enc: enc.h});
      setPhase(2, {name: staged.shape.name});
    } else if(stepPhase === 2){
      var sam = sampleZ(staged.enc.mu, staged.enc.lv);
      staged.sam = sam;
      $('#vae-latents').textContent = 'μ[0..1]=[' + staged.enc.mu[0].toFixed(2) + ', ' + staged.enc.mu[1].toFixed(2) + '] · logσ²[0..1]=[' + staged.enc.lv[0].toFixed(2) + ', ' + staged.enc.lv[1].toFixed(2) + '] · z[0..1]=[' + sam.z[0].toFixed(2) + ', ' + sam.z[1].toFixed(2) + ']';
      drawVAENet({bits: staged.shape.bits, enc: staged.enc.h, z: sam.z});
      setPhase(3, {name: staged.shape.name});
    } else if(stepPhase === 3){
      var dec = decode(model, staged.sam.z);
      var x = Float64Array.from(staged.shape.bits);
      var recon = bce(dec.p, x), K = kl(staged.enc.mu, staged.enc.lv), loss = recon + BETA * K;
      staged.preview = {loss: loss, recon: recon, kl: K, enc: staged.enc, sam: staged.sam, dec: dec, bits: staged.shape.bits};
      showExample(staged.preview);
      drawVAENet({bits: staged.shape.bits, enc: staged.enc.h, z: staged.sam.z, dec: dec.h, p: dec.p});
      setPhase(4, {name: staged.shape.name, res: staged.preview});
    } else if(stepPhase === 4){
      last = trainOne(model, staged.shape.bits, 0.25);
      steps++;
      hist.push(last.loss);
      $('#vae-stats').textContent = 'steps: ' + steps + ' · loss: ' + last.loss.toFixed(3) + ' (recon ' + last.recon.toFixed(3) + ' + kl ' + last.kl.toFixed(3) + ')';
      showExample(last);
      drawLoss();
      drawLatent(latentSvg);
      drawLatent(genmap, true);
      drawVAENet(last.act);
      view3d.modelChanged();
      setPhase(5, {name: staged.shape.name, res: last});
    }
  }

  function toggleRun(){
    if(running){
      clearInterval(timer);
      running = false;
      $('#vae-run').textContent = 'Run';
      return;
    }
    running = true;
    $('#vae-run').textContent = 'Pause';
    timer = setInterval(function(){
      if($('#panel-vae').hidden) return;
      for(var i = 0; i < 6; i++) fullStep();
    }, 50);
  }

  $('#vae-step').onclick = singlePhaseStep;
  $('#vae-run').onclick = toggleRun;
  $('#vae-reset').onclick = function(){
    if(running) toggleRun();
    model = makeVAE(Date.now() & 0xffff);
    steps = 0; hist = []; last = null; staged = null;
    placeholder($('#vae-tgt')); placeholder($('#vae-rec')); placeholder($('#vae-err'));
    $('#vae-latents').textContent = 'μ = — · logσ² = — · z = —';
    $('#vae-stats').textContent = 'steps: 0 · loss: —';
    drawLoss(); drawLatent(latentSvg); drawLatent(genmap, true); drawVAENet();
    view3d.reset();
    setPhase(0);
  };

  document.querySelectorAll('#panel-vae [data-shape]').forEach(function(b){
    b.onclick = function(){
      var s = SHAPES.filter(function(x){ return x.name === b.dataset.shape; })[0];
      if(!s) return;
      var enc = encode(model, Float64Array.from(s.bits));
      var dec = decode(model, enc.mu);
      generateFrom(enc.mu);
      drawVAENet({bits: s.bits, enc: enc.h, z: enc.mu, dec: dec.h, p: dec.p});
    };
  });

  $('#vae-sample').onclick = function(){
    var z = [];
    for(var i = 0; i < LAT; i++) z.push(randn());
    var zz = Float64Array.from(z);
    var dec = decode(model, zz);
    generateFrom(zz);
    drawVAENet({z: zz, dec: dec.h, p: dec.p});
  };

  if(window.ResizeObserver && vaeCv){
    new ResizeObserver(function(){ drawVAENet(last ? last.act : null); }).observe(vaeCv.parentNode);
  }
  window.addEventListener('hashchange', function(){
    if(!$('#panel-vae').hidden) drawVAENet(last ? last.act : null);
  });

  /* ---- 3-D view of the latent space ----
     Each shape is the Gaussian N(μ, σ²) the encoder gives it, in 10 dimensions. We project it onto the
     three orthogonal directions along which the six means spread the most (PCA). The projection is linear,
     so each cloud is an exact shadow of the real one. The basis starts from the previous one on every
     update, so the axes turn smoothly during training and never flip. */
  function initView3d(){
    var cv = $('#vae-3d'), ctx = cv.getContext('2d');
    var CLOUD = 320, FAR = 4.2, Z_MIN = 0.5, Z_MAX = 6;
    var HOME = {yaw: 0.6, pitch: 0.38, zoom: 1};
    var yaw = HOME.yaw, pitch = HOME.pitch, zoom = HOME.zoom;
    var spin = !matchMedia('(prefers-reduced-motion: reduce)').matches;
    var W = 0, H = 0, visible = false, raf = 0, lastT = 0, modelDirty = true, basis = null, radius = 0;
    var clouds = [], share = 0, marker = null, colors = null;
    var r = rng(11), noise = new Float64Array(CLOUD * LAT);
    for(var i = 0; i < noise.length; i++){
      var u = 0; while(!u) u = r();
      noise[i] = Math.sqrt(-2 * Math.log(u)) * Math.cos(2 * Math.PI * r());
    }

    function resolveColors(){
      var cs = getComputedStyle(document.documentElement);
      var get = function(c){ var m = /^var\((.+)\)$/.exec(c); return m ? cs.getPropertyValue(m[1]).trim() : c; };
      colors = {shapes: SHAPES.map(function(s){ return get(s.color); }), fg: get('var(--fg)'), muted: get('var(--muted)'), line: get('var(--line)'), bg: get('var(--bg)')};
    }
    function orthonormalize(Q){
      for(var a = 0; a < 3; a++){
        for(var b = 0; b < a; b++){
          var d = 0, k;
          for(k = 0; k < LAT; k++) d += Q[a][k] * Q[b][k];
          for(k = 0; k < LAT; k++) Q[a][k] -= d * Q[b][k];
        }
        var n = 0;
        for(k = 0; k < LAT; k++) n += Q[a][k] * Q[a][k];
        n = Math.sqrt(n) || 1;
        for(k = 0; k < LAT; k++) Q[a][k] /= n;
      }
      return Q;
    }
    function project(z){
      return basis.map(function(q){ var s = 0; for(var k = 0; k < LAT; k++) s += q[k] * z[k]; return s; });
    }
    function rebuild(){
      var encs = SHAPES.map(function(s){ return encode(model, Float64Array.from(s.bits)); });
      var mean = new Float64Array(LAT), C = new Float64Array(LAT * LAT), total = 0, a, b, k;
      encs.forEach(function(e){ for(k = 0; k < LAT; k++) mean[k] += e.mu[k] / encs.length; });
      encs.forEach(function(e){
        for(a = 0; a < LAT; a++) for(b = 0; b < LAT; b++) C[a * LAT + b] += (e.mu[a] - mean[a]) * (e.mu[b] - mean[b]);
      });
      for(k = 0; k < LAT; k++) total += C[k * LAT + k];
      var rounds = basis ? 6 : 300;
      if(!basis) basis = orthonormalize([0, 1, 2].map(function(a){
        var q = new Float64Array(LAT); for(var k = 0; k < LAT; k++) q[k] = noise[a * LAT + k]; return q;
      }));
      function times(q){
        var o = new Float64Array(LAT);
        for(var a = 0; a < LAT; a++) for(var b = 0; b < LAT; b++) o[a] += C[a * LAT + b] * q[b];
        return o;
      }
      if(total > 1e-12) while(rounds--) basis = orthonormalize(basis.map(times));
      var kept = 0;
      basis.forEach(function(q){ var t = times(q); for(var k = 0; k < LAT; k++) kept += t[k] * q[k]; });
      share = total > 1e-12 ? kept / total : 0;

      var reach = 0;
      clouds = encs.map(function(e){
        var sd = Array.from(e.lv, function(v){ return Math.exp(0.5 * v); });
        var cov = basis.map(function(p){ return basis.map(function(q){
          var s = 0; for(var k = 0; k < LAT; k++) s += p[k] * q[k] * sd[k] * sd[k]; return s;
        }); });
        var pts = new Float32Array(CLOUD * 3);
        for(var i = 0; i < CLOUD; i++) for(var a = 0; a < 3; a++){
          var s = 0;
          for(var k = 0; k < LAT; k++) s += basis[a][k] * (e.mu[k] + sd[k] * noise[i * LAT + k]);
          pts[i * 3 + a] = s;
        }
        var c = project(e.mu);
        reach = Math.max(reach, Math.hypot(c[0], c[1], c[2]) + 1.6 * Math.sqrt(Math.max(cov[0][0], cov[1][1], cov[2][2])));
        return {c: c, cov: cov, pts: pts};
      });
      radius = radius ? radius + (reach - radius) * 0.25 : reach;
      $('#vae-3dinfo').textContent = steps < 300
        ? 'The network is barely trained, so the clouds still overlap. Press Run in step 3 above and watch them pull apart.'
        : 'These 3 directions hold ' + Math.round(share * 100) + '% of the spread between the six shapes. The rest is in the 7 dimensions you cannot see here.';
      return Math.abs(reach - radius) > 0.01 * reach;
    }

    function draw(){
      if(!W || !clouds.length) return;
      if(!colors) resolveColors();
      var dpr = window.devicePixelRatio || 1;
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      ctx.clearRect(0, 0, W, H);
      var cy = Math.cos(yaw), sy = Math.sin(yaw), cp = Math.cos(pitch), sp = Math.sin(pitch);
      // camera axes in data space: right, up, towards the viewer
      var R = [cy, 0, -sy], U = [-sy * sp, cp, -cy * sp], F = [sy * cp, sp, cy * cp];
      var size = Math.min(W, H) * 0.52 * zoom, inv = 1 / radius;
      function toScreen(x, y, z){
        var d = (F[0] * x + F[1] * y + F[2] * z) * inv, k = size * FAR / Math.max(0.4, FAR - d) * inv;
        return [W / 2 + (R[0] * x + R[1] * y + R[2] * z) * k, H / 2 - (U[0] * x + U[1] * y + U[2] * z) * k, d, k];
      }
      function line(a, b, color, w){
        var p = toScreen(a[0], a[1], a[2]), q = toScreen(b[0], b[1], b[2]);
        ctx.strokeStyle = color; ctx.lineWidth = w;
        ctx.beginPath(); ctx.moveTo(p[0], p[1]); ctx.lineTo(q[0], q[1]); ctx.stroke();
      }
      // floor grid and axes
      var g = radius, i;
      for(i = -4; i <= 4; i++){
        line([i * g / 4, -g, -g], [i * g / 4, -g, g], colors.line, 0.8);
        line([-g, -g, i * g / 4], [g, -g, i * g / 4], colors.line, 0.8);
      }
      ctx.font = '12px "IBM Plex Mono",ui-monospace,monospace';
      ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
      [[1, 0, 0], [0, 1, 0], [0, 0, 1]].forEach(function(a, n){
        line(a.map(function(v){ return -v * g; }), a.map(function(v){ return v * g; }), colors.muted, 1);
        var p = toScreen(a[0] * g * 1.08, a[1] * g * 1.08, a[2] * g * 1.08);
        ctx.fillStyle = colors.muted; ctx.fillText('direction ' + (n + 1), p[0], p[1]);
      });

      // clouds, far to near
      var order = clouds.map(function(c, n){ return {n: n, c: c, p: toScreen(c.c[0], c.c[1], c.c[2])}; })
        .sort(function(a, b){ return a.p[2] - b.p[2]; });
      function quad(cov, a, b){
        var s = 0; for(var i = 0; i < 3; i++) for(var j = 0; j < 3; j++) s += a[i] * cov[i][j] * b[j]; return s;
      }
      order.forEach(function(o){
        // glow: the Gaussian seen from the camera is a 2-D Gaussian with this covariance
        var xx = quad(o.c.cov, R, R), xy = -quad(o.c.cov, R, U), yy = quad(o.c.cov, U, U);
        var mid = (xx + yy) / 2, dif = Math.sqrt((xx - yy) * (xx - yy) / 4 + xy * xy);
        var s1 = Math.sqrt(mid + dif) * o.p[3], s2 = Math.sqrt(Math.max(1e-9, mid - dif)) * o.p[3];
        var col = colors.shapes[o.n], grad = ctx.createRadialGradient(0, 0, 0, 0, 0, 2.6);
        for(var t = 0; t <= 8; t++){ var rr = 2.6 * t / 8; grad.addColorStop(t / 8, rgba(col, t === 8 ? 0 : 0.42 * Math.exp(-rr * rr / 2))); }
        ctx.save();
        ctx.translate(o.p[0], o.p[1]); ctx.rotate(0.5 * Math.atan2(2 * xy, xx - yy)); ctx.scale(s1, s2);
        ctx.fillStyle = grad; ctx.beginPath(); ctx.arc(0, 0, 2.6, 0, 7); ctx.fill();
        ctx.restore();
        // samples z = μ + σ·ε
        ctx.fillStyle = col;
        for(var i = 0; i < CLOUD; i++){
          var p = toScreen(o.c.pts[i * 3], o.c.pts[i * 3 + 1], o.c.pts[i * 3 + 2]);
          var near = Math.max(0, Math.min(1, (p[2] + 1.2) / 2.4)), d = 1.2 + 1.3 * near;
          ctx.globalAlpha = 0.3 + 0.5 * near;
          ctx.fillRect(p[0] - d / 2, p[1] - d / 2, d, d);
        }
        ctx.globalAlpha = 1;
      });
      // means and names on top, so they stay readable
      ctx.font = '600 14px "IBM Plex Sans",system-ui,sans-serif'; ctx.textAlign = 'left'; ctx.lineJoin = 'round';
      order.forEach(function(o){
        ctx.beginPath(); ctx.arc(o.p[0], o.p[1], 5, 0, 7);
        ctx.fillStyle = colors.shapes[o.n]; ctx.fill(); ctx.strokeStyle = colors.bg; ctx.lineWidth = 1.5; ctx.stroke();
        ctx.lineWidth = 4; ctx.strokeText(SHAPES[o.n].name, o.p[0] + 10, o.p[1]);
        ctx.fillStyle = colors.fg; ctx.fillText(SHAPES[o.n].name, o.p[0] + 10, o.p[1]);
      });
      if(marker){
        var m = project(marker), q = toScreen(m[0], m[1], m[2]);
        ctx.strokeStyle = colors.fg; ctx.lineWidth = 1.5;
        ctx.beginPath(); ctx.arc(q[0], q[1], 9, 0, 7);
        ctx.moveTo(q[0] - 14, q[1]); ctx.lineTo(q[0] + 14, q[1]); ctx.moveTo(q[0], q[1] - 14); ctx.lineTo(q[0], q[1] + 14); ctx.stroke();
      }
    }

    var pointers = new Map(), pinch = 0;
    function frame(t){
      raf = 0;
      var dt = lastT ? Math.min(60, t - lastT) : 0; lastT = t;
      if(spin && !pointers.size) yaw += dt * 0.00035;
      if(modelDirty) modelDirty = rebuild();
      draw();
      if(visible && (modelDirty || (spin && !pointers.size))) raf = requestAnimationFrame(frame); else lastT = 0;
    }
    function wake(){ if(visible && !raf) raf = requestAnimationFrame(frame); }
    function setZoom(z){ zoom = Math.max(Z_MIN, Math.min(Z_MAX, z)); wake(); }
    function turn(dx, dy){ yaw -= dx; pitch = Math.max(-1.5, Math.min(1.5, pitch + dy)); wake(); }
    function pinchDist(){ var p = Array.from(pointers.values()); return Math.hypot(p[0].x - p[1].x, p[0].y - p[1].y); }

    cv.addEventListener('pointerdown', function(e){
      if(e.pointerType === 'mouse' && e.button !== 0) return;
      pointers.set(e.pointerId, {x: e.clientX, y: e.clientY});
      try{ cv.setPointerCapture(e.pointerId); }catch(_){}
      if(pointers.size === 2) pinch = pinchDist();
      cv.classList.add('drag');
    });
    cv.addEventListener('pointermove', function(e){
      var p = pointers.get(e.pointerId); if(!p) return;
      var dx = e.clientX - p.x, dy = e.clientY - p.y;
      p.x = e.clientX; p.y = e.clientY;
      if(pointers.size === 1) turn(dx * 0.008, dy * 0.008);
      else if(pointers.size === 2){ var d = pinchDist(); if(pinch) setZoom(zoom * d / pinch); pinch = d; }
    });
    ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(function(n){
      cv.addEventListener(n, function(e){ pointers.delete(e.pointerId); if(!pointers.size) cv.classList.remove('drag'); wake(); });
    });
    cv.addEventListener('wheel', function(e){
      var dy = e.deltaY * (e.deltaMode === 1 ? 16 : 1);
      // at either end of the zoom range the wheel scrolls the page again
      if((dy > 0 && zoom <= Z_MIN) || (dy < 0 && zoom >= Z_MAX)) return;
      e.preventDefault(); setZoom(zoom * Math.exp(-dy * 0.0015));
    }, {passive: false});
    cv.addEventListener('keydown', function(e){
      var k = e.key;
      if(k === 'ArrowLeft') turn(-0.12, 0); else if(k === 'ArrowRight') turn(0.12, 0);
      else if(k === 'ArrowUp') turn(0, -0.12); else if(k === 'ArrowDown') turn(0, 0.12);
      else if(k === '+' || k === '=') setZoom(zoom * 1.2); else if(k === '-') setZoom(zoom / 1.2);
      else return;
      e.preventDefault();
    });
    function setSpin(on){ spin = on; $('#vae-3dspin').textContent = on ? 'Pause rotation' : 'Rotate'; wake(); }
    $('#vae-3dspin').onclick = function(){ setSpin(!spin); };
    $('#vae-3din').onclick = function(){ setZoom(zoom * 1.3); };
    $('#vae-3dout').onclick = function(){ setZoom(zoom / 1.3); };
    $('#vae-3dhome').onclick = function(){ yaw = HOME.yaw; pitch = HOME.pitch; zoom = HOME.zoom; wake(); };
    setSpin(spin);

    new ResizeObserver(function(){
      var dpr = window.devicePixelRatio || 1;
      W = cv.clientWidth; H = cv.clientHeight;
      if(!W) return;
      cv.width = Math.round(W * dpr); cv.height = Math.round(H * dpr);
      if(modelDirty) modelDirty = rebuild();
      draw(); wake();
    }).observe(cv);
    new IntersectionObserver(function(es){ visible = es[es.length - 1].isIntersecting; wake(); }).observe(cv);
    new MutationObserver(function(){ colors = null; wake(); }).observe(document.documentElement, {attributes: true, attributeFilter: ['data-theme']});

    return {
      modelChanged: function(){ modelDirty = true; wake(); },
      reset: function(){ basis = null; radius = 0; marker = null; modelDirty = true; wake(); },
      mark: function(z){ marker = z; wake(); }
    };
  }

  view3d = initView3d();

  drawLoss();
  drawLatent(latentSvg);
  drawLatent(genmap, true);
  generateFrom([0, 0]);
  drawVAENet();
  setPhase(0);
})();

})();
</script>

<script>
(function(){
'use strict';
var K=window.DemoKit,$=K.$,$$=K.$$,PAT=K.PAT,NAMES=K.NAMES,rng=K.rng,mkBm=K.mkBm,paintBm=K.paintBm,placeholder=K.placeholder,renderBits=K.renderBits;
// ==== DIFFUSION CORE ====
var DT=10,DD=25,DK=7,DIN=DD+DT+DK;
function makeSchedule(T){
  var s=0.008,abar=[1],alpha=[1],beta=[0],t,a,prev=1;
  for(t=1;t<=T;t++){
    a=Math.cos(((t/T+s)/(1+s))*Math.PI/2);a=Math.max(0.002,Math.min(0.9999,a*a));
    abar.push(a);alpha.push(a/prev);beta.push(1-a/prev);prev=a;
  }
  return {T:T,abar:abar,alpha:alpha,beta:beta};
}
function zeros(n){return new Float64Array(n)}
function makeMLP(sizes,seed){
  var r=rng(seed),L=[],l,k;
  var g=function(){var u=0,v;while(!u)u=r();v=r();return Math.sqrt(-2*Math.log(u))*Math.cos(2*Math.PI*v)};
  for(l=0;l<sizes.length-1;l++){
    var i=sizes[l],o=sizes[l+1],sc=Math.sqrt(2/(i+o)),W=zeros(o*i);
    for(k=0;k<W.length;k++)W[k]=g()*sc;
    L.push({i:i,o:o,W:W,b:zeros(o),gW:zeros(o*i),gb:zeros(o),mW:zeros(o*i),vW:zeros(o*i),mb:zeros(o),vb:zeros(o)});
  }
  return {L:L,t:0};
}
function mlpRun(m,x){
  var a=[x],cur=x,last=m.L.length-1,l,o,k;
  for(l=0;l<=last;l++){
    var Ly=m.L[l],out=zeros(Ly.o);
    for(o=0;o<Ly.o;o++){
      var s=Ly.b[o],base=o*Ly.i;
      for(k=0;k<Ly.i;k++)s+=Ly.W[base+k]*cur[k];
      out[o]=l<last?Math.tanh(s):s;
    }
    a.push(out);cur=out;
  }
  return a;
}
function mlpBack(m,a,dout){
  var l,o,k;
  for(l=m.L.length-1;l>=0;l--){
    var Ly=m.L[l],inp=a[l],da=l>0?zeros(Ly.i):null;
    for(o=0;o<Ly.o;o++){
      var d=dout[o],base=o*Ly.i;Ly.gb[o]+=d;
      for(k=0;k<Ly.i;k++){Ly.gW[base+k]+=d*inp[k];if(da)da[k]+=Ly.W[base+k]*d}
    }
    if(da){for(k=0;k<Ly.i;k++)da[k]*=1-inp[k]*inp[k];dout=da}
  }
}
function adamStep(m,lr,B){
  var b1=0.9,b2=0.999,l,k;m.t++;
  var c1=1-Math.pow(b1,m.t),c2=1-Math.pow(b2,m.t);
  for(l=0;l<m.L.length;l++){
    var Ly=m.L[l];
    for(k=0;k<Ly.W.length;k++){var g=Ly.gW[k]/B;Ly.mW[k]=b1*Ly.mW[k]+(1-b1)*g;Ly.vW[k]=b2*Ly.vW[k]+(1-b2)*g*g;Ly.W[k]-=lr*(Ly.mW[k]/c1)/(Math.sqrt(Ly.vW[k]/c2)+1e-8);Ly.gW[k]=0}
    for(k=0;k<Ly.b.length;k++){var h=Ly.gb[k]/B;Ly.mb[k]=b1*Ly.mb[k]+(1-b1)*h;Ly.vb[k]=b2*Ly.vb[k]+(1-b2)*h*h;Ly.b[k]-=lr*(Ly.mb[k]/c1)/(Math.sqrt(Ly.vb[k]/c2)+1e-8);Ly.gb[k]=0}
  }
}
function randnD(){var u=0,v;while(!u)u=Math.random();v=Math.random();return Math.sqrt(-2*Math.log(u))*Math.cos(2*Math.PI*v)}
function x0Of(c){var x=zeros(DD);for(var i=0;i<DD;i++)x[i]=PAT[c][i]*2-1;return x}
function addNoise(S,x0,t,eps){var sa=Math.sqrt(S.abar[t]),sb=Math.sqrt(1-S.abar[t]),x=zeros(DD);for(var i=0;i<DD;i++)x[i]=sa*x0[i]+sb*eps[i];return x}
function buildInput(xt,t,cls){
  var v=zeros(DIN),i;
  for(i=0;i<DD;i++)v[i]=xt[i];
  v[DD+t-1]=1;
  if(cls>=0)v[DD+DT+cls]=1;
  return v;
}
function makeExample(S,dropP){
  var c=Math.floor(Math.random()*7),t=1+Math.floor(Math.random()*S.T),eps=zeros(DD),i;
  for(i=0;i<DD;i++)eps[i]=randnD();
  var x0=x0Of(c);
  return {c:c,t:t,eps:eps,x0:x0,xt:addNoise(S,x0,t,eps),cls:Math.random()<dropP?-1:c};
}
function predictEps(m,xt,t,cls){var a=mlpRun(m,buildInput(xt,t,cls));return a[a.length-1]}
function guessX0(S,xt,t,eps){
  var sa=Math.sqrt(S.abar[t]),sb=Math.sqrt(1-S.abar[t]),x=zeros(DD);
  for(var i=0;i<DD;i++)x[i]=Math.max(-1,Math.min(1,(xt[i]-sb*eps[i])/sa));
  return x;
}
function trainBatch(m,S,batch,lr){
  var loss=0,n=batch.length,e,i;
  for(e=0;e<n;e++){
    var ex=batch[e],a=mlpRun(m,buildInput(ex.xt,ex.t,ex.cls)),out=a[a.length-1],d=zeros(DD),sq=0;
    for(i=0;i<DD;i++){var df=out[i]-ex.eps[i];sq+=df*df;d[i]=2*df/DD}
    loss+=sq/DD;mlpBack(m,a,d);
  }
  adamStep(m,lr,n);
  return loss/n;
}
function denoiseStep(m,S,x,t,cls,z){
  var eps=predictEps(m,x,t,cls),x0h=guessX0(S,x,t,eps),ab=S.abar[t],abp=S.abar[t-1],al=S.alpha[t],be=S.beta[t];
  var c0=Math.sqrt(abp)*be/(1-ab),ct=Math.sqrt(al)*(1-abp)/(1-ab),sd=Math.sqrt(Math.max(0,be*(1-abp)/(1-ab))),xp=zeros(DD);
  for(var i=0;i<DD;i++)xp[i]=c0*x0h[i]+ct*x[i]+(t>1&&z?sd*z[i]:0);
  return {eps:eps,x0h:x0h,xprev:xp};
}
// ==== END DIFFUSION CORE ====
var S=makeSchedule(DT);
var HID=128,PCOUNT=DIN*HID+HID+HID*HID+HID+HID*DD+DD,TRAINED_AT=6000,DROP=0.15,BATCH=16;
function clamp01(v){return v<0?0:v>1?1:v}
function darkImg(x){var o=new Array(DD);for(var i=0;i<DD;i++)o[i]=clamp01((x[i]+1)/2);return o}
function darkNoise(e){var o=new Array(DD);for(var i=0;i<DD;i++)o[i]=clamp01(0.5+0.25*e[i]);return o}
function paintErr(el,a,b){
  for(var i=0;i<DD;i++){
    var e=(a[i]-b[i])/2,al=Math.round(Math.min(1,Math.abs(e))*100);
    el.children[i].className='';
    el.children[i].style.background='color-mix(in srgb, var('+(e>0?'--neg':'--accent')+') '+al+'%, var(--surface))';
  }
}
function randVec(){var v=zeros(DD);for(var i=0;i<DD;i++)v[i]=randnD();return v}
function chips(container,withAny,onPick){
  var out=[];
  for(var c=0;c<(withAny?8:7);c++){
    (function(c){
      var b=document.createElement('button');b.type='button';b.className='chip';b.setAttribute('aria-pressed','false');
      var bm=document.createElement('div');bm.className='bm xs';mkBm(bm);
      if(c<7){for(var i=0;i<25;i++)bm.children[i].style.background=PAT[c][i]?'var(--pix-on)':'var(--pix-off)'}
      else placeholder(bm,'ph');
      b.appendChild(bm);b.appendChild(document.createTextNode(c<7?NAMES[c]:'any'));
      b.addEventListener('click',function(){onPick(c<7?c:-1)});
      container.appendChild(b);out.push(b);
    })(c);
  }
  return out;
}
function bmOf(id){return mkBm($(id))}
function pressChips(list,cls){list.forEach(function(b,i){b.setAttribute('aria-pressed',String((i<7?i:-1)===cls))})}

/* ---------- 1. forward process ---------- */
var FW={c:3,t:4,eps:randVec(),timer:0};
var fwX0=bmOf('#df-fwX0'),fwEps=bmOf('#df-fwEps'),fwXt=bmOf('#df-fwXt');
var fwChips=chips($('#df-fwSeg'),false,function(c){FW.c=c;fwStrip();fwRender()});
var fwBms=[],fwBtns=[];
for(var tt=0;tt<=DT;tt++){
  (function(t){
    var b=document.createElement('button');b.type='button';b.className='sfig';
    var bm=document.createElement('div');bm.className='bm sm';mkBm(bm);
    b.appendChild(bm);b.appendChild(document.createTextNode('t='+t));
    b.addEventListener('click',function(){setFwT(t)});
    $('#df-fwStrip').appendChild(b);fwBms.push(bm);fwBtns.push(b);
  })(tt);
}
function fwStrip(){
  var x0=x0Of(FW.c);
  for(var t=0;t<=DT;t++)paintBm(fwBms[t],darkImg(addNoise(S,x0,t,FW.eps)));
}
function fwRender(){
  var x0=x0Of(FW.c),t=FW.t,xt=addNoise(S,x0,t,FW.eps),ab=S.abar[t],k=Math.sqrt(ab),n=Math.sqrt(1-ab);
  pressChips(fwChips,FW.c);
  paintBm(fwX0,darkImg(x0));paintBm(fwEps,darkNoise(FW.eps));paintBm(fwXt,darkImg(xt));
  $('#df-fwK').textContent=k.toFixed(2);$('#df-fwN').textContent=n.toFixed(2);
  $('#df-fwCap').textContent=t===0?'Step 0: the clean picture':(t===DT?'Step '+t+': pure noise, nothing left':'Noisy picture, step '+t);
  $('#df-barK').style.width=(k*100)+'%';$('#df-barN').style.width=(n*100)+'%';
  $('#df-pctK').textContent=k.toFixed(2);$('#df-pctN').textContent=n.toFixed(2);
  $('#df-fwT').value=t;$('#df-fwTOut').textContent=t;
  fwBtns.forEach(function(b,i){b.classList.toggle('cur',i===t)});
  if(TR)nfRender();
}
function setFwT(t){FW.t=t;fwRender()}
$('#df-fwT').addEventListener('input',function(e){clearInterval(FW.timer);$('#df-fwPlay').textContent='Play';setFwT(+e.target.value)});
$('#df-fwNew').addEventListener('click',function(){FW.eps=randVec();fwStrip();fwRender()});
$('#df-fwPlay').addEventListener('click',function(){
  var btn=$('#df-fwPlay');
  if(FW.timer){clearInterval(FW.timer);FW.timer=0;btn.textContent='Play';return}
  if(FW.t>=DT)FW.t=0;fwRender();btn.textContent='Pause';
  FW.timer=setInterval(function(){
    if(FW.t>=DT){clearInterval(FW.timer);FW.timer=0;btn.textContent='Play';return}
    setFwT(FW.t+1);
  },650);
});
fwStrip();fwRender();

/* ---------- 2. training ---------- */
var TR={net:makeMLP([DIN,HID,HID,DD],11),step:0,ema:null,hist:[],running:false,lr:0.003,speed:'normal',phase:0,mode:'idle',
  batch:null,ex:null,pred:null,errLoss:null,lastT:0,doneFlag:false,trained:false,probeAt:-1,probeXT:[],probeZ:[]};
var bX0=bmOf('#df-bX0'),bEps=bmOf('#df-bEps'),bXt=bmOf('#df-bXt'),bPred=bmOf('#df-bPred'),bErr=bmOf('#df-bErr'),bGuess=bmOf('#df-bGuess');
var miniBms=[],minisEl=$('#df-minis');
for(var mi=0;mi<8;mi++){
  var fg=document.createElement('figure'),bm=document.createElement('div');bm.className='bm sm';mkBm(bm);
  var cp=document.createElement('figcaption');cp.textContent=mi<7?NAMES[mi]:'any';
  fg.appendChild(bm);fg.appendChild(cp);minisEl.appendChild(fg);miniBms.push(bm);
}
function newProbes(){
  TR.probeXT=[];TR.probeZ=[];
  for(var k=0;k<8;k++){TR.probeXT.push(randVec());var zs=[null];for(var t=1;t<=DT;t++)zs.push(randVec());TR.probeZ.push(zs)}
}
function refreshProbes(){
  for(var k=0;k<8;k++){
    var x=TR.probeXT[k],cls=k<7?k:-1;
    for(var t=DT;t>=1;t--)x=denoiseStep(TR.net,S,x,t,cls,TR.probeZ[k][t]).xprev;
    paintBm(miniBms[k],darkImg(x));
  }
  TR.probeAt=TR.step;
}
function lrEff(){return TR.lr*(0.1+0.45*(1+Math.cos(Math.PI*Math.min(TR.step,TRAINED_AT)/TRAINED_AT)))}
function makeBatch(){var b=[];for(var i=0;i<BATCH;i++)b.push(makeExample(S,DROP));return b}
function doTrainStep(batch){
  var l=trainBatch(TR.net,S,batch,lrEff());
  TR.step++;TR.ema=TR.ema===null?l:0.95*TR.ema+0.05*l;
  if(TR.step%10===0)TR.hist.push(TR.ema);
  return l;
}
function predictFor(ex){var eps=predictEps(TR.net,ex.xt,ex.t,ex.cls);return {eps:eps,x0h:guessX0(S,ex.xt,ex.t,eps)}}
function mse(a,b){var s=0;for(var i=0;i<DD;i++){var d=a[i]-b[i];s+=d*d}return s/DD}

var PHT={
  0:'Step walks through one training example slowly. Run trains continuously.',
  1:function(){var e=TR.ex;return 'Make an example. A random picture ("'+NAMES[e.c]+'"), a random noise step (t = '+e.t+' of '+DT+') and fresh random noise are mixed into the noisy picture on the right. '+(e.cls<0?'The request is hidden for this example, so the network must cope without being told what to draw.':'The request "'+NAMES[e.c]+'" is given to the network.')},
  2:function(){return 'Predict. The network sees only the noisy picture, the step number and the request. It predicts the noise, and removing that noise gives a guess of the clean picture. Early in training both are nonsense.'},
  3:function(){return 'Compare. Error is predicted noise minus true noise, pixel by pixel. Mean squared error for this example: '+(TR.errLoss===null?'':TR.errLoss.toFixed(3))+'.'},
  4:function(){return TR.mode==='run'?'Running. The panels show a fresh example each frame, scored by the current network. The small pictures show what it generates from fixed noise.':'Nudge. The error, averaged with 15 other random examples, was turned into a small change for each of the '+PCOUNT.toLocaleString('en-US')+' weights. Next Step starts a new example.'}
};
function renderTrain(){
  var ph=TR.phase,e=TR.ex;
  $$('#df-phases li').forEach(function(li){li.classList.toggle('on',+li.dataset.p===ph)});
  var t=PHT[ph];$('#df-phtext').textContent=typeof t==='function'?t():t;
  if(ph>=1&&e){
    $('#df-exName').textContent='Example: '+NAMES[e.c]+', step t = '+e.t+(e.cls<0?', request hidden':'');
    paintBm(bX0,darkImg(e.x0));paintBm(bEps,darkNoise(e.eps));paintBm(bXt,darkImg(e.xt));
  }else{
    $('#df-exName').textContent='One training example';
    placeholder(bX0);placeholder(bEps);placeholder(bXt);
  }
  if(ph>=2&&TR.pred){paintBm(bPred,darkNoise(TR.pred.eps));paintBm(bGuess,darkImg(TR.pred.x0h))}
  else{placeholder(bPred);placeholder(bGuess)}
  if(ph>=3&&TR.pred&&e)paintErr(bErr,TR.pred.eps,e.eps);else placeholder(bErr);
}
function renderStats(){
  var l=TR.ema===null?'–':TR.ema.toFixed(3);
  $('#df-stats').innerHTML='update <b>'+TR.step.toLocaleString('en-US')+'</b> · loss <b>'+l+'</b>'+(TR.trained?' · <span style="color:var(--good)">trained</span>':'');
  $('#df-btnRun').textContent=TR.running?'Pause':'Run';
  $('#df-untrained').classList.toggle('show',TR.step<1500);
}
function renderLoss(){
  var W=400,H=150,L=34,R=8,Tm=8,B=22,svg=$('#df-loss'),h=TR.hist,n=h.length;
  var yMin=Math.log10(0.02),yMax=Math.log10(1.2);
  var Y=function(v){return Tm+(1-(Math.log10(Math.max(0.02,Math.min(1.2,v)))-yMin)/(yMax-yMin))*(H-Tm-B)};
  var out='';
  [1,0.3,0.1,0.03].forEach(function(v){var y=Y(v);out+='<line class="gl" x1="'+L+'" x2="'+(W-R)+'" y1="'+y+'" y2="'+y+'"/><text x="'+(L-5)+'" y="'+(y+3)+'" text-anchor="end">'+v+'</text>'});
  if(n<2)out+='<text x="'+(W/2)+'" y="'+(H/2)+'" text-anchor="middle">Press Run or Step. The curve appears here.</text>';
  else{
    var step=Math.max(1,Math.ceil(n/300)),pts=[],X=function(i){return L+i/(n-1)*(W-L-R)};
    for(var i=0;i<n;i+=step)pts.push(X(i).toFixed(1)+','+Y(h[i]).toFixed(1));
    if((n-1)%step!==0)pts.push(X(n-1).toFixed(1)+','+Y(h[n-1]).toFixed(1));
    out+='<polyline class="ln" points="'+pts.join(' ')+'"/><circle cx="'+X(n-1)+'" cy="'+Y(h[n-1])+'" r="3"/>';
    out+='<text x="'+L+'" y="'+(H-6)+'">update 10</text><text x="'+(W-R)+'" y="'+(H-6)+'" text-anchor="end">update '+(n*10)+'</text>';
  }
  svg.innerHTML=out;
}
function renderAllTrain(){renderTrain();renderStats();renderLoss();nfRender();wordsRender()}

/* The noisy picture from section 1 going through the training network */
var NF={cv:$('#df-nf'),SHOW:12,W:1060,H:470,flash:null,raf:0};
function nfExample(){
  var x0=x0Of(FW.c);
  return {c:FW.c,t:FW.t,eps:FW.eps,x0:x0,xt:addNoise(S,x0,FW.t,FW.eps),cls:FW.c};
}
function signed(v){return (v<0?'−':'+')+Math.abs(v).toFixed(2)}
function onScreen(el){var r=el.getBoundingClientRect();return r.width>0&&r.bottom>0&&r.top<innerHeight}
function nfRender(force){
  var cv=NF.cv;if(!force&&!onScreen(cv))return;
  var w=cv.clientWidth;if(!w)return;
  var dpr=window.devicePixelRatio||1,k=w/NF.W,pw=Math.round(w*dpr),ph=Math.round(NF.H*k*dpr);
  if(cv.width!==pw||cv.height!==ph){cv.width=pw;cv.height=ph;cv.style.height=(NF.H*k)+'px'}
  var x=cv.getContext('2d'),cs=getComputedStyle(document.documentElement),col=function(n){return cs.getPropertyValue(n).trim()};
  var fg=col('--fg'),muted=col('--muted'),line=col('--line'),pos=col('--accent'),neg=col('--neg'),good=col('--good'),surf=col('--surface');
  x.setTransform(k*dpr,0,0,k*dpr,0,0);x.clearRect(0,0,NF.W,NF.H);
  var ex=nfExample(),on=ex.t>0,L=TR.net.L,N=NF.SHOW,i,j,l;
  var a=on?mlpRun(TR.net,buildInput(ex.xt,ex.t,ex.cls)):null,pred=on?a[3]:null;
  var C=20,mono='"IBM Plex Mono",ui-monospace,monospace',sans='"IBM Plex Sans",system-ui,sans-serif';
  var hy=function(j){return 58+j*30};
  var cellXY=function(x0,y0){return function(i){return [x0+(i%5+.5)*C,y0+(Math.floor(i/5)+.5)*C]}};
  var pIn=cellXY(30,58),pOut=cellXY(640,173);
  var inXY=function(i){return i<DD?pIn(i):i<DD+DT?[30+(i-DD+.5)*10,218]:[124,266+(i-DD-DT)*22]};
  var h1=function(j){return [330,hy(j)]},h2=function(j){return [490,hy(j)]};
  var from=[inXY,h1,h2],to=[h1,h2,pOut],nf=[DIN,N,N],nt=[N,N,DD];
  var age=NF.flash?performance.now()-NF.flash.t0:1e9,fade=Math.max(0,1-age/1600);
  // weights, then the ones training has just moved
  for(l=0;l<3;l++){
    var Ly=L[l],mx=1e-9;
    for(j=0;j<nt[l];j++)for(i=0;i<nf[l];i++)mx=Math.max(mx,Math.abs(Ly.W[j*Ly.i+i]));
    for(j=0;j<nt[l];j++)for(i=0;i<nf[l];i++){
      var wv=Ly.W[j*Ly.i+i],m=Math.abs(wv)/mx,live=on&&(l>0||i<DD||a[0][i]!==0);
      x.globalAlpha=(live?(l===0&&i>=DD?.25+.7*m:.04+.4*m):.03);x.lineWidth=.4+1.5*m;x.strokeStyle=wv>=0?pos:neg;
      var p=from[l](i),q=to[l](j);x.beginPath();x.moveTo(p[0],p[1]);x.lineTo(q[0],q[1]);x.stroke();
      if(fade>0){
        var dm=Math.abs(NF.flash.d[l][j*Ly.i+i])/NF.flash.m[l];
        if(dm>.35){x.globalAlpha=fade*dm*.3;x.lineWidth=.9;x.strokeStyle=good;x.stroke()}
      }
    }
  }
  x.globalAlpha=1;
  function text(s,px,py,o){o=o||{};x.font=(o.w||'400')+' '+(o.s||13)+'px '+(o.f||sans);x.fillStyle=o.c||muted;x.textAlign=o.a||'center';x.textBaseline='middle';x.strokeStyle=surf;x.lineWidth=5;x.lineJoin='round';x.strokeText(s,px,py);x.fillText(s,px,py)}
  function grid(x0,y0,fill){
    for(var i=0;i<DD;i++){x.fillStyle=fill?fill(i):surf;x.fillRect(x0+i%5*C,y0+Math.floor(i/5)*C,C+.3,C+.3)}
    x.strokeStyle=fg;x.lineWidth=1;x.strokeRect(x0,y0,5*C,5*C);
  }
  // inputs
  var xtD=darkImg(ex.xt);grid(30,58,function(i){return K.gray(xtD[i])});
  text('noisy picture',80,40,{c:fg});
  text('step t = '+ex.t,80,196,{c:fg});
  for(i=0;i<DT;i++){x.fillStyle=i===ex.t-1?pos:surf;x.fillRect(30+i*10,212,10,12);x.strokeStyle=muted;x.lineWidth=.8;x.strokeRect(30+i*10,212,10,12)}
  text('word',80,244,{c:fg});
  for(i=0;i<DK;i++){
    var sel=on&&i===ex.cls,wy=266+i*22;
    x.beginPath();x.arc(124,wy,7,0,7);x.fillStyle=sel?pos:surf;x.fill();x.strokeStyle=muted;x.lineWidth=1;x.stroke();
    text(NAMES[i],110,wy,{a:'right',c:sel?fg:muted,w:sel?'600':'400',s:14});
  }
  // hidden units, colored by activation
  [[330,1],[490,2]].forEach(function(h){
    text('hidden '+h[1],h[0],30,{c:fg});
    for(var j=0;j<N;j++){
      var v=on?a[h[1]][j]:0;
      x.beginPath();x.arc(h[0],hy(j),8,0,7);x.fillStyle=surf;x.fill();
      x.globalAlpha=Math.min(1,Math.abs(v));x.fillStyle=v>=0?pos:neg;x.fill();x.globalAlpha=1;x.strokeStyle=muted;x.lineWidth=1;x.stroke();
    }
    text('12 of 128',h[0],412,{s:12});
  });
  // predicted − true = difference
  var pd=on?darkNoise(pred):null,td=darkNoise(ex.eps);
  grid(640,173,on?function(i){return K.gray(pd[i])}:null);
  text('predicted noise',690,136,{c:fg});text('from the network',690,154,{s:12});
  text('−',768,223,{s:22,c:fg});
  grid(796,173,on?function(i){return K.gray(td[i])}:null);
  text('true noise',846,136,{c:fg});text('random, we added it',846,154,{s:12});
  text('=',924,223,{s:22,c:fg});
  grid(946,173,null);
  if(on)for(i=0;i<DD;i++){
    var e=(pred[i]-ex.eps[i])/2;x.globalAlpha=Math.min(1,Math.abs(e));x.fillStyle=e>0?neg:pos;x.fillRect(946+i%5*C,173+Math.floor(i/5)*C,C,C);
  }
  x.globalAlpha=1;x.strokeStyle=fg;x.lineWidth=1;x.strokeRect(946,173,100,100);
  text('difference',996,154,{c:fg});
  var loss=on?mse(pred,ex.eps):0;
  text(on?'loss '+loss.toFixed(3):'no loss',996,294,{f:mono,s:16,c:fg,w:'500'});
  // the way back
  x.strokeStyle=on?good:line;x.lineWidth=1.6;x.setLineDash([6,5]);
  x.beginPath();x.moveTo(996,310);x.lineTo(996,440);x.lineTo(230,440);x.lineTo(230,424);x.stroke();x.setLineDash([]);
  x.fillStyle=on?good:line;x.beginPath();x.moveTo(230,414);x.lineTo(224,426);x.lineTo(236,426);x.fill();
  text('backpropagation: use the difference to nudge every weight',690,456,{c:on?good:muted});

  $('#df-nfStats').innerHTML='update <b>'+TR.step.toLocaleString('en-US')+'</b>'+(on?' · loss here <b>'+loss.toFixed(3)+'</b>':'');
  $('#df-nfOne').disabled=!on;
  if(!on)$('#df-nfText').textContent='Step 0 is the clean picture. No noise was added, so there is nothing for the network to find. Move the step slider above to 1 or more.';
  else{
    var b=0;for(i=1;i<DD;i++)if(Math.abs(pred[i]-ex.eps[i])>Math.abs(pred[b]-ex.eps[b]))b=i;
    var df=pred[b]-ex.eps[b];
    $('#df-nfText').textContent='Worst pixel now: row '+(Math.floor(b/5)+1)+', column '+(b%5+1)+'. We added '+signed(ex.eps[b])+', the network says '+signed(pred[b])+', so the difference is '+signed(df)+' and it adds '+(df*df).toFixed(2)+' to the sum. The loss is the average of all 25 squared differences.';
  }
}
function nfTrain(batches){
  var before=TR.net.L.map(function(l){return Float64Array.from(l.W)});
  batches.forEach(doTrainStep);
  if(!TR.doneFlag&&TR.step>=TRAINED_AT){TR.doneFlag=true;TR.trained=true;TR.running=false}
  var d=TR.net.L.map(function(l,n){return l.W.map(function(v,i){return v-before[n][i]})});
  NF.flash={t0:performance.now(),d:d,m:d.map(function(v){var m=1e-12;for(var i=0;i<v.length;i++)m=Math.max(m,Math.abs(v[i]));return m})};
  refreshProbes();renderAllTrain();
  if(!NF.raf)NF.raf=requestAnimationFrame(nfFade);
}
function nfFade(){
  NF.raf=0;nfRender();
  if(NF.flash&&performance.now()-NF.flash.t0<1600)NF.raf=requestAnimationFrame(nfFade);
}
// this picture plus 15 random ones, the same batch size as the training below
$('#df-nfOne').addEventListener('click',function(){var b=makeBatch();b[0]=nfExample();nfTrain([b])});
$('#df-nfMany').addEventListener('click',function(){var bs=[];for(var i=0;i<100;i++)bs.push(makeBatch());nfTrain(bs)});
new ResizeObserver(function(){nfRender(true)}).observe(NF.cv.parentNode);

/* One static, eight words */
function newStatic(){var z=[null];for(var t=1;t<=DT;t++)z.push(randVec());return {x:randVec(),z:z}}
var WD={s:newStatic(),src:bmOf('#df-wdX'),grid:$('#df-wdGrid'),bms:[]};
for(var wi=0;wi<8;wi++){
  var wf=document.createElement('figure'),wb=document.createElement('div'),wc=document.createElement('figcaption');
  wb.className='bm';mkBm(wb);
  wc.innerHTML='<b>'+(wi<7?NAMES[wi]:'any')+'</b><span>'+NAMES.map(function(_,i){return i===wi?1:0}).join(' ')+'</span>';
  wf.appendChild(wb);wf.appendChild(wc);WD.grid.appendChild(wf);WD.bms.push(wb);
}
function wordsRender(force){
  if(!force&&!onScreen(WD.grid))return;
  paintBm(WD.src,darkImg(WD.s.x));
  WD.bms.forEach(function(bm,c){
    for(var x=WD.s.x,t=DT;t>=1;t--)x=denoiseStep(TR.net,S,x,t,c<7?c:-1,WD.s.z[t]).xprev;
    paintBm(bm,darkImg(x));
  });
  $('#df-wdStats').innerHTML='update <b>'+TR.step.toLocaleString('en-US')+'</b>'+(TR.step<1500?' · <span style="color:var(--neg)">barely trained, press Run in section 2</span>':'');
}
$('#df-wdNew').addEventListener('click',function(){WD.s=newStatic();wordsRender(true)});
wordsRender(true);
// both views skip drawing while off screen, so catch up when they scroll into view
new IntersectionObserver(function(es){if(es[es.length-1].isIntersecting)nfRender(true)}).observe(NF.cv);
new IntersectionObserver(function(es){if(es[es.length-1].isIntersecting)wordsRender(true)}).observe(WD.grid);

var raf=0;
function kick(){if(!raf)raf=requestAnimationFrame(loop)}
function showLive(){
  var ex=makeExample(S,DROP);TR.ex=ex;TR.pred=predictFor(ex);TR.errLoss=mse(TR.pred.eps,ex.eps);TR.phase=4;TR.mode='run';
}
function loop(ts){
  raf=0;
  var visible=!$('#panel-diffusion').hidden;
  if(TR.running&&visible){
    if(TR.speed==='slow'){if(ts-TR.lastT>=140){TR.lastT=ts;doTrainStep(makeBatch())}}
    else{var t0=performance.now(),budget=TR.speed==='fast'?40:14;do{doTrainStep(makeBatch())}while(performance.now()-t0<budget)}
    if(!TR.doneFlag&&TR.step>=TRAINED_AT){TR.doneFlag=true;TR.trained=true;TR.running=false}
    showLive();
    if(TR.step-TR.probeAt>=(TR.speed==='slow'?1:25)||!TR.running)refreshProbes();
    renderAllTrain();
  }
  if(TR.running)kick();
}
$('#df-btnRun').addEventListener('click',function(){
  TR.running=!TR.running;TR.lastT=0;if(TR.running)TR.mode='run';
  renderAllTrain();kick();
});
$('#df-btnStep').addEventListener('click',function(){
  TR.running=false;TR.mode='step';
  if(TR.phase===4||TR.phase===0)TR.phase=1;else TR.phase++;
  if(TR.phase===1){TR.batch=makeBatch();TR.ex=TR.batch[0];TR.pred=null;TR.errLoss=null}
  else if(TR.phase===2){TR.pred=predictFor(TR.ex)}
  else if(TR.phase===3){TR.errLoss=mse(TR.pred.eps,TR.ex.eps)}
  else if(TR.phase===4){doTrainStep(TR.batch);TR.mode='step';if(!TR.doneFlag&&TR.step>=TRAINED_AT){TR.doneFlag=true;TR.trained=true}refreshProbes()}
  renderAllTrain();
});
$('#df-btnReset').addEventListener('click',function(){
  TR.running=false;TR.net=makeMLP([DIN,HID,HID,DD],Math.floor(Math.random()*100000)+1);TR.step=0;TR.ema=null;TR.hist=[];
  TR.phase=0;TR.mode='idle';TR.batch=null;TR.ex=null;TR.pred=null;TR.errLoss=null;TR.doneFlag=false;TR.trained=false;
  newProbes();refreshProbes();renderAllTrain();
});
$('#df-speed').addEventListener('change',function(e){TR.speed=e.target.value});
$('#df-lr').addEventListener('input',function(e){TR.lr=+e.target.value;$('#df-lrOut').textContent=TR.lr.toFixed(4)});
newProbes();refreshProbes();renderAllTrain();

/* ---------- 3. generating ---------- */
var GN={cls:null,mode:'auto',stage:-1,xT:null,steps:[],timer:0};
var gCur=bmOf('#df-gCur'),gEps=bmOf('#df-gEps'),gX0=bmOf('#df-gX0'),gNext=bmOf('#df-gNext'),resBm=bmOf('#df-resBm');
var gChips=chips($('#df-gSeg'),true,function(c){startGen(c)});
var gBms=[],gBtns=[];
for(var j=0;j<=DT;j++){
  var gb=document.createElement('div');gb.className='sfig static';
  var gbm=document.createElement('div');gbm.className='bm sm';mkBm(gbm);
  gb.appendChild(gbm);gb.appendChild(document.createTextNode('t='+(DT-j)));
  $('#df-gStrip').appendChild(gb);gBms.push(gbm);gBtns.push(gb);
}
function startGen(cls){
  clearTimeout(GN.timer);
  GN.cls=cls;GN.xT=randVec();GN.steps=[];
  var x=GN.xT;
  for(var t=DT;t>=1;t--){
    var r=denoiseStep(TR.net,S,x,t,cls,randVec());
    GN.steps.push({t:t,xin:x,eps:r.eps,x0h:r.x0h,xout:r.xprev});x=r.xprev;
  }
  GN.stage=0;renderGen();
  if(GN.mode==='auto')GN.timer=setTimeout(advance,800);
}
function advance(){
  if(GN.cls===null||GN.stage>=DT)return;
  GN.stage++;renderGen();
  if(GN.mode==='auto'&&GN.stage<DT)GN.timer=setTimeout(advance,650);
}
function reqName(c){return c<0?'anything':'"'+NAMES[c]+'"'}
function renderGen(){
  var s=GN.stage,c=GN.cls;
  pressChips(gChips,c===null?99:c);
  for(var j=0;j<=DT;j++){
    var known=s>=0&&(j===0||s>=j),x=j===0?GN.xT:(GN.steps[j-1]&&GN.steps[j-1].xout);
    if(known&&x)paintBm(gBms[j],darkImg(x));else placeholder(gBms[j],'unk');
    gBtns[j].classList.toggle('cur',s>=0&&j===s);
  }
  var text='Pick something to generate.';
  if(s<0){[gCur,gEps,gX0,gNext].forEach(function(b){placeholder(b,'unk')});$('#df-gCurCap').textContent='Noisy picture'}
  else if(s===0){
    paintBm(gCur,darkImg(GN.xT));[gEps,gX0,gNext].forEach(function(b){placeholder(b,'unk')});
    $('#df-gCurCap').textContent='Pure noise, t = '+DT;
    text='Start. The first picture is pure random noise with no picture hidden in it. The request is '+reqName(c)+'. Nothing has been drawn yet.';
  }else{
    var st=GN.steps[s-1],t=st.t,ab=S.abar[t],abp=S.abar[t-1],w=Math.sqrt(abp)*S.beta[t]/(1-ab);
    paintBm(gCur,darkImg(st.xin));paintBm(gEps,darkNoise(st.eps));paintBm(gX0,darkImg(st.x0h));paintBm(gNext,darkImg(st.xout));
    $('#df-gCurCap').textContent='Noisy picture, t = '+t;
    text='Step '+s+' of '+DT+' (noise level t = '+t+'). The network looks at the noisy picture, the step number and the request, and predicts the noise. Removing it gives a guess of the finished picture. '+(t>1?'The next picture moves '+Math.round(w*100)+'% of the way toward that guess and gets a little fresh noise.':'This is the last step, so the next picture is the guess itself.');
  }
  $('#df-gtext').textContent=text;
  var res=$('#df-result');
  if(s===DT){
    var fin=GN.steps[DT-1].xout,bits=[],i,best=-1,bd=99;
    for(i=0;i<DD;i++)bits.push(fin[i]>0?1:0);
    for(i=0;i<DD;i++)resBm.children[i].style.background=bits[i]?'var(--pix-on)':'var(--pix-off)';
    renderBits($('#df-resBits'),bits);
    for(var q=0;q<7;q++){var d=0;for(i=0;i<DD;i++)if(PAT[q][i]!==bits[i])d++;if(d<bd){bd=d;best=q}}
    if(c>=0){
      var off=0;for(i=0;i<DD;i++)if(PAT[c][i]!==bits[i])off++;
      $('#df-resTitle').textContent='Generated: '+NAMES[c];
      $('#df-resNote').textContent=off===0?'A perfect "'+NAMES[c]+'". All 25 pixels match our world.':off+' of 25 pixels differ from "'+NAMES[c]+'"'+(best!==c?', and it is closest to "'+NAMES[best]+'" ('+bd+' differ).':'.')+' Training more usually fixes this.';
    }else{
      $('#df-resTitle').textContent=bd===0?'The network chose: '+NAMES[best]:'Not one of our seven';
      $('#df-resNote').textContent=bd===0?'With no request it picked one of our seven pictures by itself. Generate again for a different one.':'Closest is "'+NAMES[best]+'" ('+bd+' pixels differ). Drawing with no request is harder, so this happens more often.';
    }
    res.hidden=false;
  }else res.hidden=true;
  $('#df-btnNext').disabled=!(GN.mode==='step'&&c!==null&&s<DT);
  $('#df-btnGen').disabled=c===null;
}
$('#df-btnGen').addEventListener('click',function(){if(GN.cls!==null)startGen(GN.cls)});
$('#df-btnNext').addEventListener('click',advance);
$$('#df-modeSeg button').forEach(function(b){b.addEventListener('click',function(){
  GN.mode=b.dataset.mode;
  $$('#df-modeSeg button').forEach(function(x){x.setAttribute('aria-pressed',String(x===b))});
  clearTimeout(GN.timer);
  if(GN.mode==='auto'&&GN.cls!==null&&GN.stage<DT)GN.timer=setTimeout(advance,500);
  renderGen();
})});
renderGen();
})();
</script>
<script>
(function(){
'use strict';
var K=window.DemoKit,$=K.$,$$=K.$$,rng=K.rng;
// ==== LLM CORE ====
// A one-layer, one-head transformer language model. Row-major Float64Arrays, no libraries.
var VOCAB=['the','a','I','you','he','she','is','are','like','see','have','dog','cat','big','small','happy','.'];
var NV=VOCAB.length,DOT=NV-1;
var WID={};VOCAB.forEach(function(w,i){WID[w.toLowerCase()]=i});
// Every distinct sentence from the pasted text (the pasted text repeats the same block three times).
var CORPUS=['see a big dog.','The big dog is happy.','I like the big dog.','You see the big dog.','You like the big dog.',
'He see a small cat.','The small cat is happy.','He like the small cat.','She see the small cat.','She like the small cat.',
'I have a big dog.','You have a small cat.','He have a big dog.','She have a small cat.','I see the big dog.',
'You see the small cat.','He see the big dog.','You like the small cat.','He like the big dog.','The dog is big.',
'The cat is small.','The dog is happy.','The cat is happy.','I see a dog.','You see a cat.','He see a dog.','She see a cat.',
'I like a dog.','You like a cat.','He like a dog.','She like a cat.','I have the dog.','You have the cat.','He have the dog.',
'She have the cat.','The big dog is the dog.','The small cat is the cat.','I see the dog.','You like the cat.','He is happy.',
'She is happy.','I like the dog.','He like the dog.','She like the cat.','I see you.','You see I.','He see she.','She see he.',
'I like you.','You like I.','He like she.','She like he.','The dog I see is big.','The cat you see is small.',
'The dog I like is happy.','The cat you like is happy.','I have the big dog.','You have the small cat.',
'He have the big dog.','She have the small cat.','I see a big dog.'];
function tokenize(s){return s.toLowerCase().replace(/\./g,' ').trim().split(/\s+/).filter(Boolean)}
// each sentence becomes  . w1 w2 ... wn .   the model reads all but the last token and must predict all but the first
var SEQS=CORPUS.map(function(s){
  var ids=[DOT].concat(tokenize(s).map(function(w){return WID[w]}),[DOT]);
  return {text:s,x:ids.slice(0,-1),y:ids.slice(1)};
});
var TM=SEQS.reduce(function(m,s){return Math.max(m,s.x.length)},0);
var D=8,HID=16;
var SHAPES={E:[NV,D],P:[TM,D],Wq:[D,D],Wk:[D,D],Wv:[D,D],Wo:[D,D],W1:[D,HID],b1:[1,HID],W2:[HID,D],b2:[1,D],U:[D,NV],bu:[1,NV]};
var PNAMES=Object.keys(SHAPES);
function nParams(){var n=0;PNAMES.forEach(function(k){n+=SHAPES[k][0]*SHAPES[k][1]});return n}
function makeModel(seed){
  var r=rng(seed);
  var g=function(){var u=0,v;while(!u)u=r();v=r();return Math.sqrt(-2*Math.log(u))*Math.cos(2*Math.PI*v)};
  var SC={E:0.5,P:0.3,Wq:0.5,Wk:0.5,Wv:0.5,Wo:0.4,W1:0.5,W2:0.4,U:0.4};
  var m={p:{},g:{},m1:{},m2:{},t:0};
  PNAMES.forEach(function(n){
    var len=SHAPES[n][0]*SHAPES[n][1],a=new Float64Array(len),s=SC[n]||0;
    for(var i=0;i<len;i++)a[i]=s*g();
    m.p[n]=a;m.g[n]=new Float64Array(len);m.m1[n]=new Float64Array(len);m.m2[n]=new Float64Array(len);
  });
  return m;
}
function snapshot(m){var o={};PNAMES.forEach(function(n){o[n]=Float64Array.from(m.p[n])});return o}
// C = A(n×k) · B(k×m)
function mm(A,n,k,B,m){
  var C=new Float64Array(n*m),i,a,b;
  for(i=0;i<n;i++)for(a=0;a<k;a++){var v=A[i*k+a];if(v===0)continue;for(b=0;b<m;b++)C[i*m+b]+=v*B[a*m+b]}
  return C;
}
// dW(k×m) += Aᵀ(k×n) · dC(n×m)
function accW(dW,A,n,k,dC,m){
  for(var i=0;i<n;i++)for(var a=0;a<k;a++){var v=A[i*k+a];for(var b=0;b<m;b++)dW[a*m+b]+=v*dC[i*m+b]}
}
// out(n×k) = dC(n×m) · Bᵀ, where B is k×m
function mulT(dC,n,m,B,k){
  var o=new Float64Array(n*k);
  for(var i=0;i<n;i++)for(var a=0;a<k;a++){var s=0;for(var b=0;b<m;b++)s+=dC[i*m+b]*B[a*m+b];o[i*k+a]=s}
  return o;
}
function forward(p,x){
  var T=x.length,i,j,c,h,v;
  var X=new Float64Array(T*D);
  for(i=0;i<T;i++)for(c=0;c<D;c++)X[i*D+c]=p.E[x[i]*D+c]+p.P[i*D+c];
  var Q=mm(X,T,D,p.Wq,D),K=mm(X,T,D,p.Wk,D),Vv=mm(X,T,D,p.Wv,D);
  var sc=1/Math.sqrt(D),S=new Float64Array(T*T),A=new Float64Array(T*T);
  for(i=0;i<T;i++){
    var mx=-1e30;
    for(j=0;j<=i;j++){var s=0;for(c=0;c<D;c++)s+=Q[i*D+c]*K[j*D+c];s*=sc;S[i*T+j]=s;if(s>mx)mx=s}
    var sum=0;
    for(j=0;j<=i;j++){var e=Math.exp(S[i*T+j]-mx);A[i*T+j]=e;sum+=e}
    for(j=0;j<=i;j++)A[i*T+j]/=sum;
  }
  var Z=mm(A,T,T,Vv,D),ZO=mm(Z,T,D,p.Wo,D),H1=new Float64Array(T*D);
  for(i=0;i<T*D;i++)H1[i]=X[i]+ZO[i];
  var M1=mm(H1,T,D,p.W1,HID),R=new Float64Array(T*HID);
  for(i=0;i<T;i++)for(h=0;h<HID;h++){v=M1[i*HID+h]+p.b1[h];M1[i*HID+h]=v;R[i*HID+h]=v>0?v:0}
  var F=mm(R,T,HID,p.W2,D),H2=new Float64Array(T*D);
  for(i=0;i<T;i++)for(c=0;c<D;c++)H2[i*D+c]=H1[i*D+c]+F[i*D+c]+p.b2[c];
  var L=mm(H2,T,D,p.U,NV),Pr=new Float64Array(T*NV);
  for(i=0;i<T;i++){
    var m2=-1e30,z=0,b;
    for(b=0;b<NV;b++){L[i*NV+b]+=p.bu[b];if(L[i*NV+b]>m2)m2=L[i*NV+b]}
    for(b=0;b<NV;b++){var q=Math.exp(L[i*NV+b]-m2);Pr[i*NV+b]=q;z+=q}
    for(b=0;b<NV;b++)Pr[i*NV+b]/=z;
  }
  return {x:x,T:T,X:X,Q:Q,K:K,V:Vv,S:S,A:A,Z:Z,H1:H1,M1:M1,R:R,H2:H2,L:L,Pr:Pr};
}
// mean over positions of -log p(correct next word); per[] gets each position's loss
function lossOf(c,y,per){
  var l=0;
  for(var i=0;i<c.T;i++){var q=-Math.log(Math.max(1e-12,c.Pr[i*NV+y[i]]));if(per)per[i]=q;l+=q}
  return l/c.T;
}
// adds scale × ∂loss/∂param into m.g
function backward(m,c,y,scale){
  var p=m.p,g=m.g,T=c.T,i,j,a,b,h,cc;
  var dL=new Float64Array(T*NV);
  for(i=0;i<T;i++){for(b=0;b<NV;b++)dL[i*NV+b]=c.Pr[i*NV+b]*scale/T;dL[i*NV+y[i]]-=scale/T}
  accW(g.U,c.H2,T,D,dL,NV);
  for(i=0;i<T;i++)for(b=0;b<NV;b++)g.bu[b]+=dL[i*NV+b];
  var dH2=mulT(dL,T,NV,p.U,D);
  accW(g.W2,c.R,T,HID,dH2,D);
  for(i=0;i<T;i++)for(a=0;a<D;a++)g.b2[a]+=dH2[i*D+a];
  var dM=mulT(dH2,T,D,p.W2,HID);
  for(i=0;i<T*HID;i++)if(c.M1[i]<=0)dM[i]=0;
  accW(g.W1,c.H1,T,D,dM,HID);
  for(i=0;i<T;i++)for(h=0;h<HID;h++)g.b1[h]+=dM[i*HID+h];
  var dH1=mulT(dM,T,HID,p.W1,D);
  for(i=0;i<T*D;i++)dH1[i]+=dH2[i];
  accW(g.Wo,c.Z,T,D,dH1,D);
  var dZ=mulT(dH1,T,D,p.Wo,D),dX=Float64Array.from(dH1);
  var dA=new Float64Array(T*T),dV=new Float64Array(T*D),dS=new Float64Array(T*T),dQ=new Float64Array(T*D),dK=new Float64Array(T*D);
  var sc=1/Math.sqrt(D);
  for(i=0;i<T;i++){
    for(j=0;j<=i;j++){
      var s=0;
      for(cc=0;cc<D;cc++){s+=dZ[i*D+cc]*c.V[j*D+cc];dV[j*D+cc]+=c.A[i*T+j]*dZ[i*D+cc]}
      dA[i*T+j]=s;
    }
    var dot=0;
    for(j=0;j<=i;j++)dot+=c.A[i*T+j]*dA[i*T+j];
    for(j=0;j<=i;j++){
      var ds=c.A[i*T+j]*(dA[i*T+j]-dot)*sc;dS[i*T+j]=ds;
      for(cc=0;cc<D;cc++){dQ[i*D+cc]+=ds*c.K[j*D+cc];dK[j*D+cc]+=ds*c.Q[i*D+cc]}
    }
  }
  accW(g.Wq,c.X,T,D,dQ,D);accW(g.Wk,c.X,T,D,dK,D);accW(g.Wv,c.X,T,D,dV,D);
  var t1=mulT(dQ,T,D,p.Wq,D),t2=mulT(dK,T,D,p.Wk,D),t3=mulT(dV,T,D,p.Wv,D);
  for(i=0;i<T*D;i++)dX[i]+=t1[i]+t2[i]+t3[i];
  for(i=0;i<T;i++)for(cc=0;cc<D;cc++){g.E[c.x[i]*D+cc]+=dX[i*D+cc];g.P[i*D+cc]+=dX[i*D+cc]}
}
function adamStep(m,lr){
  var b1=0.9,b2=0.999,i,nrm=0;
  PNAMES.forEach(function(k){var a=m.g[k];for(i=0;i<a.length;i++)nrm+=a[i]*a[i]});
  nrm=Math.sqrt(nrm);var clip=nrm>1?1/nrm:1;
  m.t++;
  var c1=1-Math.pow(b1,m.t),c2=1-Math.pow(b2,m.t);
  PNAMES.forEach(function(k){
    var P=m.p[k],G=m.g[k],M1=m.m1[k],M2=m.m2[k];
    for(i=0;i<P.length;i++){
      var gr=G[i]*clip;
      M1[i]=b1*M1[i]+(1-b1)*gr;M2[i]=b2*M2[i]+(1-b2)*gr*gr;
      P[i]-=lr*(M1[i]/c1)/(Math.sqrt(M2[i]/c2)+1e-8);
      G[i]=0;
    }
  });
  return nrm;
}
function trainBatch(m,batch,lr){
  var l=0,n=batch.length;
  for(var e=0;e<n;e++){var c=forward(m.p,batch[e].x);l+=lossOf(c,batch[e].y);backward(m,c,batch[e].y,1/n)}
  var gn=adamStep(m,lr);
  return {loss:l/n,gnorm:gn};
}
// the best average loss any model could reach on this corpus: it must guess between the real continuations
function floorLoss(){
  var cnt={},t,key;
  SEQS.forEach(function(q){for(t=0;t<q.x.length;t++){
    key=q.x.slice(0,t+1).join(',');
    var o=cnt[key]||(cnt[key]={n:0,c:{}});o.n++;o.c[q.y[t]]=(o.c[q.y[t]]||0)+1;
  }});
  var tot=0;
  SEQS.forEach(function(q){var l=0;for(t=0;t<q.x.length;t++){key=q.x.slice(0,t+1).join(',');var o=cnt[key];l-=Math.log(o.c[q.y[t]]/o.n)}tot+=l/q.x.length});
  return tot/SEQS.length;
}
// probabilities for the word after ctx (token ids, length ≤ TM). temp 0 means greedy.
function nextDist(p,ctx,temp){
  var c=forward(p,ctx),T=c.T,out=new Float64Array(NV),b;
  if(!(temp>0)){var bi=0;for(b=1;b<NV;b++)if(c.L[(T-1)*NV+b]>c.L[(T-1)*NV+bi])bi=b;out[bi]=1;return {dist:out,cache:c}}
  var mx=-1e30,z=0;
  for(b=0;b<NV;b++)mx=Math.max(mx,c.L[(T-1)*NV+b]/temp);
  for(b=0;b<NV;b++){out[b]=Math.exp(c.L[(T-1)*NV+b]/temp-mx);z+=out[b]}
  for(b=0;b<NV;b++)out[b]/=z;
  return {dist:out,cache:c};
}
function pickFrom(dist){var r=Math.random(),a=0;for(var b=0;b<NV;b++){a+=dist[b];if(r<a)return b}return NV-1}
// continue a prompt until "." or until the context window (TM) is full
function generate(p,prompt,temp){
  var ctx=[DOT].concat(prompt),steps=[];
  while(ctx.length<=TM){
    var r=nextDist(p,ctx,temp),raw=nextDist(p,ctx,1).dist,w=pickFrom(r.dist);
    steps.push({word:w,p:raw[w],raw:raw});
    ctx.push(w);
    if(w===DOT)break;
  }
  return {ctx:ctx,steps:steps};
}
// ==== END LLM CORE ====


var FLOOR=floorLoss(),TRAINED_AT=2500,BATCH=8,NPAR=nParams(),SENT=SEQS.length;
var USED=VOCAB.map(function(){return false});
SEQS.forEach(function(s){s.x.forEach(function(t){USED[t]=true})});
var GROUP=[1,1,2,2,2,2,3,3,3,3,3,4,4,5,5,5,0];
var GNAME=['full stop','article','pronoun','verb','noun','adjective'];
var PAD=TM;

var S={m:makeModel(7),step:0,ema:null,hist:[],log:[],running:false,lr:0.02,speed:'normal',
  phase:0,mode:'idle',batch:null,ex:null,cache:null,pshot:null,per:null,loss:null,delta:null,
  queue:[],lastT:0,lastRender:0,trained:false,doneFlag:false,sel:-1};

function maxAbs(a,n){var m=0,L=n==null?a.length:n;for(var i=0;i<L;i++){var v=Math.abs(a[i]);if(v>m)m=v}return m}
function lrEff(){return S.lr*(0.1+0.45*(1+Math.cos(Math.PI*Math.min(S.step,TRAINED_AT)/TRAINED_AT)))}
function wd(i){return VOCAB[i]}
function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;')}

/* ---------- matrix heat tables ---------- */
function mat(M,R,C,o){
  o=o||{};
  var n=o.n==null?R:o.n,nc=o.nc==null?C:o.nc,st=o.stride||C;
  var vmax=o.vmax||Math.max(1e-9,maxAbs(M,n*C)),h='<table class="mat'+(o.cls?' '+o.cls:'')+'">',i,j;
  if(o.cols){h+='<tr><th></th>';for(j=0;j<C;j++)h+='<th>'+o.cols[j]+'</th>';h+='</tr>'}
  for(i=0;i<R;i++){
    h+='<tr'+(o.tr?o.tr(i):'')+'><th>'+(o.rows&&i<n&&!o.blank?o.rows[i]:'')+'</th>';
    for(j=0;j<C;j++){
      if(o.blank||i>=n||j>=nc){h+='<td class="bl">·</td>';continue}
      if(o.mask&&o.mask(i,j)){h+='<td class="mk"></td>';continue}
      var v=M[i*st+j],a=Math.min(1,Math.abs(v)/vmax),col,txt;
      if(o.seq){col='var(--accent)';txt=o.pct?String(Math.round(v*100)):v.toFixed(2)}
      else{
        col=v>=0?'var(--accent)':'var(--neg)';
        txt=(Math.abs(v)<0.0005?0:v).toFixed(o.dec==null?2:o.dec);
        if(o.nolead)txt=txt.replace('0.','.');
      }
      h+='<td'+(o.tg&&o.tg(i,j)?' class="tg"':'')+' style="background:color-mix(in srgb,'+col+' '+Math.round(a*65)+'%,var(--surface))">'+txt+'</td>';
    }
    h+='</tr>';
  }
  return h+'</table>';
}
function dcols(){var a=[];for(var j=1;j<=D;j++)a.push('d'+j);return a}
function posRows(x){return x.map(function(t,i){return i+' '+wd(t)})}

/* ---------- 1. word vectors ---------- */
var PC={prev:null};
function pca(){
  var E=S.m.p.E,n=NV,d=D,mu=new Float64Array(d),i,j,k;
  for(i=0;i<n;i++)for(j=0;j<d;j++)mu[j]+=E[i*d+j]/n;
  var cov=new Float64Array(d*d);
  for(i=0;i<n;i++)for(j=0;j<d;j++)for(k=0;k<d;k++)cov[j*d+k]+=(E[i*d+j]-mu[j])*(E[i*d+k]-mu[k])/n;
  function top(cv){
    var v=new Float64Array(d),w,a,b,it,nr,lam=0;
    for(a=0;a<d;a++)v[a]=Math.sin(a+1.3);
    for(it=0;it<80;it++){
      w=new Float64Array(d);nr=0;
      for(a=0;a<d;a++)for(b=0;b<d;b++)w[a]+=cv[a*d+b]*v[b];
      for(a=0;a<d;a++)nr+=w[a]*w[a];
      nr=Math.sqrt(nr)||1;
      for(a=0;a<d;a++)v[a]=w[a]/nr;
    }
    for(a=0;a<d;a++)for(b=0;b<d;b++)lam+=v[a]*cv[a*d+b]*v[b];
    return {v:v,lam:lam};
  }
  var a1=top(cov);
  for(j=0;j<d;j++)for(k=0;k<d;k++)cov[j*d+k]-=a1.lam*a1.v[j]*a1.v[k];
  var a2=top(cov),v1=a1.v,v2=a2.v,p=PC.prev;
  if(p){
    var dt=function(x,y){var s=0;for(var q=0;q<d;q++)s+=x[q]*y[q];return s};
    if(Math.abs(dt(v1,p[1]))+Math.abs(dt(v2,p[0]))>Math.abs(dt(v1,p[0]))+Math.abs(dt(v2,p[1]))){var t=v1;v1=v2;v2=t}
    if(dt(v1,p[0])<0)v1=v1.map(function(x){return -x});
    if(dt(v2,p[1])<0)v2=v2.map(function(x){return -x});
  }
  PC.prev=[v1,v2];
  var pts=[];
  for(i=0;i<n;i++){
    var x=0,y=0;
    for(j=0;j<d;j++){x+=(E[i*d+j]-mu[j])*v1[j];y+=(E[i*d+j]-mu[j])*v2[j]}
    pts.push([x,y]);
  }
  return pts;
}
function mapSVG(){
  var pts=pca(),W=360,H=280,pad=32,i;
  var x0=1e9,x1=-1e9,y0=1e9,y1=-1e9;
  pts.forEach(function(q){x0=Math.min(x0,q[0]);x1=Math.max(x1,q[0]);y0=Math.min(y0,q[1]);y1=Math.max(y1,q[1])});
  var sx=function(x){return pad+(x-x0)/((x1-x0)||1)*(W-2*pad-14)};
  var sy=function(y){return H-pad-(y-y0)/((y1-y0)||1)*(H-2*pad)};
  var h='<svg class="map" viewBox="0 0 '+W+' '+H+'" role="img" aria-label="Map of the 17 word vectors">';
  h+='<line class="ax" x1="'+pad+'" x2="'+(W-8)+'" y1="'+(H-12)+'" y2="'+(H-12)+'"/><line class="ax" x1="12" x2="12" y1="8" y2="'+(H-pad+8)+'"/>';
  for(i=0;i<NV;i++){
    var cx=sx(pts[i][0]),cy=sy(pts[i][1]),col='var(--g'+GROUP[i]+')',right=cx>W-70;
    h+='<g class="pt" data-w="'+i+'">';
    if(S.sel===i)h+='<circle cx="'+cx.toFixed(1)+'" cy="'+cy.toFixed(1)+'" r="9" fill="none" stroke="var(--fg)" stroke-width="1.2"/>';
    h+='<circle cx="'+cx.toFixed(1)+'" cy="'+cy.toFixed(1)+'" r="5" fill="'+(USED[i]?col:'var(--surface)')+'" stroke="'+col+'" stroke-width="1.6"/>';
    h+='<text x="'+(cx+(right?-9:9)).toFixed(1)+'" y="'+(cy+3.6).toFixed(1)+'" text-anchor="'+(right?'end':'start')+'"'+(S.sel===i?' font-weight="600"':'')+'>'+esc(wd(i))+'</text></g>';
  }
  return h+'</svg>';
}
function renderEmb(){
  var E=S.m.p.E;
  $('#l1-emb').innerHTML='<h4>Embedding table · 17 words × 8 numbers</h4>'+mat(E,NV,D,{
    rows:VOCAB.map(function(w,i){return '<span style="color:var(--muted)">'+i+'</span> '+esc(w)}),
    cols:dcols(),vmax:Math.max(1.2,maxAbs(E)),cls:'pick',
    tr:function(i){return ' data-r="'+i+'"'+(S.sel===i?' class="sel"':'')}
  });
}
function renderNb(){
  var el=$('#l1-nb'),i=S.sel;
  if(i<0){el.innerHTML='Click a word in the table or on the map to see which words are closest to it.';return}
  var E=S.m.p.E,sims=[],j,k;
  var cosr=function(a,b){var d=0,na=0,nb=0;for(var q=0;q<D;q++){d+=E[a*D+q]*E[b*D+q];na+=E[a*D+q]*E[a*D+q];nb+=E[b*D+q]*E[b*D+q]}return d/(Math.sqrt(na*nb)||1)};
  for(j=0;j<NV;j++)if(j!==i)sims.push([j,cosr(i,j)]);
  sims.sort(function(a,b){return b[1]-a[1]});
  var vec=[];for(k=0;k<D;k++)vec.push(E[i*D+k].toFixed(2));
  el.innerHTML='<b>'+esc(wd(i))+'</b> (id '+i+', '+GNAME[GROUP[i]]+') is most like '+sims.slice(0,3).map(function(s){return '<b>'+esc(wd(s[0]))+'</b> '+s[1].toFixed(2)}).join(', ')+
    '. <span class="mono">['+vec.join(', ')+']</span>'+(USED[i]?'':'<span class="mono">Never seen in training, so these numbers are still the random start.</span>');
}
function renderVocab(){
  renderEmb();
  var svg=mapSVG();
  $('#l1-map').innerHTML=svg;$('#l1-map2').innerHTML=svg;
  renderNb();
}
function selectWord(i){S.sel=S.sel===i?-1:i;renderVocab()}
$('#l1-emb').addEventListener('click',function(e){var r=e.target.closest('tr[data-r]');if(r)selectWord(+r.dataset.r)});
['#l1-map','#l1-map2'].forEach(function(id){$(id).addEventListener('click',function(e){var g=e.target.closest('[data-w]');if(g)selectWord(+g.dataset.w)})});
$('#l1-legend').innerHTML=[1,2,3,4,5,0].map(function(g){return '<span><i style="background:var(--g'+g+')"></i>'+GNAME[g]+'</span>'}).join('');
$('#l1-nSent').textContent=SENT;$('#l1-nSent2').textContent=SENT;$('#l1-floor').textContent=FLOOR.toFixed(2);$('#l1-nPar').textContent=NPAR;
$('#l1-sents').innerHTML=SEQS.map(function(s){return '<span>'+esc(s.text)+'</span>'}).join('');

/* ---------- 4. training ---------- */
function nextSentence(){
  if(!S.queue.length){
    S.queue=SEQS.map(function(_,i){return i});
    for(var i=S.queue.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1)),t=S.queue[i];S.queue[i]=S.queue[j];S.queue[j]=t}
  }
  return SEQS[S.queue.pop()];
}
function makeBatch(){var b=[];for(var i=0;i<BATCH;i++)b.push(nextSentence());return b}
function trainOnce(batch){
  var keys=['Wq','Wk','Wv'],before={},lr=lrEff(),i;
  keys.forEach(function(k){before[k]=Float64Array.from(S.m.p[k])});
  var r=trainBatch(S.m,batch,lr);
  S.delta={};
  keys.forEach(function(k){var d=new Float64Array(D*D);for(i=0;i<d.length;i++)d[i]=S.m.p[k][i]-before[k][i];S.delta[k]=d});
  S.step++;S.ema=S.ema===null?r.loss:0.95*S.ema+0.05*r.loss;
  if(S.step%5===0)S.hist.push(S.ema);
  S.log.push({u:S.step,loss:r.loss,lr:lr,text:batch[0].text,more:batch.length-1});
  if(S.log.length>300)S.log.shift();
  return r;
}
function computeEx(ex){
  S.ex=ex;S.pshot=snapshot(S.m);S.cache=forward(S.m.p,ex.x);
  S.per=new Float64Array(ex.x.length);S.loss=lossOf(S.cache,ex.y,S.per);
}
var PH={
  0:function(){return 'Step walks through one update slowly. Run trains continuously.'},
  1:function(){return 'Pick a sentence. This update uses '+BATCH+' random sentences, and we follow the first one: “'+S.ex.text+'”. It is written as . … . and the model reads each word and must predict the next. The top row is what it reads, the blue row is the answer.'},
  2:function(){return 'Look up. Every word is swapped for its row of 8 numbers from the embedding table, and a position vector is added so the model knows where the word sits. The result is X, one row per word.'},
  3:function(){return 'Attend. Each row of X is multiplied by three weight matrices to give a query, a key and a value. Each word scores its query against the keys of itself and earlier words (later ones are hatched out), softmax turns the scores into percentages, and those mix the values. A small network then turns each mixed row into odds for all 17 words. With random weights the odds are close to even.'},
  4:function(){return 'Compare. For each position we read off the probability the model gave to the real next word (outlined). The loss is −ln of that, averaged over the sentence: '+S.loss.toFixed(3)+'. A confident wrong guess costs a lot, a confident right one costs almost nothing.'},
  5:function(){return S.mode==='run'
    ?'Running. Each frame trains on new sentences, then scores a fresh one with the current weights. “Change” shows how much Wq, Wk and Wv moved in the last update.'
    :'Nudge. Backpropagation worked out, for each of the '+NPAR+' numbers, which way would shrink the loss, averaged over '+BATCH+' sentences. Adam moved every number one small step. The “change” grids show the step for Wq, Wk and Wv. The weights above are the ones used for this sentence, before the step. Next Step picks new sentences.'}
};
function renderPhase(){
  $$('#l1-phases li').forEach(function(li){li.classList.toggle('on',+li.dataset.p===S.phase)});
  $('#l1-phtext').textContent=PH[S.phase]();
}
function renderCompute(){
  var ph=S.phase,ex=S.ex,c=S.cache,T=ex?ex.x.length:0,i,j;
  $('#l1-exName').textContent=ph>=1&&ex?'“'+ex.text+'”':'';
  var h='<table class="seqtab"><tr><th>model reads</th>',h2='<tr><th>must predict</th>';
  for(i=0;i<PAD;i++){
    if(ph>=1&&i<T){h+='<td>'+esc(wd(ex.x[i]))+'</td>';h2+='<td class="tgt">'+esc(wd(ex.y[i]))+'</td>'}
    else{h+='<td class="e"></td>';h2+='<td class="e"></td>'}
  }
  $('#l1-seq').innerHTML=h+'</tr>'+h2+'</tr></table>';
  var rows=ex?posRows(ex.x):[];
  $('#l1-x').innerHTML=mat(ph>=2?c.X:null,PAD,D,{rows:rows,cols:dcols(),n:T,blank:ph<2,vmax:ph>=2?Math.max(1,maxAbs(c.X)):1})+
    '<div class="cap">Row label: position, then the word. Each row is that word’s embedding plus its position vector.</div>';
  var show3=ph>=3,P=S.pshot||S.m.p,out='';
  [['Q','Wq','Query','What this word is looking for.'],['K','Wk','Key','What this word offers to others.'],['V','Wv','Value','What this word hands over when looked at.']].forEach(function(q){
    var W=P[q[1]],A=show3?c[q[0]]:null,dl=S.delta&&S.delta[q[1]],showD=dl&&(ph===5);
    out+='<div class="matbox"><h4>'+q[2]+' · '+q[0]+' = X·'+q[1]+'</h4><div class="cap">'+q[3]+'</div>'+
      '<div class="lab"><b>'+q[1]+'</b> weights (8×8)</div>'+mat(W,D,D,{vmax:Math.max(0.6,maxAbs(W)),cols:dcols()})+
      '<div class="lab"><b>'+q[0]+'</b> for each word</div>'+mat(A,PAD,D,{rows:rows,n:T,blank:!show3,vmax:show3?Math.max(0.6,maxAbs(A,T*D)):1})+
      '<div class="lab">change to <b>'+q[1]+'</b> in this update</div>'+mat(showD?dl:null,D,D,{blank:!showD,dec:3,nolead:true,vmax:showD?maxAbs(dl):1})+'</div>';
  });
  $('#l1-qkv').innerHTML=out;
  var wordRows=ex?ex.x.map(wd):[];
  $('#l1-att').innerHTML=
    '<div class="matbox"><h4>Scores</h4>'+mat(show3?c.S:null,PAD,PAD,{rows:wordRows,cols:wordRows.concat(new Array(PAD).fill('')).slice(0,PAD),n:T,nc:T,stride:T,blank:!show3,
      mask:function(a,b){return b>a},vmax:show3?Math.max(0.5,maxAbs(c.S,T*T)):1})+
    '<div class="cap">Row = the word asking. Column = the word being looked at. Hatched = in the future, not allowed.</div></div>'+
    '<div class="matbox"><h4>Attention weights</h4>'+mat(show3?c.A:null,PAD,PAD,{rows:wordRows,cols:wordRows.concat(new Array(PAD).fill('')).slice(0,PAD),n:T,nc:T,stride:T,blank:!show3,
      mask:function(a,b){return b>a},seq:true,vmax:1})+
    '<div class="cap">Softmax of each row, so each row adds up to 1. Darker = paying more attention.</div></div>'+
    '<div class="matbox"><h4>Mixed values</h4>'+mat(show3?c.Z:null,PAD,D,{rows:wordRows,cols:dcols(),n:T,blank:!show3,vmax:show3?Math.max(0.5,maxAbs(c.Z,T*D)):1})+
    '<div class="cap">weights · V. Each word’s new row is a blend of the values it paid attention to.</div></div>';
  $('#l1-out').innerHTML=mat(show3?c.Pr:null,PAD,NV,{rows:wordRows,cols:VOCAB.map(esc),n:T,blank:!show3,seq:true,pct:true,vmax:1,
    tg:function(a,b){return ph>=4&&ex&&b===ex.y[a]}})+
    '<div class="cap">Row = what the model has read so far. Each column is a possible next word. '+(ph>=4?'Outlined = the real next word.':'')+'</div>';
  var cmp='';
  if(ph>=4){
    cmp='<table class="cmp"><tr><th>reads</th><th>real next</th><th>gave it</th><th>best guess</th><th>loss</th></tr>';
    for(i=0;i<T;i++){
      var best=0;for(j=1;j<NV;j++)if(c.Pr[i*NV+j]>c.Pr[i*NV+best])best=j;
      cmp+='<tr><td>'+esc(wd(ex.x[i]))+'</td><td>'+esc(wd(ex.y[i]))+'</td><td>'+(c.Pr[i*NV+ex.y[i]]*100).toFixed(0)+'%</td><td>'+esc(wd(best))+' '+(c.Pr[i*NV+best]*100).toFixed(0)+'%</td><td>'+S.per[i].toFixed(2)+'</td></tr>';
    }
    cmp+='<tr class="tot"><td colspan="4">average loss</td><td>'+S.loss.toFixed(3)+'</td></tr></table>';
  }
  $('#l1-cmp').innerHTML=cmp;
}
function renderStats(){
  $('#l1-stats').innerHTML='update <b>'+S.step.toLocaleString('en-US')+'</b> · loss <b>'+(S.ema===null?'–':S.ema.toFixed(3))+'</b> · best possible <b>'+FLOOR.toFixed(2)+'</b>'+(S.trained?' · <span style="color:var(--good)">trained</span>':'');
  $('#l1-btnRun').textContent=S.running?'Pause':'Run';
  $('#l1-untrained').classList.toggle('show',S.step<1000);
}
function renderLoss(){
  var W=400,H=150,L=34,R=8,Tm=8,B=22,svg=$('#l1-loss'),h=S.hist,n=h.length,yMax=3;
  var Y=function(v){return Tm+(1-Math.max(0,Math.min(yMax,v))/yMax)*(H-Tm-B)};
  var out='';
  [0,1,2,3].forEach(function(v){var y=Y(v);out+='<line class="gl" x1="'+L+'" x2="'+(W-R)+'" y1="'+y+'" y2="'+y+'"/><text x="'+(L-5)+'" y="'+(y+3)+'" text-anchor="end">'+v+'</text>'});
  out+='<line x1="'+L+'" x2="'+(W-R)+'" y1="'+Y(FLOOR)+'" y2="'+Y(FLOOR)+'" stroke="var(--good)" stroke-width="1.2" stroke-dasharray="4 3"/>';
  if(n<2)out+='<text x="'+(W/2)+'" y="'+(H/2-14)+'" text-anchor="middle">Press Run or Step. The curve appears here.</text>';
  else{
    var step=Math.max(1,Math.ceil(n/300)),pts=[],X=function(i){return L+i/(n-1)*(W-L-R)},i;
    for(i=0;i<n;i+=step)pts.push(X(i).toFixed(1)+','+Y(h[i]).toFixed(1));
    if((n-1)%step!==0)pts.push(X(n-1).toFixed(1)+','+Y(h[n-1]).toFixed(1));
    out+='<polyline class="ln" points="'+pts.join(' ')+'"/><circle cx="'+X(n-1)+'" cy="'+Y(h[n-1])+'" r="3"/>';
    out+='<text x="'+L+'" y="'+(H-6)+'">update 5</text><text x="'+(W-R)+'" y="'+(H-6)+'" text-anchor="end">update '+(n*5)+'</text>';
  }
  svg.innerHTML=out;
}
function renderLog(){
  var rows=S.log.slice(-60).reverse();
  if(!rows.length){$('#l1-log').innerHTML='<div class="small" style="padding:10px 12px">Nothing yet. Each update will be listed here.</div>';return}
  $('#l1-log').innerHTML='<table class="logt"><thead><tr><th>update</th><th>loss</th><th>step size</th><th>first sentence in the batch</th></tr></thead><tbody>'+
    rows.map(function(r){return '<tr><td>'+r.u+'</td><td>'+r.loss.toFixed(3)+'</td><td class="m">'+r.lr.toFixed(4)+'</td><td>'+esc(r.text)+' <span class="m">+'+r.more+' more</span></td></tr>'}).join('')+'</tbody></table>';
}
function renderAll(){renderPhase();renderStats();renderCompute();renderLoss();renderLog();renderVocab()}

var raf=0;
function kick(){if(!raf)raf=requestAnimationFrame(loop)}
function perFrame(){return S.speed==='fast'?24:4}
function loop(ts){
  raf=0;
  var visible=!$('#panel-llm1').hidden;
  if(S.running&&visible){
    if(S.speed==='slow'){if(ts-S.lastT>=160){S.lastT=ts;trainOnce(makeBatch())}}
    else for(var k=0;k<perFrame();k++)trainOnce(makeBatch());
    if(!S.doneFlag&&S.step>=TRAINED_AT){S.doneFlag=true;S.trained=true;S.running=false}
    S.mode='run';S.phase=5;computeEx(SEQS[Math.floor(Math.random()*SENT)]);
    if(ts-S.lastRender>90||!S.running){S.lastRender=ts;renderAll()}
  }
  if(S.running)kick();
}
$('#l1-btnRun').addEventListener('click',function(){
  S.running=!S.running;S.lastT=0;if(S.running)S.mode='run';
  renderAll();kick();
});
$('#l1-btnStep').addEventListener('click',function(){
  S.running=false;S.mode='step';
  if(S.phase===5||S.phase===0)S.phase=1;else S.phase++;
  if(S.phase===1){S.batch=makeBatch();S.ex=S.batch[0];S.cache=null;S.per=null;S.loss=null;S.delta=null;S.pshot=null}
  else if(S.phase===2){computeEx(S.ex)}
  else if(S.phase===4){/* loss already computed with the forward pass */}
  else if(S.phase===5){trainOnce(S.batch);S.mode='step';if(!S.doneFlag&&S.step>=TRAINED_AT){S.doneFlag=true;S.trained=true}}
  renderAll();
});
$('#l1-btnReset').addEventListener('click',function(){
  S.running=false;S.m=makeModel(Math.floor(Math.random()*100000)+1);S.step=0;S.ema=null;S.hist=[];S.log=[];S.queue=[];
  S.phase=0;S.mode='idle';S.batch=null;S.ex=null;S.cache=null;S.pshot=null;S.per=null;S.loss=null;S.delta=null;
  S.doneFlag=false;S.trained=false;PC.prev=null;
  renderAll();
});
$('#l1-speed').addEventListener('change',function(e){S.speed=e.target.value});
$('#l1-lr').addEventListener('input',function(e){S.lr=+e.target.value;$('#l1-lrOut').textContent=S.lr.toFixed(3)});
$('#l1-lrOut').textContent=S.lr.toFixed(3);
renderAll();

/* ---------- 5. chat ---------- */
var msgs=$('#l1-msgs');
function addMsg(cls,html){
  var d=document.createElement('div');d.className='msg '+cls;d.innerHTML=html;msgs.appendChild(d);
  msgs.scrollTop=msgs.scrollHeight;return d;
}
function hello(){
  addMsg('bot','Hello! I am a tiny next-word predictor trained on '+SENT+' sentences. I can’t answer questions, but I can finish a sentence. Try <b>the dog is</b>, or send an empty message and I will make one up.');
}
function cap(s){return s.charAt(0).toUpperCase()+s.slice(1)}
function talk(text){
  var raw=text.trim(),words=raw.toLowerCase().replace(/[.!?,;:"]/g,' ').split(/\s+/).filter(Boolean);
  addMsg('me',raw?esc(raw):'<i>(nothing, just start)</i>');
  var unknown=words.filter(function(w){return WID[w]===undefined});
  if(unknown.length){
    addMsg('bot','I don’t know the word'+(unknown.length>1?'s':'')+' <b>'+esc(unknown.join(', '))+'</b>. My whole vocabulary is: '+VOCAB.slice(0,NV-1).map(esc).join(', ')+'.');
    return;
  }
  if(words.length>TM-1){addMsg('bot','That is too long for me. I can only hold '+(TM-1)+' words at a time.');return}
  var ids=words.map(function(w){return WID[w]}),temp=+$('#l1-temp').value,g=generate(S.m.p,ids,temp);
  var out=g.ctx.slice(1),ended=out[out.length-1]===DOT,shown=ended?out.slice(0,-1):out,np=ids.length;
  var sent=shown.map(function(t,i){var w=wd(t);if(i===0)w=cap(w);return i<np?esc(w):'<span class="gen">'+esc(w)+'</span>'}).join(' ')+(ended?'.':' …');
  var why='<details class="why"><summary>how it chose</summary><table><tr><th>word</th><th>odds</th><th>other likely words</th></tr>';
  g.steps.forEach(function(s){
    var alt=Array.from(s.raw).map(function(v,i){return [i,v]}).filter(function(a){return a[0]!==s.word}).sort(function(a,b){return b[1]-a[1]}).slice(0,3)
      .filter(function(a){return a[1]>=0.005}).map(function(a){return esc(wd(a[0]))+' '+Math.round(a[1]*100)+'%'}).join(', ');
    why+='<tr><td>'+esc(wd(s.word))+'</td><td>'+(s.p>=0.995?'100':(s.p*100).toFixed(s.p<0.1?1:0))+'%</td><td>'+(alt||'none')+'</td></tr>';
  });
  why+='</table></details>';
  var pre=raw.indexOf('?')>=0?'<div class="small" style="margin-bottom:6px">I can’t answer questions. Here is how I would carry on your words:</div>':'';
  addMsg('bot',pre+sent+why);
}
$('#l1-form').addEventListener('submit',function(e){e.preventDefault();var v=$('#l1-in').value;$('#l1-in').value='';talk(v)});
$('#l1-temp').addEventListener('input',function(e){$('#l1-tempOut').textContent=(+e.target.value).toFixed(1)});
$('#l1-clear').addEventListener('click',function(){msgs.innerHTML='';hello()});
['the dog is','I like','the cat you see','she have','you see','the small cat is','he'].forEach(function(p){
  var b=document.createElement('button');b.type='button';b.className='chip';b.textContent=p;
  b.addEventListener('click',function(){talk(p)});$('#l1-ex').appendChild(b);
});
hello();

})();
</script>
<script>
/* ---- THEORY tab: self-contained, shares only $ and $$ with the other tabs ---- */
(function(){
'use strict';
var $=window.DemoKit.$,$$=window.DemoKit.$$;
// ==== THEORY CORE ====
// 2 inputs -> 2 hidden (sigmoid) -> 1 output (sigmoid), loss = (y - t)^2 / 2
// parameters: w11 w12 b1 w21 w22 b2 v1 v2 c
var START=[0.9,-0.4,-0.8,-0.9,0.7,-0.2,0.7,0.6,-0.8];
var EX=[[1,1,0],[1,0,1],[0,1,1],[0,0,0]];
function sig(z){return 1/(1+Math.exp(-z))}
function fwd(p,x1,x2){
  var z1=p[0]*x1+p[1]*x2+p[2],z2=p[3]*x1+p[4]*x2+p[5],h1=sig(z1),h2=sig(z2),zy=p[6]*h1+p[7]*h2+p[8];
  return {z1:z1,z2:z2,h1:h1,h2:h2,zy:zy,y:sig(zy)};
}
function lossOf(y,t){return (y-t)*(y-t)/2}
function back(p,f,e){
  var dy=(f.y-e[2])*f.y*(1-f.y),d1=p[6]*dy*f.h1*(1-f.h1),d2=p[7]*dy*f.h2*(1-f.h2);
  return {dy:dy,d1:d1,d2:d2,g:[d1*e[0],d1*e[1],d1,d2*e[0],d2*e[1],d2,dy*f.h1,dy*f.h2,dy]};
}
function update(p,g,lr){return p.map(function(v,i){return v-lr*g[i]})}
function meanLoss(p){return EX.reduce(function(s,e){return s+lossOf(fwd(p,e[0],e[1]).y,e[2])/4},0)}
// ==== END THEORY CORE ====

/* ---------- formatting ---------- */
function fmt(v){
  var a=Math.abs(v),s=a.toFixed(a>0&&a<0.01?5:3).replace(/\.?0+$/,'');
  if(s==='0')return a===0?'0':'≈0';
  return (v<0?'−':'')+s;
}
function par(v){return v<0?'('+fmt(v)+')':fmt(v)}
function sb(n,i){return n+'<sub>'+i+'</sub>'}
var W11=sb('w','11'),W12=sb('w','12'),W21=sb('w','21'),W22=sb('w','22'),B1=sb('b',1),B2=sb('b',2),V1=sb('v',1),V2=sb('v',2),
    X1=sb('x',1),X2=sb('x',2),Z1=sb('z',1),Z2=sb('z',2),ZY=sb('z','y'),H1=sb('h',1),H2=sb('h',2),DY=sb('δ','y'),D1=sb('δ',1),D2=sb('δ',2);
var PN=[W11,W12,B1,W21,W22,B2,V1,V2,'c'];
function eqs(rows){return '<tbody>'+rows.map(function(r){return '<tr><td>'+r[0]+'</td><td class="n">= '+r[1]+'</td><td class="r">= '+fmt(r[2])+'</td></tr>'}).join('')+'</tbody>'}
function eqHidden(p,f,e){return [
  [Z1+' = '+W11+'·'+X1+' + '+W12+'·'+X2+' + '+B1,par(p[0])+'·'+e[0]+' + '+par(p[1])+'·'+e[1]+' + '+par(p[2]),f.z1],
  [H1+' = sigmoid('+Z1+')','sigmoid('+fmt(f.z1)+')',f.h1],
  [Z2+' = '+W21+'·'+X1+' + '+W22+'·'+X2+' + '+B2,par(p[3])+'·'+e[0]+' + '+par(p[4])+'·'+e[1]+' + '+par(p[5]),f.z2],
  [H2+' = sigmoid('+Z2+')','sigmoid('+fmt(f.z2)+')',f.h2]]}
function eqOut(p,f){return [
  [ZY+' = '+V1+'·'+H1+' + '+V2+'·'+H2+' + c',par(p[6])+'·'+fmt(f.h1)+' + '+par(p[7])+'·'+fmt(f.h2)+' + '+par(p[8]),f.zy],
  ['y = sigmoid('+ZY+')','sigmoid('+fmt(f.zy)+')',f.y]]}
function eqLoss(f,e){return [['L = ½·(y − t)²','½·('+fmt(f.y)+' − '+e[2]+')²',lossOf(f.y,e[2])]]}
function eqB2(f,e,b){return [
  [DY+' = (y − t)·y·(1 − y)','('+fmt(f.y)+' − '+e[2]+')·'+fmt(f.y)+'·(1 − '+fmt(f.y)+')',b.dy],
  ['∂L/∂'+V1+' = '+DY+'·'+H1,par(b.dy)+'·'+fmt(f.h1),b.g[6]],
  ['∂L/∂'+V2+' = '+DY+'·'+H2,par(b.dy)+'·'+fmt(f.h2),b.g[7]],
  ['∂L/∂c = '+DY,fmt(b.dy),b.g[8]]]}
function eqB1(p,f,e,b){return [
  [D1+' = '+V1+'·'+DY+'·'+H1+'·(1 − '+H1+')',par(p[6])+'·'+par(b.dy)+'·'+fmt(f.h1)+'·(1 − '+fmt(f.h1)+')',b.d1],
  ['∂L/∂'+W11+' = '+D1+'·'+X1,par(b.d1)+'·'+e[0],b.g[0]],
  ['∂L/∂'+W12+' = '+D1+'·'+X2,par(b.d1)+'·'+e[1],b.g[1]],
  ['∂L/∂'+B1+' = '+D1,fmt(b.d1),b.g[2]],
  [D2+' = '+V2+'·'+DY+'·'+H2+'·(1 − '+H2+')',par(p[7])+'·'+par(b.dy)+'·'+fmt(f.h2)+'·(1 − '+fmt(f.h2)+')',b.d2],
  ['∂L/∂'+W21+' = '+D2+'·'+X1,par(b.d2)+'·'+e[0],b.g[3]],
  ['∂L/∂'+W22+' = '+D2+'·'+X2,par(b.d2)+'·'+e[1],b.g[4]],
  ['∂L/∂'+B2+' = '+D2,fmt(b.d2),b.g[5]]]}
function eqUp(p,g,lr,q){return p.map(function(v,i){return [PN[i]+' ← '+PN[i]+' − η·∂L/∂'+PN[i],fmt(v)+' − '+fmt(lr)+'·'+par(g[i]),q[i]]})}

/* ---------- network picture ---------- */
var LINKS=[['x1','h1',0,'w₁₁'],['x2','h1',1,'w₁₂'],['x1','h2',3,'w₂₁'],['x2','h2',4,'w₂₂'],['h1','y',6,'v₁'],['h2','y',7,'v₂']];
var POS={x1:[70,85],x2:[70,235],h1:[330,85],h2:[330,235],y:[575,160]};
// o: p weights (omit to show names), e example, f forward values, b blame, stage 0..7
function netSVG(o){
  var p=o.p,st=o.stage||0,h='',R=30;
  var mx=p?Math.max(1,Math.max.apply(null,p.map(Math.abs))):1;
  LINKS.forEach(function(l){
    var a=POS[l[0]],b=POS[l[1]],first=l[2]<6,len=Math.hypot(b[0]-a[0],b[1]-a[1]),ux=(b[0]-a[0])/len,uy=(b[1]-a[1])/len;
    var v=p?p[l[2]]:0.4,bk=(st===5&&!first)||(st===6),hot=(st===2&&first)||(st===3&&!first)||bk||st===7||!st;
    var col=bk||st===7?'var(--good)':v>=0?'var(--accent)':'var(--neg)';
    h+='<line x1="'+(a[0]+ux*R)+'" y1="'+(a[1]+uy*R)+'" x2="'+(b[0]-ux*R)+'" y2="'+(b[1]-uy*R)+'" stroke="'+col+'" stroke-width="'+(p?1+4*Math.abs(v)/mx:2).toFixed(2)+'" opacity="'+(hot?0.95:0.3)+'"/>';
  });
  LINKS.forEach(function(l){
    var a=POS[l[0]],b=POS[l[1]],k=l[2]<6?0.31:0.48;
    var t=l[3]+(p?' = '+fmt(p[l[2]]):''),x=a[0]+(b[0]-a[0])*k,y=a[1]+(b[1]-a[1])*k,w=t.length*7.2+8;
    h+='<rect x="'+(x-w/2)+'" y="'+(y-10)+'" width="'+w+'" height="20" fill="var(--surface)"/><text x="'+x+'" y="'+(y+5)+'" text-anchor="middle">'+t+'</text>';
  });
  function node(id,name,val,on){
    var q=POS[id];
    h+='<circle class="nd" cx="'+q[0]+'" cy="'+q[1]+'" r="'+R+'"'+(on?' style="stroke:var(--accent);stroke-width:2.5"':'')+'/>';
    if(val==null)h+='<text x="'+q[0]+'" y="'+(q[1]+5)+'" text-anchor="middle">'+name+'</text>';
    else h+='<text class="q" x="'+q[0]+'" y="'+(q[1]-5)+'" text-anchor="middle">'+name+'</text><text class="m" x="'+q[0]+'" y="'+(q[1]+13)+'" text-anchor="middle">'+val+'</text>';
  }
  var f=o.f,e=o.e,s1=f&&(!st||st>=2),s2=f&&(!st||st>=3);
  node('x1','x₁',e?String(e[0]):null,st===1);node('x2','x₂',e?String(e[1]):null,st===1);
  node('h1','h₁',s1?fmt(f.h1):null,st===2);node('h2','h₂',s1?fmt(f.h2):null,st===2);
  node('y','y',s2?fmt(f.y):null,st===3);
  function bias(id,name,i,dy){h+='<text class="m" x="'+POS[id][0]+'" y="'+(POS[id][1]+dy)+'" text-anchor="middle">'+name+(p?' = '+fmt(p[i]):'')+'</text>'}
  bias('h1','b₁',2,-40);bias('h2','b₂',5,49);bias('y','c',8,-40);
  if(e)h+='<text class="m" x="640" y="164">t = '+e[2]+'</text>';
  var b=o.b;
  if(b&&st>=5){
    h+='<text class="m" style="fill:var(--good)" x="575" y="209" text-anchor="middle">δ = '+fmt(b.dy)+'</text>';
    if(st>=6)h+='<text class="m halo" style="fill:var(--good)" x="330" y="134" text-anchor="middle">δ = '+fmt(b.d1)+'</text><text class="m halo" style="fill:var(--good)" x="330" y="195" text-anchor="middle">δ = '+fmt(b.d2)+'</text>';
  }
  h+='<text class="q" x="70" y="320" text-anchor="middle">input</text><text class="q" x="330" y="320" text-anchor="middle">layer 1, hidden</text><text class="q" x="575" y="320" text-anchor="middle">layer 2, output</text>';
  return h;
}

/* ---------- map of the output over the input square ---------- */
function drawMap(cv,fn,lines,dots){
  var S=260,M=24,A=S-M-4,dpr=window.devicePixelRatio||1,N=29,LO=-0.3,SP=1.6,x=cv.getContext('2d'),i,j;
  if(cv.width!==Math.round(S*dpr)){cv.width=cv.height=Math.round(S*dpr)}
  var cs=getComputedStyle(document.documentElement),c=function(n){return cs.getPropertyValue(n).trim()};
  x.setTransform(dpr,0,0,dpr,0,0);x.clearRect(0,0,S,S);
  var X=function(v){return M+(v-LO)/SP*A},Y=function(v){return 4+A-(v-LO)/SP*A},vals=[],mx=1;
  for(j=0;j<N;j++)for(i=0;i<N;i++){var v=fn(LO+(i+.5)/N*SP,LO+(j+.5)/N*SP);vals.push(v);mx=Math.max(mx,Math.abs(v))}
  x.fillStyle=c('--bg');x.fillRect(M,4,A,A);
  var pos=c('--accent'),neg=c('--neg'),q=A/N;
  for(j=0;j<N;j++)for(i=0;i<N;i++){var u=vals[j*N+i];x.globalAlpha=0.8*Math.abs(u)/mx;x.fillStyle=u>=0?pos:neg;x.fillRect(M+i*q,4+A-(j+1)*q,q,q)}
  x.globalAlpha=1;x.save();x.beginPath();x.rect(M,4,A,A);x.clip();
  x.strokeStyle=c('--fg');x.lineWidth=1.6;x.setLineDash([6,5]);
  lines.forEach(function(l){
    var n=l[0]*l[0]+l[1]*l[1];if(n<1e-9)return;
    var px=-l[0]*l[2]/n,py=-l[1]*l[2]/n,k=100/Math.sqrt(n);
    x.beginPath();x.moveTo(X(px-l[1]*k),Y(py+l[0]*k));x.lineTo(X(px+l[1]*k),Y(py-l[0]*k));x.stroke();
  });
  x.setLineDash([]);x.restore();
  x.strokeStyle=c('--line');x.lineWidth=1;x.strokeRect(M,4,A,A);
  dots.forEach(function(d){x.beginPath();x.arc(X(d[0]),Y(d[1]),d[3]||6,0,7);x.fillStyle=d[2]?c('--fg'):c('--bg');x.fill();x.strokeStyle=d[2]?c('--bg'):c('--fg');x.lineWidth=2;x.stroke()});
  x.fillStyle=c('--muted');x.font='12px "IBM Plex Mono",ui-monospace,monospace';x.textAlign='center';x.textBaseline='middle';
  [0,1].forEach(function(v){x.fillText(v,X(v),S-9);x.fillText(v,M-10,Y(v))});
  x.fillText('x₁',X(.5),S-9);x.fillText('x₂',M-12,Y(.5));
}

/* ---------- 2. playground ---------- */
var ACT={
  step:{n:'Step',f:function(z){return z>0?1:0},s:'1 if z > 0, else 0',r:[-.2,1.2],t:'The perceptron. A hard yes or no, with nothing in between.'},
  linear:{n:'Linear',f:function(z){return z},s:'z',t:'The output is the sum itself. There is no limit to how large it can get.'},
  sigmoid:{n:'Sigmoid',f:sig,s:'1 / (1 + e⁻ᶻ)',r:[-.2,1.2],t:'A soft switch. Far left is close to 0, far right is close to 1, and z = 0 gives exactly 0.5.'},
  tanh:{n:'Tanh',f:Math.tanh,s:'tanh(z)',r:[-1.2,1.2],t:'Like sigmoid, but from −1 to 1, with z = 0 giving 0.'},
  relu:{n:'ReLU',f:function(z){return Math.max(0,z)},s:'max(0, z)',t:'Negative sums become 0, positive sums pass through unchanged.'}
};
var N={act:'sigmoid',v:{x1:1,x2:0.5,w1:2,w2:-1,b:0.5}};
var SL=[['x1','input x₁',0,1,.05],['x2','input x₂',0,1,.05],['w1','weight w₁',-8,8,.5],['w2','weight w₂',-8,8,.5],['b','bias b',-10,10,.5]];
$('#th-sliders').innerHTML=SL.map(function(s){return '<label for="th-i-'+s[0]+'">'+s[1]+'</label><input type="range" id="th-i-'+s[0]+'" data-k="'+s[0]+'" min="'+s[2]+'" max="'+s[3]+'" step="'+s[4]+'"><output for="th-i-'+s[0]+'"></output>'}).join('');
$('#th-act').innerHTML=Object.keys(ACT).map(function(k){return '<button type="button" class="chip" style="padding-left:11px" data-a="'+k+'">'+ACT[k].n+'</button>'}).join('');
var PRE={AND:[6,6,-9,'AND: the bias is so low that one input is not enough. Both must be 1.'],OR:[6,6,-3,'OR: with a higher bias, one input is already enough.'],NOT:[-6,0,3,'NOT x₁: a negative weight turns the input around, and a zero weight ignores x₂.']};
$('#th-presets').innerHTML=Object.keys(PRE).map(function(k){return '<button type="button" class="btn" data-p="'+k+'">'+k+(k==='NOT'?' x₁':'')+'</button>'}).join('');
function curveSVG(z){
  var A=ACT[N.act],W=420,H=230,L=38,R=10,T=10,B=26,D=Math.max(8,Math.ceil(Math.abs(z)*1.1)),r=A.r||[-D,D],h='',pts=[],i;
  var X=function(v){return L+(v+D)/(2*D)*(W-L-R)},Y=function(v){return T+(r[1]-v)/(r[1]-r[0])*(H-T-B)};
  (A.r?(r[0]<-1?[-1,0,1]:[0,.5,1]):[-D,0,D]).forEach(function(v){h+='<line class="ax" x1="'+L+'" x2="'+(W-R)+'" y1="'+Y(v)+'" y2="'+Y(v)+'"/><text class="q" x="'+(L-6)+'" y="'+(Y(v)+4)+'" text-anchor="end">'+fmt(v)+'</text>'});
  [-D,0,D].forEach(function(v){h+='<line class="ax" x1="'+X(v)+'" x2="'+X(v)+'" y1="'+T+'" y2="'+(H-B)+'"/><text class="q" x="'+X(v)+'" y="'+(H-8)+'" text-anchor="'+(v>0?'end':'middle')+'">'+(v===0?'z = 0':fmt(v))+'</text>'});
  for(i=0;i<=400;i++){var v=-D+i/400*2*D;pts.push(X(v).toFixed(1)+','+Y(A.f(v)).toFixed(1))}
  h+='<polyline points="'+pts.join(' ')+'" fill="none" stroke="var(--good)" stroke-width="2.5" stroke-linejoin="round"/>';
  var a=A.f(z);
  return h+'<path d="M'+X(z)+' '+(H-B)+'V'+Y(a)+'H'+L+'" fill="none" stroke="var(--fg)" stroke-width="1" stroke-dasharray="4 4"/><circle cx="'+X(z)+'" cy="'+Y(a)+'" r="6" fill="var(--accent)" stroke="var(--surface)" stroke-width="2"/>';
}
function renderNeuron(){
  var v=N.v,A=ACT[N.act],z=v.w1*v.x1+v.w2*v.x2+v.b,a=A.f(z);
  $$('#th-sliders input').forEach(function(i){i.value=v[i.dataset.k];i.nextElementSibling.textContent=fmt(v[i.dataset.k])});
  $$('#th-act button').forEach(function(b){b.setAttribute('aria-pressed',String(b.dataset.a===N.act))});
  function ln(x1,y1,x2,y2,w){return '<line x1="'+x1+'" y1="'+y1+'" x2="'+x2+'" y2="'+y2+'" stroke="'+(w>=0?'var(--accent)':'var(--neg)')+'" stroke-width="'+(1+Math.abs(w)*.8).toFixed(1)+'" opacity="'+(w===0?.3:.9)+'"/>'}
  function nd(x,y,r,n,t){return '<circle class="nd" cx="'+x+'" cy="'+y+'" r="'+r+'"/><text class="q" x="'+x+'" y="'+(y-6)+'" text-anchor="middle">'+n+'</text><text class="m" x="'+x+'" y="'+(y+13)+'" text-anchor="middle">'+t+'</text>'}
  $('#th-neuron').innerHTML=ln(78,70,250,120,v.w1)+ln(78,190,250,140,v.w2)+ln(285,42,285,90,v.b)+
    '<path d="M325 130H380M480 130H535" stroke="var(--muted)" stroke-width="2"/>'+
    nd(50,65,30,'x₁',fmt(v.x1))+nd(50,195,30,'x₂',fmt(v.x2))+nd(285,130,41,'sum z',fmt(z))+
    '<rect class="nd" x="380" y="103" width="100" height="54" rx="9"/><text x="430" y="135" text-anchor="middle">'+A.n+'</text>'+
    nd(570,130,36,'output',fmt(a))+
    '<text class="m halo" x="165" y="90" text-anchor="middle">× '+fmt(v.w1)+'</text><text class="m halo" x="165" y="179" text-anchor="middle">× '+fmt(v.w2)+'</text><text class="m" x="285" y="32" text-anchor="middle">bias '+fmt(v.b)+'</text>';
  $('#th-neq').innerHTML=eqs([['z = '+sb('w',1)+'·'+X1+' + '+sb('w',2)+'·'+X2+' + b',par(v.w1)+'·'+fmt(v.x1)+' + '+par(v.w2)+'·'+fmt(v.x2)+' + '+par(v.b),z],['output = f(z)',(N.act==='linear'?'z':N.act+'('+fmt(z)+')'),a]]);
  $('#th-curveT').textContent=A.n+': f(z) = '+A.s;$('#th-actNote').textContent=A.t;
  $('#th-curve').innerHTML=curveSVG(z);
  drawMap($('#th-nmap'),function(x,y){return A.f(v.w1*x+v.w2*y+v.b)},[[v.w1,v.w2,v.b]],[[v.x1,v.x2,1]]);
}
$('#th-sliders').addEventListener('input',function(e){N.v[e.target.dataset.k]=+e.target.value;$('#th-presetNote').textContent='';renderNeuron()});
$('#th-act').addEventListener('click',function(e){var b=e.target.closest('[data-a]');if(b){N.act=b.dataset.a;renderNeuron()}});
$('#th-presets').addEventListener('click',function(e){
  var b=e.target.closest('[data-p]');if(!b)return;var q=PRE[b.dataset.p];
  N.v.w1=q[0];N.v.w2=q[1];N.v.b=q[2];if(N.act!=='step')N.act='sigmoid';
  $('#th-presetNote').textContent=q[3];renderNeuron();
});

/* ---------- 3 to 6. worked example ---------- */
(function(){
  var p=START,e=EX[0],f=fwd(p,e[0],e[1]),b=back(p,f,e),q=update(p,b.g,1),f2=fwd(q,e[0],e[1]);
  function mx(name,rows){return '<figure><div class="mx" style="grid-template-columns:repeat('+rows[0].length+',auto)">'+rows.map(function(r){return r.map(function(v){return '<span>'+fmt(v)+'</span>'}).join('')}).join('')+'</div><figcaption>'+name+'</figcaption></figure>'}
  $('#th-mx').innerHTML=mx('W',[[p[0],p[1]],[p[3],p[4]]])+'·'+mx('x',[[e[0]],[e[1]]])+'+'+mx('b',[[p[2]],[p[5]]])+'='+mx('z',[[f.z1],[f.z2]])+'<span>→ sigmoid →</span>'+mx('h',[[f.h1],[f.h2]]);
  $('#th-net0').innerHTML=netSVG({});
  $('#th-net1').innerHTML=netSVG({p:p,e:e,f:f});
  $('#th-f1').innerHTML=eqs(eqHidden(p,f,e));$('#th-f2').innerHTML=eqs(eqOut(p,f));
  $('#th-b0').innerHTML=eqs(eqLoss(f,e));$('#th-b2').innerHTML=eqs(eqB2(f,e,b));$('#th-b1').innerHTML=eqs(eqB1(p,f,e,b));
  $('#th-up').innerHTML='<thead><tr><th scope="col">Layer</th><th scope="col">Number</th><th scope="col">Old</th><th scope="col">Gradient</th><th scope="col">New</th></tr></thead><tbody>'+[6,7,8,0,1,2,3,4,5].map(function(i){
    return '<tr><td>'+(i>5?'2, output':'1, hidden')+'</td><td class="mono">'+PN[i]+'</td><td class="mono">'+fmt(p[i])+'</td><td class="mono">'+fmt(b.g[i])+'</td><td class="mono" style="color:var(--accent)">'+fmt(q[i])+'</td></tr>'}).join('')+'</tbody>';
  $('#th-check').innerHTML='<b>Did it help?</b> Run the forward pass again with the new weights: the output goes from '+fmt(f.y)+' to <b>'+fmt(f2.y)+'</b>, closer to the target 0, and the loss drops from '+fmt(lossOf(f.y,0))+' to <b>'+fmt(lossOf(f2.y,0))+'</b>. That was one training step.';
})();

/* ---------- 7. training ---------- */
var T;
function fresh(p){T={p:p,q:p,stage:0,qi:0,epoch:0,sum:0,hist:[],running:false,done:false,e:null,f:null,b:null,lr:T?T.lr:1,speed:T?T.speed:'normal',last:0}}
fresh(START.slice());
function learn(i){
  var e=EX[i],f=fwd(T.p,e[0],e[1]),b=back(T.p,f,e);
  T.e=e;T.f=f;T.b=b;T.old=T.p;T.p=update(T.p,b.g,T.lr);T.sum+=lossOf(f.y,e[2]);T.qi++;
  if(T.qi===4){T.hist.push(T.sum/4);T.epoch++;T.sum=0;T.qi=0;T.done=meanLoss(T.p)<0.005}
}
function text(){
  var e=T.e,s=T.stage;
  if(T.running)return 'Running. Every example goes through forward, loss, backward and update.';
  if(T.done&&s===0)return 'Done. All four answers are right. See how the two dashed lines on the map fence off the correct corners. Press Reset or Random start to do it again.';
  if(s===0)return T.epoch?'Paused after '+T.epoch+' epochs. Press Run to go on, or Step to look at one example.':'Press Step to walk through one example, or Run to train.';
  return ['','Pick an example: x₁ = '+e[0]+', x₂ = '+e[1]+'. The right answer is t = '+e[2]+'.',
    'Forward, layer 1. Each hidden neuron adds up its weighted inputs and its bias, then applies sigmoid.',
    'Forward, layer 2. The output neuron does the same with h₁ and h₂. Its answer is '+fmt(T.f.y)+' and it should be '+e[2]+'.',
    'Loss. How wrong was that answer, as one number?',
    'Back, layer 2. The error times the slope of sigmoid gives the blame δ of the output neuron. Blame times input gives each gradient.',
    'Back, layer 1. The blame travels back through v₁ and v₂ to the hidden neurons, which use it for their own gradients.'+(e[0]&&e[1]?'':' An input of 0 gives a gradient of 0, so that weight does not move this time.'),
    'Update. All nine numbers move a little against their gradients. With the new weights the loss for this example goes from '+fmt(lossOf(T.f.y,e[2]))+' to '+fmt(lossOf(fwd(T.p,e[0],e[1]).y,e[2]))+'.'][s];
}
function renderLoss(){
  var W=400,H=150,L=34,R=8,Tm=8,B=22,h=T.hist,n=h.length,mx=0.2,o='';
  var Y=function(v){return Tm+(1-Math.min(mx,v)/mx)*(H-Tm-B)};
  [0,.05,.1,.15,.2].forEach(function(v){o+='<line class="gl" x1="'+L+'" x2="'+(W-R)+'" y1="'+Y(v)+'" y2="'+Y(v)+'"/><text x="'+(L-5)+'" y="'+(Y(v)+3)+'" text-anchor="end">'+v+'</text>'});
  if(n<2)o+='<text x="'+(W/2)+'" y="'+(H-40)+'" text-anchor="middle">Press Run. The curve appears here.</text>';
  else{
    var k=Math.ceil(n/300),pts=[],X=function(i){return L+i/(n-1)*(W-L-R)},i;
    for(i=0;i<n;i+=k)pts.push(X(i).toFixed(1)+','+Y(h[i]).toFixed(1));
    pts.push(X(n-1).toFixed(1)+','+Y(h[n-1]).toFixed(1));
    o+='<polyline class="ln" points="'+pts.join(' ')+'"/><circle cx="'+X(n-1)+'" cy="'+Y(h[n-1])+'" r="3"/><text x="'+L+'" y="'+(H-6)+'">epoch 1</text><text x="'+(W-R)+'" y="'+(H-6)+'" text-anchor="end">epoch '+n+'</text>';
  }
  $('#th-loss').innerHTML=o;
}
function renderTrain(){
  var s=T.running?0:T.stage,p=T.p,e=T.e,rows=[],use=s===7?T.old:p;
  $$('#th-phases li').forEach(function(l){l.classList.toggle('on',+l.dataset.p===s)});
  $('#th-text').textContent=text();
  $('#th-run').textContent=T.running?'Pause':'Run';$('#th-run').disabled=T.done&&!T.running;
  $('#th-stats').innerHTML='epoch <b>'+T.epoch+'</b> · average loss <b>'+meanLoss(p).toFixed(4)+'</b>'+(T.done?' · <span style="color:var(--good)">trained</span>':'');
  $('#th-net2').innerHTML=netSVG(s?{p:p,e:e,f:T.f,b:T.b,stage:s}:{p:p});
  if(s===2)rows=eqHidden(use,T.f,e);else if(s===3)rows=eqOut(use,T.f);else if(s===4)rows=eqLoss(T.f,e);
  else if(s===5)rows=eqB2(T.f,e,T.b);else if(s===6)rows=eqB1(use,T.f,e,T.b);else if(s===7)rows=eqUp(T.old,T.b.g,T.usedLr,p);
  $('#th-live').innerHTML=rows.length?eqs(rows):'<tbody><tr><td class="n">'+(s===1?'Next: calculate the hidden layer.':'The calculation appears here when you press Step.')+'</td></tr></tbody>';
  $('#th-four').innerHTML='<thead><tr><th scope="col">x₁</th><th scope="col">x₂</th><th scope="col">target</th><th scope="col">output</th><th scope="col"></th></tr></thead><tbody>'+EX.map(function(x){
    var y=fwd(p,x[0],x[1]).y,ok=(y>.5?1:0)===x[2];
    return '<tr'+(s&&x===e?' class="on"':'')+'><td class="mono">'+x[0]+'</td><td class="mono">'+x[1]+'</td><td class="mono">'+x[2]+'</td><td class="mono">'+y.toFixed(3)+'</td><td style="color:var('+(ok?'--good':'--neg')+')">'+(ok?'right':'wrong')+'</td></tr>'}).join('')+'</tbody>';
  drawMap($('#th-map2'),function(a,b){return fwd(p,a,b).y},[[p[0],p[1],p[2]],[p[3],p[4],p[5]]],EX);
  renderLoss();
}
var raf=0;
function kick(){if(!raf&&T.running&&!$('#panel-theory').hidden)raf=requestAnimationFrame(loop)}
function loop(ts){
  raf=0;if(!T.running||$('#panel-theory').hidden)return;
  if(T.speed!=='slow'||ts-T.last>90){
    T.last=ts;
    for(var i=0,n=T.speed==='fast'?20:T.speed==='slow'?1:3;i<n*4&&!T.done;i++)learn(T.qi);
    if(T.done){T.running=false;T.stage=0}
    renderTrain();
  }
  kick();
}
$('#th-step').addEventListener('click',function(){
  T.running=false;
  T.stage=T.stage===7?1:T.stage+1;
  if(T.stage===1){T.e=EX[T.qi];T.f=fwd(T.p,T.e[0],T.e[1]);T.b=back(T.p,T.f,T.e)}
  if(T.stage===7){T.usedLr=T.lr;learn(T.qi)}
  renderTrain();
});
$('#th-run').addEventListener('click',function(){T.running=!T.running;T.stage=0;renderTrain();kick()});
$('#th-reset').addEventListener('click',function(){fresh(START.slice());renderTrain()});
$('#th-rand').addEventListener('click',function(){fresh(START.map(function(){return Math.round((Math.random()*2-1)*100)/100}));renderTrain()});
$('#th-speed').addEventListener('change',function(e){T.speed=e.target.value});
$('#th-lr').addEventListener('input',function(e){T.lr=+e.target.value;$('#th-lrOut').textContent=T.lr.toFixed(1)});
window.addEventListener('hashchange',kick);

/* ---------- 8. links to the other tabs ---------- */
$$('#panel-theory [data-go]').forEach(function(b){b.addEventListener('click',function(){$('#tab-'+b.dataset.go).click();window.scrollTo(0,0)})});

function drawAll(){renderNeuron();renderTrain()}
drawAll();
new MutationObserver(drawAll).observe(document.documentElement,{attributes:true,attributeFilter:['data-theme']});
})();
</script>
<script>
(function(){
'use strict';
var K=window.DemoKit,$=K.$,$$=K.$$,PAT=K.PAT,NAMES=K.NAMES,mkBm=K.mkBm,paintBm=K.paintBm,randn=K.randn,gray=K.gray;

function fillSelect(id,arr){
  var s=$(id);if(!s)return;
  s.innerHTML=arr.map(function(n,i){return '<option value="'+i+'">'+n+'</option>'}).join('');
}

/* ==================== 6. CNN ==================== */
(function(){
  fillSelect('#cnn-shape',NAMES);
  var KERNELS={
    vert:  [-1,0,1, -1,0,1, -1,0,1],
    horiz: [-1,-1,-1, 0,0,0, 1,1,1],
    center:[-1,-1,-1, -1,8,-1, -1,-1,-1],
    diag:  [2,-1,-1, -1,2,-1, -1,-1,2]
  };
  var bm=mkBm($('#cnn-in')),pos=9;
  function render(){
    var c=+$('#cnn-shape').value,kn=$('#cnn-kernel').value,ker=KERNELS[kn],img=PAT[c];
    for(var i=0;i<25;i++){
      bm.children[i].style.background=img[i]?'var(--pix-on)':'var(--pix-off)';
      bm.children[i].classList.remove('hl');
    }
    var r0=Math.floor(pos/3),c0=pos%3;
    if(pos<9){
      for(var dr=0;dr<3;dr++)for(var dc=0;dc<3;dc++){
        bm.children[(r0+dr)*5+(c0+dc)].classList.add('hl');
      }
    }
    $('#cnn-kgrid').innerHTML=ker.map(function(v){
      var bg=v>0?'color-mix(in srgb,var(--accent) 45%,var(--surface))':v<0?'color-mix(in srgb,var(--neg) 45%,var(--surface))':'var(--bg)';
      return '<div style="height:40px;display:grid;place-items:center;border:1px solid var(--line);border-radius:4px;font-family:var(--font-mono);font-size:13px;background:'+bg+'">'+v+'</div>';
    }).join('');
    var outHtml='',maxV=1;
    var vals=[];
    for(var r=0;r<3;r++)for(var col=0;col<3;col++){
      var s=0;
      for(var dr=0;dr<3;dr++)for(var dc=0;dc<3;dc++)s+=img[(r+dr)*5+(col+dc)]*ker[dr*3+dc];
      var a=Math.max(0,s);vals.push({s:s,a:a});if(a>maxV)maxV=a;
    }
    vals.forEach(function(o,idx){
      var shown=(pos===9||idx<=pos),pct=Math.round((o.a/maxV)*75);
      var style=shown?'background:color-mix(in srgb,var(--accent) '+pct+'%,var(--surface))':'background:var(--bg);color:var(--muted)';
      var border=idx===pos?'outline:2px solid var(--accent);':'';
      outHtml+='<div style="height:40px;display:grid;place-items:center;border:1px solid var(--line);border-radius:4px;font-family:var(--font-mono);font-size:13px;'+border+style+'">'+(shown?o.a:'·')+'</div>';
    });
    $('#cnn-out').innerHTML=outHtml;
    if(pos<9){
      var ps=[];
      for(var q=0;q<9;q++)ps.push(img[(r0+Math.floor(q/3))*5+c0+q%3]+'·'+(ker[q]<0?'('+ker[q]+')':ker[q]));
      $('#cnn-arith').textContent='pixel · weight, row by row\n  '+ps.slice(0,3).join(' + ')+'\n+ '+ps.slice(3,6).join(' + ')+'\n+ '+ps.slice(6).join(' + ')+'\n= '+vals[pos].s+'   → ReLU →  '+vals[pos].a;
    }else $('#cnn-arith').textContent='Press "Step window" to see the calculation for one position.';
    $('#cnn-text').textContent=pos<9
      ?'Window ('+(r0+1)+','+(c0+1)+'): raw sum = '+vals[pos].s+', after ReLU = '+vals[pos].a+'.'
      :'Showing all 9 positions of the 3×3 feature map for "'+NAMES[c]+'".';
  }
  $('#cnn-shape').onchange=render;
  $('#cnn-kernel').onchange=render;
  $('#cnn-step').onclick=function(){pos=(pos+1)%10;render()};
  $('#cnn-all').onclick=function(){pos=9;render()};
  render();
})();

/* ==================== 7. GAN ==================== */
(function(){
  fillSelect('#gan-target',NAMES);
  var G,D,step,ph,running,timer,histD,histG,rBm=mkBm($('#gan-real')),fBm=mkBm($('#gan-fake'));
  function reset(){
    clearInterval(timer);running=false;$('#gan-run').textContent='Run';
    G=new Float64Array(25);D=new Float64Array(25);
    for(var i=0;i<25;i++){G[i]=(Math.random()-0.5)*0.4;D[i]=(Math.random()-0.5)*0.2}
    step=0;ph=0;histD=[];histG=[];render();
  }
  function sig(x){return 1/(1+Math.exp(-Math.max(-20,Math.min(20,x))))}
  function sampleFake(){var o=new Float64Array(25);for(var i=0;i<25;i++)o[i]=sig(G[i]+randn()*0.15);return o}
  function scoreD(x){var s=0;for(var i=0;i<25;i++)s+=D[i]*(x[i]-0.5);return sig(s)}
  function doStep(){
    var c=+$('#gan-target').value,real=PAT[c],fake=sampleFake();
    var dReal=scoreD(real),dFake=scoreD(fake),lrD=0.18,lrG=0.22;
    for(var i=0;i<25;i++){
      D[i]+=lrD*((1-dReal)*(real[i]-0.5) - dFake*(fake[i]-0.5));
      var dG=lrG*(1-dFake)*D[i]*fake[i]*(1-fake[i]);
      G[i]+=dG;
    }
    var lD=-(Math.log(Math.max(1e-6,dReal))+Math.log(Math.max(1e-6,1-dFake)))/2;
    var lG=-Math.log(Math.max(1e-6,dFake));
    histD.push(lD);histG.push(lG);step++;ph=4;
    paintBm(rBm,real);paintBm(fBm,fake);
    $('#gan-scores').textContent='D(real) = '+dReal.toFixed(2)+' · D(fake) = '+dFake.toFixed(2);
    renderLoss();
    $('#gan-stats').innerHTML='step <b>'+step+'</b> · D loss <b>'+lD.toFixed(2)+'</b> · G loss <b>'+lG.toFixed(2)+'</b>';
    $('#gan-text').textContent='Alternated one D update (real→1, fake→0) and one G update (push D(fake)→1).';
    $$('#gan-phases li').forEach(function(li){li.classList.toggle('on',ph===4)});
  }
  function renderLoss(){
    var svg=$('#gan-loss'),n=histD.length;
    if(n<2){svg.innerHTML='<text x="200" y="75" text-anchor="middle">Press Run or Step to watch D and G compete.</text>';return}
    var hD=histD.slice(-120),hG=histG.slice(-120),mx=Math.max(1.5,Math.max.apply(null,hD.concat(hG)));
    var p=function(arr){return arr.map(function(v,i){return (20+i/(arr.length-1)*370).toFixed(1)+','+(135-(v/mx)*120).toFixed(1)}).join(' ')};
    svg.innerHTML='<polyline fill="none" stroke="var(--accent)" stroke-width="2" points="'+p(hD)+'"/>'
                 +'<polyline fill="none" stroke="var(--neg)" stroke-width="2" points="'+p(hG)+'"/>';
  }
  function render(){
    var c=+$('#gan-target').value;paintBm(rBm,PAT[c]);paintBm(fBm,sampleFake());
    $('#gan-stats').innerHTML='step <b>'+step+'</b>';
    $('#gan-text').textContent='Pick a target shape and press Run or Step to train G and D together.';
    renderLoss();
  }
  $('#gan-step').onclick=doStep;
  $('#gan-run').onclick=function(){
    if(running){clearInterval(timer);running=false;$('#gan-run').textContent='Run';return}
    running=true;$('#gan-run').textContent='Pause';
    timer=setInterval(function(){if($('#panel-gan').hidden)return;for(var k=0;k<2;k++)doStep()},60);
  };
  $('#gan-reset').onclick=reset;
  $('#gan-target').onchange=reset;
  reset();
})();

/* ==================== 8. FLOW MATCHING ==================== */
(function(){
  fillSelect('#fl-shape',NAMES);
  var x0=new Float64Array(25),bm0=mkBm($('#fl-x0')),bmt=mkBm($('#fl-xt')),bm1=mkBm($('#fl-x1')),timer=0;
  function newNoise(){for(var i=0;i<25;i++)x0[i]=randn()*0.5+0.5;render()}
  function render(){
    var c=+$('#fl-shape').value,x1=PAT[c],t=+$('#fl-t').value,steps=+$('#fl-steps').value;
    $('#fl-tOut').textContent=t.toFixed(2);
    paintBm(bm0,x0);paintBm(bm1,x1);
    var xt=new Float64Array(25);
    for(var i=0;i<25;i++)xt[i]=(1-t)*x0[i]+t*x1[i];
    paintBm(bmt,xt);
    $('#fl-cap').textContent='x(t='+t.toFixed(2)+')';
    var strip=$('#fl-strip');strip.innerHTML='';
    for(var s=0;s<=steps;s++){
      var ts=s/steps,xs=new Float64Array(25);
      for(var i=0;i<25;i++)xs[i]=(1-ts)*x0[i]+ts*x1[i];
      var f=document.createElement('div');f.className='sfig static'+(Math.abs(ts-t)<0.06?' cur':'');
      var b=document.createElement('div');b.className='bm sm';mkBm(b);paintBm(b,xs);
      f.appendChild(b);f.appendChild(document.createTextNode('t='+ts.toFixed(2)));
      strip.appendChild(f);
    }
  }
  $('#fl-shape').onchange=render;
  $('#fl-t').oninput=render;
  $('#fl-steps').onchange=render;
  $('#fl-new').onclick=newNoise;
  $('#fl-play').onclick=function(){
    if(timer){clearInterval(timer);timer=0;$('#fl-play').textContent='Play';return}
    var cur=0;$('#fl-play').textContent='Pause';
    timer=setInterval(function(){
      cur+=0.05;if(cur>1.001){clearInterval(timer);timer=0;$('#fl-play').textContent='Play';return}
      $('#fl-t').value=Math.min(1,cur).toFixed(2);render();
    },90);
  };
  newNoise();
})();

/* ==================== 10. MULTIMODAL / CLIP ==================== */
(function(){
  var N=4,sel=[0,0],labels=['square','x','plus','dot'],imgE=[],txtE=[],step=0,hist=[],running=false,timer=0;
  function randVec(){var v=[randn(),randn(),randn(),randn()];return norm(v)}
  function norm(v){var s=Math.sqrt(v.reduce(function(a,b){return a+b*b},0))||1;return v.map(function(x){return x/s})}
  function dot(a,b){return a.reduce(function(s,x,i){return s+x*b[i]},0)}
  function reset(){
    clearInterval(timer);running=false;$('#mm-run').textContent='Run';
    imgE=labels.map(randVec);txtE=labels.map(randVec);step=0;hist=[];render();
  }
  function doStep(){
    var lr=0.12,loss=0;
    for(var i=0;i<N;i++){
      var scores=txtE.map(function(t){return dot(imgE[i],t)*4});
      var mx=Math.max.apply(null,scores),ex=scores.map(function(s){return Math.exp(s-mx)}),sum=ex.reduce(function(a,b){return a+b},0);
      var p=ex.map(function(e){return e/sum});
      loss-=Math.log(Math.max(1e-6,p[i]))/N;
      for(var j=0;j<N;j++){
        var g=(i===j?1:0)-p[j];
        for(var d=0;d<4;d++){imgE[i][d]+=lr*g*txtE[j][d];txtE[j][d]+=lr*g*imgE[i][d]}
      }
      imgE[i]=norm(imgE[i]);
    }
    for(var j=0;j<N;j++)txtE[j]=norm(txtE[j]);
    step++;hist.push(loss);render();
  }
  function render(){
    var h='<table class="mat"><tr><th></th>'+labels.map(function(l){return '<th>'+l+'</th>'}).join('')+'</tr>';
    for(var i=0;i<N;i++){
      h+='<tr><th>img:'+labels[i]+'</th>';
      for(var j=0;j<N;j++){
        var s=dot(imgE[i],txtE[j]),a=Math.round(Math.min(1,Math.abs(s))*65);
        var col=s>=0?'var(--accent)':'var(--neg)';
        h+='<td data-c="'+i+','+j+'"'+(i===j?' class="tg"':'')+' style="cursor:pointer;min-width:46px;'+(sel[0]===i&&sel[1]===j?'box-shadow:inset 0 0 0 2px var(--fg);outline:none;':'')+'background:color-mix(in srgb,'+col+' '+a+'%,var(--surface))">'+s.toFixed(2)+'</td>';
      }
      h+='</tr>';
    }
    $('#mm-mat').innerHTML=h+'</table>';
    var A=imgE[sel[0]],B=txtE[sel[1]],F=function(v){return (v<0?'\u2212':'')+Math.abs(v).toFixed(2)};
    $('#mm-cell').textContent='picture "'+labels[sel[0]]+'" = ['+A.map(F).join(', ')+']\ntext    "'+labels[sel[1]]+'" = ['+B.map(F).join(', ')+']\nboth have length 1, so multiply and add:\n'+A.map(function(v,d){return F(v*B[d])}).join(' + ').replace(/\+ \u2212/g,'\u2212 ')+' = '+F(dot(A,B));
    $('#mm-stats').innerHTML='step <b>'+step+'</b> · loss <b>'+(hist.length?hist[hist.length-1].toFixed(3):'–')+'</b>';
    $('#mm-text').textContent=step?'Diagonal entries (matching pairs) climb toward +1.00.':'Press Run or Step to align image and text vectors.';
    var svg=$('#mm-loss'),n=hist.length;
    if(n>1){
      var pts=hist.slice(-100).map(function(v,i,a){return (20+i/(a.length-1)*360).toFixed(1)+','+(135-(Math.min(2,v)/2)*120).toFixed(1)}).join(' ');
      svg.innerHTML='<polyline class="ln" points="'+pts+'"/>';
    }else svg.innerHTML='';
  }
  $('#mm-mat').onclick=function(e){var c=e.target.dataset&&e.target.dataset.c;if(c){sel=c.split(',').map(Number);render()}};
  $('#mm-step').onclick=doStep;
  $('#mm-run').onclick=function(){
    if(running){clearInterval(timer);running=false;$('#mm-run').textContent='Run';return}
    running=true;$('#mm-run').textContent='Pause';
    timer=setInterval(function(){if($('#panel-multimodal').hidden)return;doStep()},80);
  };
  $('#mm-reset').onclick=reset;
  reset();
})();

/* ==================== 11. MIXTURE OF EXPERTS ==================== */
(function(){
  var EXPERTS=['Objects & nouns','Actions & verbs','Attributes / adj','General / syntax'];
  var BASE=[
    [2.2,0.1,0.3,0.4], [2.1,0.2,0.4,0.3],
    [0.2,2.4,0.1,0.5], [0.1,2.2,0.2,0.6],
    [0.4,0.2,2.3,0.3], [0.3,0.1,2.4,0.4]
  ];
  var noise=[0,0,0,0];
  function render(){
    var t=+$('#moe-tok').value,k=+$('#moe-k').value;
    var logits=BASE[t].map(function(v,i){return v+noise[i]});
    var mx=Math.max.apply(null,logits),ex=logits.map(function(v){return Math.exp(v-mx)});
    var sum=ex.reduce(function(a,b){return a+b},0),probs=ex.map(function(v){return v/sum});
    var order=probs.map(function(p,i){return {p:p,i:i}}).sort(function(a,b){return b.p-a.p});
    var keep={};for(var r=0;r<k;r++)keep[order[r].i]=true;
    var kSum=0;order.slice(0,k).forEach(function(o){kSum+=o.p});
    $('#moe-bars').innerHTML=EXPERTS.map(function(name,i){
      var on=!!keep[i],w=on?(probs[i]/kSum):0;
      return '<div style="display:grid;grid-template-columns:150px 1fr 70px;gap:10px;align-items:center;opacity:'+(on?1:0.35)+'">'
        +'<span class="small" style="color:var(--fg)">'+name+'</span>'
        +'<div class="track" style="height:12px;background:var(--bg);border-radius:3px;position:relative"><div style="height:100%;width:'+Math.round(w*100)+'%;background:'+(on?'var(--accent)':'var(--muted)')+';border-radius:3px"></div></div>'
        +'<span class="mono small">'+(on?(w*100).toFixed(0)+'%':'skipped')+'</span></div>';
    }).join('');
    $('#moe-calc').innerHTML='<table class="th-tab"><tr><th>Expert</th><th>Score</th><th>Share after softmax</th><th>Final share g</th></tr>'+EXPERTS.map(function(name,i){
      return '<tr'+(keep[i]?' class="on"':'')+'><td>'+name+'</td><td class="mono">'+logits[i].toFixed(2).replace('-','\u2212')+'</td><td class="mono">'+(probs[i]*100).toFixed(1)+'%</td><td class="mono">'+(keep[i]?(probs[i]*100).toFixed(1)+' / '+(kSum*100).toFixed(1)+' = '+(probs[i]/kSum*100).toFixed(1)+'%':'not run')+'</td></tr>'}).join('')+'</table>';
    $('#moe-text').textContent='Active experts: '+k+' of 4 ('+Math.round(k/4*100)+'% of FFN compute used).';
  }
  $('#moe-tok').onchange=function(){noise=[0,0,0,0];render()};
  $('#moe-k').onchange=render;
  $('#moe-route').onclick=function(){noise=noise.map(function(){return randn()*0.6});render()};
  render();
})();
})();
</script>
<script>
/* CNN to MIXTURE OF EXPERTS: the longer demos */
(function(){
'use strict';
var K=window.DemoKit,$$=K.$$,PAT=K.PAT,NAMES=K.NAMES,gray=K.gray,randn=K.randn,mkBm=K.mkBm,paintBm=K.paintBm;

/* ---------- small trainable networks shared by the demos below ---------- */
function gaussOf(r){return function(){var u=0,v;while(!u)u=r();v=r();return Math.sqrt(-2*Math.log(u))*Math.cos(2*Math.PI*v)}}
function adamInit(P){return {m:P.map(function(p){return new Float64Array(p.length)}),v:P.map(function(p){return new Float64Array(p.length)}),t:0}}
function adamStep(P,G,A,lr,b1){
  b1=b1==null?0.9:b1;A.t++;
  var c1=1-Math.pow(b1,A.t),c2=1-Math.pow(0.999,A.t);
  P.forEach(function(p,k){
    var g=G[k],m=A.m[k],v=A.v[k];
    for(var i=0;i<p.length;i++){
      m[i]=b1*m[i]+(1-b1)*g[i];v[i]=0.999*v[i]+0.001*g[i]*g[i];
      p[i]-=lr*(m[i]/c1)/(Math.sqrt(v[i]/c2)+1e-8);g[i]=0;
    }
  });
}
/* fully connected network, tanh or leaky ReLU inside, plain numbers out */
function makeMLP(sizes,r,act){
  var g=gaussOf(r),P=[],G=[];
  for(var l=0;l<sizes.length-1;l++){
    var n=sizes[l],m=sizes[l+1],W=new Float64Array(n*m),s=Math.sqrt((act==='tanh'?1:2)/n);
    for(var i=0;i<W.length;i++)W[i]=g()*s;
    P.push(W,new Float64Array(m));G.push(new Float64Array(n*m),new Float64Array(m));
  }
  return {sizes:sizes,act:act,P:P,G:G,A:adamInit(P)};
}
function mlpRun(N,x){
  var a=[x];
  for(var l=0;l<N.sizes.length-1;l++){
    var n=N.sizes[l],m=N.sizes[l+1],W=N.P[2*l],b=N.P[2*l+1],o=new Float64Array(m),last=l===N.sizes.length-2;
    for(var j=0;j<m;j++){
      var s=b[j];for(var i=0;i<n;i++)s+=W[j*n+i]*x[i];
      o[j]=last?s:N.act==='tanh'?Math.tanh(s):s>0?s:0.2*s;
    }
    a.push(o);x=o;
  }
  return a;
}
/* d is dLoss/dOutput. Adds to the gradients and returns dLoss/dInput. */
function mlpBack(N,a,d){
  for(var l=N.sizes.length-2;l>=0;l--){
    var n=N.sizes[l],m=N.sizes[l+1],W=N.P[2*l],gW=N.G[2*l],gb=N.G[2*l+1],x=a[l],dx=new Float64Array(n);
    for(var j=0;j<m;j++){
      var e=d[j];gb[j]+=e;
      for(var i=0;i<n;i++){gW[j*n+i]+=e*x[i];dx[i]+=e*W[j*n+i]}
    }
    if(l>0)for(var k=0;k<n;k++)dx[k]*=N.act==='tanh'?1-x[k]*x[k]:x[k]>0?1:0.2;
    d=dx;
  }
  return d;
}
function mlpStep(N,lr,b1){adamStep(N.P,N.G,N.A,lr,b1)}
function mlpClear(N){N.G.forEach(function(g){g.fill(0)})}
function nParams(N){return N.P.reduce(function(s,p){return s+p.length},0)}
function softmax(z){var m=Math.max.apply(null,z),e=Array.from(z,function(v){return Math.exp(v-m)}),s=e.reduce(function(a,b){return a+b},0);return e.map(function(v){return v/s})}
function sigm(x){return 1/(1+Math.exp(-Math.max(-30,Math.min(30,x))))}

/* ---- CNN: 10×10 picture, 8 filters of 3×3, ReLU, keep each filter's maximum, 5 scores ---- */
var CS=10,CF=8,CC=5,CM=CS-2;
function placeShape(bits,row,col,noise){
  var x=new Float64Array(CS*CS),i;
  for(i=0;i<25;i++)if(bits[i])x[(row+Math.floor(i/5))*CS+col+i%5]=1;
  if(noise)for(i=0;i<x.length;i++)x[i]+=noise();
  return x;
}
function makeCNN(r){
  var g=gaussOf(r),P=[new Float64Array(CF*9),new Float64Array(CF),new Float64Array(CC*CF),new Float64Array(CC)];
  for(var i=0;i<P[0].length;i++)P[0][i]=g()*0.35;
  for(i=0;i<P[2].length;i++)P[2][i]=g()*0.35;
  return {P:P,G:P.map(function(p){return new Float64Array(p.length)}),A:adamInit(P)};
}
function cnnRun(N,x){
  var maps=[],best=new Float64Array(CF),at=[],o=new Float64Array(CC);
  for(var f=0;f<CF;f++){
    var M=new Float64Array(CM*CM);best[f]=0;at[f]=-1;
    for(var r=0;r<CM;r++)for(var c=0;c<CM;c++){
      var s=N.P[1][f];
      for(var i=0;i<9;i++)s+=N.P[0][f*9+i]*x[(r+(i/3|0))*CS+c+i%3];
      if(s>0){M[r*CM+c]=s;if(s>best[f]){best[f]=s;at[f]=r*CM+c}}
    }
    maps.push(M);
  }
  for(var k=0;k<CC;k++){o[k]=N.P[3][k];for(f=0;f<CF;f++)o[k]+=N.P[2][k*CF+f]*best[f]}
  return {maps:maps,best:best,at:at,p:softmax(o)};
}
function cnnBack(N,x,q,y,w){
  for(var k=0;k<CC;k++){
    var e=(q.p[k]-(k===y?1:0))*w;N.G[3][k]+=e;
    for(var f=0;f<CF;f++){
      N.G[2][k*CF+f]+=e*q.best[f];
      if(q.at[f]>=0){
        var d=e*N.P[2][k*CF+f],r=q.at[f]/CM|0,c=q.at[f]%CM;N.G[1][f]+=d;
        for(var i=0;i<9;i++)N.G[0][f*9+i]+=d*x[(r+(i/3|0))*CS+c+i%3];
      }
    }
  }
}

/* ---- GAN on 2-D points ---- */
function ganData(kind,rnd,g){
  if(kind==='one')return [1.1+0.28*g(),0.7+0.28*g()];
  var n=kind==='two'?2:8,k=Math.floor(rnd()*n),a=2*Math.PI*k/n,R=1.5,s=kind==='two'?0.2:0.1;
  return [R*Math.cos(a)+s*g(),R*Math.sin(a)+s*g()];
}
function makeGAN(r){return {G:makeMLP([2,32,32,2],r,'relu'),D:makeMLP([2,32,32,1],r,'relu')}}
function ganRound(M,kind,o){
  var B=48,i,k,a,q,lD=0,lG=0;
  for(k=0;k<o.nD;k++){
    lD=0;
    for(i=0;i<B;i++){
      a=mlpRun(M.D,ganData(kind,o.rnd,o.g));q=sigm(a[3][0]);lD-=Math.log(q+1e-9)/B/2;mlpBack(M.D,a,[(q-1)/B]);
      var f=mlpRun(M.G,[o.g(),o.g()]);a=mlpRun(M.D,f[3]);q=sigm(a[3][0]);lD-=Math.log(1-q+1e-9)/B/2;mlpBack(M.D,a,[q/B]);
    }
    mlpStep(M.D,o.lrD,0.5);
  }
  for(k=0;k<o.nG;k++){
    lG=0;
    for(i=0;i<B;i++){
      f=mlpRun(M.G,[o.g(),o.g()]);a=mlpRun(M.D,f[3]);q=sigm(a[3][0]);lG-=Math.log(q+1e-9)/B;
      mlpBack(M.G,f,mlpBack(M.D,a,[(q-1)/B]));
    }
    mlpClear(M.D);mlpStep(M.G,o.lrG,0.5);
  }
  return {lD:lD,lG:lG};
}

/* ---- Flow matching on 2-D points ---- */
function flowData(kind,rnd,g){
  var a=2*Math.PI*rnd(),u=rnd()*2-1;
  if(kind==='ring')return [1.5*Math.cos(a)+0.06*g(),1.5*Math.sin(a)+0.06*g()];
  if(kind==='x')return [1.5*u+0.06*g(),(rnd()<0.5?1.5:-1.5)*u+0.06*g()];
  return [(rnd()<0.5?-1.5:1.5)+0.15*g(),0.15*g()];
}
function makeFlow(r){return makeMLP([3,48,48,2],r,'tanh')}
function flowV(N,x,t){return mlpRun(N,[x[0],x[1],t*2-1])[3]}
function flowTrain(N,pair,B,lr,rnd){
  var L=0;
  for(var i=0;i<B;i++){
    var p=pair(),t=rnd(),x0=p[0],x1=p[1];
    var a=mlpRun(N,[(1-t)*x0[0]+t*x1[0],(1-t)*x0[1]+t*x1[1],t*2-1]),e0=a[3][0]-(x1[0]-x0[0]),e1=a[3][1]-(x1[1]-x0[1]);
    L+=(e0*e0+e1*e1)/2/B;mlpBack(N,a,[e0/B,e1/B]);
  }
  mlpStep(N,lr);return L;
}
function flowPath(N,x,n){
  var out=[x];
  for(var k=0;k<n;k++){var v=flowV(N,x,k/n);x=[x[0]+v[0]/n,x[1]+v[1]/n];out.push(x)}
  return out;
}

/* ---- Fixed state against selective state ---- */
function seqExample(L,rnd){
  var v=[],m=[],y=[],last=0;
  for(var t=0;t<L;t++){v.push(rnd()<0.5?-1:1);m.push(t===0||rnd()<0.2?1:0);if(m[t])last=v[t];y.push(last)}
  return {v:v,m:m,y:y};
}
function makeSeq(r){
  var g=gaussOf(r),P={fix:[Float64Array.from([0.5,0.3,0.1*g(),1,0])],sel:[Float64Array.from([0.2*g(),0.2*g(),0])]};
  function pack(p){return {P:p,G:[new Float64Array(p[0].length)],A:adamInit(p)}}
  return {fix:pack(P.fix),sel:pack(P.sel)};
}
/* fixed: h = a·h + b1·value + b2·mark, y = c·h + d */
function fixRun(M,e){
  var p=M.P[0],a=sigm(p[0]),h=0,H=[],Y=[];
  for(var t=0;t<e.v.length;t++){h=a*h+p[1]*e.v[t]+p[2]*e.m[t];H.push(h);Y.push(p[3]*h+p[4])}
  return {H:H,Y:Y,a:a};
}
/* selective: g = sigmoid(w1·mark + w2·value + w0), h = (1−g)·h + g·value, y = h */
function selRun(M,e){
  var p=M.P[0],h=0,H=[],g=[];
  for(var t=0;t<e.v.length;t++){var q=sigm(p[0]*e.m[t]+p[1]*e.v[t]+p[2]);g.push(q);h=(1-q)*h+q*e.v[t];H.push(h)}
  return {H:H,Y:H,g:g};
}
function seqLoss(q,e){var s=0;for(var t=0;t<e.y.length;t++){var d=q.Y[t]-e.y[t];s+=d*d}return s/e.y.length}
function seqTrain(S,L,B,lr,rnd){
  var lf=0,ls=0;
  for(var i=0;i<B;i++){
    var e=seqExample(L,rnd),f=fixRun(S.fix,e),s=selRun(S.sel,e),w=2/(L*B),t,d,dh;
    lf+=seqLoss(f,e)/B;ls+=seqLoss(s,e)/B;
    var p=S.fix.P[0],G=S.fix.G[0];
    for(t=L-1,dh=0;t>=0;t--){
      d=w*(f.Y[t]-e.y[t]);G[3]+=d*f.H[t];G[4]+=d;dh+=d*p[3];
      G[0]+=dh*(t?f.H[t-1]:0)*f.a*(1-f.a);G[1]+=dh*e.v[t];G[2]+=dh*e.m[t];dh*=f.a;
    }
    G=S.sel.G[0];
    for(t=L-1,dh=0;t>=0;t--){
      dh+=w*(s.H[t]-e.y[t]);
      d=dh*(e.v[t]-(t?s.H[t-1]:0))*s.g[t]*(1-s.g[t]);
      G[0]+=d*e.m[t];G[1]+=d*e.v[t];G[2]+=d;dh*=1-s.g[t];
    }
  }
  adamStep(S.fix.P,S.fix.G,S.fix.A,lr);adamStep(S.sel.P,S.sel.G,S.sel.A,lr);
  return {fix:lf,sel:ls};
}

/* ---- CLIP: a picture network and a word table that meet in 8 numbers ---- */
var MD=8;
function unit(v){var s=Math.sqrt(v.reduce(function(a,b){return a+b*b},0))||1;return {u:Array.from(v,function(x){return x/s}),n:s}}
function dotp(a,b){var s=0;for(var i=0;i<a.length;i++)s+=a[i]*b[i];return s}
function makeClip(r,nWords){
  var g=gaussOf(r),W=new Float64Array(nWords*MD);for(var i=0;i<W.length;i++)W[i]=g()*0.5;
  var P=[W,Float64Array.from([Math.log(5)])];
  return {img:makeMLP([25,32,MD],r,'tanh'),P:P,G:[new Float64Array(W.length),new Float64Array(1)],A:adamInit(P)};
}
function clipImg(M,x){var a=mlpRun(M.img,x),q=unit(a[2]);q.a=a;return q}
function clipTxt(M,words){var v=new Float64Array(MD);words.forEach(function(w){for(var d=0;d<MD;d++)v[d]+=M.P[0][w*MD+d]});return unit(v)}
function clipTrain(M,pics,caps,lr){
  var n=pics.length,I=pics.map(function(x){return clipImg(M,x)}),T=caps.map(function(c){return clipTxt(M,c)}),s=Math.exp(M.P[1][0]),i,j,d,L=0;
  var S=I.map(function(a){return T.map(function(b){return s*dotp(a.u,b.u)})});
  var R=S.map(softmax),C=T.map(function(_,j){return softmax(S.map(function(row){return row[j]}))});
  var gI=I.map(function(){return new Float64Array(MD)}),gT=T.map(function(){return new Float64Array(MD)});
  for(i=0;i<n;i++){
    L-=(Math.log(R[i][i]+1e-12)+Math.log(C[i][i]+1e-12))/(2*n);
    for(j=0;j<n;j++){
      var e=(R[i][j]+C[j][i]-(i===j?2:0))/(2*n);M.G[1][0]+=e*S[i][j];
      for(d=0;d<MD;d++){gI[i][d]+=e*s*T[j].u[d];gT[j][d]+=e*s*I[i].u[d]}
    }
  }
  function thru(q,g){var k=dotp(q.u,g);return Array.from(g,function(v,d){return (v-k*q.u[d])/q.n})}
  for(i=0;i<n;i++){
    mlpBack(M.img,I[i].a,thru(I[i],gI[i]));var h=thru(T[i],gT[i]);
    caps[i].forEach(function(w){for(d=0;d<MD;d++)M.G[0][w*MD+d]+=h[d]});
  }
  mlpStep(M.img,lr);adamStep(M.P,M.G,M.A,lr);
  M.P[1][0]=Math.min(Math.log(30),M.P[1][0]);
  return L;
}

/* ---- Mixture of experts: 4 straight-line experts and a router ---- */
var ME=4;
function moeTarget(x){return x<-0.5?-0.8+3*(x+1):x<0?0.7-2.4*(x+0.5):x<0.5?-0.5+0.4*x:-0.3+2.2*(x-0.5)}
function makeMoe(r,lop){
  var g=gaussOf(r),P=[0,1,2,3].map(function(k){return new Float64Array(ME)});
  for(var i=0;i<ME;i++){P[0][i]=g()*0.5;P[1][i]=g()*0.3;P[2][i]=g()*1.0;P[3][i]=lop?(i===0?3:i===1?2:0):0}
  return {P:P,G:P.map(function(){return new Float64Array(ME)}),A:adamInit(P)};
}
function moeRun(M,x,k){
  var z=[],y=[],i;for(i=0;i<ME;i++){z.push(M.P[2][i]*x+M.P[3][i]);y.push(M.P[0][i]*x+M.P[1][i])}
  var p=softmax(z),ord=[0,1,2,3].sort(function(a,b){return p[b]-p[a]}).slice(0,k),s=0,g=[0,0,0,0],out=0;
  ord.forEach(function(i){s+=p[i]});ord.forEach(function(i){g[i]=p[i]/s;out+=g[i]*y[i]});
  return {p:p,g:g,keep:ord,y:y,out:out};
}
function moeTrain(M,k,lam,B,lr,rnd){
  var qs=[],f=[0,0,0,0],Pm=[0,0,0,0],L=0,i,j;
  for(i=0;i<B;i++){var x=rnd()*2-1,q=moeRun(M,x,k);q.x=x;qs.push(q);q.keep.forEach(function(e){f[e]+=1/(B*k)});for(j=0;j<ME;j++)Pm[j]+=q.p[j]/B}
  qs.forEach(function(q){
    var e=q.out-moeTarget(q.x);L+=e*e/B;var d=2*e/B;
    var dp=[0,0,0,0].map(function(_,j){return lam*ME*f[j]/B}),m=dotp(dp,q.p);
    for(j=0;j<ME;j++){
      var dz=q.p[j]*(dp[j]-m);
      if(q.g[j]>0){M.G[0][j]+=d*q.g[j]*q.x;M.G[1][j]+=d*q.g[j];dz+=d*q.g[j]*(q.y[j]-q.out)}
      M.G[2][j]+=dz*q.x;M.G[3][j]+=dz;
    }
  });
  adamStep(M.P,M.G,M.A,lr);
  return {loss:L,load:f,P:Pm};
}

/* ---------- helpers ---------- */
function el(id){return document.getElementById(id)}
function on(id,ev,fn){el(id).addEventListener(ev,fn)}
function num(id){return +el(id).value}
function f2(v,n){var s=Math.abs(v).toFixed(n==null?2:n);return (v<0&&+s!==0?'−':'')+s}
function pct(v){return Math.round(v*100)+'%'}
function hue(v,max){var a=Math.round(Math.min(1,Math.abs(v)/(max||1))*75);return 'color-mix(in srgb,var('+(v<0?'--neg':'--accent')+') '+a+'%,var(--bg))'}
/* grid of cells. o: n columns, cell size, bg(v,i), text(v,i), cls(i) */
function gridHTML(vals,o){
  return '<div class="xg'+(o.edit?' xed':'')+'" style="grid-template-columns:repeat('+o.n+','+o.cell+'px);grid-auto-rows:'+o.cell+'px">'+
    Array.from(vals,function(v,i){return '<i data-i="'+i+'" class="'+(o.cls?o.cls(i)||'':'')+'" style="background:'+(o.bg?o.bg(v,i):hue(v,o.max))+'">'+(o.text?o.text(v,i):'')+'</i>'}).join('')+'</div>';
}
function ink(v){return gray(v)}
function table(head,rows,hi){
  return '<table class="th-tab"><tr>'+head.map(function(h){return '<th>'+h+'</th>'}).join('')+'</tr>'+rows.map(function(r,i){return '<tr'+(hi===i?' class="on"':'')+'>'+r.map(function(c,j){return '<td'+(j?' class="mono"':'')+'>'+c+'</td>'}).join('')+'</tr>'}).join('')+'</table>';
}
function bars(rows){return rows.map(function(r){return '<span>'+r[0]+'</span><div class="t"><div style="width:'+Math.max(0,Math.min(100,r[1]*100)).toFixed(1)+'%'+(r[3]?';background:'+r[3]:'')+'"></div></div><span class="v">'+r[2]+'</span>'}).join('')}
/* line chart. series: [{y:[..],c:color}], o: max, min, w, h, marks:[[value,label]], x0, x1 labels */
function lineSVG(id,series,o){
  var W=o.w||400,H=o.h||150,L=34,R=W-10,T=10,B=H-20,lo=o.min||0,hi=o.max;
  if(hi==null)hi=Math.max.apply(null,series.map(function(s){return Math.max.apply(null,s.y.concat([lo+1e-6]))}))*1.05;
  function Y(v){return (B-(Math.max(lo,Math.min(hi,v))-lo)/(hi-lo)*(B-T)).toFixed(1)}
  var h='';
  [lo,(lo+hi)/2,hi].forEach(function(v){h+='<line class="gl" x1="'+L+'" x2="'+R+'" y1="'+Y(v)+'" y2="'+Y(v)+'"/><text x="'+(L-5)+'" y="'+(+Y(v)+3.5)+'" text-anchor="end">'+(o.fmt?o.fmt(v):+v.toFixed(2))+'</text>'});
  (o.marks||[]).forEach(function(m){h+='<line x1="'+L+'" x2="'+R+'" y1="'+Y(m[0])+'" y2="'+Y(m[0])+'" stroke="var(--muted)" stroke-dasharray="3 3"/>'+(m[1]?'<text x="'+(R-2)+'" y="'+(Y(m[0])-4)+'" text-anchor="end">'+m[1]+'</text>':'')});
  series.forEach(function(s){if(s.y.length>1)h+='<polyline fill="none" stroke="'+s.c+'" stroke-width="'+(s.w||1.8)+'" stroke-linejoin="round" points="'+s.y.map(function(v,i){return (L+i/(s.y.length-1)*(R-L)).toFixed(1)+','+Y(v)}).join(' ')+'"/>'});
  h+='<text x="'+L+'" y="'+(H-5)+'">'+(o.x0||'')+'</text><text x="'+R+'" y="'+(H-5)+'" text-anchor="end">'+(o.x1||'')+'</text>';
  el(id).innerHTML=h+(o.extra||'');
}
/* keeps a long history short enough to draw */
function thin(a){if(a.length>400){for(var i=0,j=0;i<a.length;i+=2,j++)a[j]=a[i];a.length=j}return a}
function smooth(old,v){return old==null?v:old*0.95+v*0.05}
/* Run / Pause button that works only while its tab is open and stays within a few ms per frame */
function runner(panel,btn,tick,draw,o){
  o=o||{};var raf=0,b=el(btn),label=b.textContent;
  function loop(){
    raf=0;if(el(panel).hidden){stop();return}
    var t0=performance.now(),n=0,more=true;
    do{more=tick()!==false;n++}while(more&&n<(o.max||6)&&performance.now()-t0<12);
    draw();if(more)raf=requestAnimationFrame(loop);else stop();
  }
  function stop(){if(raf)cancelAnimationFrame(raf);raf=0;b.textContent=label}
  function start(){if(!raf){b.textContent='Pause';raf=requestAnimationFrame(loop)}}
  b.addEventListener('click',function(){if(raf)stop();else start()});
  return {stop:stop,start:start,running:function(){return !!raf}};
}
function canvas(id,w,h){
  var c=el(id),r=2;c.width=w*r;c.height=h*r;c.style.maxWidth=Math.round(w*1.25)+'px';
  var x=c.getContext('2d');x.setTransform(r,0,0,r,0,0);x.w=w;x.h=h;return x;
}
function css(n){return getComputedStyle(document.documentElement).getPropertyValue(n).trim()}
function dotAt(x,px,py,r,c,a){x.globalAlpha=a==null?1:a;x.fillStyle=c;x.beginPath();x.arc(px,py,r,0,7);x.fill();x.globalAlpha=1}
function options(id,arr){el(id).innerHTML=arr.map(function(n,i){return '<option value="'+i+'">'+n+'</option>'}).join('')}
var rnd=Math.random,SHAPES5=['square','x','minus','plus','dot'],BITS5=SHAPES5.map(function(n){return PAT[NAMES.indexOf(n)]});

/* ==================== CNN ==================== */
(function(){
  var KER={'Vertical edge':[-1,0,1,-1,0,1,-1,0,1],'Horizontal edge':[-1,-1,-1,0,0,0,1,1,1],'Diagonal':[2,-1,-1,-1,2,-1,-1,-1,2],'Outline':[-1,-1,-1,-1,8,-1,-1,-1,-1],
    'Blur':[0.11,0.11,0.11,0.11,0.11,0.11,0.11,0.11,0.11],'Sharpen':[0,-1,0,-1,5,-1,0,-1,0],'Copy':[0,0,0,0,1,0,0,0,0]};
  /* 1. flat list */
  function shift(){
    var s=num('cx-shift'),a=placeShape(BITS5[3],2,0),b=placeShape(BITS5[3],2,s),n=0,both=0;
    for(var i=0;i<100;i++){if(a[i]!==b[i])n++;if(a[i]&&b[i])both++}
    el('cx-shiftO').textContent=s;
    el('cx-fa').innerHTML=gridHTML(a,{n:10,cell:20,bg:ink});
    el('cx-fb').innerHTML=gridHTML(b,{n:10,cell:20,bg:ink,cls:function(i){return a[i]!==b[i]?'w':''}});
    el('cx-shiftT').innerHTML=s?'<b>'+n+' of 100 inputs changed.</b> The plus has 9 dark pixels, and only '+both+' of them '+(both===1?'is':'are')+' still in a place where the network expects one.':'Nothing moved, so all 100 inputs are the same.';
  }
  on('cx-shift','input',shift);shift();

  /* 3. kernel lab */
  var P=12,pic=new Float64Array(P*P),ker=KER['Vertical edge'].slice();
  function house(){
    ['............','.....##.....','....####....','...######...','..########..','.##########.','..#......#..','..#......#..','..#..##..#..','..#..##..#..','..########..','............'].forEach(function(r,y){for(var x=0;x<P;x++)pic[y*P+x]=r[x]==='#'?1:0});
  }
  function lab(){
    var pad=num('cx-pad'),st=num('cx-str'),relu=el('cx-relu').checked,n=Math.floor((P+2*pad-3)/st)+1,out=[],mx=1e-6;
    for(var r=0;r<n;r++)for(var c=0;c<n;c++){
      var s=0;
      for(var i=0;i<9;i++){var y=r*st-pad+(i/3|0),x=c*st-pad+i%3;if(y>=0&&x>=0&&y<P&&x<P)s+=ker[i]*pic[y*P+x]}
      if(relu)s=Math.max(0,s);out.push(s);mx=Math.max(mx,Math.abs(s));
    }
    el('cx-pic').innerHTML=gridHTML(pic,{n:P,cell:24,bg:ink,edit:true});
    el('cx-map').innerHTML=gridHTML(out,{n:n,cell:24,max:mx,text:function(v){return Math.abs(v)<0.05?'':(+v.toFixed(1)+'').replace('-','−')}});
    el('cx-mapC').textContent='Feature map, '+n+'×'+n;
    el('cx-size').innerHTML='map size = (picture + 2·padding − kernel) / stride + 1, rounded down\n         = ('+P+' + '+2*pad+' − 3) / '+st+' + 1 = '+n;
  }
  options('cx-pre',Object.keys(KER));
  el('cx-ker').innerHTML=ker.map(function(_,i){return '<input type="number" step="0.5" aria-label="Weight '+(i+1)+'">'}).join('');
  var inp=$$('#cx-ker input');
  function putKer(){inp.forEach(function(e,i){e.value=ker[i]})}
  inp.forEach(function(e,i){e.addEventListener('input',function(){ker[i]=+e.value||0;lab()})});
  on('cx-pre','change',function(){ker=KER[Object.keys(KER)[num('cx-pre')]].slice();putKer();lab()});
  ['cx-pad','cx-str','cx-relu'].forEach(function(k){on(k,'change',lab)});
  on('cx-clear','click',function(){pic.fill(0);lab()});on('cx-house','click',function(){house();lab()});
  on('cx-pic','click',function(e){var i=e.target.dataset.i;if(i!=null){pic[i]=pic[i]?0:1;lab()}});
  house();putKer();lab();

  /* 4. moving shape and pooling */
  var row=2,col=2;options('cx-mvS',SHAPES5);
  function move(){
    var x=placeShape(BITS5[num('cx-mvS')],row,col),k=KER['Vertical edge'],m=[],p=[];
    for(var r=0;r<8;r++)for(var c=0;c<8;c++){var s=0;for(var i=0;i<9;i++)s+=k[i]*x[(r+(i/3|0))*10+c+i%3];m.push(Math.max(0,s))}
    for(r=0;r<4;r++)for(c=0;c<4;c++)p.push(Math.max(m[r*16+c*2],m[r*16+c*2+1],m[r*16+8+c*2],m[r*16+9+c*2]));
    var top=Math.max.apply(null,m),t=function(v){return v||''};
    el('cx-mvA').innerHTML=gridHTML(x,{n:10,cell:22,bg:ink});
    el('cx-mvB').innerHTML=gridHTML(m,{n:8,cell:27,max:3,text:t});
    el('cx-mvC').innerHTML=gridHTML(p,{n:4,cell:36,max:3,text:t});
    el('cx-mvD').innerHTML=gridHTML([top],{n:1,cell:52,max:3,text:String});
    el('cx-mvT').innerHTML='The shape starts at row '+(row+1)+', column '+(col+1)+'. The strongest answer in the whole map is <b>'+top+'</b>.';
  }
  $$('[data-mv]').forEach(function(b){b.addEventListener('click',function(){var d=b.dataset.mv.split(',');row=Math.max(0,Math.min(5,row+ +d[0]));col=Math.max(0,Math.min(5,col+ +d[1]));move()})});
  on('cx-mvS','change',move);move();

  /* 5. receptive field */
  var sel={l:3,r:1,c:1},SZ=[9,7,5,3];
  function field(){
    el('cx-rf').innerHTML=SZ.map(function(n,l){
      var g=2*(sel.l-l),v=new Array(n*n).fill(0);
      return '<figure data-l="'+l+'">'+gridHTML(v,{n:n,cell:24,edit:l>0,bg:function(_,i){
        var r=i/n|0,c=i%n;return l<=sel.l&&r>=sel.r&&r<=sel.r+g&&c>=sel.c&&c<=sel.c+g?(l===sel.l?'var(--accent)':'color-mix(in srgb,var(--accent) 45%,var(--bg))'):'var(--bg)';
      }})+'<figcaption>'+(l?'Map after layer '+l+', '+n+'×'+n:'Picture, 9×9')+'</figcaption></figure>';
    }).join('');
    var w=2*sel.l+1;
    el('cx-rfT').innerHTML='The chosen cell in layer '+sel.l+' depends on <b>'+w+' × '+w+' = '+w*w+' pixels</b> of the picture, although every filter is only 3×3.';
  }
  on('cx-rf','click',function(e){var i=e.target.dataset.i,f=e.target.closest('figure');if(i==null||!f||f.dataset.l==='0')return;var l=+f.dataset.l;sel={l:l,r:i/SZ[l]|0,c:i%SZ[l]};field()});
  field();

  /* 6. training */
  var N,F,step,lossC,lossF,hist,score,test,run;
  function noise(){return 0.12*randn()}
  function best(p){return p.indexOf(Math.max.apply(null,p))}
  function measure(){
    score=[[0,0],[0,0]];
    for(var y=0;y<5;y++)for(var r=0;r<6;r++)for(var c=0;c<6;c++){
      var x=placeShape(BITS5[y],r,c,noise),k=c<3?0:1;
      if(best(cnnRun(N,x).p)===y)score[0][k]+=1/90;
      if(best(softmax(mlpRun(F,x)[2]))===y)score[1][k]+=1/90;
    }
    hist[0].push(score[0][1]);hist[1].push(score[1][1]);hist.forEach(thin);
  }
  function newTest(){var y=rnd()*5|0,r=rnd()*6|0,c=3+(rnd()*3|0);test={y:y,x:placeShape(BITS5[y],r,c,noise)}}
  function train(){
    lossC=0;lossF=0;var B=24;
    for(var i=0;i<B;i++){
      var y=rnd()*5|0,x=placeShape(BITS5[y],rnd()*6|0,rnd()*3|0,noise),q=cnnRun(N,x),a=mlpRun(F,x),p=softmax(a[2]);
      cnnBack(N,x,q,y,1/B);mlpBack(F,a,p.map(function(v,k){return (v-(k===y?1:0))/B}));
      lossC-=Math.log(q.p[y]+1e-9)/B;lossF-=Math.log(p[y]+1e-9)/B;
    }
    adamStep(N.P,N.G,N.A,0.01);mlpStep(F,0.004);step++;
    if(step%10===0||step<10)measure();
    return step<1500;
  }
  function drawT(){
    el('cx-tStats').innerHTML='step <b>'+step+'</b>'+(step?' · loss CNN <b>'+lossC.toFixed(3)+'</b> · ordinary <b>'+lossF.toFixed(3)+'</b>':'');
    el('cx-tTab').innerHTML=table(['Network','Weights','Seen positions','New positions'],[['CNN','125',pct(score[0][0]),pct(score[0][1])],['Ordinary network','1,701',pct(score[1][0]),pct(score[1][1])]]);
    lineSVG('cx-tSvg',[{y:hist[1],c:'var(--neg)'},{y:hist[0],c:'var(--accent)'}],{max:1,fmt:pct,marks:[[0.2,'guessing']],x0:'start',x1:'step '+step});
    var q=cnnRun(N,test.x),p2=softmax(mlpRun(F,test.x)[2]);
    el('cx-tPic').innerHTML=gridHTML(test.x,{n:10,cell:18,bg:ink});
    el('cx-tCap').innerHTML='A '+SHAPES5[test.y]+' at a new position. CNN says <b>'+SHAPES5[best(q.p)]+'</b>, the ordinary network says <b>'+SHAPES5[best(p2)]+'</b>.';
    el('cx-tBars').innerHTML='<span class="small" style="grid-column:1/-1">CNN</span>'+bars(SHAPES5.map(function(s,i){return [s,q.p[i],pct(q.p[i])]}))+'<span class="small" style="grid-column:1/-1">Ordinary network</span>'+bars(SHAPES5.map(function(s,i){return [s,p2[i],pct(p2[i]),'var(--neg)']}));
    var mk=Math.max.apply(null,Array.from(N.P[0],Math.abs)),mm=Math.max.apply(null,Array.from(q.best).concat([1e-6]));
    el('cx-tFil').innerHTML=q.maps.map(function(m,f){return '<figure>'+gridHTML(N.P[0].subarray(f*9,f*9+9),{n:3,cell:28,max:mk})+gridHTML(m,{n:8,cell:10,max:mm})+'<figcaption>max '+q.best[f].toFixed(1)+'</figcaption></figure>'}).join('');
  }
  function reset(){if(run)run.stop();N=makeCNN(rnd);F=makeMLP([100,16,5],rnd,'relu');step=0;hist=[[],[]];measure();newTest();drawT()}
  reset();run=runner('panel-cnn','cx-tRun',train,drawT,{max:3});
  on('cx-tStep','click',function(){train();measure();drawT()});on('cx-tReset','click',reset);on('cx-tNew','click',function(){newTest();drawT()});
})();

/* ==================== GAN ==================== */
(function(){
  /* 2. losses */
  function losses(){
    var r=num('gx-r'),f=num('gx-f'),d=-Math.log(r)-Math.log(1-f),g=-Math.log(f);
    el('gx-rO').textContent=r.toFixed(2);el('gx-fO').textContent=f.toFixed(2);
    el('gx-calc').textContent='critic loss    = −log(D(real)) − log(1 − D(fake))\n               = −log('+r.toFixed(2)+') − log('+(1-f).toFixed(2)+')\n               = '+(-Math.log(r)).toFixed(3)+' + '+(-Math.log(1-f)).toFixed(3)+' = '+d.toFixed(3)+'\n\ngenerator loss = −log(D(fake))\n               = −log('+f.toFixed(2)+') = '+g.toFixed(3);
    el('gx-say').textContent=r>0.7&&f<0.3?'The critic is winning. It recognizes both kinds, and the generator pays.':r<0.3&&f>0.7?'The critic has it backwards. Its loss is very high.':Math.abs(r-0.5)<0.12&&Math.abs(f-0.5)<0.12?'The critic is guessing. This is where a well trained GAN ends up.':f>0.7?'The fakes are convincing, so the generator pays little.':'Neither side is clearly ahead.';
    var W=400,H=170,L=34,R=390,T=10,B=140,X=function(v){return L+v*(R-L)},Y=function(v){return B-v*(B-T)};
    var h=[0,0.5,1].map(function(v){return '<line class="gl" x1="'+L+'" x2="'+R+'" y1="'+Y(v)+'" y2="'+Y(v)+'"/><text x="29" y="'+(Y(v)+3.5)+'" text-anchor="end">'+v+'</text><text x="'+X(v)+'" y="154" text-anchor="middle">'+v+'</text>'}).join('');
    h+='<text x="212" y="167" text-anchor="middle">D(fake)</text><line x1="'+X(0)+'" y1="'+Y(1)+'" x2="'+X(1)+'" y2="'+Y(0)+'" stroke="var(--accent)" stroke-width="2"/><line x1="'+X(0)+'" y1="'+Y(0)+'" x2="'+X(1)+'" y2="'+Y(1)+'" stroke="var(--neg)" stroke-width="2"/>';
    h+='<line x1="'+X(f)+'" x2="'+X(f)+'" y1="'+T+'" y2="'+B+'" stroke="var(--muted)" stroke-dasharray="3 3"/><circle cx="'+X(f)+'" cy="'+Y(1-f)+'" r="4"/><circle cx="'+X(f)+'" cy="'+Y(f)+'" r="4" style="fill:var(--neg)"/>';
    el('gx-push').innerHTML=h;
  }
  on('gx-r','input',losses);on('gx-f','input',losses);losses();

  /* 3. best critic */
  function bell(x,m,s){return Math.exp(-(x-m)*(x-m)/2/s/s)/s/2.5066}
  function optimal(){
    var m=num('gx-m'),s=num('gx-s'),a=[],b=[],d=[],right=0;
    for(var i=0;i<=200;i++){var x=-4+i*0.04,p=bell(x,1,0.7),q=bell(x,m,s);a.push(p);b.push(q);d.push(p/(p+q+1e-12));right+=Math.max(p,q)*0.04/2}
    el('gx-mO').textContent=f2(m,1);el('gx-sO').textContent=s.toFixed(1);
    lineSVG('gx-opt',[{y:a,c:'var(--good)'},{y:b,c:'var(--neg)'},{y:d,c:'var(--accent)',w:2.6}],{w:800,h:230,max:1,marks:[[0.5]],x0:'x = −4',x1:'x = 4'});
    right=Math.min(1,right);
    el('gx-optT').innerHTML='The best critic is right in <b>'+pct(right)+'</b> of cases. '+(right<0.505?'That is the same as tossing a coin.':right>0.95?'The hills hardly touch, so its score is almost flat where the fakes are, and gives them little direction.':'Where the hills overlap, even the best critic makes mistakes.');
  }
  on('gx-m','input',optimal);on('gx-s','input',optimal);on('gx-match','click',function(){el('gx-m').value=1;el('gx-s').value=0.7;optimal()});optimal();

  /* 5. GAN on points */
  var BAL={even:[0.002,0.002],g:[0.0005,0.005],d:[0.01,0.0002]},M,step,hD,hG,sD,sG,real,zs,run,x=canvas('gx-cv',440,440),off=document.createElement('canvas'),Q=44;off.width=off.height=Q;
  function px(v){return 220+v*88}function py(v){return 220-v*88}
  function round(){
    var b=BAL[el('gx-bal').value],l=ganRound(M,el('gx-kind').value,{nD:1,nG:1,lrD:b[0],lrG:b[1],rnd:rnd,g:randn});
    step++;sD=smooth(sD,l.lD);sG=smooth(sG,l.lG);hD.push(sD);hG.push(sG);thin(hD);thin(hG);return step<6000;
  }
  function draw(){
    var o=off.getContext('2d'),im=o.createImageData(Q,Q),kind=el('gx-kind').value;
    for(var r=0;r<Q;r++)for(var c=0;c<Q;c++){
      var q=sigm(mlpRun(M.D,[((c+0.5)/Q*440-220)/88,(220-(r+0.5)/Q*440)/88])[3][0]),i=(r*Q+c)*4;
      im.data[i]=14+q*54;im.data[i+1]=17+q*72;im.data[i+2]=22+q*150;im.data[i+3]=255;
    }
    o.putImageData(im,0,0);x.imageSmoothingEnabled=true;x.drawImage(off,0,0,440,440);
    var good=css('--good'),neg=css('--neg'),n=kind==='one'?1:kind==='two'?2:8,share=new Array(n).fill(0),none=0;
    real.forEach(function(p){dotAt(x,px(p[0]),py(p[1]),2.2,good,0.75)});
    zs.forEach(function(z){
      var p=mlpRun(M.G,z)[3],hit=-1;dotAt(x,px(p[0]),py(p[1]),2.8,neg,0.9);
      for(var k=0;k<n;k++){var a=2*Math.PI*k/n,cx=n===1?1.1:1.5*Math.cos(a),cy=n===1?0.7:1.5*Math.sin(a);if(Math.hypot(p[0]-cx,p[1]-cy)<(n===8?0.4:0.8))hit=k}
      if(hit<0)none+=1/zs.length;else share[hit]+=1/zs.length;
    });
    el('gx-stats').innerHTML='round <b>'+step+'</b>'+(step?' · D loss <b>'+sD.toFixed(2)+'</b> · G loss <b>'+sG.toFixed(2)+'</b>':'');
    lineSVG('gx-loss',[{y:hD,c:'var(--accent)'},{y:hG,c:'var(--neg)'}],{max:Math.max(1.5,Math.min(4,Math.max.apply(null,hG.concat([0]))*1.1)),marks:[[Math.LN2]],x0:'start',x1:'round '+step});
    el('gx-share').innerHTML=bars(share.map(function(v,k){return ['Cloud '+(k+1),v,pct(v),'var(--neg)']}).concat([['In no cloud',none,pct(none),'var(--muted)']]));
    var cov=share.filter(function(v){return v>=0.03}).length;
    el('gx-note').innerHTML=step?'<b>'+cov+' of '+n+'</b> '+(n===1?'cloud':'clouds')+' reached by at least 3% of the fakes.':'The generator is untrained. Its fakes sit in one lump.';
  }
  function reset(){
    if(run)run.stop();M=makeGAN(rnd);step=0;hD=[];hG=[];sD=sG=null;real=[];zs=[];
    for(var i=0;i<300;i++){real.push(ganData(el('gx-kind').value,rnd,randn));zs.push([randn(),randn()])}draw();
  }
  reset();run=runner('panel-gan','gx-run',round,draw,{max:6});
  on('gx-step','click',function(){round();draw()});on('gx-reset','click',reset);on('gx-kind','change',reset);on('gx-bal','change',reset);
})();

/* ==================== FLOW MATCHING ==================== */
(function(){
  /* 2. by hand */
  function hand(){
    var a=num('fx-a'),b=num('fx-b'),n=num('fx-n'),v=b-a,x=a,rows=[];
    el('fx-aO').textContent=f2(a,1);el('fx-bO').textContent=f2(b,1);
    for(var k=0;k<n;k++){var y=x+v/n;rows.push([k+1,(k/n).toFixed(2),f2(x,3),f2(x,3)+' + '+(1/n).toFixed(2)+' · '+(v<0?'('+f2(v)+')':f2(v)),f2(y,3)]);x=y}
    el('fx-tab').innerHTML=table(['Step','Time t','Now at','Add step length · velocity','New value'],rows);
    el('fx-say').innerHTML='The velocity is '+f2(b,1)+' − '+(a<0?'('+f2(a,1)+')':f2(a,1))+' = <b>'+f2(v,1)+'</b>. After '+n+(n===1?' step':' steps')+' the pixel is at <b>'+f2(x,2)+'</b>, exactly the target.';
  }
  ['fx-a','fx-b'].forEach(function(k){on(k,'input',hand)});on('fx-n','change',hand);hand();

  /* 3. crossing, calculated exactly for two targets at +1 and -1 */
  var X=canvas('fx-cross',760,300),avg=false,starts=[],pairs=[];
  for(var i=0;i<26;i++){starts.push(-2.2+4.4*(i+0.5)/26);pairs.push(rnd()<0.5?1:-1)}
  function chanceUp(x,t){var s=1-t;return sigm((-(x-t)*(x-t)+(x+t)*(x+t))/2/s/s)}
  function vel(x,t){return ((2*chanceUp(x,t)-1)-x)/(1-t)}
  function cross(){
    var acc=css('--accent'),neg=css('--neg'),mut=css('--muted'),fg=css('--fg'),t=num('fx-t'),p=num('fx-x');
    function U(t){return 40+t*680}function V(x){return 150-x*55}
    X.clearRect(0,0,760,300);X.lineWidth=1.5;
    starts.forEach(function(s,i){
      var x=s,n=200,end=pairs[i];
      if(avg){for(var k=0;k<n;k++)x+=vel(x,k/n)/n;end=x>0?1:-1}
      X.strokeStyle=end>0?acc:neg;X.globalAlpha=0.75;X.beginPath();X.moveTo(U(0),V(s));
      if(avg){x=s;for(k=0;k<n;k++){x+=vel(x,k/n)/n;X.lineTo(U((k+1)/n),V(x))}}else X.lineTo(U(1),V(end));
      X.stroke();X.globalAlpha=1;dotAt(X,U(0),V(s),3,mut);
    });
    dotAt(X,U(1),V(1),7,acc);dotAt(X,U(1),V(-1),7,neg);
    var v=vel(p,t),up=chanceUp(p,t),dt=0.09,k=Math.min(1,60/Math.hypot(dt*680,v*dt*55));
    X.strokeStyle=fg;X.lineWidth=2.5;X.beginPath();X.moveTo(U(t),V(p));X.lineTo(U(t+dt*k),V(p+v*dt*k));X.stroke();dotAt(X,U(t),V(p),5,fg);
    X.fillStyle=mut;X.font='13px '+css('--font-body');X.textAlign='left';X.fillText('t = 0, random start',40,292);X.textAlign='right';X.fillText('t = 1, two possible targets',720,292);
    el('fx-tO').textContent=t.toFixed(2);el('fx-xO').textContent=f2(p);
    var vu=(1-p)/(1-t),vd=(-1-p)/(1-t);
    el('fx-crossF').textContent='to the upper target from here:  v = (1 − x) / (1 − t)  = '+f2(vu)+'     chance '+pct(up)+'\nto the lower target from here:  v = (−1 − x) / (1 − t) = '+f2(vd)+'     chance '+pct(1-up)+'\naverage velocity = '+up.toFixed(2)+' · '+(vu<0?'('+f2(vu)+')':f2(vu))+' + '+(1-up).toFixed(2)+' · '+(vd<0?'('+f2(vd)+')':f2(vd))+' = '+f2(v);
    el('fx-crossT').innerHTML=avg?'The white arrow is the average velocity at the chosen place. All paths follow these averages.':'The white arrow is what the network learns at the chosen place: a mix of the lines going up and the lines going down.';
    el('fx-vA').setAttribute('aria-pressed',String(!avg));el('fx-vB').setAttribute('aria-pressed',String(avg));
  }
  on('fx-vA','click',function(){avg=false;cross()});on('fx-vB','click',function(){avg=true;cross()});on('fx-t','input',cross);on('fx-x','input',cross);cross();

  /* 4 and 5. network on points */
  var N,step,hist,sm,data,zs,run,F=canvas('fx-field',440,440),G=canvas('fx-gen',440,440),refl=null,phase,play=0,kind='ring';
  function px(v){return 220+v*82}function py(v){return 220-v*82}
  function z2(){return [randn(),randn()]}
  function pairOf(){return refl?refl[rnd()*refl.length|0]:[z2(),flowData(kind,rnd,randn)]}
  function train(){
    var lim=refl?1800:3000,k=refl?step-phase:step,L=flowTrain(N,pairOf,64,(refl?0.002:0.004)*(k<lim*0.65?1:0.3),rnd);
    step++;sm=smooth(sm,L);hist.push(sm);thin(hist);return k+1<lim;
  }
  function moved(z,t){var n=Math.max(1,Math.ceil(t*20)),x=z;if(t<=0)return x;for(var k=0;k<n;k++){var v=flowV(N,x,k*t/n);x=[x[0]+v[0]*t/n,x[1]+v[1]*t/n]}return x}
  function field(){
    var t=num('fx-ft'),acc=css('--accent'),neg=css('--neg'),good=css('--good');
    el('fx-ftO').textContent=t.toFixed(2);F.clearRect(0,0,440,440);
    data.forEach(function(p){dotAt(F,px(p[0]),py(p[1]),2,good,0.6)});
    F.strokeStyle=acc;F.fillStyle=acc;F.lineWidth=1.2;F.globalAlpha=0.75;
    for(var r=0;r<14;r++)for(var c=0;c<14;c++){
      var x=[(c-6.5)*0.38,(r-6.5)*0.38],v=flowV(N,x,Math.min(t,0.98)),l=Math.hypot(v[0],v[1]),s=Math.min(24,l*9)/(l+1e-9),a=px(x[0]),b=py(x[1]);
      F.beginPath();F.moveTo(a,b);F.lineTo(a+v[0]*s,b-v[1]*s);F.stroke();F.beginPath();F.arc(a,b,1.7,0,7);F.fill();
    }
    F.globalAlpha=1;zs.slice(0,150).forEach(function(z){var p=moved(z,t);dotAt(F,px(p[0]),py(p[1]),2.8,neg,0.9)});
    el('fx-stats').innerHTML='update <b>'+step+'</b>'+(step?' · loss <b>'+sm.toFixed(2)+'</b>':'');
    lineSVG('fx-loss',[{y:hist,c:'var(--accent)'}],{x0:'start',x1:'update '+step});
    el('fx-note').innerHTML=!step?'The network is untrained, so its arrows mean nothing yet. Press Run.':refl?'The network is now training on its own start and end points. These lines hardly cross, so this loss can go close to 0.':step<600?'The arrows are starting to point toward the data.':'The loss has a floor above 0 because the training lines cross. Move the time slider to see the random cloud turn into the shape.';
  }
  function miss(p){
    if(kind==='ring')return Math.abs(Math.hypot(p[0],p[1])-1.5);
    if(kind==='two')return Math.min(Math.hypot(p[0]-1.5,p[1]),Math.hypot(p[0]+1.5,p[1]));
    var s=function(q){var u=Math.max(-1.5,Math.min(1.5,(p[0]+q*p[1])/2));return Math.hypot(p[0]-u,p[1]-q*u)};return Math.min(s(1),s(-1));
  }
  function gen(){
    var n=num('fx-en'),neg=css('--neg'),mut=css('--muted'),good=css('--good');G.clearRect(0,0,440,440);
    data.forEach(function(p){dotAt(G,px(p[0]),py(p[1]),2,good,0.6)});
    var P=zs.slice(0,150).map(function(z){return flowPath(N,z,n)});
    G.strokeStyle=mut;G.lineWidth=0.8;G.globalAlpha=0.45;P.slice(0,60).forEach(function(q){G.beginPath();q.forEach(function(p,i){G[i?'lineTo':'moveTo'](px(p[0]),py(p[1]))});G.stroke()});G.globalAlpha=1;
    P.slice(0,60).forEach(function(q){dotAt(G,px(q[0][0]),py(q[0][1]),2,mut,0.8)});
    P.forEach(function(q){dotAt(G,px(q[n][0]),py(q[n][1]),2.8,neg,0.9)});
    var m=[1,2,4,20].map(function(k){var s=0;zs.slice(0,150).forEach(function(z){s+=miss(flowPath(N,z,k)[k])/150});return s});
    el('fx-miss').innerHTML=bars([1,2,4,20].map(function(k,i){return [k+(k===1?' step':' steps'),m[i]/1.6,m[i].toFixed(2),'var(--neg)']}));
    el('fx-estats').innerHTML=refl?'paths straightened':step?'trained for <b>'+step+'</b> updates':'not trained yet';
    el('fx-missT').textContent=!step?'Train the network in section 4 first.':refl?'After reflow the first bars should be much shorter. The last one can get slightly worse, because the network now copies its own results and not the original data.':kind==='x'?'Smaller is better. With the X, one step looks good here only because the average of the data is the crossing point of the X. All results land there, as the picture shows.':'Smaller is better. The ring has a radius of 1.5 and the clouds are 3 apart.';
    el('fx-reflow').disabled=step<600||!!refl;
  }
  function drawAll(){field();if(!run||!run.running()||step%30<6)gen()}
  function stopPlay(){clearInterval(play);play=0;el('fx-play').textContent='Play'}
  function starts2(){zs=[];for(var i=0;i<150;i++)zs.push(z2())}
  function reset(){if(run)run.stop();stopPlay();kind=el('fx-kind').value;N=makeFlow(rnd);step=0;phase=0;hist=[];sm=null;refl=null;data=[];for(var i=0;i<260;i++)data.push(flowData(kind,rnd,randn));starts2();drawAll()}
  reset();run=runner('panel-flow','fx-run',train,drawAll,{max:6});
  el('fx-run').addEventListener('click',function(){if(!run.running())gen()});
  on('fx-step','click',function(){for(var i=0;i<10;i++)train();drawAll();gen()});on('fx-reset','click',reset);on('fx-kind','change',reset);on('fx-ft','input',field);
  on('fx-play','click',function(){if(play){stopPlay();return}var t=0;el('fx-play').textContent='Pause';play=setInterval(function(){if(el('panel-flow').hidden||t>1.001){stopPlay();return}el('fx-ft').value=t;field();t+=0.05},110)});
  on('fx-en','change',gen);on('fx-enew','click',function(){starts2();field();gen()});
  on('fx-reflow','click',function(){
    run.stop();var a=[];for(var i=0;i<1500;i++){var z=z2();a.push([z,flowPath(N,z,20)[20]])}
    refl=a;phase=step;N.A=adamInit(N.P);sm=null;hist=[];run.start();gen();
  });
})();

/* ==================== SEQUENCE / SSM ==================== */
(function(){
  /* 1. cost */
  function cost(){
    var N=num('sq-n');el('sq-nOut').textContent=N;
    function r(n,w,c,v){return '<div style="display:grid;grid-template-columns:110px 1fr 90px;gap:12px;align-items:center"><span>'+n+'</span><div style="height:12px;background:var(--bg);border-radius:3px"><div style="height:100%;border-radius:3px;width:'+w+'%;background:'+c+'"></div></div><span class="mono" style="text-align:right">'+v.toLocaleString('en-US')+'</span></div>'}
    var top=256*256;
    el('sq-bars').innerHTML=r('Attention',Math.max(0.3,N*N/top*100),'var(--neg)',N*N)+r('State',Math.max(0.3,N/top*100),'var(--accent)',N);
    el('sq-ratio').innerHTML='At N = '+N+', attention makes <b>'+(N*N).toLocaleString('en-US')+'</b> comparisons and the state is updated <b>'+N+'</b> times. The bars use the same scale for every N, so you can see the growth.';
  }
  on('sq-n','input',cost);cost();
  /* 2. one number of memory */
  var xs=[];
  function state(){
    var a=num('sq-a'),h=[0],rows=[],n=xs.length;el('sq-aOut').textContent=a.toFixed(2);
    xs.forEach(function(x,t){var o=h[t],v=a*o+(1-a)*x;h.push(v);rows.push(['t = '+(t+1),x,a.toFixed(2)+' · '+o.toFixed(3)+' + '+(1-a).toFixed(2)+' · '+x,v.toFixed(3)])});
    var from=Math.max(0,n-30),sx=xs.slice(from),sh=h.slice(from),w=350/30,s='';
    [0,0.5,1].forEach(function(v){var y=130-v*115;s+='<line class="gl" x1="34" x2="390" y1="'+y+'" y2="'+y+'"/><text x="29" y="'+(y+3.5)+'" text-anchor="end">'+v+'</text>'});
    sx.forEach(function(x,i){if(x)s+='<rect x="'+(38+i*w).toFixed(1)+'" y="15" width="'+(w-3).toFixed(1)+'" height="115" fill="var(--accent-soft)"/>'});
    s+='<polyline class="ln" points="'+sh.map(function(v,i){return (36+i*w).toFixed(1)+','+(130-v*115).toFixed(1)}).join(' ')+'"/><circle cx="'+(36+(sh.length-1)*w).toFixed(1)+'" cy="'+(130-sh[sh.length-1]*115).toFixed(1)+'" r="3.5"/><text x="34" y="145">token '+(from+1)+'</text>';
    el('sq-svg').innerHTML=s;
    el('sq-text').innerHTML=n?'After '+n+(n===1?' token':' tokens')+' the state is <b>h = '+h[n].toFixed(3)+'</b>.':'The state starts at 0. Feed it something.';
    el('sq-calc').innerHTML=n?table(['Step','Input x','a · old h + b · x','New h'],rows.slice(-6),Math.min(rows.length,6)-1):'<p class="small">Nothing yet.</p>';
  }
  function feed(x){xs.push(x);if(xs.length>500)xs.shift();state()}
  on('sq-a','input',state);on('sq-one','click',function(){feed(1)});on('sq-zero','click',function(){feed(0)});on('sq-step','click',function(){feed(rnd()>0.5?1:0)});on('sq-reset','click',function(){xs=[];state()});
  [1,0,0,1,1,0,0,0].forEach(function(x){xs.push(x)});state();
  /* 3. fading */
  var FA=[[0.5,'var(--g2)'],[0.8,'var(--g3)'],[0.95,'var(--g4)'],[0.99,'var(--g5)']];
  function half(a){return Math.log(0.5)/Math.log(a)}
  function fade(){
    var a=num('qx-a'),k=num('qx-k'),s=FA.concat([[a,'var(--accent)']]).map(function(q,i){var y=[];for(var j=0;j<=100;j++)y.push(Math.pow(q[0],j));return {y:y,c:q[1],w:i===4?3:1.6}}),X=34+k/100*756;
    el('qx-aO').textContent=a.toFixed(3);el('qx-kO').textContent=k;
    lineSVG('qx-dec',s,{w:800,h:220,max:1,fmt:pct,x0:'0 steps back',x1:'100 steps back',extra:'<line x1="'+X+'" x2="'+X+'" y1="10" y2="200" stroke="var(--muted)" stroke-dasharray="3 3"/><circle cx="'+X+'" cy="'+(200-Math.pow(a,k)*190)+'" r="4.5"/>'});
    el('qx-key').innerHTML=FA.map(function(q){return '<span><i style="background:'+q[1]+'"></i>a = '+q[0]+', half-life '+half(q[0]).toFixed(half(q[0])<10?1:0)+'</span>'}).join('')+'<span><i style="background:var(--accent)"></i>your a</span>';
    var v=Math.pow(a,k);
    el('qx-half').textContent='left after '+k+' steps:  '+a.toFixed(3)+'^'+k+' = '+(v<0.0001?v.toExponential(1).replace('-','−'):v.toFixed(4))+'\nhalf-life:            log(0.5) / log('+a.toFixed(3)+') = '+half(a).toFixed(1)+' steps';
  }
  on('qx-a','input',fade);on('qx-k','input',fade);fade();
  /* 5. selective */
  var S,step,hf,hs,sf,ss,ex,run;
  function train(){var l=seqTrain(S,14,16,0.05,rnd);step++;sf=smooth(sf,l.fix);ss=smooth(ss,l.sel);hf.push(sf);hs.push(ss);thin(hf);thin(hs);return step<600}
  function sel(){
    var a=fixRun(S.fix,ex),b=selRun(S.sel,ex),p=S.sel.P[0];
    function tr(n,arr,fn){return '<tr><th>'+n+'</th>'+Array.from(arr,fn).join('')+'</tr>'}
    function cell(v,t){return '<td style="background:'+hue(v,1.3)+(Math.sign(v)===ex.y[t]&&Math.abs(v)>0.5?'':';outline:1.5px dashed var(--muted);outline-offset:-2px')+'">'+f2(v,1)+'</td>'}
    el('qx-tab').innerHTML='<table class="mat">'+tr('token',ex.v,function(_,t){return '<th>'+(t+1)+'</th>'})+
      tr('mark',ex.m,function(m){return '<td style="color:var(--fg)">'+(m?'▼':'')+'</td>'})+
      tr('value',ex.v,function(v,t){return '<td style="background:'+hue(v,1.3)+';opacity:'+(ex.m[t]?1:0.4)+'">'+(v>0?'+1':'−1')+'</td>'})+
      tr('right answer',ex.y,function(v){return '<td style="background:'+hue(v,1.3)+'">'+(v>0?'+1':'−1')+'</td>'})+
      tr('fixed state says',a.Y,cell)+tr('selective state says',b.Y,cell)+
      tr('gate: how much is written',b.g,function(g){return '<td style="background:color-mix(in srgb,var(--good) '+Math.round(g*60)+'%,var(--bg))">'+pct(g)+'</td>'})+'</table><p class="small" style="margin-top:8px">A dashed cell is a wrong or uncertain answer.</p>';
    el('qx-stats').innerHTML='update <b>'+step+'</b>'+(step?' · loss fixed <b>'+sf.toFixed(2)+'</b> · selective <b>'+ss.toFixed(2)+'</b>':'');
    lineSVG('qx-loss',[{y:hf,c:'var(--neg)'},{y:hs,c:'var(--accent)'}],{max:1.2,x0:'start',x1:'update '+step});
    el('qx-w').textContent='gate = sigmoid( '+f2(p[0],1)+'·mark '+(p[1]<0?'− ':'+ ')+Math.abs(p[1]).toFixed(1)+'·value '+(p[2]<0?'− ':'+ ')+Math.abs(p[2]).toFixed(1)+' )\nh    = (1 − gate)·h + gate·value\n\nwith a mark:     gate ≈ '+pct(sigm(p[0]+p[2]))+'\nwithout a mark:  gate ≈ '+pct(sigm(p[2]));
    el('qx-say').textContent=!step?'Untrained, the gate writes a bit of everything.':sigm(p[0]+p[2])>0.9&&sigm(p[2])<0.1?'It found the rule by itself: write when there is a mark, keep the old state when there is none.':'It is starting to separate marked tokens from unmarked ones.';
  }
  function reset(){if(run)run.stop();S=makeSeq(rnd);step=0;hf=[];hs=[];sf=ss=null;ex=seqExample(14,rnd);sel()}
  reset();run=runner('panel-seq','qx-run',train,sel,{max:2});
  on('qx-step','click',function(){train();sel()});on('qx-reset','click',reset);on('qx-new','click',function(){ex=seqExample(14,rnd);sel()});
  /* 6. merging steps */
  var ti=[1,0,1,1,0,0,1,0],round=0;
  function tree(){
    var a=num('qx-pa'),lv=[ti.map(function(x){return [a,(1-a)*x]})],s='',h=0;el('qx-paO').textContent=a.toFixed(1);
    while(lv.length<4){var p=lv[lv.length-1],q=[];for(var i=0;i<p.length;i+=2)q.push([p[i+1][0]*p[i][0],p[i+1][0]*p[i][1]+p[i+1][1]]);lv.push(q)}
    lv.forEach(function(L,l){
      var w=960/L.length,y=26+l*76;if(l>round)return;
      L.forEach(function(q,i){
        var cx=(i+0.5)*w;
        if(l)[0,1].forEach(function(d){s+='<line x1="'+((i*2+d+0.5)*w/2)+'" y1="'+(y-34)+'" x2="'+cx+'" y2="'+(y-16)+'" stroke="var(--muted)" stroke-width="1.3"/>'});
        s+='<rect x="'+(cx-56)+'" y="'+(y-16)+'" width="112" height="42" rx="7" fill="var(--bg)" stroke="'+(l===round?'var(--accent)':'var(--line)')+'"/><text class="m" x="'+cx+'" y="'+(y+1)+'" text-anchor="middle">A '+q[0].toFixed(4)+'</text><text class="m" x="'+cx+'" y="'+(y+18)+'" text-anchor="middle">B '+q[1].toFixed(4)+'</text>';
      });
    });
    ti.forEach(function(x){h=a*h+(1-a)*x});
    s+='<text class="q" x="480" y="306" text-anchor="middle">inputs: '+ti.join(', ')+'</text>';
    el('qx-tree').innerHTML=s;
    el('qx-treeT').innerHTML=round<3?(round?'Round '+round+' is done. Each box now covers '+Math.pow(2,round)+' tokens.':'Each box is one token: multiply by A = a, then add B = (1 − a) · x.')+' All boxes of one row can be calculated at the same time.':'One box covers all 8 tokens. Starting from h = 0 it gives A · 0 + B = <b>'+lv[3][0][1].toFixed(4)+'</b>. Going through the tokens one by one gives <b>'+h.toFixed(4)+'</b>, the same result.';
    el('qx-pnext').textContent=round<3?'Next round':'Start again';
  }
  on('qx-pa','input',tree);on('qx-pnext','click',function(){round=(round+1)%4;tree()});on('qx-pnew','click',function(){ti=ti.map(function(){return rnd()<0.5?0:1});tree()});tree();
})();

/* ==================== MULTIMODAL / CLIP ==================== */
(function(){
  /* 1. cosine */
  function cos(){
    var A=num('mx-a'),B=num('mx-b'),l=num('mx-l'),ra=A*Math.PI/180,rb=B*Math.PI/180,a=[Math.cos(ra),Math.sin(ra)],b=[l*Math.cos(rb),l*Math.sin(rb)],d=a[0]*b[0]+a[1]*b[1],c=d/l,g=Math.abs(A-B)%360;if(g>180)g=360-g;
    el('mx-aO').textContent=A+'°';el('mx-bO').textContent=B+'°';el('mx-lO').textContent=l.toFixed(1);
    function arrow(v,col,n){var x=150+v[0]*88,y=150-v[1]*88,t=Math.atan2(-v[1],v[0]),m=Math.hypot(v[0],v[1]),lx=150+v[0]/m*(m*88+20),ly=150-v[1]/m*(m*88+20)+5;
      return '<line x1="150" y1="150" x2="'+x+'" y2="'+y+'" stroke="'+col+'" stroke-width="3"/><path d="M'+x+' '+y+'L'+(x-12*Math.cos(t-0.4))+' '+(y-12*Math.sin(t-0.4))+'L'+(x-12*Math.cos(t+0.4))+' '+(y-12*Math.sin(t+0.4))+'z" fill="'+col+'"/><text x="'+Math.max(26,Math.min(274,lx))+'" y="'+Math.max(14,Math.min(294,ly))+'" text-anchor="middle" style="fill:'+col+'">'+n+'</text>'}
    el('mx-cos').innerHTML='<circle cx="150" cy="150" r="88" fill="none" stroke="var(--line)"/><line class="ax" x1="10" x2="290" y1="150" y2="150"/><line class="ax" y1="10" y2="290" x1="150" x2="150"/>'+arrow(a,'var(--accent)','picture')+arrow(b,'var(--neg)','text');
    el('mx-calc').textContent='picture = ['+f2(a[0])+', '+f2(a[1])+']   length 1.00\ntext    = ['+f2(b[0])+', '+f2(b[1])+']   length '+l.toFixed(2)+'\n\nmultiply and add:  '+f2(a[0]*b[0])+' + '+(b[1]*a[1]<0?'('+f2(a[1]*b[1])+')':f2(a[1]*b[1]))+' = '+f2(d)+'\ndivide by lengths: '+f2(d)+' / (1.00 × '+l.toFixed(2)+') = '+f2(c);
    el('mx-say').innerHTML='The angle between them is '+g+'°, and the cosine similarity is <b>'+f2(c)+'</b>. '+(c>0.9?'Almost the same direction: a very good match.':c>0.4?'Somewhat similar.':c>-0.2?'They have little to do with each other.':'They point away from each other.')+' Change the text length and the result stays the same.';
  }
  ['mx-a','mx-b','mx-l'].forEach(function(k){on(k,'input',cos)});cos();
  /* 3. loss by hand */
  var SIM=[[0.8,0.5,0.1],[0.3,0.7,0.2],[0.1,0.4,0.6]],NM=['cat','dog','car'];
  function loss(){
    var s=num('mx-s'),R=SIM.map(function(r){return softmax(r.map(function(v){return v*s}))}),C=[0,1,2].map(function(j){return softmax(SIM.map(function(r){return r[j]*s}))}),L=0;
    el('mx-sO').textContent=s;
    function T(fn,cap){return '<figure><table class="mat"><tr><th></th>'+NM.map(function(n){return '<th>"'+n+'"</th>'}).join('')+'</tr>'+NM.map(function(n,i){return '<tr><th>'+n+' photo</th>'+NM.map(function(_,j){var q=fn(i,j);return '<td'+(i===j?' class="tg"':'')+' style="min-width:58px;background:'+hue(q[0],1)+'">'+q[1]+'</td>'}).join('')+'</tr>'}).join('')+'</table><figcaption>'+cap+'</figcaption></figure>'}
    el('mx-loss').innerHTML=T(function(i,j){return [SIM[i][j],SIM[i][j].toFixed(2)]},'Cosine similarities, fixed for this example')+T(function(i,j){return [R[i][j],pct(R[i][j])]},'Odds in each row: which caption? Rows add up to 100%.')+T(function(i,j){return [C[j][i],pct(C[j][i])]},'Odds in each column: which photo? Columns add up to 100%.');
    for(var i=0;i<3;i++)L-=(Math.log(R[i][i])+Math.log(C[i][i]))/6;
    el('mx-lossF').textContent='first row:  0.80·'+s+' = '+(0.8*s).toFixed(1)+',  0.50·'+s+' = '+(0.5*s).toFixed(1)+',  0.10·'+s+' = '+(0.1*s).toFixed(1)+'   → softmax → '+R[0].map(pct).join(', ')+'\nits loss:   −log('+R[0][0].toFixed(3)+') = '+(-Math.log(R[0][0])).toFixed(3)+'\naverage of all 3 rows and 3 columns: '+L.toFixed(3);
    el('mx-lossT').textContent=s<4?'With a small scale the odds are close to one third each, although the similarities are clearly different.':s>25?'With a large scale the best match takes nearly everything, and only close competitors still matter.':'The best match is clearly ahead, and the wrong answers still get some odds, so there is something to learn from them.';
  }
  on('mx-s','input',loss);loss();
  /* 4 and 5. encoders */
  var W=['dark','light'].concat(SHAPES5),IT=[];
  [0,1].forEach(function(p){SHAPES5.forEach(function(n,s){IT.push({n:W[p]+' '+n,c:[p,2+s],b:Float64Array.from(BITS5[s],function(v){return p?1-v:v})})})});
  var HID=8,M,step,hist,sm,run,acc,hAcc,mine=IT[0].b.slice(),find=[];
  function noisy(b,a){return Float64Array.from(b,function(v){return v+a*randn()})}
  function train(){
    var h=el('mx-hide').checked,tr=IT.filter(function(_,i){return !(h&&i===HID)}),L=clipTrain(M,tr.map(function(q){return noisy(q.b,0.2)}),tr.map(function(q){return q.c}),0.004);
    step++;sm=step<3?L:smooth(sm,L);hist.push(sm);thin(hist);return step<400;
  }
  function top(a){return a.indexOf(Math.max.apply(null,a))}
  function measure(){
    var T=IT.map(function(q){return clipTxt(M,q.c)}),ok=0,h=0;
    IT.forEach(function(q,i){for(var k=0;k<10;k++){var I=clipImg(M,noisy(q.b,0.15));if(top(T.map(function(t){return dotp(I.u,t.u)}))===i){if(i===HID)h++;ok++}}});
    acc=ok/100;hAcc=h/10;
  }
  function draw(){
    var T=IT.map(function(q){return clipTxt(M,q.c)}),I=IT.map(function(q){return clipImg(M,q.b)}),hid=el('mx-hide').checked;
    el('mx-mat').innerHTML='<table class="mat"><tr><th></th><th></th>'+IT.map(function(q){return '<th>'+q.n.replace(' ','<br>')+'</th>'}).join('')+'</tr>'+IT.map(function(q,i){
      return '<tr><th>'+q.n+(hid&&i===HID?' (hidden)':'')+'</th><td style="min-width:0;padding:0 6px"><div class="bm xs" data-b="'+i+'"></div></td>'+T.map(function(t,j){var v=dotp(I[i].u,t.u);return '<td'+(i===j?' class="tg"':'')+' style="background:'+hue(v,1)+'">'+f2(v)+'</td>'}).join('')+'</tr>'}).join('')+'</table>';
    $$('#mx-mat [data-b]').forEach(function(e){mkBm(e);paintBm(e,IT[+e.dataset.b].b)});
    el('mx-stats').innerHTML='update <b>'+step+'</b>'+(step?' · loss <b>'+sm.toFixed(3)+'</b>':'')+' · scale <b>'+Math.exp(M.P[1][0]).toFixed(1)+'</b>';
    lineSVG('mx-lsvg',[{y:hist,c:'var(--accent)'}],{x0:'start',x1:'update '+step});
    measure();
    el('mx-note').innerHTML='Right caption for noisy pictures: <b>'+pct(acc)+'</b>. Guessing would give 10%.'+(hid?' For the hidden "light plus": <b>'+pct(hAcc)+'</b>.':'');
    use();
  }
  function use(){
    var T=IT.map(function(q){return clipTxt(M,q.c)}),I=clipImg(M,mine),s=Math.exp(M.P[1][0]),v=T.map(function(t){return dotp(I.u,t.u)}),p=softmax(v.map(function(k){return k*s})),o=v.map(function(_,i){return i}).sort(function(a,b){return v[b]-v[a]});
    el('mx-draw').innerHTML=gridHTML(mine,{n:5,cell:36,bg:ink,edit:true});
    el('mx-rank').innerHTML='<span class="small" style="grid-column:1/-1">Odds among the 10 captions</span>'+bars(o.slice(0,5).map(function(i){return [IT[i].n,p[i],pct(p[i])]}));
    var t=T[num('mx-csel')],g=find.map(function(b){return dotp(clipImg(M,b).u,t.u)}),q=g.map(function(_,i){return i}).sort(function(a,b){return g[b]-g[a]}).slice(0,6);
    el('mx-find').innerHTML=q.map(function(i){return '<figure><div class="bm" style="--cell:16px" data-f="'+i+'"></div><figcaption class="mono">'+f2(g[i])+'</figcaption></figure>'}).join('');
    $$('#mx-find [data-f]').forEach(function(e){mkBm(e);paintBm(e,find[+e.dataset.f])});
    el('mx-ready').textContent=step<100?'Not trained yet, so the rankings are random.':'The model has had '+step+' updates and is ready.';
  }
  var CAP=IT.map(function(q){return q.n});options('mx-dsel',CAP);options('mx-csel',CAP);
  IT.forEach(function(q){find.push(noisy(q.b,0.18),noisy(q.b,0.18))});
  function reset(){if(run)run.stop();M=makeClip(rnd,7);step=0;hist=[];sm=null;draw()}
  reset();run=runner('panel-multimodal','mx-run',train,draw,{max:2});
  on('mx-step','click',function(){train();draw()});on('mx-reset','click',reset);on('mx-hide','change',reset);
  on('mx-quick','click',function(){run.stop();for(var i=0;i<400&&train();i++);draw()});
  on('mx-dsel','change',function(){mine=IT[num('mx-dsel')].b.slice();use()});on('mx-inv','click',function(){mine=mine.map(function(v){return 1-v});use()});
  on('mx-draw','click',function(e){var i=e.target.dataset.i;if(i!=null){mine[i]=mine[i]?0:1;use()}});on('mx-csel','change',use);
})();

/* ==================== MIXTURE OF EXPERTS ==================== */
(function(){
  var EN=['Expert 1','Expert 2','Expert 3','Expert 4'],EC=['var(--g1)','var(--g2)','var(--g3)','var(--g4)'];
  /* 1. calculator */
  function big(v){return v>=1e9?(v/1e9).toFixed(2)+' billion':(v/1e6).toFixed(1)+' million'}
  function calc(){
    var d=num('ox-d'),E=num('ox-e'),k=Math.min(num('ox-k'),E),one=8*d*d,all=E*one,use=k*one;
    el('ox-eO').textContent=E;
    el('ox-bars').innerHTML=bars([['Stored',1,big(all).split(' ')[0]+(all>=1e9?' B':' M'),'var(--muted)'],['Used per token',use/all,big(use).split(' ')[0]+(use>=1e9?' B':' M')]]);
    el('ox-calc').textContent='one expert:  d → 4·d → d  =  2 · d · 4d  =  8 · '+d+'²  =  '+big(one)+' weights\nstored:      '+E+' experts          =  '+big(all)+'\nused:        '+k+(k===1?' expert ':' experts')+'          =  '+big(use)+'\nrouter:      d · experts        =  '+(d*E).toLocaleString('en-US')+' weights';
    el('ox-say').innerHTML='Each token uses <b>'+(use/all*100).toFixed(use/all<0.1?1:0)+'%</b> of the expert weights in this layer. The router is tiny in comparison.';
  }
  on('ox-e','input',calc);on('ox-d','change',calc);on('ox-k','change',calc);calc();
  /* 3. capacity */
  var WORD=['dog','cat','see','like','big','happy'],GO=[0,0,1,1,2,2],EX4=['1 nouns','2 verbs','3 adjectives','4 general'];
  function route(){
    var t=el('ox-sent').value.split(' ').map(Number),f=num('ox-cap'),cap=Math.ceil(t.length/4*f),n=[0,0,0,0],drop=0,st=t.map(function(w){var e=GO[w],ok=n[e]<cap;n[e]++;if(!ok)drop++;return ok});
    el('ox-capO').textContent=f.toFixed(1);
    el('ox-route').innerHTML='<table class="mat"><tr><th></th>'+t.map(function(w){return '<th>'+WORD[w]+'</th>'}).join('')+'<th>tokens</th></tr>'+EX4.map(function(name,e){return '<tr><th>expert '+name+'</th>'+t.map(function(w,i){var h=GO[w]===e;return '<td style="min-width:62px;background:'+(h?st[i]?'color-mix(in srgb,'+EC[e]+' 55%,var(--bg))':'transparent;outline:1.5px dashed var(--neg);outline-offset:-2px':'var(--bg)')+'">'+(h?st[i]?'runs':'dropped':'')+'</td>'}).join('')+'<td>'+n[e]+'</td></tr>'}).join('')+'</table>';
    el('ox-capF').textContent='capacity = tokens / experts × factor = '+t.length+' / 4 × '+f.toFixed(1)+' = '+cap+' tokens per expert'+(t.length/4*f!==cap?' (rounded up)':'');
    var used=n.reduce(function(s,v){return s+Math.min(v,cap)},0);
    el('ox-capT').innerHTML='<b>'+drop+(drop===1?' token is':' tokens are')+' dropped</b>, and '+(cap*4-used)+' of the '+cap*4+' reserved places stay empty. Each token goes to its best expert only (k = 1).';
  }
  on('ox-sent','change',route);on('ox-cap','input',route);route();
  /* 5. training */
  var M,step,hist,sm,load,run;
  el('ox-key').innerHTML=EN.map(function(n,i){return '<span><i style="background:'+EC[i]+'"></i>'+n+'</span>'}).join('');
  function train(){var q=moeTrain(M,2,el('ox-lam').checked?0.1:0,64,0.02,rnd);step++;sm=smooth(sm,q.loss);hist.push(sm);thin(hist);load=q.load;return step<3000}
  function draw(){
    var n=160,T=[],Y=[],g=[],i,e,X=function(i){return (34+i/n*356).toFixed(1)},V=function(v){return (100-Math.max(-1.5,Math.min(1.5,v))*58).toFixed(1)},cnt=[0,0,0,0];
    for(i=0;i<=n;i++){var x=-1+2*i/n,q=moeRun(M,x,2);T.push(X(i)+','+V(moeTarget(x)));Y.push(X(i)+','+V(q.out));g.push(q.g);q.keep.forEach(function(k){cnt[k]++})}
    var h=[-1,0,1].map(function(v){return '<line class="gl" x1="34" x2="390" y1="'+V(v)+'" y2="'+V(v)+'"/><text x="29" y="'+(+V(v)+3.5)+'" text-anchor="end">'+f2(v,0)+'</text>'}).join('');
    for(e=0;e<4;e++){var seg='',was=false;for(i=0;i<=n;i++){var on1=g[i][e]>0.02,yv=M.P[0][e]*(-1+2*i/n)+M.P[1][e];if(on1&&Math.abs(yv)<1.5){seg+=(was?'L':'M')+X(i)+' '+V(yv);was=true}else was=false}h+='<path d="'+seg+'" fill="none" stroke="'+EC[e]+'" stroke-width="1.6" stroke-dasharray="4 3"/>'}
    h+='<polyline fill="none" stroke="var(--muted)" stroke-width="5" opacity=".45" points="'+T.join(' ')+'"/><polyline fill="none" stroke="var(--fg)" stroke-width="1.8" points="'+Y.join(' ')+'"/><text x="34" y="196">x = −1</text><text x="390" y="196" text-anchor="end">x = 1</text>';
    el('ox-fit').innerHTML=h;
    h='';var base=new Array(n+1).fill(0);
    for(e=0;e<4;e++){var up=[],dn=[];for(i=0;i<=n;i++){dn.unshift(X(i)+','+(80-base[i]*72).toFixed(1));base[i]+=g[i][e];up.push(X(i)+','+(80-base[i]*72).toFixed(1))}h+='<polygon fill="'+EC[e]+'" opacity=".75" points="'+up.concat(dn).join(' ')+'"/>'}
    el('ox-gate').innerHTML=h+'<text x="29" y="13" text-anchor="end">100%</text><text x="29" y="82" text-anchor="end">0%</text>';
    var tot=2*(n+1),sh=cnt.map(function(c){return c/tot});
    el('ox-load').innerHTML=bars(sh.map(function(v,i){return [EN[i],v*2,pct(v),EC[i]]}));
    el('ox-stats').innerHTML='update <b>'+step+'</b>'+(step?' · task loss <b>'+sm.toFixed(4)+'</b>':'');
    lineSVG('ox-loss',[{y:hist,c:'var(--accent)'}],{x0:'start',x1:'update '+step});
    var dead=sh.filter(function(v){return v<0.03}).length;
    el('ox-note').innerHTML=!step?'Before training, experts 1 and 2 get all the work.':(dead?'<b>'+dead+(dead===1?' expert has':' experts have')+' almost no work.</b>':'<b>All four experts are in use.</b>')+' An even load would be 25% each. With k = 2 no expert can have more than 50%.';
  }
  function reset(){if(run)run.stop();M=makeMoe(rnd,true);step=0;hist=[];sm=null;draw()}
  reset();run=runner('panel-moe','ox-run',train,draw,{max:6});
  on('ox-step','click',function(){for(var i=0;i<10;i++)train();draw()});on('ox-reset','click',reset);on('ox-lam','change',reset);
})();
})();
</script>
<script>
/* Visitor counter: counter.php counts and returns the number. Without it the number stays hidden. */
(function(){
  if(location.protocol.indexOf('http')!==0)return;
  fetch('counter.php',{method:'POST',cache:'no-store'}).then(function(r){if(!r.ok)throw new Error('counter '+r.status);return r.json()}).then(function(d){
    if(typeof d.visitors!=='number')return;
    var e=document.getElementById('visitors');
    e.querySelector('b').textContent=d.visitors.toLocaleString('en-US');e.hidden=false;
  }).catch(function(e){console.warn('Visitor counter:',e.message)});
})();
</script>
<script src="lang-ro.js"></script>
</body>
</html>



