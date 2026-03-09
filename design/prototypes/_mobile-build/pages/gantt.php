<?php
$P['gantt'] = [
'title'=>'گانت','label'=>'E.06 Project / Gantt','active'=>'projects',
'back'=>'projects.html','topTitle'=>'نمودار گانت','topSub'=>'بازطراحی سایت ملت',
'css'=>'
.gscale{display:flex;background:var(--paper-2);border-bottom:1px solid var(--rule);padding-inline-start:128px}
.gscale .gm{border-inline-start:1px solid var(--rule);padding:5px 6px;font-family:var(--mono);font-size:9px;color:var(--ink-3);text-align:center}
.gscale .gm:first-child{border-inline-start:none}
.gphase{display:grid;grid-template-columns:128px 1fr;background:var(--paper-sunk);border-bottom:1px solid var(--rule)}
.gphase .gpl{display:flex;align-items:center;gap:5px;padding:8px 8px;min-width:0}
.gphase .gpl .ch{color:var(--ink-3);flex:0 0 auto}
.gphase .gpl .pn{font-size:11.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gphase .gpr{position:relative;padding:8px 0;border-inline-start:1px solid var(--rule)}
.gphmeta{display:flex;gap:7px;font-family:var(--mono);font-size:8.5px;color:var(--ink-3);padding:0 8px 7px;grid-column:1/-1;margin-top:-3px}
.gtask{display:grid;grid-template-columns:128px 1fr;border-bottom:1px solid var(--rule-soft);background:var(--paper)}
.gtask .gtl{display:flex;align-items:center;gap:6px;padding:7px 8px 7px 4px;min-width:0}
.gtask .gtl .sd{width:8px;height:8px;flex:0 0 auto}
.gtask .gtl .sd.done{background:var(--ok)}.gtask .gtl .sd.prog{background:var(--accent)}
.gtask .gtl .sd.late{background:var(--warn)}.gtask .gtl .sd.pending{background:var(--paper);border:1.5px solid var(--rule-strong)}
.gtask .gtl .tx{min-width:0}
.gtask .gtl .tx .gn{font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.gtask .gtl .tx .gi{font-family:var(--mono);font-size:8px;color:var(--ink-4)}
.gtask.active{background:var(--accent-soft)}
.gtrack{position:relative;border-inline-start:1px solid var(--rule);min-height:34px}
.tline{position:absolute;inset-block:0;inset-inline-start:62.6%;width:1.5px;background:var(--today);z-index:2}
.gbar{position:absolute;top:8px;height:16px;background:var(--accent);display:flex;align-items:center;padding:0 5px;overflow:hidden}
.gbar .lbl{font-family:var(--mono);font-size:8px;color:#fff;white-space:nowrap}
.gbar.done{background:var(--ok)}
.gbar.late{background:var(--warn)}
.gbar.pending{background:repeating-linear-gradient(135deg,var(--paper-sunk) 0 4px,var(--rule) 4px 5px);border:1px solid var(--rule)}
.gbar.pending .lbl{color:var(--ink-3)}
.gbar.prog{background:repeating-linear-gradient(135deg,var(--accent) 0 5px,oklch(0.42 0.04 270) 5px 6px)}
.gbar .prog-fill{position:absolute;inset-block:0;inset-inline-start:0;background:rgba(255,255,255,.3)}
.gbar.phase{background:var(--ink);top:11px;height:9px}
.gms{position:absolute;top:9px;width:14px;height:14px;background:var(--ink);transform:rotate(45deg)}
.gms.pending{background:var(--paper);border:1.5px solid var(--rule-strong)}
.glegend{display:flex;gap:10px;flex-wrap:wrap;padding:9px 14px;background:var(--paper);border-bottom:1px solid var(--rule);font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.glegend i{display:inline-block;width:9px;height:6px;margin-inline-end:4px;vertical-align:0}
.glegend i.ms{width:8px;height:8px;transform:rotate(45deg);margin-inline:2px 6px}
.glegend i.hatch{background:repeating-linear-gradient(135deg,var(--accent) 0 3px,oklch(0.42 0.04 270) 3px 4px)}
',
'screen'=>'
<div class="proj-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><a href="projects.html">پروژه‌ها</a><span class="sep">/</span><span>بازطراحی سایت ملت</span><span class="sep">/</span><span>گانت</span></div>
  <div class="ptitle">
    <span class="tag-bar" style="background:oklch(0.55 0.10 240)"></span>
    <h1>بازطراحی سایت ملت</h1>
    <div class="pacts"><button class="bicon sm">'.ic('print',13).'</button><button class="bicon sm" data-open="dr-projmenu">'.ic('more',13).'</button></div>
  </div>
  <div class="pmeta"><span>MELLAT-۲۴</span><span>·</span><span><b>بانک ملت</b></span><span>·</span><span>۱ فروردین ← ۳۰ خرداد</span><span>·</span><span><b>۶۸٪</b> تکمیل</span><span>·</span><span class="adv">پلن پیشرفته</span></div>
  <div class="pbar-row">
    <div class="stack"><span class="av r" style="background:var(--accent);color:#fff">ن.ک</span><span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="av r">+۳</span></div>
    <span class="tb-sp" style="flex:1"></span>
    <button class="btn primary sm">'.ic('plus',12).'فاز جدید</button>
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
  <span class="seg"><button>ماه</button><button class="on">هفته</button><button>روز</button></span>
  <button class="chip">'.ic('today',11).'امروز · ۲۶ اردی</button>
  <span class="tdiv"></span>
  <button class="chip">'.ic('filter',11).'فیلتر · <b>همه</b></button>
  <button class="chip on">'.ic('dep',11).'وابستگی</button>
  <button class="chip on">'.ic('flag',11).'مایل‌استون</button>
  <button class="chip">'.ic('crit',11).'مسیر بحرانی</button>
</div>
<div class="glegend">
  <span><i style="background:var(--ok)"></i>تکمیل</span>
  <span><i class="hatch"></i>جاری</span>
  <span><i style="background:var(--warn)"></i>تأخیر</span>
  <span><i style="background:repeating-linear-gradient(135deg,var(--paper-sunk) 0 3px,var(--rule) 3px 4px)"></i>بازنشده</span>
  <span><i class="ms" style="background:var(--ink)"></i>مایل‌استون</span>
  <span><i style="background:var(--today);width:3px;height:11px"></i>امروز</span>
</div>
<div class="gscale">
  <div class="gm" style="flex:31">فروردین</div>
  <div class="gm" style="flex:31">اردیبهشت</div>
  <div class="gm" style="flex:30">خرداد</div>
</div>

<div class="gphase">
  <div class="gpl">'.ic('caret',12).'<span class="pn">۱ · کشف و تعریف</span></div>
  <div class="gpr"><span class="tline"></span><div class="gbar phase" style="inset-inline-start:0;width:20%"></div></div>
  <div class="gphmeta"><span>۴ وظیفه</span><span>· ۱۸ روز</span><span>· ۱۰۰٪</span></div>
</div>
<div class="gtask"><div class="gtl"><span class="sd done"></span><div class="tx"><div class="gn">تحلیل رقبا و benchmarking</div><div class="gi">#۲۰۰۱</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar done" style="inset-inline-start:0;width:11%"><span class="lbl">۱۰ر</span></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd done"></span><div class="tx"><div class="gn">مصاحبه با کاربران هدف</div><div class="gi">#۲۰۰۲</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar done" style="inset-inline-start:8%;width:7%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd done"></span><div class="tx"><div class="gn">تعریف KPI و ساختار اطلاعات</div><div class="gi">#۲۰۰۳</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar done" style="inset-inline-start:13%;width:7%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd done" style="transform:rotate(45deg)"></span><div class="tx"><div class="gn">مایل‌استون: سند کشف</div><div class="gi">#M1</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gms" style="inset-inline-start:19%"></div></div></div>

<div class="gphase">
  <div class="gpl">'.ic('caret',12).'<span class="pn">۲ · طراحی</span></div>
  <div class="gpr"><span class="tline"></span><div class="gbar phase" style="inset-inline-start:20%;width:44%"></div></div>
  <div class="gphmeta"><span>۶ وظیفه</span><span>· ۴۰ روز</span><span>· ۷۰٪</span></div>
</div>
<div class="gtask"><div class="gtl"><span class="sd done"></span><div class="tx"><div class="gn">wireframe صفحهٔ خانه</div><div class="gi">#۲۰۱۴</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar done" style="inset-inline-start:21%;width:10%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd done"></span><div class="tx"><div class="gn">wireframe جریان کارت‌خرید</div><div class="gi">#۲۰۱۹</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar done" style="inset-inline-start:28%;width:11%"></div></div></div>
<div class="gtask active"><div class="gtl"><span class="sd prog"></span><div class="tx"><div class="gn">هویت بصری و موکاپ‌ها</div><div class="gi">#۲۰۲۸</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar prog" style="inset-inline-start:33%;width:24%"><span class="prog-fill" style="width:90%"></span><span class="lbl">۹۰٪</span></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd prog"></span><div class="tx"><div class="gn">ارائهٔ نسخهٔ نهایی هویت بصری</div><div class="gi">#۲۰۵۸</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar prog" style="inset-inline-start:55%;width:9%"><span class="prog-fill" style="width:60%"></span><span class="lbl">۶۰٪</span></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd late"></span><div class="tx"><div class="gn">بازنگری wireframe پاسارگاد</div><div class="gi">#۲۰۴۱</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar late" style="inset-inline-start:48%;width:15%"><span class="lbl">▲ ۵ روز تأخیر</span></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd pending" style="transform:rotate(45deg)"></span><div class="tx"><div class="gn">مایل‌استون: تحویل طراحی</div><div class="gi">#M2</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gms pending" style="inset-inline-start:63%"></div></div></div>

<div class="gphase">
  <div class="gpl">'.ic('caret',12).'<span class="pn">۳ · توسعه</span></div>
  <div class="gpr"><span class="tline"></span><div class="gbar phase" style="inset-inline-start:55%;width:38%"></div></div>
  <div class="gphmeta"><span>۵ وظیفه</span><span>· ۳۵ روز</span><span>· ۳۰٪</span></div>
</div>
<div class="gtask"><div class="gtl"><span class="sd done"></span><div class="tx"><div class="gn">Setup repo و CI/CD</div><div class="gi">#۲۰۲۲</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar done" style="inset-inline-start:55%;width:9%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd prog"></span><div class="tx"><div class="gn">پیاده‌سازی component library</div><div class="gi">#۲۰۳۸</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar prog" style="inset-inline-start:61%;width:15%"><span class="prog-fill" style="width:40%"></span><span class="lbl">۴۰٪</span></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd pending"></span><div class="tx"><div class="gn">پیاده‌سازی صفحات استاتیک</div><div class="gi">#۲۰۵۲</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar pending" style="inset-inline-start:72%;width:13%"><span class="lbl">۰٪</span></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd pending"></span><div class="tx"><div class="gn">اتصال backend و form integration</div><div class="gi">#۲۰۵۹</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar pending" style="inset-inline-start:81%;width:12%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd pending" style="transform:rotate(45deg)"></span><div class="tx"><div class="gn">مایل‌استون: feature complete</div><div class="gi">#M3</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gms pending" style="inset-inline-start:92%"></div></div></div>

<div class="gphase">
  <div class="gpl">'.ic('caret',12).'<span class="pn">۴ · QA و تحویل</span></div>
  <div class="gpr"><span class="tline"></span><div class="gbar phase" style="inset-inline-start:92%;width:8%"></div></div>
  <div class="gphmeta"><span>۴ وظیفه</span><span>· ۸ روز</span><span>· ۰٪</span></div>
</div>
<div class="gtask"><div class="gtl"><span class="sd pending"></span><div class="tx"><div class="gn">تست regression و coverage</div><div class="gi">#۲۰۷۱</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar pending" style="inset-inline-start:92%;width:5%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd pending"></span><div class="tx"><div class="gn">تست دسترس‌پذیری AA</div><div class="gi">#۲۰۷۲</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gbar pending" style="inset-inline-start:95%;width:4%"></div></div></div>
<div class="gtask"><div class="gtl"><span class="sd pending" style="transform:rotate(45deg)"></span><div class="tx"><div class="gn">مایل‌استون: تحویل به کارفرما</div><div class="gi">#M4</div></div></div>
  <div class="gtrack"><span class="tline"></span><div class="gms pending" style="inset-inline-start:98%"></div></div></div>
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
',
];
