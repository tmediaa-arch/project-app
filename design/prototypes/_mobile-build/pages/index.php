<?php
$P['index'] = [
'title'=>'داشبورد','label'=>'C.01 Dashboard','active'=>'dashboard',
'css'=>'
.greet{padding:14px 14px 12px;border-bottom:1px solid var(--rule);background:var(--paper)}
.greet .gm{display:flex;gap:7px;flex-wrap:wrap;font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.03em}
.greet .gm b{color:var(--ink-2)}
.greet h1{font-size:20px;font-weight:600;margin:9px 0 0;letter-spacing:-.01em}
.greet h1 .d{color:var(--ink-3);font-weight:400;font-size:13px}
.greet .stamp{display:flex;align-items:baseline;gap:7px;margin-top:7px;font-family:var(--mono);color:var(--ink-3);font-size:10px}
.greet .stamp b{font-size:16px;color:var(--ink);font-weight:500}
.stats.g2{grid-template-columns:1fr 1fr}
.stats.g2 .st:nth-child(odd){border-inline-start:none}
.stats.g2 .st:nth-child(n+3){border-top:1px solid var(--rule)}
.st .sbar{margin-top:8px}
.task{display:flex;border-bottom:1px solid var(--rule-soft);position:relative}
.task:last-child{border-bottom:none}
.task:active{background:var(--paper-2)}
.task .pri{width:3px;flex:0 0 auto;background:var(--ink-4)}
.task.p1 .pri{background:var(--warn)}.task.p2 .pri{background:var(--today)}.task.p3 .pri{background:var(--accent)}
.task.urgent{background:linear-gradient(90deg,var(--warn-soft),transparent 70%)}
.task .tin{display:flex;gap:10px;padding:10px 11px;flex:1;align-items:flex-start;min-width:0}
.task .tb{flex:1;min-width:0}
.task .tt{font-size:12.5px;font-weight:500;line-height:1.5}
.task.done .tt{color:var(--ink-3);text-decoration:line-through}
.task .tm{display:flex;gap:7px;margin-top:5px;font-family:var(--mono);font-size:9px;color:var(--ink-3);flex-wrap:wrap;align-items:center}
.task .tm .pj{color:var(--ink-2)}
.task .tr2{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex:0 0 auto}
.task .tmore{width:32px;height:32px;display:grid;place-items:center;border:1px solid var(--rule);color:var(--ink-3)}
.lt-row{display:flex;gap:10px;padding:10px 12px;border-bottom:1px solid var(--rule-soft);align-items:flex-start}
.lt-row:last-child{border-bottom:none}
.lt-row .lb{flex:1;min-width:0}
.lt-row .lf{font-size:11px;color:var(--ink-3);display:flex;gap:5px}
.lt-row .lf .num{font-family:var(--mono);color:var(--ink-4);margin-inline-start:auto}
.lt-row .ls{font-size:12.5px;font-weight:500;margin-top:2px;line-height:1.45;display:flex;gap:6px;align-items:baseline}
.lt-row.unread .ls::before{content:"";width:6px;height:6px;background:var(--accent);flex:0 0 auto;align-self:center}
.lt-row.read .ls{font-weight:400;color:var(--ink-2)}
.lt-row .lt2{font-family:var(--mono);font-size:9px;color:var(--ink-4);text-align:end;flex:0 0 auto}
.pr-row{padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.pr-row:last-child{border-bottom:none}
.pr-top{display:flex;gap:9px;align-items:flex-start}
.pr-top .ptag{width:4px;align-self:stretch;min-height:32px;flex:0 0 auto}
.pr-top .pn{font-size:13px;font-weight:600;flex:1}
.pr-meta{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin:3px 0 0;display:flex;gap:8px;flex-wrap:wrap}
.pr-row .pb-row{display:flex;align-items:center;gap:9px;margin-top:9px}
.pr-row .pct{font-family:var(--mono);font-size:11px;font-weight:500;width:30px;text-align:end;flex:0 0 auto}
.col-strip{display:flex;gap:0;overflow-x:auto;border-bottom:1px solid var(--rule-soft)}
.col-cell{flex:0 0 auto;width:120px;padding:11px 11px;border-inline-start:1px solid var(--rule-soft);display:flex;flex-direction:column;gap:7px}
.col-cell:first-child{border-inline-start:none}
.col-cell .cn{font-size:11.5px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.col-cell .cl{font-family:var(--mono);font-size:9px;color:var(--ink-3);line-height:1.5}
.bm-row{display:flex;gap:10px;padding:10px 12px;border-bottom:1px solid var(--rule-soft);align-items:center}
.bm-row:last-child{border-bottom:none}
.bm-row:active{background:var(--paper-2)}
.bm-ic{width:28px;height:28px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.bm-ic.task{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.bm-ic.letter{background:var(--ok-soft);color:oklch(0.42 0.10 150);border-color:transparent}
.bm-ic.chat{background:var(--warn-soft);color:var(--warn);border-color:transparent}
.bm-x{flex:1;min-width:0}
.bm-t{font-size:12.5px;font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.bm-m{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.bm-star{color:var(--today);flex:0 0 auto}
',
'screen'=>'
<div class="greet">
  <div class="gm"><span>پنج‌شنبه</span><span>·</span><b>۲۶ اردیبهشت ۱۴۰۴</b><span>·</span><span>هفتهٔ ۹ از ۵۲</span><span>·</span><span>۳ روز تا پایان sprint</span></div>
  <h1>صبح‌بخیر، نیما <span class="d">— امروز ۴ وظیفه روی توست.</span></h1>
  <div class="stamp"><b>۰۹:۴۲</b><span>تهران · UTC+3:30</span></div>
</div>

<div class="stats g2">
  <div class="st"><div class="k">امروز · کارهای من</div><div class="v">۴ / ۸</div><div class="dl">▲ ۲ تکمیل دیروز</div><div class="bar sbar"><i style="width:50%"></i></div></div>
  <div class="st warn"><div class="k">دارای تأخیر</div><div class="v">۲</div><div class="dl">طولانی‌ترین · ۵ روز</div><div class="bar sbar"><i class="warn" style="width:25%"></i></div></div>
  <div class="st"><div class="k">پیام‌های بازنشده</div><div class="v">۱۷</div><div class="dl">۵ منشن · ۳ گفتگو</div><div class="bar sbar"><i style="width:68%"></i></div></div>
  <div class="st"><div class="k">نامهٔ منتظر پاراف</div><div class="v">۳</div><div class="dl">۱ فوری از مدیرعامل</div><div class="bar sbar"><i style="width:18%"></i></div></div>
</div>

<div class="card" style="margin:12px 0 0;border-inline:none">
  <div class="card-h"><h3>کارهای من</h3><span class="mono" style="font-size:10px;color:var(--ink-3)">۸ مورد · ۴ تکمیل</span></div>
  <div class="toolbar" data-select style="padding:8px 12px"><span class="chip on">امروز</span><span class="chip">این هفته</span><span class="chip">همه</span>
    <span class="tb-sp" style="flex:1"></span><a class="btn sm primary" href="tasks.html">'.ic('plus',11).'وظیفه</a></div>
  <div data-href="tasks.html" class="task p1 urgent">
    <div class="pri"></div>
    <div class="tin"><span class="cbox"></span><div class="tb"><div class="tt">بازنگری wireframe جریان onboarding اپ پاسارگاد</div>
      <div class="tm"><span>#TASK-۲۰۴۱</span><span class="pj">· اپ بانکی پاسارگاد</span></div></div>
      <div class="tr2"><span class="pill late"><span class="d"></span>۵ روز تأخیر</span><div class="stack"><span class="av s20 r" style="background:var(--accent);color:#fff">ن.ک</span><span class="av s20 r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div></div></div>
  </div>
  <div data-href="tasks.html" class="task p2">
    <div class="pri"></div>
    <div class="tin"><span class="cbox"></span><div class="tb"><div class="tt">ارائهٔ نسخهٔ نهایی هویت بصری به تیم بازاریابی ملت</div>
      <div class="tm"><span>#TASK-۲۰۵۸</span><span class="pj">· بازطراحی سایت ملت</span><span>· امروز ۱۴:۰۰</span></div></div>
      <div class="tr2"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av s20 r" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span></div></div></div>
  </div>
  <div data-href="tasks.html" class="task p3">
    <div class="pri"></div>
    <div class="tin"><span class="cbox"></span><div class="tb"><div class="tt">ریویوی لایه‌بندی فیگمای کمپین تابستان</div>
      <div class="tm"><span>#TASK-۲۰۶۲</span><span class="pj">· کمپین ایرانسل</span><span>· امروز ۱۶:۳۰</span></div></div>
      <div class="tr2"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av s20 r" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span><span class="av s20 r" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><span class="av s20 r">+۲</span></div></div></div>
  </div>
  <div data-href="tasks.html" class="task p3">
    <div class="pri"></div>
    <div class="tin"><span class="cbox"></span><div class="tb"><div class="tt">تأیید چک‌لیست دسترس‌پذیری WCAG AA</div>
      <div class="tm"><span>#TASK-۲۰۸۲</span><span class="pj">· بازطراحی سایت ملت</span><span>· امروز</span></div></div>
      <div class="tr2"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button></div></div>
  </div>
  <div data-href="tasks.html" class="task done">
    <div class="pri"></div>
    <div class="tin"><span class="cbox done"></span><div class="tb"><div class="tt">آپلود نسخهٔ ۲.۳ موکاپ‌ها در بُرد پروژه</div>
      <div class="tm"><span>#TASK-۲۰۲۹</span><span class="pj">· بازطراحی سایت ملت</span></div></div>
      <div class="tr2"><span class="pill done"><span class="d"></span>تکمیل ۹:۲۰</span></div></div>
  </div>
  <div data-href="tasks.html" class="task done">
    <div class="pri"></div>
    <div class="tin"><span class="cbox done"></span><div class="tb"><div class="tt">تنظیم repo و کنترل دسترسی تیم</div>
      <div class="tm"><span>#TASK-۲۰۲۲</span><span class="pj">· توسعهٔ فرانت</span></div></div>
      <div class="tr2"><span class="pill done"><span class="d"></span>تکمیل دیروز</span></div></div>
  </div>
</div>

<div class="card" style="margin:0;border-inline:none;border-top:none">
  <div class="card-h"><h3>نشان‌شده‌ها</h3><span class="mono" style="font-size:10px;color:var(--ink-3)">۳ مورد</span></div>
  <div class="bm-row" data-href="tasks.html"><span class="bm-ic task">'.ic('tasks',13).'</span>
    <div class="bm-x"><div class="bm-t">نهایی‌سازی spec هدر صفحهٔ اصلی</div><div class="bm-m">وظیفه · بازطراحی سایت ملت</div></div>
    <span class="bm-star">'.ic('star',14).'</span></div>
  <div class="bm-row" data-href="letters.html"><span class="bm-ic letter">'.ic('letters',13).'</span>
    <div class="bm-x"><div class="bm-t">درخواست بازبینی بودجهٔ فصلی Q۳</div><div class="bm-m">نامه · ۱۴۰۴/۲۲۹</div></div>
    <span class="bm-star">'.ic('star',14).'</span></div>
  <div class="bm-row" data-href="chat-conversation.html"><span class="bm-ic chat">'.ic('chat',13).'</span>
    <div class="bm-x"><div class="bm-t">«سایز هدر ۹۶px تأیید شد»</div><div class="bm-m">پیام چت · گروه پروژهٔ ملت</div></div>
    <span class="bm-star">'.ic('star',14).'</span></div>
</div>

<div class="card" style="margin:0;border-inline:none;border-top:none">
  <div class="card-h"><h3>آخرین نامه‌ها</h3><a class="lk mono" href="letters.html" style="font-size:10.5px;color:var(--ink-3)">مشاهدهٔ همه ←</a></div>
  <div data-href="letters.html" class="lt-row unread"><span class="av s28">م.ع</span><div class="lb"><div class="lf"><span>مهندس عابدی · مدیرعامل</span><span class="num">۱۴۰۴/۲۳۱</span></div><div class="ls">درخواست بازبینی بودجهٔ فصلی Q۳</div></div><div class="lt2">۹:۱۰</div></div>
  <div data-href="letters.html" class="lt-row unread"><span class="av s28" style="background:var(--ink);color:var(--paper);border-color:transparent">دب</span><div class="lb"><div class="lf"><span>دبیرخانه · صادره</span><span class="num">۱۴۰۴/۲۳۰</span></div><div class="ls">ابلاغ صورت‌جلسهٔ کمیتهٔ کیفیت</div></div><div class="lt2">دیروز</div></div>
  <div data-href="letters.html" class="lt-row unread"><span class="av s28" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><div class="lb"><div class="lf"><span>سارا فروزان · سرپرست برند</span><span class="num">۱۴۰۴/۲۲۷</span></div><div class="ls">تحویل assetهای نهایی هویت بصری</div></div><div class="lt2">دیروز</div></div>
  <div data-href="letters.html" class="lt-row read"><span class="av s28" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><div class="lb"><div class="lf"><span>رضا یاوری · توسعهٔ فرانت</span><span class="num">۱۴۰۴/۲۲۲</span></div><div class="ls">گزارش بررسی API انتقال داده</div></div><div class="lt2">۲۴ ارد</div></div>
  <div data-href="letters.html" class="lt-row read"><span class="av s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div class="lb"><div class="lf"><span>مریم احمدی · سرپرست پروژه</span><span class="num">۱۴۰۴/۲۱۹</span></div><div class="ls">جمع‌بندی مصوبات جلسهٔ هفتگی</div></div><div class="lt2">۲۲ ارد</div></div>
</div>

<div class="card" style="margin:0;border-inline:none;border-top:none">
  <div class="card-h"><h3>وضعیت پروژه‌های فعال</h3><span class="mono" style="font-size:10px;color:var(--ink-3)">۴ پروژه · مدیر</span></div>
  <div class="toolbar" data-select style="padding:8px 12px"><span class="chip on">پروژه‌های من</span><span class="chip">کل میزکار</span></div>
  <div class="pr-row" data-href="projects.html">
    <div class="pr-top"><span class="ptag" style="background:oklch(0.55 0.10 240)"></span><span class="pn">بازطراحی سایت ملت</span><span class="pill prog"><span class="d"></span>درحال انجام</span></div>
    <div class="pr-meta"><span>کارفرما · بانک ملت</span><span>سررسید · ۱۴ خرداد</span><span>۱۸ وظیفه</span></div>
    <div class="pb-row"><div class="bar" style="flex:1"><i style="width:68%"></i><span class="today-mark" style="inset-inline-start:72%"></span></div><span class="pct">۶۸٪</span></div>
  </div>
  <div class="pr-row" data-href="projects.html">
    <div class="pr-top"><span class="ptag" style="background:oklch(0.62 0.13 28)"></span><span class="pn">اپ بانکی پاسارگاد</span><span class="pill late"><span class="d"></span>۲ معوق</span></div>
    <div class="pr-meta"><span>کارفرما · بانک پاسارگاد</span><span>سررسید · ۸ خرداد</span><span>۱۴ وظیفه</span></div>
    <div class="pb-row"><div class="bar" style="flex:1"><i class="warn" style="width:51%"></i><span class="today-mark" style="inset-inline-start:62%"></span></div><span class="pct" style="color:var(--warn)">۵۱٪</span></div>
  </div>
  <div class="pr-row" data-href="projects.html">
    <div class="pr-top"><span class="ptag" style="background:oklch(0.60 0.10 130)"></span><span class="pn">کمپین تابستان ایرانسل</span><span class="pill prog"><span class="d"></span>درحال انجام</span></div>
    <div class="pr-meta"><span>کارفرما · ایرانسل</span><span>سررسید · ۲۲ خرداد</span><span>۲۲ وظیفه</span></div>
    <div class="pb-row"><div class="bar" style="flex:1"><i style="width:34%"></i><span class="today-mark" style="inset-inline-start:28%"></span></div><span class="pct">۳۴٪</span></div>
  </div>
  <div class="pr-row" data-href="projects.html">
    <div class="pr-top"><span class="ptag" style="background:oklch(0.55 0.07 230)"></span><span class="pn">گزارش سالانه نوین</span><span class="pill wait"><span class="d"></span>منتظر تأیید</span></div>
    <div class="pr-meta"><span>کارفرما · بانک خاورمیانه</span><span>سررسید · ۳۰ خرداد</span><span>۹ وظیفه</span></div>
    <div class="pb-row"><div class="bar" style="flex:1"><i class="info" style="width:89%"></i><span class="today-mark" style="inset-inline-start:78%"></span></div><span class="pct">۸۹٪</span></div>
  </div>
</div>

<div class="card" style="margin:0 0 0;border-inline:none;border-top:none;border-bottom:none">
  <div class="card-h"><h3>همکاران · آخرین فعالیت</h3><a class="lk mono" href="#" style="font-size:10.5px;color:var(--ink-3)">همهٔ اعضا ←</a></div>
  <div class="col-strip">
    <div class="col-cell"><span class="av s28 r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا<span class="pres"></span></span><div class="cn">مریم احمدی</div><div class="cl">گزارش هفتهٔ ۸<br>۹:۱۲</div></div>
    <div class="col-cell"><span class="av s28 r" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر<span class="pres"></span></span><div class="cn">علی رحمانی</div><div class="cl">API انتقال داده<br>۸:۵۴</div></div>
    <div class="col-cell"><span class="av s28 r" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف<span class="pres"></span></span><div class="cn">سارا فروزان</div><div class="cl">آپلود posterها<br>۸:۳۸</div></div>
    <div class="col-cell"><span class="av s28 r" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی<span class="pres away"></span></span><div class="cn">رضا یاوری</div><div class="cl">برای ساعتی نیست</div></div>
    <div class="col-cell"><span class="av s28 r" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م<span class="pres"></span></span><div class="cn">نگار میرزایی</div><div class="cl">ادیت ویدیو<br>دیروز</div></div>
  </div>
</div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-taskmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><span class="dh-pre">#TASK-۲۰۵۸ · وظیفه</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('edit',17).'</span><div class="ax"><b>ویرایش وظیفه</b></div><span class="mono" style="font-size:10px;color:var(--ink-4)">E</span></a>
    <a class="arow"><span class="i">'.ic('reassign',17).'</span><div class="ax"><b>تخصیص مجدد</b></div></a>
    <a class="arow"><span class="i">'.ic('calendar',17).'</span><div class="ax"><b>تغییر سررسید</b></div></a>
    <a class="arow"><span class="i">'.ic('target',17).'</span><div class="ax"><b>تغییر برچسب و رنگ</b></div></a>
    <a class="arow"><span class="i">'.ic('star',17).'</span><div class="ax"><b>نشان‌کردن</b></div><span class="mono" style="font-size:10px;color:var(--ink-4)">B</span></a>
    <a class="arow"><span class="i">'.ic('link',17).'</span><div class="ax"><b>کپی لینک وظیفه</b></div></a>
    <a class="arow"><span class="i">'.ic('copy',17).'</span><div class="ax"><b>کپی به پروژهٔ دیگر</b></div></a>
    <a class="arow danger"><span class="i">'.ic('archive',17).'</span><div class="ax"><b>آرشیو وظیفه</b></div></a>
  </div>
</div></div>
',
];
