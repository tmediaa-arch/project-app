<?php
$ring = function($pct,$txt,$cls=''){
  $c=2*M_PI*15; $off=$c*(1-$pct/100);
  return '<svg class="ring '.$cls.'" width="38" height="38" viewBox="0 0 38 38">'
    .'<circle class="bg" cx="19" cy="19" r="15" fill="none" stroke-width="3"/>'
    .'<circle class="fg" cx="19" cy="19" r="15" fill="none" stroke-width="3" stroke-linecap="round" '
    .'stroke-dasharray="'.round($c,1).'" stroke-dashoffset="'.round($off,1).'" transform="rotate(-90 19 19)"/>'
    .'<text x="19" y="23" text-anchor="middle" font-size="9.5">'.$txt.'</text></svg>';
};
$P['tasks'] = [
'title'=>'کارتابل وظایف','label'=>'F.01 Tasks / My cartable','active'=>'tasks',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:21px;font-weight:600;margin:7px 0 0;letter-spacing:-.01em}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:5px}
.page-h .sub b{color:var(--ink-2);font-weight:600}
.page-h .pacts{display:flex;gap:7px;padding:11px 0;overflow-x:auto}
.subtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);overflow-x:auto}
.subtab{padding:9px 13px;font-size:12.5px;color:var(--ink-2);border-bottom:2px solid transparent;
  display:flex;align-items:center;gap:6px;white-space:nowrap;flex:0 0 auto}
.subtab .i{width:13px;height:13px}
.subtab .cnt{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.subtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.stats.g2{grid-template-columns:1fr 1fr}
.stats.g2 .st:nth-child(odd){border-inline-start:none}
.stats.g2 .st:nth-child(n+3){border-top:1px solid var(--rule)}
.stats .st{display:flex;gap:10px;align-items:center}
.stats .st .stx{flex:1}
.ring .bg{stroke:var(--paper-sunk)}
.ring .fg{stroke:var(--accent)}
.ring.warn .fg{stroke:var(--warn)}.ring.ok .fg{stroke:var(--ok)}
.ring text{fill:var(--ink);font-family:var(--mono)}
.gh{position:sticky;top:0;z-index:4;display:flex;align-items:baseline;gap:8px;padding:9px 14px;
  background:var(--paper-2);border-top:1px solid var(--rule);border-bottom:1px solid var(--rule)}
.gh h2{font-size:13px;font-weight:600}
.gh.urgent h2{color:var(--warn)}
.gh .gc{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.gh .gm{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-inline-start:auto}
.tr{display:flex;border-bottom:1px solid var(--rule-soft);position:relative;background:var(--paper)}
.tr:active{background:var(--paper-2)}
.tr .pri{width:3px;flex:0 0 auto;background:var(--ink-4)}
.tr.p-high .pri{background:var(--warn)}.tr.p-mid .pri{background:var(--today)}.tr.p-low .pri{background:var(--accent)}
.tr.urgent{background:linear-gradient(90deg,var(--warn-soft),transparent 65%)}
.tr.active{background:var(--accent-soft)}
.tr .trin{flex:1;display:flex;gap:9px;padding:10px 11px;align-items:flex-start;min-width:0}
.tr .sel{width:13px;height:13px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;margin-top:2px}
.tr .sel.on{background:var(--ink);border-color:var(--ink)}
.tr .tbody{flex:1;min-width:0}
.tr .tt{font-size:12.5px;font-weight:500;line-height:1.5}
.tr.done .tt{color:var(--ink-3);text-decoration:line-through}
.tr .tmeta{display:flex;gap:6px;flex-wrap:wrap;align-items:center;margin-top:5px;font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.tr .tmeta .id{color:var(--ink-4)}
.tr .pjt{display:inline-flex;align-items:center;gap:4px;color:var(--ink-2)}
.tr .pjt i{width:7px;height:7px}
.tr .tdue{display:flex;align-items:center;gap:5px;margin-top:6px;font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.tr .tdue.late{color:var(--warn);font-weight:500}
.tr .tright{display:flex;flex-direction:column;align-items:flex-end;gap:7px;flex:0 0 auto;padding-top:1px}
.tr .tmore{width:24px;height:24px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.quick-add{display:flex;align-items:center;gap:9px;padding:9px 14px;border-bottom:1px solid var(--rule-soft);
  color:var(--ink-3);font-size:12px;background:var(--paper)}
.quick-add .qk{font-family:var(--mono);font-size:9px;color:var(--ink-4);border:1px solid var(--rule);padding:0 4px;margin-inline-start:auto}
',
'screen'=>'
<div class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>وظایف</span></div>
  <h1>کارتابل وظایف</h1>
  <div class="sub">کارهای محول‌شده به <b>نیما کاظمی</b> در همهٔ پروژه‌ها · امروز <b>۲۶ اردیبهشت ۱۴۰۴</b></div>
  <div class="pacts">
    <button class="btn" data-href="calendar.html">'.ic('calendar',12).'نمای تقویم</button>
    <button class="btn" data-open="dr-sort">'.ic('sort',12).'مرتب‌سازی: <b style="font-weight:600">سررسید</b></button>
    <button class="btn primary" data-open="dr-newtask">'.ic('plus',12).'وظیفهٔ جدید</button>
  </div>
</div>
<div class="subtabs" data-select>
  <div class="subtab on">'.ic('tasks',13).'کارهای من<span class="cnt">۸</span></div>
  <a class="subtab" href="calendar.html">'.ic('calendar',13).'تقویم</a>
  <div class="subtab">'.ic('person',13).'پیگیری از دیگران<span class="cnt">۵</span></div>
  <div class="subtab">'.ic('check',13).'انجام‌شدهٔ روزانه<span class="cnt">۳</span></div>
</div>
<div class="stats g2">
  <div class="st warn"><div class="stx"><div class="k">دارای تأخیر</div><div class="v">۲</div><div class="dl">طولانی‌ترین · ۵ روز</div></div>'.$ring(100,'۲','warn').'</div>
  <div class="st"><div class="stx"><div class="k">امروز</div><div class="v">۴</div><div class="dl">۱ تکمیل · ۳ باقی</div></div>'.$ring(25,'۲۵٪').'</div>
  <div class="st"><div class="stx"><div class="k">این هفته</div><div class="v">۹</div><div class="dl">۲۷٪ ظرفیت پر</div></div>'.$ring(27,'۹').'</div>
  <div class="st ok"><div class="stx"><div class="k">تکمیل ۷ روز</div><div class="v">۱۷</div><div class="dl">▲ ۲ نسبت به هفتهٔ قبل</div></div>'.$ring(78,'۷۸٪','ok').'</div>
</div>
<div class="toolbar">
  <div class="tsearch">'.ic('search',12).'<input placeholder="جستجو در عنوان، توضیح، برچسب…"></div>
  <span class="tdiv"></span>
  <button class="chip on" data-open="dr-filters">'.ic('sort',11).'پروژه: <b>همه</b></button>
  <button class="chip" data-open="dr-labels">'.ic('target',11).'برچسب</button>
  <button class="chip" data-open="dr-filters">'.ic('tri',11).'اولویت</button>
  <button class="chip" data-open="dr-daterange">'.ic('calendar',11).'بازه</button>
</div>
<div class="toolbar" data-select style="background:var(--paper-2)">
  <span class="mono" style="font-size:9.5px;color:var(--ink-3)">گروه‌بندی</span>
  <span class="seg"><button class="on">تاریخ</button><button>پروژه</button><button>وضعیت</button><button>بدون</button></span>
</div>

<div class="gh urgent"><h2>▲ دارای تأخیر</h2><span class="gc">۲ وظیفه</span><span class="gm">طولانی‌ترین · ۵ روز</span></div>
<div class="tr p-high urgent active" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">بازنگری wireframe جریان onboarding اپ پاسارگاد</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۴۱</span><span class="pjt"><i style="background:var(--warn)"></i>اپ بانکی پاسارگاد</span><span class="tag dz">طراحی</span><span>۲ از ۸ چک‌لیست</span><span>'.ic('chat',10).'۱۲</span><span>'.ic('attach',10).'۴</span><span>★★★★ وزن ۸</span></div>
      <div class="tdue late">'.ic('tri',11).'سررسید ۲۱ اردی · ۵ روز گذشته</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22 g">ن.ک</span><span class="av r s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div></div>
  </div>
</div>
<div class="tr p-high urgent" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">ارسال فاکتور فروردین به واحد مالی کارفرما</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۳۳</span><span class="pjt"><i style="background:oklch(0.60 0.10 130)"></i>کمپین ایرانسل</span><span class="tag">مالی</span><span class="tag urgent">۳ روز تأخیر</span></div>
      <div class="tdue late">'.ic('tri',11).'سررسید ۲۳ اردی · ۳ روز گذشته</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22 g">ن.ک</span></div></div>
  </div>
</div>

<div class="gh"><h2>امروز</h2><span class="gc">۴ وظیفه · ۱ تکمیل</span><span class="gm">پنج‌شنبه ۲۶ اردیبهشت</span></div>
<div class="quick-add" data-open="dr-newtask">'.ic('plus',13).'<span>افزودن وظیفهٔ سریع برای امروز…</span><span class="qk">⌘ N</span></div>
<div class="tr p-mid" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">ارائهٔ نسخهٔ نهایی هویت بصری به تیم بازاریابی ملت</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۵۸</span><span class="pjt"><i style="background:oklch(0.55 0.10 240)"></i>بازطراحی سایت ملت</span><span class="tag dz">طراحی</span><span class="tag brand">برند</span><span>۳ از ۵ چک‌لیست</span><span>'.ic('chat',10).'۷</span><span>★★★ وزن ۵</span></div>
      <div class="tdue">'.ic('clock',11).'امروز · ۱۴:۰۰</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span class="av r s22 g">ن.ک</span></div></div>
  </div>
</div>
<div class="tr p-mid" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">ریویوی لایه‌بندی فیگمای کمپین تابستان</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۶۲</span><span class="pjt"><i style="background:oklch(0.60 0.10 130)"></i>کمپین ایرانسل</span><span class="tag dz">طراحی</span><span>'.ic('chat',10).'۳</span><span>'.ic('attach',10).'۲</span></div>
      <div class="tdue">'.ic('clock',11).'امروز · ۱۶:۳۰</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span></div></div>
  </div>
</div>
<div class="tr p-low" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">پاسخ به نامهٔ وارده ۱۴۰۴/۲۳۱ — درخواست مدیرعامل</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۸۰</span><span class="pjt">'.ic('letters',9).'دبیرخانه</span><span class="tag">رسمی</span><span>'.ic('letters',10).'نامهٔ متصل</span></div>
      <div class="tdue">'.ic('clock',11).'امروز · انعطاف‌پذیر</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22 g">ن.ک</span></div></div>
  </div>
</div>
<div class="tr done" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox done"></span>
    <div class="tbody"><div class="tt">آپلود نسخهٔ ۲.۳ موکاپ‌ها در بُرد پروژه</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۲۹</span><span class="pjt"><i style="background:oklch(0.55 0.10 240)"></i>بازطراحی سایت ملت</span><span style="color:oklch(0.45 0.10 150)">✓ تکمیل · ۹:۲۰</span></div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button></div>
  </div>
</div>

<div class="gh"><h2>فردا</h2><span class="gc">۲ وظیفه</span><span class="gm">جمعه ۲۷ اردیبهشت · تعطیل رسمی</span></div>
<div class="tr p-mid" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">نهایی‌سازی spec هدر صفحهٔ اصلی</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۵۱</span><span class="pjt"><i style="background:oklch(0.55 0.10 240)"></i>بازطراحی سایت ملت</span><span class="tag dz">طراحی</span><span>۶ از ۶ چک‌لیست</span></div>
      <div class="tdue">'.ic('clock',11).'۲۷ اردی · ۱۱:۰۰</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div></div>
  </div>
</div>

<div class="gh"><h2>این هفته</h2><span class="gc">۳ وظیفه</span><span class="gm">۲۸ اردی ← ۱ خرداد</span></div>
<div class="tr p-low" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">تعریف checklist دسترس‌پذیری برای WCAG AA</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۸۲</span><span class="pjt"><i style="background:oklch(0.55 0.10 240)"></i>بازطراحی سایت ملت</span><span class="tag qa">QA</span><span>★★ وزن ۲</span></div>
      <div class="tdue">'.ic('calendar',11).'۳۰ اردی</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22 g">ن.ک</span></div></div>
  </div>
</div>
<div class="tr p-mid" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">آماده‌سازی ارائهٔ گزارش سالانه نوین</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۶۹</span><span class="pjt"><i style="background:oklch(0.55 0.07 230)"></i>گزارش سالانه نوین</span><span class="tag">ارائه</span></div>
      <div class="tdue">'.ic('calendar',11).'۱ خرداد</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button><div class="stack"><span class="av r s22" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div></div>
  </div>
</div>

<div class="gh"><h2>بعدتر</h2><span class="gc">۲ وظیفه</span><span class="gm">پس از ۱ خرداد</span></div>
<div class="tr p-low" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">بازنویسی متن صفحهٔ «دربارهٔ ما»</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۸۳</span><span class="pjt"><i style="background:oklch(0.55 0.10 240)"></i>بازطراحی سایت ملت</span><span class="tag copy">کپی</span></div>
      <div class="tdue">'.ic('calendar',11).'۵ خرداد</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button></div>
  </div>
</div>

<div class="gh"><h2>بدون سررسید</h2><span class="gc">۱ وظیفه</span></div>
<div class="tr p-low" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox"></span>
    <div class="tbody"><div class="tt">جمع‌آوری ایده‌های بهبود فرایند onboarding</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۹۱</span><span class="pjt">'.ic('notes',9).'عمومی</span><span class="tag">تحقیق</span></div>
      <div class="tdue">— بدون سررسید</div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button></div>
  </div>
</div>

<div class="gh"><h2>تکمیل‌شدهٔ امروز</h2><span class="gc">۳ وظیفه</span><span class="gm">باز کردن ▾</span></div>
<div class="tr done" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox done"></span>
    <div class="tbody"><div class="tt">تنظیم repo و کنترل دسترسی تیم فرانت</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۲۲</span><span class="pjt"><i style="background:oklch(0.55 0.10 240)"></i>بازطراحی سایت ملت</span><span style="color:oklch(0.45 0.10 150)">✓ تکمیل · ۸:۴۰</span></div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button></div>
  </div>
</div>
<div class="tr done" data-open="dr-detail">
  <div class="pri"></div>
  <div class="trin"><span class="sel"></span><span class="cbox done"></span>
    <div class="tbody"><div class="tt">بررسی و پاسخ به پیام‌های گروه پروژه</div>
      <div class="tmeta"><span class="id">#TASK-۲۰۳۰</span><span class="pjt">'.ic('chat',9).'عمومی</span><span style="color:oklch(0.45 0.10 150)">✓ تکمیل · ۷:۵۵</span></div></div>
    <div class="tright"><button class="tmore" data-open="dr-taskmenu">'.ic('more',13).'</button></div>
  </div>
</div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-detail"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>جزئیات وظیفه</h3></div>
  <div class="dbody">
    <div style="padding:13px 14px;border-bottom:1px solid var(--rule)">
      <div style="font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase;display:flex;gap:7px;margin-bottom:5px">
        <span style="background:var(--paper-sunk);padding:1px 5px">#TASK-۲۰۴۱</span><span>· وظیفهٔ پروژه ·</span><span style="color:var(--warn)">۵ روز تأخیر</span></div>
      <div style="font-size:15px;font-weight:600;line-height:1.4">بازنگری wireframe جریان onboarding اپ پاسارگاد</div>
    </div>
    <div class="frow"><span class="fk">پروژه</span><span class="fv"><span class="pill">اپ بانکی پاسارگاد</span></span></div>
    <div class="frow"><span class="fk">وضعیت</span><span class="fv"><span class="pill late"><span class="d"></span>تأخیر · ۵ روز</span></span></div>
    <div class="frow"><span class="fk">مسئول</span><span class="fv"><span class="av r s22 g">ن.ک</span> نیما کاظمی</span></div>
    <div class="frow"><span class="fk">همکاران</span><span class="fv"><span class="av r s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r s22" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span></span></div>
    <div class="frow"><span class="fk">سررسید</span><span class="fv"><span class="pill late">۲۱ اردیبهشت · ۵ روز گذشته</span></span></div>
    <div class="frow"><span class="fk">وزن</span><span class="fv"><span class="pill">★★★★ · ۸</span></span></div>
    <div class="frow"><span class="fk">برچسب</span><span class="fv"><span class="tag dz">طراحی</span><span class="tag urgent">فوری</span></span></div>
    <div class="frow"><span class="fk">پیوست</span><span class="fv mono" style="font-size:10.5px;color:var(--ink-2)">۴ فایل · wireframe-v3.fig + ۳</span></div>
    <div class="dsec"><h5>توضیحات</h5><p>هدف، کاهش مراحل onboarding از ۷ گام به ۴ گام است. wireframe باید مسیر جدید را با حذف گام‌های تأیید موبایل و ادغام فرم اطلاعات نشان دهد.</p></div>
    <div class="dsec"><h5>چک‌لیست<span style="color:var(--ink-2)">۲ از ۸ · ۲۵٪</span></h5>
      <div class="dchk done"><span class="b"></span><span class="cl">جمع‌آوری بازخورد نسخهٔ قبلی</span><span class="who">نیما · ۲۰ اردی</span></div>
      <div class="dchk done"><span class="b"></span><span class="cl">تحلیل نقاط ریزش کاربر</span><span class="who">رضا · ۲۱ اردی</span></div>
      <div class="dchk"><span class="b"></span><span class="cl">طرح مسیر ۴ مرحله‌ای</span><span class="who"></span></div>
      <div class="dchk"><span class="b"></span><span class="cl">wireframe گام ثبت‌نام</span><span class="who"></span></div>
      <div class="dchk"><span class="b"></span><span class="cl">wireframe گام احراز هویت</span><span class="who"></span></div>
      <div class="addsub">'.ic('plus',12).' افزودن مورد</div></div>
    <div class="dsec"><h5>گفتگو<span style="color:var(--ink-3)">۱۲ پیام</span></h5>
      <div class="cmt"><span class="av r s24" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span>
        <div class="cb"><div class="r1"><b>رضا یاوری</b><span class="w">دیروز ۱۶:۱۰</span></div><div class="tx">نقاط ریزش را در شیت گذاشتم؛ بیشترین افت روی گام تأیید موبایل است.</div></div></div>
      <div class="dinput"><input placeholder="پاسخ یا منشن همکار با @…"><button>ارسال</button></div></div>
    <div class="dsec" style="border-bottom:none"><h5>سابقهٔ فعالیت</h5>
      <div class="actlog"><div><b>نیما</b> این وظیفه را باز کرد · <span class="t">۹:۰۲</span></div>
      <div><b>سیستم</b> وضعیت را به «تأخیر» تغییر داد · <span class="t">۲۲ اردی</span></div>
      <div><b>مریم</b> سررسید را تعیین کرد · <span class="t">۱۵ اردی</span></div></div></div>
  </div>
</div></div>

<div class="drawer" id="dr-taskmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><span class="dh-pre">گزینه‌های وظیفه</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('check',17).'</span><div class="ax"><b>علامت‌گذاری به‌عنوان انجام‌شده</b></div></a>
    <a class="arow"><span class="i">'.ic('edit',17).'</span><div class="ax"><b>ویرایش وظیفه</b></div></a>
    <a class="arow"><span class="i">'.ic('reassign',17).'</span><div class="ax"><b>تخصیص مجدد</b></div></a>
    <a class="arow"><span class="i">'.ic('calendar',17).'</span><div class="ax"><b>تغییر سررسید</b></div></a>
    <a class="arow"><span class="i">'.ic('copy',17).'</span><div class="ax"><b>کپی به پروژهٔ دیگر</b></div></a>
    <a class="arow danger"><span class="i">'.ic('archive',17).'</span><div class="ax"><b>آرشیو وظیفه</b></div></a>
  </div>
</div></div>
',
];
