<?php
/* Shared mobile shell — sharp desktop style ported to a phone frame. */

$BASE_CSS = <<<'CSS'
:root{
  --bg:oklch(0.99 0.003 80);--paper:oklch(0.997 0.002 80);--paper-2:oklch(0.985 0.003 80);--paper-sunk:oklch(0.975 0.004 80);
  --ink:oklch(0.18 0.008 60);--ink-2:oklch(0.36 0.008 60);--ink-3:oklch(0.55 0.008 60);--ink-4:oklch(0.72 0.006 70);
  --rule:oklch(0.90 0.005 70);--rule-soft:oklch(0.94 0.004 70);--rule-strong:oklch(0.80 0.007 70);
  --accent:oklch(0.30 0.04 270);--accent-soft:oklch(0.93 0.012 270);--accent-ink:oklch(0.20 0.04 270);
  --ok:oklch(0.58 0.10 150);--ok-soft:oklch(0.94 0.04 150);
  --warn:oklch(0.62 0.13 28);--warn-soft:oklch(0.95 0.04 28);
  --today:oklch(0.78 0.13 95);--info:oklch(0.55 0.07 230);
  --tb-bg:#000;--tb-fg:oklch(0.98 0.005 80);--tb-dim:oklch(0.72 0.008 80);--tb-mute:oklch(0.55 0.010 80);--tb-rule:oklch(0.30 0.012 250);--tb-p2:oklch(0.18 0.010 250);
  --mono:'JetBrains Mono',ui-monospace,'SFMono-Regular',Menlo,monospace;
  --sans:'Vazirmatn',system-ui,-apple-system,'Segoe UI',sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0;-webkit-tap-highlight-color:transparent}
html,body{height:100%}
body{background:oklch(0.90 0.006 70);color:var(--ink);font-family:var(--sans);font-size:13px;line-height:1.55;
  font-feature-settings:"ss01","ss02";-webkit-font-smoothing:antialiased}
svg.i{display:block;flex:0 0 auto}
button,input,textarea{font-family:inherit;color:inherit}
button{background:none;border:none;cursor:pointer}
a{color:inherit;text-decoration:none}
.mono{font-family:var(--mono)}
::-webkit-scrollbar{width:0;height:0}

.app{display:flex;flex-direction:column;height:100dvh;max-width:480px;margin:0 auto;
  background:var(--bg);position:relative;overflow:hidden;box-shadow:0 0 0 1px oklch(0.82 0.006 70)}

/* ─── topbar ─── */
.topbar{flex:0 0 52px;display:flex;align-items:center;gap:4px;padding:0 6px;
  background:var(--tb-bg);color:var(--tb-fg);border-bottom:1px solid #000}
.tb-brand{display:flex;align-items:center;gap:8px;padding:0 6px;height:38px}
.tb-logo{width:21px;height:21px;background:var(--tb-fg);position:relative;flex:0 0 auto}
.tb-logo::after{content:"";position:absolute;inset:4px;background:var(--tb-bg)}
.tb-name{font-weight:600;font-size:14.5px;letter-spacing:-.005em;white-space:nowrap}
.tb-name .lt{color:var(--tb-mute);font-weight:400;font-size:10px;margin-inline-start:5px;font-family:var(--mono)}
.tb-back{width:38px;height:38px;display:grid;place-items:center;color:var(--tb-dim)}
.tb-ttl{display:flex;flex-direction:column;line-height:1.25;min-width:0;flex:1}
.tb-ttl b{font-size:14px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tb-ttl span{font-size:9.5px;color:var(--tb-mute);font-family:var(--mono);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tb-sp{flex:1}
.tb-btn{width:40px;height:40px;display:grid;place-items:center;color:var(--tb-dim);position:relative;border:1px solid transparent}
.tb-btn:active{background:var(--tb-p2);color:var(--tb-fg)}
.tb-badge{position:absolute;top:5px;inset-inline-start:6px;min-width:14px;height:14px;padding:0 3px;
  background:var(--warn);color:#fff;font-family:var(--mono);font-size:8.5px;display:grid;place-items:center;border:1.5px solid #000}
.tb-av{width:34px;height:34px;background:var(--accent);color:var(--tb-fg);display:grid;place-items:center;
  font-weight:600;font-size:10px;border:1px solid var(--tb-rule);margin-inline-start:2px}

/* ─── screen ─── */
.screen{flex:1;overflow-y:auto;overscroll-behavior:contain;-webkit-overflow-scrolling:touch}

/* ─── bottom nav ─── */
.bnav{flex:0 0 auto;display:flex;background:var(--paper);border-top:1px solid var(--rule);
  padding-bottom:env(safe-area-inset-bottom)}
.bnav a,.bnav button{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;
  padding:7px 2px 8px;color:var(--ink-3);font-size:10px;border-top:2px solid transparent}
.bnav .bic{width:23px;height:23px;display:grid;place-items:center;position:relative}
.bnav .bic .i{width:21px;height:21px}
.bnav .blab{font-weight:500}
.bnav .on{color:var(--accent-ink);border-top-color:var(--accent);background:var(--accent-soft)}
.bnav .bn-badge{position:absolute;top:-3px;inset-inline-start:12px;min-width:14px;height:14px;padding:0 3px;
  background:var(--warn);color:#fff;font-family:var(--mono);font-size:8px;display:grid;place-items:center;border:1.5px solid var(--paper)}

/* ─── drawers ─── */
.drawer{position:absolute;inset:0;z-index:60;visibility:hidden}
.drawer.open{visibility:visible}
.dscrim{position:absolute;inset:0;background:oklch(0.12 0.01 270/.55);opacity:0;transition:opacity .22s}
.drawer.open .dscrim{opacity:1}
.dpanel{position:absolute;background:var(--paper);display:flex;flex-direction:column;
  transition:transform .26s cubic-bezier(.32,.72,.3,1)}
.dpanel.sheet{inset-inline:0;bottom:0;max-height:90dvh;border-top:1px solid var(--ink);transform:translateY(101%)}
.dpanel.side{top:0;bottom:0;left:0;width:92%;max-width:432px;border-right:1px solid var(--ink);transform:translateX(-101%)}
.drawer.open .dpanel{transform:none}
.dgrab{width:34px;height:4px;background:var(--rule-strong);margin:8px auto 2px;flex:0 0 auto}
.dhead{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule);flex:0 0 auto}
.dhead h3{font-size:14.5px;font-weight:600;flex:1}
.dhead .dh-pre{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.06em}
.dclose{width:36px;height:36px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.dbody{overflow-y:auto;flex:1;min-height:0}

/* ─── buttons / chips ─── */
.btn{height:36px;padding:0 12px;border:1px solid var(--rule);background:var(--paper);font-size:12px;color:var(--ink);
  display:inline-flex;align-items:center;gap:5px;white-space:nowrap;flex:0 0 auto}
.btn .i{width:12px;height:12px}
.btn:active{background:var(--paper-2)}
.btn.primary{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.btn.sm{height:32px;padding:0 11px;font-size:11.5px}
.btn.block{width:100%;justify-content:center;height:38px;font-size:13px}
.bicon{width:36px;height:36px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;
  color:var(--ink-2);flex:0 0 auto}
.bicon.sm{width:32px;height:32px}
.bicon .i{width:14px;height:14px}
.chip{display:inline-flex;align-items:center;gap:5px;min-height:34px;padding:6px 11px;font-family:var(--mono);font-size:10.5px;
  border:1px solid var(--rule);background:var(--paper);color:var(--ink-2);white-space:nowrap;flex:0 0 auto}
.chip .i{width:11px;height:11px}
.chip b{font-family:var(--sans);font-size:12px;font-weight:500;color:var(--ink)}
.chip.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.chip.on b{color:var(--paper)}
.chip.add{border-style:dashed;color:var(--ink-3)}
.seg{display:inline-flex;border:1px solid var(--rule);flex:0 0 auto;background:var(--paper)}
.seg button{min-height:34px;padding:6px 12px;font-size:11.5px;color:var(--ink-2);border-inline-start:1px solid var(--rule);white-space:nowrap}
.seg button:first-child{border-inline-start:none}
.seg button.on{background:var(--ink);color:var(--paper)}

/* horizontal toolbar (scrolls — keeps every control) */
.toolbar{display:flex;align-items:center;gap:7px;padding:9px 12px;border-bottom:1px solid var(--rule);
  background:var(--paper);overflow-x:auto;flex:0 0 auto}
.toolbar.wrap{flex-wrap:wrap;overflow:visible}
.tdiv{width:1px;height:20px;background:var(--rule);flex:0 0 auto}
.tsearch{display:flex;align-items:center;gap:6px;border:1px solid var(--rule);background:var(--paper-2);
  padding:5px 9px;flex:0 0 auto;min-width:170px}
.tsearch .i{width:12px;height:12px;color:var(--ink-3);flex:0 0 auto}
.tsearch input{border:none;background:transparent;outline:none;font-size:12px;flex:1;min-width:0}
.tsearch .kbd{font-family:var(--mono);font-size:10px;color:var(--ink-4);border:1px solid var(--rule);padding:0 4px}

/* avatars */
.av{display:grid;place-items:center;font-weight:600;font-size:11px;background:var(--paper-sunk);
  color:var(--ink-2);border:1px solid var(--rule);width:30px;height:30px;flex:0 0 auto;position:relative}
.av.r{border-radius:50%}
.av.g{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.av.s20{width:20px;height:20px;font-size:8.5px}.av.s22{width:22px;height:22px;font-size:9px}
.av.s24{width:24px;height:24px;font-size:9.5px}.av.s26{width:26px;height:26px;font-size:10px}
.av.s28{width:28px;height:28px;font-size:10.5px}.av.s36{width:36px;height:36px;font-size:12px}
.av.s40{width:40px;height:40px;font-size:13px}.av.s48{width:48px;height:48px;font-size:15px}
.av .pres{position:absolute;bottom:-2px;inset-inline-end:-2px;width:9px;height:9px;border-radius:50%;
  background:var(--ok);border:1.5px solid var(--paper)}
.av .pres.away{background:var(--today)}
.stack{display:flex}
.stack .av{margin-inline-start:-7px}
.stack .av:first-child{margin-inline-start:0}

/* pills / tags / dots */
.pill{display:inline-flex;align-items:center;gap:5px;font-family:var(--mono);font-size:10px;padding:2px 7px;
  border:1px solid var(--rule);background:var(--paper-2);color:var(--ink-2);white-space:nowrap}
.pill .d{width:7px;height:7px;flex:0 0 auto}
.pill.prog{background:var(--accent-soft);border-color:transparent;color:var(--accent-ink)}
.pill.prog .d{background:var(--accent)}
.pill.late{background:var(--warn-soft);border-color:transparent;color:var(--warn)}
.pill.late .d{background:var(--warn)}
.pill.done{background:var(--ok-soft);border-color:transparent;color:oklch(0.42 0.10 150)}
.pill.done .d{background:var(--ok)}
.pill.wait{background:oklch(0.94 0.03 230);border-color:transparent;color:var(--info)}
.pill.wait .d{background:var(--info)}
.tag{font-family:var(--mono);font-size:9.5px;padding:1px 6px;border:1px solid var(--rule);
  background:var(--paper-2);color:var(--ink-2);white-space:nowrap}
.tag.dz{background:oklch(0.93 0.04 240);border-color:oklch(0.85 0.04 240);color:oklch(0.30 0.10 240)}
.tag.dev{background:oklch(0.93 0.04 165);border-color:oklch(0.85 0.04 165);color:oklch(0.30 0.10 165)}
.tag.brand{background:oklch(0.94 0.04 30);border-color:oklch(0.85 0.04 30);color:oklch(0.36 0.12 30)}
.tag.qa{background:oklch(0.93 0.04 280);border-color:oklch(0.85 0.04 280);color:oklch(0.30 0.10 280)}
.tag.copy{background:oklch(0.94 0.04 95);border-color:oklch(0.85 0.04 95);color:oklch(0.36 0.10 95)}
.tag.urgent{background:var(--warn-soft);border-color:color-mix(in oklch,var(--warn),transparent 60%);color:var(--warn)}
.tag.in{background:oklch(0.93 0.04 240);border-color:oklch(0.85 0.04 240);color:oklch(0.30 0.10 240)}
.tag.out{background:oklch(0.94 0.04 95);border-color:oklch(0.85 0.04 95);color:oklch(0.36 0.10 95)}
.dot{width:8px;height:8px;flex:0 0 auto}
.dot.ok{background:var(--ok)}.dot.warn{background:var(--warn)}.dot.prog{background:var(--accent)}
.dot.info{background:var(--info)}.dot.idle{background:var(--ink-4)}.dot.today{background:var(--today)}

/* progress bar */
.bar{height:5px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;overflow:hidden}
.bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.bar i.ok{background:var(--ok)}.bar i.warn{background:var(--warn)}.bar i.info{background:var(--info)}
.bar .today-mark{position:absolute;inset-block:-1px;width:1px;background:var(--today)}

/* generic content blocks */
.crumb{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);letter-spacing:.05em;text-transform:uppercase;
  display:flex;gap:6px;align-items:center;flex-wrap:wrap}
.crumb .sep{color:var(--ink-4)}
.sec{padding:14px 14px 0}
.sec-h{display:flex;align-items:baseline;justify-content:space-between;gap:10px;padding:14px 14px 8px;
  border-bottom:1px solid var(--rule)}
.sec-h h2{font-size:14px;font-weight:600}
.sec-h .lk{font-family:var(--mono);font-size:10.5px;color:var(--ink-3)}
.sl{font-family:var(--mono);font-size:10px;letter-spacing:.07em;text-transform:uppercase;color:var(--ink-3);
  padding:13px 14px 6px;display:flex;gap:8px;align-items:center;justify-content:space-between}
.sl .c{color:var(--ink-4)}
.card{background:var(--paper);border:1px solid var(--rule);margin:12px 14px}
.card-h{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:11px 12px;border-bottom:1px solid var(--rule)}
.card-h h3{font-size:13.5px;font-weight:600}
.epad{height:14px}

/* project sub-page header */
.proj-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:10px 14px 0}
.proj-h .crumb{margin-bottom:7px}
.proj-h .ptitle{display:flex;align-items:flex-start;gap:9px}
.proj-h .tag-bar{width:4px;align-self:stretch;min-height:38px;background:oklch(0.55 0.10 240);flex:0 0 auto}
.proj-h h1{font-size:18px;font-weight:600;letter-spacing:-.01em;line-height:1.25;flex:1}
.proj-h .pacts{display:flex;gap:5px;flex:0 0 auto}
.proj-h .pmeta{display:flex;gap:10px;flex-wrap:wrap;font-family:var(--mono);font-size:10px;color:var(--ink-3);
  margin:8px 0 0;padding-inline-start:13px}
.proj-h .pmeta b{color:var(--ink-2);font-weight:500}
.proj-h .pmeta .adv{color:var(--accent-ink)}
.proj-h .pbar-row{display:flex;align-items:center;gap:9px;padding:9px 0 10px 0;margin-inline-start:13px}
.proj-h .pbar-row .stack .av{width:22px;height:22px;font-size:9px;border-width:1.5px;border-color:var(--paper)}
.proj-tabs{display:flex;gap:0;overflow-x:auto;background:var(--paper);border-bottom:1px solid var(--rule)}
.ptab{padding:9px 13px;font-size:12.5px;color:var(--ink-2);border-bottom:2px solid transparent;
  display:flex;align-items:center;gap:6px;white-space:nowrap;flex:0 0 auto}
.ptab .i{width:13px;height:13px}
.ptab .cnt{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.ptab .nd{width:6px;height:6px;border-radius:50%;background:var(--accent)}
.ptab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.ptab .adv{font-family:var(--mono);font-size:8.5px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 4px}

/* stats strip */
.stats{display:grid;background:var(--paper);border-bottom:1px solid var(--rule)}
.stats .st{padding:11px 12px;border-inline-start:1px solid var(--rule)}
.stats .st:first-child{border-inline-start:none}
.stats .st .k{font-family:var(--mono);font-size:9.5px;letter-spacing:.04em;text-transform:uppercase;color:var(--ink-3)}
.stats .st .v{font-family:var(--mono);font-size:23px;font-weight:500;line-height:1;margin-top:6px}
.stats .st .dl{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px}
.stats .st.warn .v{color:var(--warn)}.stats .st.ok .v{color:oklch(0.45 0.10 150)}.stats .st.accent .v{color:var(--accent-ink)}

/* simple list rows */
.lrow{display:flex;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft);align-items:center}
.lrow:last-child{border-bottom:none}
.lrow:active{background:var(--paper-2)}
.lrow .lx{flex:1;min-width:0}
.lrow .l1{font-size:13px;font-weight:500;display:flex;gap:6px;align-items:center}
.lrow .l1 .nm{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lrow .l2{font-size:11px;color:var(--ink-3);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.lrow .lr{display:flex;flex-direction:column;align-items:flex-end;gap:5px;flex:0 0 auto}
.lrow .when{font-family:var(--mono);font-size:9.5px;color:var(--ink-4)}
.cbox{width:22px;height:22px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.cbox.done{background:var(--ok);border-color:var(--ok)}
.cbox.done::after{content:"";position:absolute;inset-inline-start:7px;top:2px;width:5px;height:9px;
  border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
.nbadge{background:var(--accent);color:var(--paper);font-family:var(--mono);font-size:10px;padding:1px 6px;
  min-width:18px;text-align:center;font-weight:500}
.nbadge.warn{background:var(--warn)}

/* drawer: nav list (more sheet) */
.navlist{padding:4px 0 8px}
.navsec{padding:8px 10px}
.navsec+.navsec{border-top:1px solid var(--rule-soft)}
.navsec .nl{font-family:var(--mono);font-size:9.5px;letter-spacing:.07em;text-transform:uppercase;color:var(--ink-4);padding:2px 8px 7px}
.nitem{display:flex;align-items:center;gap:12px;padding:9px 10px;color:var(--ink-2);border:1px solid transparent}
.nitem .i{width:17px;height:17px;flex:0 0 auto}
.nitem .nlab{flex:1;font-size:13.5px}
.nitem .cnt{font-family:var(--mono);font-size:10px;color:var(--ink-3);background:var(--paper-2);border:1px solid var(--rule);padding:0 5px;min-width:20px;text-align:center}
.nitem .nd{width:6px;height:6px;border-radius:50%;background:var(--accent)}
.nitem.on{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.nitem:active{background:var(--paper-2)}

/* drawer: account / generic action rows */
.arow{display:flex;align-items:center;gap:12px;padding:12px 14px;border-bottom:1px solid var(--rule-soft);color:var(--ink-2)}
.arow:active{background:var(--paper-2)}
.arow .i{width:17px;height:17px;color:var(--ink-3)}
.arow .ax{flex:1}
.arow .ax b{font-size:13px;font-weight:500;color:var(--ink);display:block}
.arow .ax span{font-size:10.5px;color:var(--ink-3);font-family:var(--mono)}
.arow.danger .ax b,.arow.danger .i{color:var(--warn)}

/* drawer: notifications */
.ctx-tabs{display:flex;border-bottom:1px solid var(--rule);background:var(--paper-2)}
.ctx-tab{flex:1;text-align:center;padding:9px 4px;font-size:11.5px;color:var(--ink-3);border-inline-start:1px solid var(--rule-soft);position:relative}
.ctx-tab:first-child{border-inline-start:none}
.ctx-tab.on{background:var(--paper);color:var(--ink);font-weight:500}
.ctx-tab.on::after{content:"";position:absolute;inset-inline:0;bottom:-1px;height:2px;background:var(--accent)}
.ctx-tab .cnt{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-inline-start:3px}
.notif{display:grid;grid-template-columns:24px 1fr auto;gap:10px;padding:10px 14px;border-bottom:1px solid var(--rule-soft);align-items:start}
.notif .nic{width:24px;height:24px;display:grid;place-items:center;border:1px solid var(--rule)}
.notif .nic .i{width:13px;height:13px}
.notif .nic.task{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.notif .nic.letter{background:var(--ok-soft);color:oklch(0.42 0.10 150);border-color:transparent}
.notif .nic.mention{background:var(--warn-soft);color:var(--warn);border-color:transparent}
.notif .nt{font-size:12px;line-height:1.6}.notif .nt b{font-weight:600}
.notif .nm{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:2px}
.notif .nw{font-family:var(--mono);font-size:9px;color:var(--ink-4);white-space:nowrap}
.notif.unread .nw::before{content:"";display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--accent);margin-inline-start:4px;vertical-align:1px}

/* field rows (detail drawers) */
.frow{display:grid;grid-template-columns:78px 1fr;gap:10px;padding:9px 14px;border-bottom:1px solid var(--rule-soft);align-items:center;font-size:12px}
.frow .fk{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.04em;color:var(--ink-3)}
.frow .fv{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
.dsec{padding:13px 14px;border-bottom:1px solid var(--rule-soft)}
.dsec h5{font-family:var(--mono);font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:var(--ink-3);
  margin-bottom:9px;display:flex;justify-content:space-between;align-items:baseline}
.dsec p{font-size:12px;color:var(--ink-2);line-height:1.75}
.dchk{display:grid;grid-template-columns:20px 1fr auto;gap:10px;padding:9px 0;align-items:center;font-size:12px}
.dchk .b{width:19px;height:19px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.dchk.done .b{background:var(--ok);border-color:var(--ok)}
.dchk.done .b::after{content:"";position:absolute;inset-inline-start:6px;top:2px;width:4px;height:8px;border:solid #fff;border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.dchk.done .cl{color:var(--ink-3);text-decoration:line-through}
.dchk .who{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.addsub{display:flex;gap:6px;align-items:center;padding:6px 0;font-size:11.5px;color:var(--ink-3)}
.cmt{display:grid;grid-template-columns:24px 1fr;gap:9px;padding:7px 0}
.cmt .cb .r1{font-size:11.5px}
.cmt .cb .r1 b{font-weight:600}
.cmt .cb .r1 .w{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-inline-start:5px}
.cmt .cb .tx{font-size:12px;color:var(--ink-2);margin-top:2px;line-height:1.65}
.dinput{display:flex;gap:7px;align-items:center;border:1px solid var(--rule);background:var(--paper-2);padding:6px 8px;margin-top:8px}
.dinput input{flex:1;border:none;background:transparent;outline:none;font-size:12px;min-width:0}
.dinput button{background:var(--ink);color:var(--paper);padding:5px 9px;font-size:11px;flex:0 0 auto}
.actlog{font-size:11px;color:var(--ink-2);line-height:1.95}
.actlog b{font-weight:600}
.actlog .t{font-family:var(--mono);color:var(--ink-3)}

/* drawer content — filters / pickers / forms */
.ctx-sec{padding:11px 14px;border-bottom:1px solid var(--rule-soft)}
.ctx-sec h5{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:9px}
.ctx-row{display:flex;align-items:center;gap:9px;min-height:40px;padding:8px 0;font-size:12.5px}
.ctx-row .ck{width:16px;height:16px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.ctx-row.on .ck,.ctx-row .ck.on{background:var(--ink);border-color:var(--ink)}
.ctx-row.on .ck::after,.ctx-row .ck.on::after{content:"";position:absolute;inset-inline-start:4.5px;top:1px;width:4px;height:8px;border:solid var(--paper);border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.ctx-row .cl{flex:1;display:flex;align-items:center;gap:7px}
.ctx-row .cc{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.range-row{display:flex;gap:7px;align-items:center}
.range-row .di{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:7px 8px;font-family:var(--mono);font-size:10.5px;text-align:center}
.opt-row{display:flex;align-items:center;gap:11px;padding:12px 14px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.opt-row .ock{width:17px;height:17px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;position:relative}
.opt-row.on .ock{border-color:var(--accent)}
.opt-row.on .ock::after{content:"";position:absolute;inset:3.5px;border-radius:50%;background:var(--accent)}
.opt-row .i{color:var(--ink-3)}
.opt-row .ox{flex:1}
.fld{padding:10px 14px;border-bottom:1px solid var(--rule-soft)}
.fld>label{font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);display:block;margin-bottom:6px}
.fld input,.fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px 10px;font-size:12.5px;outline:none;font-family:var(--sans)}
.fld textarea{resize:none;min-height:62px;line-height:1.6}
.swrow{display:flex;gap:7px;flex-wrap:wrap;align-items:center}
.sw-btn{width:26px;height:26px;border:1px solid var(--rule);flex:0 0 auto}
.sw-btn.on{outline:1.5px solid var(--ink);outline-offset:1px}
.dfoot{display:flex;gap:8px;padding:12px 14px;border-top:1px solid var(--rule)}
.dfoot .btn{flex:1;justify-content:center;height:36px}
[data-panel]{display:none}
[data-panel].on{display:block}
CSS;

$JS = <<<'JS'
(function(){
  function close(d){ d.classList.remove('open'); }
  function open(id){
    var d=document.getElementById(id); if(!d)return;
    document.querySelectorAll('.drawer.open').forEach(close);
    d.classList.add('open');
  }
  document.addEventListener('click',function(e){
    var o=e.target.closest('[data-open]');
    if(o){ open(o.getAttribute('data-open')); return; }
    var go=e.target.closest('[data-goto]');
    if(go){ var tb=document.querySelector('[data-tab="'+go.getAttribute('data-goto')+'"]'); if(tb) tb.click(); return; }
    if(e.target.closest('[data-close]') || e.target.classList.contains('dscrim')){
      var dr=e.target.closest('.drawer'); if(dr)close(dr); return;
    }
    var addr=e.target.closest('[data-addrow]');
    if(addr){
      var box=document.getElementById(addr.getAttribute('data-addrow'));
      if(box){ var rs=box.querySelectorAll('.repeat'); var lr=rs[rs.length-1];
        if(lr){ var cl=lr.cloneNode(true);
          cl.querySelectorAll('input,textarea').forEach(function(i){i.value='';});
          lr.parentNode.insertBefore(cl,lr.nextSibling); } }
      return;
    }
    var rmr=e.target.closest('[data-rmrow]');
    if(rmr){ var rr=rmr.closest('.repeat'); var ct=rr&&rr.parentNode;
      if(ct&&ct.querySelectorAll('.repeat').length>1) rr.remove(); return; }
    var hh=e.target.closest('[data-href]');
    if(hh){ location.href=hh.getAttribute('data-href'); return; }
    var t=e.target.closest('[data-toggle]');
    if(t){ t.classList.toggle('on'); }
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape') document.querySelectorAll('.drawer.open').forEach(close); });
  // single-select groups
  document.querySelectorAll('[data-select]').forEach(function(g){
    g.addEventListener('click',function(e){
      var it=e.target.closest('.chip,.seg button,.ptab,.ctx-tab,.cl-tab,.subtab,.fold,.tab,.opt-row');
      if(!it||!g.contains(it))return;
      g.querySelectorAll('.chip,.seg button,.ptab,.ctx-tab,.cl-tab,.subtab,.fold,.tab,.opt-row').forEach(function(x){x.classList.remove('on')});
      it.classList.add('on');
    });
  });
  // checkboxes
  document.querySelectorAll('.cbox,.dchk .b,.cbox-row').forEach(function(c){
    c.addEventListener('click',function(e){
      e.stopPropagation();
      (c.classList.contains('b')?c.parentElement:c).classList.toggle('done');
    });
  });
  // tabset: [data-tab] toggles matching [data-panel]
  document.querySelectorAll('[data-tabset]').forEach(function(set){
    set.addEventListener('click',function(e){
      var t=e.target.closest('[data-tab]'); if(!t||!set.contains(t))return;
      var k=t.getAttribute('data-tab');
      set.querySelectorAll('[data-tab]').forEach(function(x){
        if(x.closest('[data-tabset]')!==set)return;
        x.classList.toggle('on',x===t);
      });
      var scope=set.closest('[data-tabscope]');
      if(!scope){ var a=set.parentElement;
        while(a){ var ts=a.querySelector('[data-tabscope]'); if(ts){scope=ts;break;} a=a.parentElement; } }
      scope=scope||document;
      scope.querySelectorAll('[data-panel]').forEach(function(p){
        if(p.closest('[data-tabscope]')!==scope)return;
        p.classList.toggle('on',p.getAttribute('data-panel')===k);
      });
    });
  });
})();
JS;

/* ───────── helpers ───────── */
function navItems($active){
  return [
    ['dashboard','داشبورد','index.html',($active==='dashboard'),'',''],
    ['chat','چت','chat.html',($active==='chat'),'cnt','۱۲'],
    ['projects','پروژه‌ها','projects.html',($active==='projects'),'nd',''],
    ['tasks','وظایف من','tasks.html',($active==='tasks'),'cnt','۸'],
  ];
}

function bnav($active){
  $items=[
    ['dashboard','داشبورد','index.html',''],
    ['chat','چت','chat.html','۵'],
    ['projects','پروژه‌ها','projects.html',''],
    ['tasks','وظایف','tasks.html','۲'],
  ];
  $h='<nav class="bnav">';
  foreach($items as $it){
    [$k,$lab,$href,$bdg]=$it;
    $on=$k===$active?' on':'';
    $b=$bdg?'<span class="bn-badge">'.$bdg.'</span>':'';
    $h.='<a class="'.trim($on).'" href="'.$href.'"><span class="bic">'.ic($k,21).$b.'</span><span class="blab">'.$lab.'</span></a>';
  }
  $on=in_array($active,['more','letters','notes','meetings','crm','monitor','settings'])?' on':'';
  $h.='<button class="'.trim($on).'" data-open="dr-more"><span class="bic">'.ic('grid',21).'</span><span class="blab">بیشتر</span></button>';
  return $h.'</nav>';
}

function topbar($c){
  $left = !empty($c['back'])
    ? '<a class="tb-back" href="'.$c['back'].'">'.ic('back',18).'</a><div class="tb-ttl"><b>'.$c['topTitle'].'</b><span>'.($c['topSub']??'').'</span></div>'
    : '<button class="tb-brand" data-open="dr-account"><span class="tb-logo"></span><span class="tb-name">میزیتو<i class="lt">MZ</i></span></button>';
  $actions = $c['topActions'] ??
     ('<button class="tb-btn" data-open="dr-search">'.ic('search',18).'</button>'
    .'<button class="tb-btn" data-open="dr-notif">'.ic('bell',18).'<span class="tb-badge">۹</span></button>'
    .'<button class="tb-av" data-open="dr-account">ن.ک</button>');
  return '<header class="topbar">'.$left.'<div class="tb-sp"></div>'.$actions.'</header>';
}

function sharedDrawers($active){
  /* more sheet — full module nav */
  $secs=[
    ['میزکار',[
      ['dashboard','داشبورد','index.html',$active==='dashboard','',''],
      ['chat','چت','chat.html',$active==='chat','cnt','۱۲'],
      ['projects','پروژه‌ها','projects.html',$active==='projects','nd',''],
      ['tasks','وظایف من','tasks.html',$active==='tasks','cnt','۸'],
    ]],
    ['رسمی',[
      ['letters','نامه‌ها','letters.html',$active==='letters','cnt','۳'],
      ['meetings','صورتجلسه‌ها','meetings.html',$active==='meetings','',''],
      ['notes','یادداشت‌ها','notes.html',$active==='notes','',''],
    ]],
    ['فروش و مدیریت',[
      ['crm','پروندهٔ مشتریان','crm.html',$active==='crm','',''],
      ['monitor','مانیتورینگ','monitoring.html',$active==='monitor','',''],
    ]],
    ['حساب',[
      ['settings','تنظیمات','settings.html',$active==='settings','',''],
    ]],
  ];
  $nl='';
  foreach($secs as $s){
    $nl.='<div class="navsec"><div class="nl">'.$s[0].'</div>';
    foreach($s[1] as $it){
      [$k,$lab,$href,$on,$ct,$cv]=$it;
      $end=$ct==='cnt'?'<span class="cnt">'.$cv.'</span>':($ct==='nd'?'<span class="nd"></span>':'<span></span>');
      $nl.='<a class="nitem'.($on?' on':'').'" href="'.$href.'">'.ic($k,17).'<span class="nlab">'.$lab.'</span>'.$end.'</a>';
    }
    $nl.='</div>';
  }
  $more='<div class="drawer" id="dr-more"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>همهٔ بخش‌ها</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody"><div class="navlist">'.$nl.'</div></div></div></div>';

  /* account sheet */
  $acc='<div class="drawer" id="dr-account"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div>'
    .'<div class="dhead"><span class="dh-pre">حساب کاربری</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody">'
    .'<div class="arow"><span class="av s40 g">آ.ت</span><div class="ax"><b>آژانس تجریش</b><span>میزکار فعال · پلن پیشرفته</span></div>'.ic('caret',16).'</div>'
    .'<a class="arow"><span class="i">'.ic('workspace',17).'</span><div class="ax"><b>تعویض میزکار</b><span>۳ میزکار دیگر</span></div></a>'
    .'<div class="arow"><span class="av s40">ن.ک</span><div class="ax"><b>نیما کاظمی</b><span>Senior Product Designer · nima@tajrish.co</span></div></div>'
    .'<a class="arow"><span class="i">'.ic('invite',17).'</span><div class="ax"><b>دعوت عضو</b><span>افزودن همکار به میزکار</span></div></a>'
    .'<a class="arow"><span class="i">'.ic('help',17).'</span><div class="ax"><b>راهنما و پشتیبانی</b></div></a>'
    .'<a class="arow" href="profile.html"><span class="i">'.ic('settings',17).'</span><div class="ax"><b>تنظیمات پروفایل</b></div></a>'
    .'<a class="arow danger"><span class="i">'.ic('logout',17).'</span><div class="ax"><b>خروج از حساب</b></div></a>'
    .'</div></div></div>';

  /* notifications side drawer */
  $notif='<div class="drawer" id="dr-notif"><div class="dscrim" data-close></div><div class="dpanel side">'
    .'<div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>پنل زمینه</h3></div>'
    .'<div class="ctx-tabs" data-select><div class="ctx-tab on">اعلان‌ها<span class="cnt">۷</span></div>'
    .'<div class="ctx-tab">نشان‌شده<span class="cnt">۴</span></div><div class="ctx-tab">جزئیات</div></div>'
    .'<div class="dbody">'
    .'<div class="sl">امروز · ۲۶ اردیبهشت</div>'
    .'<div class="notif unread"><span class="nic mention">'.ic('at',13).'</span><div><div class="nt"><b>مریم احمدی</b> شما را در گروه پروژهٔ ملت منشن کرد</div><div class="nm">«@نیما تأیید کن سایز هدر ۹۶px باشه»</div></div><span class="nw">۹:۳۸</span></div>'
    .'<div class="notif unread"><span class="nic task">'.ic('tasks',13).'</span><div><div class="nt">وظیفهٔ <b>ارائهٔ هویت بصری</b> به شما محول شد</div><div class="nm">TASK-۲۰۵۸ · سررسید امروز ۱۴:۰۰</div></div><span class="nw">۹:۱۲</span></div>'
    .'<div class="notif"><span class="nic letter">'.ic('letters',13).'</span><div><div class="nt">نامهٔ <b>۱۴۰۴/۲۳۱</b> از مدیرعامل ثبت شد</div><div class="nm">دبیرخانه · منتظر پاراف شما</div></div><span class="nw">۸:۵۴</span></div>'
    .'<div class="sl">دیروز · ۲۵ اردیبهشت</div>'
    .'<div class="notif"><span class="nic task">'.ic('check',13).'</span><div><div class="nt"><b>علی رحمانی</b> KPI انتقال داده را تکمیل کرد</div><div class="nm">گزارش سالانه نوین</div></div><span class="nw">۱۸:۰۲</span></div>'
    .'<div class="notif"><span class="nic mention">'.ic('calendar',13).'</span><div><div class="nt"><b>سارا فروزان</b> شما را به جلسهٔ هم‌راستاسازی دعوت کرد</div><div class="nm">شنبه ۲۸ اردیبهشت · ۱۰:۰۰</div></div><span class="nw">۱۶:۳۰</span></div>'
    .'<div class="notif"><span class="nic mention">'.ic('tri',13).'</span><div><div class="nt">وظیفهٔ <b>بازنگری wireframe پاسارگاد</b> دارای ۵ روز تأخیر است</div><div class="nm">TASK-۲۰۴۱</div></div><span class="nw">۹:۰۰</span></div>'
    .'<div class="epad"></div></div></div></div>';

  /* global search side drawer */
  $search='<div class="drawer" id="dr-search"><div class="dscrim" data-close></div><div class="dpanel side">'
    .'<div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>جستجوی سراسری</h3></div>'
    .'<div class="dbody">'
    .'<div style="padding:12px 14px;border-bottom:1px solid var(--rule)"><div class="tsearch" style="min-width:0;width:100%">'
    .ic('search',12).'<input placeholder="جستجو در وظایف، پیام‌ها، نامه‌ها، اعضا…" autofocus><span class="kbd">⌘K</span></div></div>'
    .'<div class="toolbar" data-select style="border-bottom:1px solid var(--rule)"><span class="chip on">همه</span>'
    .'<span class="chip">وظایف</span><span class="chip">پیام‌ها</span><span class="chip">نامه‌ها</span><span class="chip">پروژه‌ها</span><span class="chip">اعضا</span></div>'
    .'<div class="sl">جستجوهای اخیر</div>'
    .'<div class="lrow">'.ic('clock',14).'<div class="lx"><div class="l1">spec هدر صفحهٔ اصلی</div></div></div>'
    .'<div class="lrow">'.ic('clock',14).'<div class="lx"><div class="l1">نامهٔ ۱۴۰۴/۲۲۹</div></div></div>'
    .'<div class="lrow">'.ic('clock',14).'<div class="lx"><div class="l1">مریم احمدی</div></div></div>'
    .'<div class="epad"></div></div></div></div>';

  /* generic filter (side) */
  if(!function_exists('cx')){function cx($lab,$on,$cnt,$dot){
    $d=$dot?'<span class="dot '.$dot.'"></span>':'';
    $c=$cnt!==''?'<span class="cc">'.$cnt.'</span>':'';
    return '<div class="ctx-row'.($on?' on':'').'" data-toggle><span class="ck"></span><span class="cl">'.$d.$lab.'</span>'.$c.'</div>';
  }}
  $filter='<div class="drawer" id="dr-filters"><div class="dscrim" data-close></div><div class="dpanel side">'
    .'<div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>فیلترها</h3><button class="btn sm" data-close>بازنشانی</button></div>'
    .'<div class="dbody">'
    .'<div class="ctx-sec"><h5>وضعیت</h5>'.cx('درحال انجام',true,'۴','prog').cx('دارای تأخیر',true,'۲','warn').cx('منتظر تأیید',false,'۱','info').cx('تکمیل‌شده',false,'۳','ok').'</div>'
    .'<div class="ctx-sec"><h5>عضو</h5>'.cx('من (نیما کاظمی)',true,'۸','').cx('مریم احمدی',false,'۵','').cx('علی رحمانی',false,'۴','').cx('سارا فروزان',false,'۳','').'</div>'
    .'<div class="ctx-sec"><h5>برچسب</h5>'.cx('طراحی',false,'','').cx('برند',false,'','').cx('دولاپ',false,'','').cx('QA',false,'','').cx('فوری',true,'','').'</div>'
    .'<div class="ctx-sec"><h5>بازهٔ تاریخ</h5><div class="range-row"><span class="di">۲۶ اردی ۱۴۰۴</span>'.ic('back',12).'<span class="di">۳۰ خرداد ۱۴۰۴</span></div></div>'
    .'<div class="ctx-sec"><h5>گزینه‌ها</h5>'.cx('فقط موارد پین‌شده',false,'','').cx('نمایش آرشیوشده‌ها',false,'','').'</div>'
    .'</div><div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>اعمال فیلتر</button></div></div></div>';

  /* sort (sheet) */
  if(!function_exists('opt')){function opt($lab,$ic,$on){ return '<div class="opt-row'.($on?' on':'').'"><span class="ock"></span>'.($ic?ic($ic,15):'').'<span class="ox">'.$lab.'</span></div>'; }}
  $sort='<div class="drawer" id="dr-sort"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>مرتب‌سازی</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody" data-select>'.opt('سررسید نزدیک‌تر','clock',true).opt('تازه‌ترین','calendar',false)
    .opt('اولویت','tri',false).opt('الفبایی','sort',false).opt('آخرین به‌روزرسانی','edit',false).'</div></div></div>';

  /* group-by (sheet) */
  $groupby='<div class="drawer" id="dr-groupby"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>گروه‌بندی</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody" data-select>'.opt('تاریخ سررسید','calendar',true).opt('پروژه','projects',false)
    .opt('وضعیت','board',false).opt('مسئول','person',false).opt('اولویت','flag',false).opt('بدون گروه‌بندی','close',false).'</div></div></div>';

  /* date range (sheet) */
  $range='<div class="drawer" id="dr-daterange"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>بازهٔ تاریخ</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody"><div class="toolbar wrap" data-select style="border-bottom:1px solid var(--rule-soft)">'
    .'<span class="chip">امروز</span><span class="chip">این هفته</span><span class="chip on">این ماه</span><span class="chip">این فصل</span><span class="chip">امسال</span><span class="chip">سفارشی</span></div>'
    .'<div class="fld"><label>از تاریخ</label><input value="۱ اردیبهشت ۱۴۰۴"></div>'
    .'<div class="fld"><label>تا تاریخ</label><input value="۳۱ اردیبهشت ۱۴۰۴"></div>'
    .'</div><div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>اعمال</button></div></div></div>';

  /* label picker (sheet) */
  $tags=['طراحی','برند','دولاپ','QA','کپی','فوری','مالی','رسمی','عملیات','تحقیق','حقوقی','آموزش'];
  $tg=''; foreach($tags as $i=>$t){ $tg.='<span class="chip'.($i<2?' on':'').'" data-toggle>'.$t.'</span>'; }
  $labels='<div class="drawer" id="dr-labels"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>برچسب‌ها</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody"><div class="toolbar wrap" style="border-bottom:1px solid var(--rule-soft)">'.$tg.'</div>'
    .'<div class="fld"><label>ساخت برچسب جدید</label><input placeholder="نام برچسب…">'
    .'<div class="swrow" style="margin-top:8px"><span class="sw-btn on" style="background:oklch(0.55 0.10 240)"></span>'
    .'<span class="sw-btn" style="background:oklch(0.58 0.10 150)"></span><span class="sw-btn" style="background:oklch(0.62 0.13 28)"></span>'
    .'<span class="sw-btn" style="background:oklch(0.78 0.13 95)"></span><span class="sw-btn" style="background:oklch(0.50 0.10 280)"></span>'
    .'<span class="sw-btn" style="background:oklch(0.55 0.07 230)"></span></div></div>'
    .'</div><div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>اعمال</button></div></div></div>';

  /* member picker (sheet) */
  if(!function_exists('mrow')){function mrow($ini,$nm,$role,$bg,$col,$on){
    return '<div class="ctx-row'.($on?' on':'').'" data-toggle><span class="ck"></span><span class="cl">'
      .'<span class="av r s24" style="background:'.$bg.';color:'.$col.';border-color:transparent">'.$ini.'</span>'
      .'<span><b style="font-weight:500">'.$nm.'</b> <span class="cc">'.$role.'</span></span></span></div>';
  }}
  $members='<div class="drawer" id="dr-members"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>اعضا</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody"><div class="fld" style="border-bottom:1px solid var(--rule)"><input placeholder="جستجوی عضو…"></div>'
    .mrow('ن.ک','نیما کاظمی','شما','var(--accent)','#fff',true)
    .mrow('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',true)
    .mrow('ع.ر','علی رحمانی','توسعهٔ بک‌اند','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',false)
    .mrow('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',false)
    .mrow('ر.ی','رضا یاوری','توسعهٔ فرانت','oklch(0.93 0.03 200)','oklch(0.38 0.10 200)',false)
    .mrow('ن.م','نگار میرزایی','موشن دیزاینر','oklch(0.92 0.04 130)','oklch(0.36 0.10 130)',false)
    .'</div><div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>اعمال</button></div></div></div>';

  /* new task (sheet) */
  $newtask='<div class="drawer" id="dr-newtask"><div class="dscrim" data-close></div><div class="dpanel sheet">'
    .'<div class="dgrab"></div><div class="dhead"><h3>وظیفهٔ جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>'
    .'<div class="dbody">'
    .'<div class="fld"><label>عنوان وظیفه</label><input placeholder="مثلاً: بازبینی صفحهٔ فرود"></div>'
    .'<div class="fld"><label>پروژه</label><input value="بازطراحی سایت ملت" readonly></div>'
    .'<div class="fld"><label>مسئول</label><a data-open="dr-members"><input value="انتخاب مسئول…" readonly style="cursor:pointer"></a></div>'
    .'<div class="fld"><label>سررسید</label><a data-open="dr-daterange"><input value="انتخاب تاریخ…" readonly style="cursor:pointer"></a></div>'
    .'<div class="fld"><label>اولویت</label><span class="seg" data-select><button>بالا</button><button class="on">متوسط</button><button>پایین</button></span></div>'
    .'<div class="fld"><label>برچسب</label><div class="swrow"><span class="chip add" data-open="dr-labels">'.ic('plus',11).' افزودن برچسب</span></div></div>'
    .'<div class="fld"><label>وزن</label><span class="seg" data-select><button class="on">★</button><button>★★</button><button>★★★</button><button>★★★★</button></span></div>'
    .'<div class="fld" style="border-bottom:none"><label>توضیحات</label><textarea placeholder="توضیح کوتاه…"></textarea></div>'
    .'</div><div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت وظیفه</button></div></div></div>';

  return $more.$acc.$notif.$search.$filter.$sort.$groupby.$range.$labels.$members.$newtask;
}

function doc($id,$c){
  global $BASE_CSS,$JS;
  $inner = !empty($c['bare'])
    ? '<main class="screen">'.$c['screen'].'</main>
'.($c['drawers']??'')
    : topbar($c).'
<main class="screen">'.$c['screen'].'</main>
'.bnav($c['active']??'').'
'.sharedDrawers($c['active']??'').'
'.($c['drawers']??'');
  return '<!doctype html>
<html lang="fa" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover,maximum-scale=1">
<meta name="theme-color" content="#000000">
<title>'.$c['title'].' — موبایل</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
'.$BASE_CSS.'
'.($c['css']??'').'
</style>
'.($c['head']??'').'
</head>
<body data-screen-label="'.$c['label'].'">
<div class="app">
'.$inner.'
</div>
<script>'.$JS.'</script>
</body>
</html>';
}
