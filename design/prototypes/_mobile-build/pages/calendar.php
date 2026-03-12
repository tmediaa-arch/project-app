<?php
$P['calendar'] = [
'title'=>'تقویم پروژه','label'=>'E.05 Project / Calendar','active'=>'projects',
'back'=>'projects.html','topTitle'=>'تقویم پروژه','topSub'=>'بازطراحی سایت ملت',
'css'=>'
.cal-nav{display:flex;align-items:center;gap:8px;padding:9px 14px;background:var(--paper);border-bottom:1px solid var(--rule-soft)}
.cal-nav .ml{flex:1}
.cal-nav .ml b{font-size:15px;font-weight:600}
.cal-nav .ml span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-inline-start:6px}
.cal-nav .nm{width:30px;height:30px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-2)}
.cal-dow{display:grid;grid-template-columns:repeat(7,1fr);background:var(--paper-2);border-bottom:1px solid var(--rule)}
.cal-dow span{text-align:center;padding:6px 0;font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase}
.cal-dow span.we{color:var(--warn)}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);background:var(--paper)}
.dcell{min-height:54px;border-inline-start:1px solid var(--rule-soft);border-bottom:1px solid var(--rule-soft);
  padding:4px 4px 3px;display:flex;flex-direction:column;gap:3px}
.dcell:nth-child(7n+1){border-inline-start:none}
.dcell .dn{font-family:var(--mono);font-size:11px;color:var(--ink-2)}
.dcell .ds{font-family:var(--mono);font-size:7.5px;color:var(--ink-4)}
.dcell .dots{display:flex;gap:2px;flex-wrap:wrap;margin-top:auto}
.dcell .dots i{width:5px;height:5px}
.dcell.we{background:var(--warn-soft)}
.dcell.other{background:var(--paper-sunk)}
.dcell.other .dn{color:var(--ink-4)}
.dcell.holiday .dn{color:var(--warn);font-weight:600}
.dcell.today{background:var(--paper);box-shadow:inset 0 3px 0 var(--today)}
.dcell.today .dn{font-weight:600}
.dcell.sel{background:var(--accent-soft);box-shadow:inset 0 0 0 1.5px var(--accent)}
.legend{display:flex;gap:11px;flex-wrap:wrap;padding:10px 14px;background:var(--paper);border-bottom:1px solid var(--rule);
  font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.legend i{display:inline-block;width:8px;height:4px;margin-inline-end:4px;vertical-align:1px}
.daybtn{display:flex;align-items:center;gap:9px;padding:11px 14px;background:var(--paper);border-bottom:1px solid var(--rule);width:100%}
.daybtn b{font-size:13px;font-weight:600}
.daybtn span{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.dp-h{padding:13px 14px;border-bottom:1px solid var(--rule)}
.dp-h .pre{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase}
.dp-h .big{font-family:var(--mono);font-size:28px;font-weight:500;margin:4px 0 2px}
.dp-h .fd{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.dp-add{display:flex;gap:6px;margin-top:10px}
.dp-add input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:7px 9px;font-size:12px;outline:none;min-width:0}
.dp-event{display:grid;grid-template-columns:48px 3px 1fr auto;gap:9px;padding:9px 0;border-bottom:1px solid var(--rule-soft);align-items:start}
.dp-event:last-child{border-bottom:none}
.dp-event .tm{font-family:var(--mono);font-size:10px;color:var(--ink-3);padding-top:1px}
.dp-event .tm.warn{color:var(--warn)}
.dp-event .bn{background:var(--accent)}
.dp-event.w .bn{background:var(--warn)}.dp-event.o .bn{background:var(--ok)}
.dp-event .eb b{font-size:12.5px;font-weight:600;display:block}
.dp-event .eb .em{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px;display:flex;gap:5px;flex-wrap:wrap;align-items:center}
.dp-sum{display:grid;grid-template-columns:1fr 1fr 1fr;border:1px solid var(--rule)}
.dp-sum div{padding:10px;border-inline-start:1px solid var(--rule);text-align:center}
.dp-sum div:first-child{border-inline-start:none}
.dp-sum .k{font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase}
.dp-sum .v{font-family:var(--mono);font-size:21px;font-weight:500;margin-top:5px}
.dp-sum .v.ok{color:oklch(0.45 0.10 150)}.dp-sum .v.warn{color:var(--warn)}
',
'screen'=>'
<div class="proj-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><a href="projects.html">پروژه‌ها</a><span class="sep">/</span><span>بازطراحی سایت ملت</span><span class="sep">/</span><span>تقویم</span></div>
  <div class="ptitle">
    <span class="tag-bar" style="background:oklch(0.55 0.10 240)"></span>
    <h1>بازطراحی سایت ملت</h1>
    <div class="pacts"><button class="bicon sm" data-toggle>'.ic('print',13).'</button></div>
  </div>
  <div class="pmeta"><span>MELLAT-۲۴</span><span>·</span><span><b>بانک ملت</b></span><span>·</span><span>۱ فروردین ← ۳۰ خرداد</span><span>·</span><span><b>۶۸٪</b> تکمیل</span></div>
  <div class="pbar-row">
    <div class="stack"><span class="av r" style="background:var(--accent);color:#fff">ن.ک</span><span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="av r">+۳</span></div>
    <span class="tb-sp" style="flex:1"></span>
    <button class="btn primary sm" data-open="dr-newtask">'.ic('plus',12).'وظیفهٔ جدید</button>
  </div>
</div>
<div class="proj-tabs" data-select>
  <div class="ptab">'.ic('chat',13).'گروه<span class="cnt">۴</span><span class="nd"></span></div>
  <div class="ptab">'.ic('tasks',13).'وظایف<span class="cnt">۴۲</span></div>
  <a class="ptab" href="kanban.html">'.ic('board',13).'بُرد</a>
  <div class="ptab on">'.ic('calendar',13).'تقویم</div>
  <a class="ptab" href="gantt.html">'.ic('gantt',13).'گانت<span class="adv">پ</span></a>
  <div class="ptab">'.ic('settings',13).'تنظیمات</div>
</div>
<div class="cal-nav">
  <button class="nm">'.ic('fwd',14).'</button>
  <div class="ml"><b>اردیبهشت ۱۴۰۴</b><span>۲ مه ← ۱ ژوئن ۲۰۲۵</span></div>
  <button class="btn sm">امروز</button>
  <button class="nm">'.ic('back',14).'</button>
</div>
<div class="toolbar" data-select>
  <span class="seg"><button>روز</button><button>هفته</button><button class="on">ماه</button><button>دستور کار</button></span>
  <span class="tdiv"></span>
  <button class="chip" data-open="dr-labels">'.ic('target',11).'نوع · <b>همه</b></button>
  <button class="chip" data-open="dr-members">'.ic('person',11).'عضو</button>
  <button class="chip" data-open="dr-filters">'.ic('filter',11).'فیلتر</button>
</div>
<div class="cal-dow"><span>ش</span><span>ی</span><span>د</span><span>س</span><span>چ</span><span>پ</span><span class="we">ج</span></div>
<div class="cal-grid">
  <div class="dcell other"><span class="dn">۲۸</span></div>
  <div class="dcell other"><span class="dn">۲۹</span></div>
  <div class="dcell other"><span class="dn">۳۰</span></div>
  <div class="dcell other"><span class="dn">۳۱</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱</span><span class="ds">اردیبهشت</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲</span><span class="dots"><i style="background:var(--accent)"></i></span></div>
  <div class="dcell we" data-open="dr-daypanel"><span class="dn">۳</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۴</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۵</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۶</span><span class="dots"><i style="background:var(--ok)"></i></span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۷</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۸</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۹</span><span class="dots"><i style="background:var(--accent)"></i><i style="background:var(--warn)"></i></span></div>
  <div class="dcell we" data-open="dr-daypanel"><span class="dn">۱۰</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۱</span></div>
  <div class="dcell holiday" data-open="dr-daypanel"><span class="dn">۱۲</span><span class="ds">روز معلم</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۳</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۴</span><span class="dots"><i style="background:var(--accent)"></i></span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۵</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۶</span></div>
  <div class="dcell we" data-open="dr-daypanel"><span class="dn">۱۷</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۸</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۱۹</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۰</span><span class="dots"><i style="background:var(--ok)"></i></span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۱</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۲</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۳</span><span class="dots"><i style="background:var(--accent)"></i></span></div>
  <div class="dcell we" data-open="dr-daypanel"><span class="dn">۲۴</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۵</span></div>
  <div class="dcell today sel" data-open="dr-daypanel"><span class="dn">۲۶</span><span class="ds">امروز</span><span class="dots"><i style="background:var(--ok)"></i><i style="background:var(--warn)"></i><i style="background:var(--accent)"></i></span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۷</span><span class="dots"><i style="background:var(--accent)"></i></span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۸</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۲۹</span></div>
  <div class="dcell" data-open="dr-daypanel"><span class="dn">۳۰</span></div>
  <div class="dcell we" data-open="dr-daypanel"><span class="dn">۳۱</span></div>
  <div class="dcell other"><span class="dn">۱</span><span class="ds">خرداد</span></div>
  <div class="dcell other"><span class="dn">۲</span></div>
  <div class="dcell other"><span class="dn">۳</span></div>
  <div class="dcell other"><span class="dn">۴</span></div>
  <div class="dcell other"><span class="dn">۵</span></div>
  <div class="dcell other"><span class="dn">۶</span></div>
  <div class="dcell other we"><span class="dn">۷</span></div>
</div>
<div class="legend">
  <span><i style="background:var(--ok)"></i>تکمیل</span>
  <span><i style="background:var(--accent)"></i>جاری</span>
  <span><i style="background:var(--warn)"></i>تأخیر</span>
  <span><i style="background:var(--info)"></i>منتظر</span>
  <span><i style="background:var(--ink)"></i>مایل‌استون</span>
  <span><i style="background:var(--warn-soft)"></i>تعطیل رسمی</span>
</div>
<button class="daybtn" data-open="dr-daypanel">'.ic('calendar',16).'<div style="text-align:start;flex:1"><b>پنج‌شنبه ۲۶ اردیبهشت</b> <span>· امروز</span><br><span>۴ رویداد · ۱ تکمیل · ۳ باقی</span></div>'.ic('back',13).'</button>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-daypanel"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>رویدادهای روز</h3></div>
  <div class="dbody">
    <div class="dp-h">
      <div class="pre">پنج‌شنبه · امروز</div>
      <div class="big">۲۶ اردیبهشت</div>
      <div class="fd">۱۴۰۴ · ۱۶ مه ۲۰۲۵</div>
      <div class="dp-add"><input placeholder="افزودن رویداد یا وظیفه برای امروز…"><button class="btn primary">'.ic('plus',12).'افزودن</button></div>
    </div>
    <div class="dsec"><h5>۴ رویداد امروز<span style="font-family:var(--mono);color:var(--ink-4)">۱ تکمیل · ۳ باقی</span></h5>
      <div class="dp-event o"><span class="tm">۰۹:۲۰</span><span class="bn"></span><div class="eb"><b>تکمیل KPI انتقال داده</b><div class="em"><span>✓ تکمیل ۹:۲۰</span><span class="tag">گزارش نوین</span></div></div><span class="av r s22" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div>
      <div class="dp-event w"><span class="tm warn">۱۴:۰۰</span><span class="bn"></span><div class="eb"><b>ارائهٔ هویت بصری به بازاریابی</b><div class="em"><span class="tag dz">طراحی</span><span class="tag brand">برند</span><span>TASK-۲۰۵۸</span></div></div><span class="av r s22" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span></div>
      <div class="dp-event"><span class="tm">۱۶:۳۰</span><span class="bn"></span><div class="eb"><b>ریویوی لایه‌بندی فیگما</b><div class="em"><span>TASK-۲۰۶۲</span></div></div><span class="av r s22" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span></div>
      <div class="dp-event"><span class="tm">انعطاف</span><span class="bn"></span><div class="eb"><b>هماهنگی تماس چاپ</b><div class="em"><span>TASK-۲۰۶۸</span></div></div><span class="av r s22 g">ن.ک</span></div>
    </div>
    <div class="dsec"><h5>پیش‌رو این هفته</h5>
      <div class="dp-event"><span class="tm">۲۷ ارد</span><span class="bn"></span><div class="eb"><b>spec هدر صفحهٔ اصلی</b><div class="em"><span class="tag dz">طراحی</span><span>۱۱:۰۰</span></div></div><span></span></div>
      <div class="dp-event"><span class="tm">۳۰ ارد</span><span class="bn"></span><div class="eb"><b>checklist دسترس‌پذیری AA</b><div class="em"><span class="tag qa">QA</span></div></div><span></span></div>
    </div>
    <div class="dsec" style="border-bottom:none"><h5>آمار این ماه</h5>
      <div class="dp-sum">
        <div><div class="k">تکمیل</div><div class="v ok">۲۲</div></div>
        <div><div class="k">جاری</div><div class="v">۴</div></div>
        <div><div class="k">تأخیر</div><div class="v warn">۲</div></div>
      </div>
    </div>
  </div>
</div></div>
',
];
