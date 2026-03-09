<?php
$P['chat'] = [
'title'=>'گفتگوها','label'=>'D.01 Chat / Conversation list','active'=>'chat',
'css'=>'
.cl-h{padding:11px 14px 10px;background:var(--paper);border-bottom:1px solid var(--rule-soft)}
.cl-h .clt{display:flex;justify-content:space-between;align-items:center;margin-bottom:9px}
.cl-h .clt h2{font-size:16px;font-weight:600}
.cl-search{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper-2);padding:6px 10px}
.cl-search input{flex:1;border:none;background:transparent;outline:none;font-size:12px;min-width:0}
.cl-tabs{display:flex;background:var(--paper-2);border-bottom:1px solid var(--rule);position:sticky;top:0;z-index:5}
.cl-tab{flex:1;text-align:center;padding:9px 4px;font-size:12px;color:var(--ink-3);border-inline-start:1px solid var(--rule-soft);position:relative}
.cl-tab:first-child{border-inline-start:none}
.cl-tab.on{background:var(--paper);color:var(--ink);font-weight:500}
.cl-tab.on::after{content:"";position:absolute;inset-inline:0;bottom:-1px;height:2px;background:var(--accent)}
.cl-tab .cnt{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-inline-start:3px}
.conv{display:grid;grid-template-columns:38px 1fr auto;gap:10px;padding:10px 14px;border-bottom:1px solid var(--rule-soft);align-items:center;position:relative}
.conv:active,.conv.active{background:var(--paper-sunk)}
.conv.active::before{content:"";position:absolute;inset-inline-end:0;top:0;bottom:0;width:2px;background:var(--accent)}
.conv .cav{width:38px;height:38px;display:grid;place-items:center;font-weight:600;font-size:12px;position:relative;
  background:var(--paper-sunk);color:var(--ink-2);border:1px solid var(--rule);flex:0 0 auto}
.conv .cav.group{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.conv .cav.channel{background:var(--ink);color:var(--paper);border-color:transparent}
.conv .cav .pin{position:absolute;top:-4px;inset-inline-start:-4px;width:13px;height:13px;background:var(--paper);
  border:1px solid var(--rule);font-size:7px;display:grid;place-items:center;color:var(--ink-3)}
.conv .cav .on{position:absolute;bottom:-2px;inset-inline-end:-2px;width:10px;height:10px;background:var(--ok);border:1.5px solid var(--paper);border-radius:50%}
.conv .cb{min-width:0}
.conv .c1{display:flex;justify-content:space-between;gap:8px;align-items:baseline}
.conv .cnm{font-weight:500;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;flex:1}
.conv .cw{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);white-space:nowrap}
.conv.unread .cw{color:var(--accent-ink);font-weight:500}
.conv .c2{display:flex;gap:6px;align-items:center;font-size:11.5px;color:var(--ink-3);min-width:0;margin-top:2px}
.conv .cp{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;flex:1}
.conv.unread .cp{color:var(--ink)}
.conv .typing{color:var(--accent);font-style:italic}
.conv .me{color:var(--ink-4)}
.conv .ck{width:13px;height:13px;color:var(--ink-4)}
.conv .ck.read{color:var(--accent)}
.conv .cm{width:12px;height:12px;color:var(--ink-4)}
.conv .cbadge{background:var(--accent);color:#fff;font-family:var(--mono);font-size:9.5px;padding:1px 6px;min-width:17px;text-align:center;font-weight:500;flex:0 0 auto}
.nc-field{padding:11px 14px;border-bottom:1px solid var(--rule-soft)}
.nc-field label{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);display:block;margin-bottom:6px}
.nc-field input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px 10px;font-size:13px;outline:none}
',
'screen'=>'
<div class="cl-h">
  <div class="clt"><h2>گفتگوها</h2><button class="bicon sm" data-open="dr-newchat">'.ic('plus',14).'</button></div>
  <div class="cl-search">'.ic('search',12).'<input placeholder="جستجو در گفتگوها…"></div>
</div>
<div class="cl-tabs" data-select>
  <div class="cl-tab on">همه<span class="cnt">۱۲</span></div>
  <div class="cl-tab">گروه‌ها<span class="cnt">۵</span></div>
  <div class="cl-tab">شخصی<span class="cnt">۷</span></div>
</div>

<div class="sl">پین‌شده · ۳</div>
<a class="conv active unread" href="chat-conversation.html">
  <span class="cav group">مل<span class="pin">★</span></span>
  <div class="cb"><div class="c1"><span class="cnm">گروه پروژهٔ بازطراحی سایت ملت</span><span class="cw">۹:۴۸</span></div>
    <div class="c2"><span class="cp typing">مریم احمدی در حال نوشتن…</span></div></div>
  <span class="cbadge">۴</span>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav" style="background:oklch(0.88 0.05 60);color:oklch(0.38 0.12 60);border-color:transparent">د.م<span class="pin">★</span></span>
  <div class="cb"><div class="c1"><span class="cnm">دستیار میزیتو</span><span class="cw">۸:۲۰</span></div>
    <div class="c2"><span class="cp">یادآوری: ۲ وظیفه دارای تأخیر</span></div></div>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav group" style="background:oklch(0.92 0.04 30);color:oklch(0.40 0.12 30)">پا<span class="pin">★</span></span>
  <div class="cb"><div class="c1"><span class="cnm">گروه پروژهٔ پاسارگاد</span><span class="cw">دیروز</span></div>
    <div class="c2"><span class="me">شما:</span><span class="cp">فایل final-spec.pdf را…</span>'.ic('check',13).'</div></div>
</a>

<div class="sl">امروز · ۲۶ اردیبهشت</div>
<a class="conv unread" href="chat-conversation.html">
  <span class="cav" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:transparent">م.ا<span class="on"></span></span>
  <div class="cb"><div class="c1"><span class="cnm">مریم احمدی</span><span class="cw">۹:۳۸</span></div>
    <div class="c2"><span class="cp">@نیما تأیید کن که سایز هدر ۹۶px باشه</span></div></div>
  <span class="cbadge">۲</span>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav channel">اع</span>
  <div class="cb"><div class="c1"><span class="cnm">کانال اعلانات مدیریت</span><span class="cw">۸:۰۰</span></div>
    <div class="c2"><span class="cp">برنامهٔ تعطیلات نیمهٔ خرداد ابلاغ شد</span><svg class="cm i" width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M3 6v4l3 1v-6zM6 5l4-3v12l-4-3M12 6l2 2-2 2"/></svg></div></div>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30);border-color:transparent">ع.ر<span class="on"></span></span>
  <div class="cb"><div class="c1"><span class="cnm">علی رحمانی</span><span class="cw">۷:۴۵</span></div>
    <div class="c2"><span class="cp">صبح‌بخیر. نتیجهٔ بررسی API…</span><svg class="ck read i" width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 8.5l3 3 7-8M9 11l2-2"/></svg></div></div>
</a>

<div class="sl">دیروز · ۲۵ اردیبهشت</div>
<a class="conv" href="chat-conversation.html">
  <span class="cav group" style="background:oklch(0.93 0.04 200);color:oklch(0.38 0.10 200)">طر</span>
  <div class="cb"><div class="c1"><span class="cnm">گروه طراحی — تجریش</span><span class="cw">۱۸:۲۰</span></div>
    <div class="c2"><span class="cp">نگار: ادیت ویدیو آماده شد 🎬</span></div></div>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280);border-color:transparent">س.ف<span class="on"></span></span>
  <div class="cb"><div class="c1"><span class="cnm">سارا فروزان</span><span class="cw">دیروز</span></div>
    <div class="c2"><span class="me">شما:</span><span class="cp">ممنون! فردا check می‌کنم</span><svg class="ck i" width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 8.5l3 3 7-8"/></svg></div></div>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200);border-color:transparent">ر.ی</span>
  <div class="cb"><div class="c1"><span class="cnm">رضا یاوری</span><span class="cw">دیروز</span></div>
    <div class="c2">'.ic('mic',12).'<span class="cp">پیام صوتی · ۰:۲۷</span></div></div>
</a>
<a class="conv" href="chat-conversation.html">
  <span class="cav channel" style="background:var(--accent)">دب</span>
  <div class="cb"><div class="c1"><span class="cnm">دبیرخانه — دفتر مدیریت</span><span class="cw">۱۲ اردی</span></div>
    <div class="c2"><span class="cp">نامهٔ ۱۴۰۴/۲۲۸ صادر شد</span></div></div>
</a>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-newchat"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><h3>گفتگوی جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="toolbar wrap" data-select style="border-bottom:1px solid var(--rule)">
      <span class="chip on">'.ic('users',11).' گروه — دوطرفه</span>
      <span class="chip">'.ic('poll',11).' کانال — پخش یک‌طرفه</span>
      <span class="chip">'.ic('person',11).' گفتگوی شخصی</span>
    </div>
    <div class="nc-field"><label>عنوان</label><input placeholder="مثلاً: گروه پروژهٔ ملت"></div>
    <div class="nc-field"><label>آیکون و رنگ</label>
      <div style="display:flex;gap:7px"><span class="av s28" style="background:var(--accent-soft);color:var(--accent-ink);border-color:transparent">مل</span>
      <span class="av s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:transparent">طر</span>
      <span class="av s28" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200);border-color:transparent">پا</span>
      <span class="av s28">'.ic('plus',13).'</span></div></div>
    <div class="nc-field"><label>افزودن اعضا</label>
      <div style="display:flex;gap:6px;flex-wrap:wrap"><span class="pill">مریم احمدی ×</span><span class="pill">علی رحمانی ×</span><span class="chip add">'.ic('plus',11).' عضو</span></div></div>
    <div style="padding:12px 14px"><button class="btn primary block">ایجاد گفتگو</button></div>
  </div>
</div></div>
',
];
