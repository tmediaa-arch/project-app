<?php
$P['gantt'] = [
'title'=>'گانت','label'=>'E.06 Project / Gantt','active'=>'projects',
'back'=>'projects.html','topTitle'=>'نمودار گانت','topSub'=>'بازطراحی سایت ملت',
'head'=>'<script src="https://cdn.amcharts.com/lib/5/index.js" defer></script>'
       .'<script src="https://cdn.amcharts.com/lib/5/xy.js" defer></script>'
       .'<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js" defer></script>'
       .'<script src="../gantt-chart.js" defer></script>',
'css'=>'
.glegend{display:flex;gap:10px;flex-wrap:wrap;padding:9px 14px;background:var(--paper);border-bottom:1px solid var(--rule);font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.glegend i{display:inline-block;width:9px;height:6px;margin-inline-end:4px;vertical-align:0}
.glegend i.ms{width:8px;height:8px;transform:rotate(45deg);margin-inline:2px 6px}
.gantt-amc{background:var(--paper)}
#ganttdiv{width:100%;height:600px}
.gantt-fallback{padding:34px 22px;text-align:center;font-size:12px;color:var(--ink-3);line-height:1.9}
.gantt-note{padding:8px 14px;background:var(--paper-2);border-bottom:1px solid var(--rule);
  font-family:var(--mono);font-size:9px;color:var(--ink-3);display:flex;align-items:center;gap:6px}
',
'screen'=>'
<div class="proj-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><a href="projects.html">پروژه‌ها</a><span class="sep">/</span><span>بازطراحی سایت ملت</span><span class="sep">/</span><span>گانت</span></div>
  <div class="ptitle">
    <span class="tag-bar" style="background:oklch(0.55 0.10 240)"></span>
    <h1>بازطراحی سایت ملت</h1>
    <div class="pacts"><button class="bicon sm" data-toggle>'.ic('print',13).'</button><button class="bicon sm" data-open="dr-projmenu">'.ic('more',13).'</button></div>
  </div>
  <div class="pmeta"><span>MELLAT-۲۴</span><span>·</span><span><b>بانک ملت</b></span><span>·</span><span>۱ فروردین ← ۳۰ خرداد</span><span>·</span><span><b>۶۸٪</b> تکمیل</span><span>·</span><span class="adv">پلن پیشرفته</span></div>
  <div class="pbar-row">
    <div class="stack"><span class="av r" style="background:var(--accent);color:#fff">ن.ک</span><span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="av r">+۳</span></div>
    <span class="tb-sp" style="flex:1"></span>
    <button class="btn primary sm" data-open="dr-newphase">'.ic('plus',12).'فاز جدید</button>
  </div>
</div>
<div class="proj-tabs" data-select>
  <div class="ptab">'.ic('chat',13).'گروه<span class="cnt">۴</span><span class="nd"></span></div>
  <div class="ptab">'.ic('tasks',13).'وظایف<span class="cnt">۴۲</span></div>
  <a class="ptab" href="kanban.html">'.ic('board',13).'بُرد</a>
  <a class="ptab" href="calendar.html">'.ic('calendar',13).'تقویم</a>
  <div class="ptab on">'.ic('gantt',13).'گانت<span class="adv">پ</span></div>
  <div class="ptab">'.ic('settings',13).'تنظیمات</div>
</div>
<div class="toolbar">
  <span class="seg"><button data-gz="month">ماه</button><button data-gz="week" class="on">هفته</button><button data-gz="day">روز</button></span>
  <button class="chip" data-gz-today>'.ic('today',11).'امروز · ۲۶ اردی</button>
  <span class="tdiv"></span>
  <button class="chip" data-open="dr-filters">'.ic('filter',11).'فیلتر · <b>همه</b></button>
  <button class="chip on" data-toggle>'.ic('dep',11).'وابستگی</button>
  <button class="chip on" data-toggle>'.ic('flag',11).'مایل‌استون</button>
  <button class="chip" data-toggle>'.ic('crit',11).'مسیر بحرانی</button>
</div>
<div class="glegend">
  <span><i style="background:var(--ok)"></i>تکمیل</span>
  <span><i style="background:var(--accent)"></i>درجریان</span>
  <span><i style="background:var(--warn)"></i>تأخیر</span>
  <span><i style="background:oklch(0.85 0.01 80)"></i>بازنشده</span>
  <span><i class="ms" style="background:var(--ink)"></i>مایل‌استون</span>
  <span><i style="background:var(--today);width:3px;height:11px"></i>امروز</span>
</div>
<div class="gantt-note">'.ic('gantt',11).'برای پیمایش محور زمان، نمودار را بکشید یا با دو انگشت بزرگ‌نمایی کنید.</div>
<div class="gantt-amc"><div id="ganttdiv"></div></div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-projmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>گزینه‌های پروژه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('plus',17).'</span><div class="ax"><b>افزودن فاز</b></div></a>
    <a class="arow"><span class="i">'.ic('dep',17).'</span><div class="ax"><b>ویرایش وابستگی‌ها</b></div></a>
    <a class="arow"><span class="i">'.ic('print',17).'</span><div class="ax"><b>چاپ گانت</b></div></a>
    <a class="arow"><span class="i">'.ic('settings',17).'</span><div class="ax"><b>تنظیمات پروژه</b></div></a>
  </div>
</div></div>
<div class="drawer" id="dr-newphase"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>فاز جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>نام فاز</label><input placeholder="مثلاً: فاز ۵ — نگه‌داری"></div>
    <div class="fld"><label>تاریخ شروع</label><a data-open="dr-daterange"><input value="انتخاب تاریخ…" readonly style="cursor:pointer"></a></div>
    <div class="fld"><label>مدت (روز)</label><input placeholder="۱۴"></div>
    <div class="fld" style="border-bottom:none"><label>رنگ فاز</label><div class="swrow"><span class="sw-btn on" style="background:oklch(0.55 0.10 240)"></span><span class="sw-btn" style="background:oklch(0.58 0.10 150)"></span><span class="sw-btn" style="background:oklch(0.62 0.13 28)"></span><span class="sw-btn" style="background:oklch(0.50 0.10 280)"></span></div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>افزودن فاز</button></div>
</div></div>
',
];
