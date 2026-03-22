<?php
/* Shared desktop shell — reproduces the shell of the original 9 prototypes. */

$DESK_CSS = <<<'CSS'
:root{
  --bg:oklch(0.99 0.003 80);--paper:oklch(0.997 0.002 80);--paper-2:oklch(0.985 0.003 80);--paper-sunk:oklch(0.975 0.004 80);
  --ink:oklch(0.18 0.008 60);--ink-2:oklch(0.36 0.008 60);--ink-3:oklch(0.55 0.008 60);--ink-4:oklch(0.72 0.006 70);
  --rule:oklch(0.90 0.005 70);--rule-soft:oklch(0.94 0.004 70);--rule-strong:oklch(0.80 0.007 70);
  --accent:oklch(0.50 0.08 245);--accent-soft:oklch(0.94 0.022 245);--accent-ink:oklch(0.35 0.10 245);
  --ok:oklch(0.58 0.10 150);--ok-soft:oklch(0.94 0.04 150);
  --warn:oklch(0.62 0.13 28);--warn-soft:oklch(0.95 0.04 28);
  --today:oklch(0.78 0.13 95);--info:oklch(0.55 0.07 230);
  --mono:'JetBrains Mono',ui-monospace,'SFMono-Regular',Menlo,monospace;
  --sans:'Vazirmatn',system-ui,-apple-system,'Segoe UI',sans-serif;
  --row-h:36px;--pad-card:18px;--gap-card:16px;--font-base:14px;
}
[data-density="compact"]{--row-h:30px;--pad-card:14px;--gap-card:12px;--font-base:13px;}
[data-density="loose"]{--row-h:44px;--pad-card:24px;--gap-card:20px;--font-base:15px;}
[data-accent="emerald"]{--accent:oklch(0.45 0.10 165);--accent-soft:oklch(0.94 0.03 165);--accent-ink:oklch(0.32 0.10 165);}
[data-accent="terracotta"]{--accent:oklch(0.48 0.12 30);--accent-soft:oklch(0.95 0.03 30);--accent-ink:oklch(0.34 0.12 30);}
[data-accent="ink"]{--accent:oklch(0.30 0.04 270);--accent-soft:oklch(0.93 0.012 270);--accent-ink:oklch(0.20 0.04 270);}
[data-accent="amber"]{--accent:oklch(0.55 0.14 60);--accent-soft:oklch(0.95 0.04 60);--accent-ink:oklch(0.40 0.14 60);}
[data-theme="dark"]{
  --bg:oklch(0.16 0.008 250);--paper:oklch(0.20 0.009 250);--paper-2:oklch(0.22 0.009 250);--paper-sunk:oklch(0.18 0.008 250);
  --ink:oklch(0.96 0.005 80);--ink-2:oklch(0.78 0.008 70);--ink-3:oklch(0.60 0.008 70);--ink-4:oklch(0.42 0.008 70);
  --rule:oklch(0.30 0.010 250);--rule-soft:oklch(0.25 0.009 250);--rule-strong:oklch(0.38 0.012 250);
  --accent-soft:oklch(0.28 0.05 245);--accent-ink:oklch(0.85 0.10 245);
  --ok-soft:oklch(0.28 0.05 150);--warn-soft:oklch(0.30 0.06 28);
}
*{box-sizing:border-box}
html,body{margin:0;padding:0;height:100%}
body{background:var(--bg);color:var(--ink);font-family:var(--sans);font-size:var(--font-base);line-height:1.55;
  font-feature-settings:"ss01","ss02";-webkit-font-smoothing:antialiased;overflow:hidden}
svg{display:block}
a{color:inherit;text-decoration:none}

.app{display:grid;grid-template-rows:52px 1fr;height:100vh}
.topbar{--tb-bg:#000;--tb-fg:oklch(0.98 0.005 80);--tb-fg-dim:oklch(0.72 0.008 80);--tb-fg-mute:oklch(0.55 0.010 80);
  --tb-rule:oklch(0.30 0.012 250);--tb-paper-2:oklch(0.18 0.010 250);
  display:grid;grid-template-columns:280px 1fr 280px;align-items:center;border-bottom:1px solid #000;
  background:var(--tb-bg);color:var(--tb-fg);padding-inline:16px;gap:16px;z-index:30}
.brand{display:flex;align-items:center;gap:10px}
.brand .logo{width:22px;height:22px;background:var(--tb-fg);position:relative}
.brand .logo::after{content:"";position:absolute;inset:4px;background:var(--tb-bg)}
.brand .name{font-weight:600;font-size:15px;letter-spacing:-0.005em;color:var(--tb-fg)}
.brand .name .lt{color:var(--tb-fg-mute);font-weight:400;font-size:12px;margin-inline-start:6px;font-family:var(--mono);letter-spacing:0.04em}
.workspace{display:flex;align-items:center;gap:8px;padding:4px 10px;border:1px solid var(--tb-rule);
  background:var(--tb-paper-2);color:var(--tb-fg);margin-inline-start:auto;cursor:pointer;font-size:12.5px}
.workspace:hover{border-color:var(--tb-fg-mute)}
.workspace .ws-dot{width:14px;height:14px;background:var(--accent);border-radius:2px}
.workspace .ws-name{font-weight:500}
.workspace .ws-caret{color:var(--tb-fg-dim);font-size:10px;font-family:var(--mono)}
.search{display:flex;align-items:center;gap:10px;border:1px solid var(--tb-rule);background:var(--tb-paper-2);
  padding:6px 12px;max-width:580px;margin:0 auto;width:100%;cursor:text}
.search:focus-within{border-color:var(--tb-fg-mute)}
.search input{border:none;background:transparent;outline:none;font-family:var(--sans);font-size:13px;color:var(--tb-fg);flex:1;padding:0}
.search input::placeholder{color:var(--tb-fg-mute)}
.search .kbd{font-family:var(--mono);font-size:10.5px;color:var(--tb-fg-dim);border:1px solid var(--tb-rule);padding:1px 5px}
.search .icn{width:14px;height:14px;opacity:.7;color:var(--tb-fg-dim)}
.top-actions{display:flex;align-items:center;gap:6px;justify-content:flex-end}
.tb-btn{width:32px;height:32px;display:inline-grid;place-items:center;border:1px solid transparent;background:transparent;
  cursor:pointer;position:relative;color:var(--tb-fg-dim)}
.tb-btn:hover{background:var(--tb-paper-2);color:var(--tb-fg);border-color:var(--tb-rule)}
.tb-btn .badge{position:absolute;top:4px;left:4px;min-width:14px;height:14px;padding:0 3px;background:var(--warn);
  color:#fff;font-family:var(--mono);font-size:9px;display:grid;place-items:center;font-weight:500}
.invite-btn{height:32px;padding:0 12px;background:var(--tb-fg);color:var(--tb-bg);border:none;font-family:var(--sans);
  font-size:12.5px;font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:6px}
.invite-btn:hover{background:var(--accent);color:var(--tb-fg)}
.avatar{width:30px;height:30px;background:var(--accent);color:var(--tb-fg);display:inline-grid;place-items:center;
  font-weight:600;font-size:11px;cursor:pointer;border:1px solid var(--tb-rule)}

.row{display:grid;height:100%;min-height:0}
.nav{border-inline-end:1px solid var(--rule);background:var(--paper);padding:14px 0;overflow-y:auto}
.nav-section{padding:0 12px 14px}
.nav-section + .nav-section{border-top:1px solid var(--rule-soft);padding-top:14px}
.nav-label{font-family:var(--mono);font-size:10px;letter-spacing:0.08em;color:var(--ink-4);text-transform:uppercase;padding:0 8px 8px}
.nav-item{display:grid;grid-template-columns:18px 1fr auto;align-items:center;gap:12px;padding:7px 10px;cursor:pointer;
  color:var(--ink-2);font-size:13px;border:1px solid transparent;position:relative;text-decoration:none}
.nav-item:hover{background:var(--paper-2);color:var(--ink)}
.nav-item.active{background:var(--paper-2);color:var(--ink);border-color:var(--rule)}
.nav-item.active::before{content:"";position:absolute;inset-inline-end:-1px;top:6px;bottom:6px;width:2px;background:var(--accent)}
.nav-item .ic svg{width:16px;height:16px;display:block;color:currentColor}
.nav-item .cnt{font-family:var(--mono);font-size:10.5px;color:var(--ink-3);background:var(--paper-2);border:1px solid var(--rule);padding:0 5px;min-width:20px;text-align:center}
.nav-item.active .cnt{background:var(--paper)}
.nav-item .new{width:6px;height:6px;border-radius:50%;background:var(--accent)}

.btn{height:30px;padding:0 11px;border:1px solid var(--rule);background:var(--paper);font-family:var(--sans);font-size:12px;
  color:var(--ink);cursor:pointer;display:inline-flex;align-items:center;gap:6px}
.btn:hover{background:var(--paper-2);border-color:var(--ink-3)}
.btn.primary{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.btn.primary:hover{background:var(--accent);border-color:var(--accent)}
.btn svg{width:12px;height:12px}
.btn-icon{width:30px;height:30px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-2)}
.btn-icon:hover{color:var(--ink);border-color:var(--ink)}

.tweaks{position:fixed;inset-block-end:20px;inset-inline-end:20px;width:280px;background:var(--paper);border:1px solid var(--ink);
  box-shadow:0 10px 40px -10px rgba(0,0,0,.15);z-index:100;display:none;font-size:12px}
.tweaks.open{display:block}
.tweaks-h{padding:12px 14px;border-bottom:1px solid var(--rule);display:flex;justify-content:space-between;align-items:center;background:var(--paper-2)}
.tweaks-h h4{margin:0;font-size:13px;font-weight:600;letter-spacing:0.04em;text-transform:uppercase;font-family:var(--mono)}
.tweaks-h button{background:transparent;border:none;cursor:pointer;padding:0;font-family:var(--mono);font-size:14px;color:var(--ink-3)}
.tweaks-body{padding:14px;display:grid;gap:16px}
.tw-row label{display:block;font-size:11px;color:var(--ink-3);font-family:var(--mono);letter-spacing:0.04em;text-transform:uppercase;margin-bottom:8px}
.tw-seg{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;border:1px solid var(--rule)}
.tw-seg button{padding:6px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);font-family:var(--sans);font-size:12px;color:var(--ink-2);cursor:pointer}
.tw-seg button:first-child{border-inline-start:none}
.tw-seg button.on{background:var(--ink);color:var(--paper)}
.tw-swatches{display:flex;gap:8px}
.tw-swatches button{width:28px;height:28px;border:1px solid var(--rule);cursor:pointer;padding:0}
.tw-swatches button.on{outline:1px solid var(--ink);outline-offset:2px}
::-webkit-scrollbar{width:8px;height:8px}
::-webkit-scrollbar-thumb{background:var(--rule)}
::-webkit-scrollbar-track{background:transparent}

/* shared overlay / modal system */
.overlay{position:fixed;inset:0;z-index:90;visibility:hidden}
.overlay.open{visibility:visible}
.ov-scrim{position:absolute;inset:0;background:rgba(16,13,32,.46)}
.ov-card{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);background:var(--paper);
  border:1px solid var(--ink);box-shadow:0 24px 70px -18px rgba(0,0,0,.34);width:540px;max-width:92vw;
  max-height:88vh;display:flex;flex-direction:column}
.ov-card.wide{width:760px}
.ov-card.side{top:0;left:auto;inset-inline-start:0;transform:none;height:100vh;width:380px;max-height:none}
.ov-h{display:flex;align-items:center;gap:10px;padding:13px 18px;border-bottom:1px solid var(--rule);flex:0 0 auto}
.ov-h h3{margin:0;font-size:15px;font-weight:600;flex:1}
.ov-h .ov-pre{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.06em}
.ov-x{width:28px;height:28px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center}
.ov-x:hover{border-color:var(--rule);color:var(--ink)}
.ov-body{overflow-y:auto;padding:0;flex:1;min-height:0}
.ov-foot{display:flex;gap:8px;justify-content:flex-end;padding:13px 18px;border-top:1px solid var(--rule);flex:0 0 auto;background:var(--paper-2)}
[data-panel]{display:none}
[data-panel].on{display:block}
CSS;

$DESK_JS = <<<'JS'
(function(){
  const root = document.documentElement;
  const tweaks = window.__TWEAKS || { theme:"light", accent:"ink", density:"compact" };
  function apply(){
    root.setAttribute('data-theme', tweaks.theme);
    root.setAttribute('data-accent', tweaks.accent);
    root.setAttribute('data-density', tweaks.density);
    document.querySelectorAll('.tw-seg, .tw-swatches').forEach(group => {
      const key = group.dataset.key;
      group.querySelectorAll('button').forEach(b => b.classList.toggle('on', b.dataset.v === tweaks[key]));
    });
  }
  apply();
  function setTweak(key, value){
    tweaks[key] = value; apply();
    try{ window.parent.postMessage({ type:'__edit_mode_set_keys', edits:{ [key]: value } }, '*'); }catch(e){}
  }
  document.querySelectorAll('.tw-seg button, .tw-swatches button').forEach(btn => {
    btn.addEventListener('click', () => setTweak(btn.parentElement.dataset.key, btn.dataset.v));
  });
  const panel = document.getElementById('tweaks');
  window.addEventListener('message', (e) => {
    const d = e.data || {};
    if (d.type === '__activate_edit_mode') panel.classList.add('open');
    if (d.type === '__deactivate_edit_mode') panel.classList.remove('open');
  });
  const tc = document.getElementById('tweaks-close');
  if (tc) tc.addEventListener('click', () => {
    panel.classList.remove('open');
    try{ window.parent.postMessage({ type:'__edit_mode_dismissed' }, '*'); }catch(e){}
  });
  try{ window.parent.postMessage({ type:'__edit_mode_available' }, '*'); }catch(e){}

  // overlay / modal open-close + generic toggles
  function closeAll(){ document.querySelectorAll('.overlay.open').forEach(o => o.classList.remove('open')); }
  document.addEventListener('click', function(e){
    var o = e.target.closest('[data-open]');
    if (o){ var t = document.getElementById(o.getAttribute('data-open')); if(t){ closeAll(); t.classList.add('open'); } return; }
    var go = e.target.closest('[data-goto]');
    if (go){ var tb = document.querySelector('[data-tab="'+go.getAttribute('data-goto')+'"]'); if (tb) tb.click(); return; }
    if (e.target.closest('[data-close]') || e.target.classList.contains('ov-scrim')){
      var ov = e.target.closest('.overlay'); if (ov) ov.classList.remove('open'); return;
    }
    var addr = e.target.closest('[data-addrow]');
    if (addr){
      var box = document.getElementById(addr.getAttribute('data-addrow'));
      if (box){ var rs = box.querySelectorAll('.repeat'); var lr = rs[rs.length-1];
        if (lr){ var cl = lr.cloneNode(true);
          cl.querySelectorAll('input,textarea').forEach(function(i){ i.value=''; });
          lr.parentNode.insertBefore(cl, lr.nextSibling); } }
      return;
    }
    var rmr = e.target.closest('[data-rmrow]');
    if (rmr){ var rr = rmr.closest('.repeat'); var ct = rr && rr.parentNode;
      if (ct && ct.querySelectorAll('.repeat').length > 1) rr.remove(); return; }
    var hh = e.target.closest('[data-href]');
    if (hh){ location.href = hh.getAttribute('data-href'); return; }
    var tg = e.target.closest('[data-toggle]');
    if (tg){ tg.classList.toggle('on'); }
  });
  document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeAll(); });
  // single-select groups
  document.querySelectorAll('[data-select]').forEach(function(g){
    g.addEventListener('click', function(e){
      var it = e.target.closest('.seg-btn,.fbar-btn,.chip,.tab,.opt,.pp-opt,.tk-row');
      if (!it || !g.contains(it)) return;
      g.querySelectorAll('.seg-btn,.fbar-btn,.chip,.tab,.opt,.pp-opt,.tk-row').forEach(function(x){ x.classList.remove('on'); });
      it.classList.add('on');
    });
  });
  // tabset: [data-tab] toggles matching [data-panel]
  document.querySelectorAll('[data-tabset]').forEach(function(set){
    set.addEventListener('click', function(e){
      var t = e.target.closest('[data-tab]'); if (!t || !set.contains(t)) return;
      var k = t.getAttribute('data-tab');
      set.querySelectorAll('[data-tab]').forEach(function(x){
        if (x.closest('[data-tabset]') !== set) return;
        x.classList.toggle('on', x === t);
      });
      var scope = set.closest('[data-tabscope]');
      if (!scope){ var a = set.parentElement;
        while (a){ var ts = a.querySelector('[data-tabscope]'); if (ts){ scope = ts; break; } a = a.parentElement; } }
      scope = scope || document;
      scope.querySelectorAll('[data-panel]').forEach(function(p){
        if (p.closest('[data-tabscope]') !== scope) return;
        p.classList.toggle('on', p.getAttribute('data-panel') === k);
      });
    });
  });
})();
JS;

function deskNav($active){
  $secs = [
    ['میزکار', [
      ['dashboard','داشبورد','index.html','',''],
      ['chat','چت','chat.html','cnt','۱۲'],
      ['projects','پروژه‌ها','projects.html','new',''],
      ['tasks','وظایف من','tasks.html','cnt','۸'],
    ]],
    ['رسمی', [
      ['letters','نامه‌ها','letters.html','cnt','۳'],
      ['meetings','صورتجلسه‌ها','meetings.html','',''],
      ['notes','یادداشت‌ها','notes.html','',''],
    ]],
    ['فروش و مدیریت', [
      ['crm','پروندهٔ مشتریان','crm.html','',''],
      ['monitor','مانیتورینگ','monitoring.html','',''],
    ]],
    ['حساب', [
      ['settings','تنظیمات','settings.html','',''],
    ]],
  ];
  $h = '<nav class="nav">';
  foreach($secs as $s){
    $h .= '<div class="nav-section"><div class="nav-label">'.$s[0].'</div>';
    foreach($s[1] as $it){
      [$k,$lab,$href,$ct,$cv] = $it;
      $on = $k===$active ? ' active' : '';
      $end = $ct==='cnt' ? '<span class="cnt">'.$cv.'</span>' : ($ct==='new' ? '<span class="new"></span>' : '<span></span>');
      $h .= '<a class="nav-item'.$on.'" href="'.$href.'"><span class="ic">'.ic($k,16).'</span><span>'.$lab.'</span>'.$end.'</a>';
    }
    $h .= '</div>';
  }
  return $h.'</nav>';
}

function deskTopbar($search){
  return '<header class="topbar">
  <div class="brand">
    <div class="logo"></div>
    <div class="name">میزیتو<span class="lt">MZ</span></div>
    <div class="workspace"><span class="ws-dot"></span><span class="ws-name">آژانس تجریش</span><span class="ws-caret">▾</span></div>
  </div>
  <div class="search">'.ic('search',14).'<input placeholder="'.$search.'" /><span class="kbd">⌘ K</span></div>
  <div class="top-actions">
    <button class="tb-btn" title="راهنما">'.ic('help',16).'</button>
    <button class="tb-btn" title="اعلان‌ها">'.ic('bell',16).'<span class="badge">۳</span></button>
    <button class="invite-btn">'.ic('invite',12).'دعوت عضو</button>
    <div class="avatar" title="نیما کاظمی">ن.ک</div>
  </div>
</header>';
}

function deskTweaks(){
  return '<div class="tweaks" id="tweaks">
  <div class="tweaks-h"><h4>Tweaks</h4><button id="tweaks-close" aria-label="close">×</button></div>
  <div class="tweaks-body">
    <div class="tw-row"><label>تم</label><div class="tw-seg" data-key="theme"><button data-v="light">روشن</button><button data-v="dark">تاریک</button></div></div>
    <div class="tw-row"><label>رنگ تأکیدی</label><div class="tw-swatches" data-key="accent">
      <button data-v="slate" style="background:oklch(0.50 0.08 245)"></button>
      <button data-v="emerald" style="background:oklch(0.45 0.10 165)"></button>
      <button data-v="terracotta" style="background:oklch(0.48 0.12 30)"></button>
      <button data-v="ink" style="background:oklch(0.30 0.04 270)"></button>
      <button data-v="amber" style="background:oklch(0.55 0.14 60)"></button></div></div>
    <div class="tw-row"><label>چگالی</label><div class="tw-seg" data-key="density"><button data-v="compact">فشرده</button><button data-v="balanced">متعادل</button><button data-v="loose">آزاد</button></div></div>
  </div>
</div>';
}

function deskdoc($id,$c){
  global $DESK_CSS,$DESK_JS;
  $cols = $c['cols'] ?? '220px 1fr';
  $body = !empty($c['bare'])
    ? $c['main']
    : '<div class="app">
'.deskTopbar($c['search'] ?? 'جستجوی سراسری در میزکار…').'
<div class="row" style="grid-template-columns:'.$cols.'">
'.deskNav($c['active']??'').'
'.$c['main'].'
</div>
</div>';
  return '<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mizito — '.$c['title'].'</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<script>
  window.__TWEAKS = /*EDITMODE-BEGIN*/{ "theme":"light", "accent":"ink", "density":"compact" }/*EDITMODE-END*/;
</script>
<style>
'.$DESK_CSS.'
'.($c['css']??'').'
</style>
</head>
<body data-screen-label="'.$c['label'].'">
'.$body.'
'.deskTweaks().'
'.($c['drawers']??'').'
<script>'.$DESK_JS.'</script>
</body>
</html>';
}
