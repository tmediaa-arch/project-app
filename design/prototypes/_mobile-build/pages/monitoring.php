<?php
$P['monitoring'] = [
'title'=>'مانیتورینگ تیم','label'=>'K.01 Team monitoring','active'=>'monitor',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:20px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:4px}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:10px}
.modtab{padding:9px 11px;font-size:11.5px;color:var(--ink-2);border-bottom:2px solid transparent;white-space:nowrap;display:flex;align-items:center;gap:5px;flex:0 0 auto}
.modtab .i{width:12px;height:12px}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.mnote{display:flex;gap:8px;padding:9px 14px;background:var(--accent-soft);color:var(--accent-ink);font-size:11px;line-height:1.6}
.kpi2{display:grid;grid-template-columns:1fr 1fr;background:var(--paper);border-bottom:1px solid var(--rule)}
.kpi2 .kp{padding:12px 13px;border-inline-start:1px solid var(--rule);border-top:1px solid var(--rule)}
.kpi2 .kp:nth-child(-n+2){border-top:none}
.kpi2 .kp:nth-child(odd){border-inline-start:none}
.kpi2 .kp .k{font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase}
.kpi2 .kp .v{font-family:var(--mono);font-size:23px;font-weight:600;margin-top:6px;line-height:1}
.kpi2 .kp .d{font-family:var(--mono);font-size:8.5px;color:var(--ink-4);margin-top:6px}
.kpi2 .kp .d.up{color:oklch(0.45 0.10 150)}
.cc{margin:12px 14px;border:1px solid var(--rule);background:var(--paper)}
.cc h3{font-size:12.5px;font-weight:600;padding:10px 12px;border-bottom:1px solid var(--rule-soft);display:flex;justify-content:space-between;align-items:baseline}
.cc h3 .rng{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.cc .ccin{padding:12px}
.bars{display:flex;align-items:flex-end;gap:3px;height:82px}
.bars .b{flex:1;background:var(--accent);min-height:3px}
.bars .b.alt{background:var(--accent-soft)}
.bars .b.ok{background:var(--ok)}
.bars-x{display:flex;justify-content:space-between;font-family:var(--mono);font-size:8.5px;color:var(--ink-4);margin-top:6px}
.donut-row{display:flex;align-items:center;gap:16px}
.donut{width:100px;height:100px;border-radius:50%;flex:0 0 auto;position:relative;
  background:conic-gradient(var(--ok) 0 68%,var(--accent) 68% 84%,var(--warn) 84% 92%,var(--paper-sunk) 92% 100%)}
.donut::after{content:"";position:absolute;inset:21px;background:var(--paper);border-radius:50%}
.donut .dc{position:absolute;inset:0;display:grid;place-items:center;font-family:var(--mono);font-weight:600;font-size:17px;z-index:1}
.legend{display:flex;flex-direction:column;gap:7px;flex:1}
.legend .li{display:flex;align-items:center;gap:7px;font-size:11.5px}
.legend .li .sw{width:10px;height:10px;flex:0 0 auto}
.legend .li .lv{margin-inline-start:auto;font-family:var(--mono);font-size:10.5px;color:var(--ink-2)}
.pbl{display:grid;grid-template-columns:1fr 44px;gap:9px;margin-bottom:10px;font-size:11.5px;align-items:center}
.pbl .pn{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pbl .pt{height:7px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;grid-column:1/-1}
.pbl .pt i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.pbl .pt i.late{background:var(--warn)}.pbl .pt i.ok{background:var(--ok)}
.pbl .pp{font-family:var(--mono);font-size:10px;text-align:end}
.mmrow{display:flex;gap:11px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper);align-items:center}
.mmrow:active{background:var(--paper-2)}
.mmrow .av{flex:0 0 auto}
.mmrow .mx{flex:1;min-width:0}
.mmrow .mn{font-size:13px;font-weight:600;display:flex;align-items:center;gap:5px}
.mmrow .mr2{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.mmrow .mstat{display:flex;gap:10px;font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.mmrow .mstat b{color:var(--ink-2);font-weight:600}
.pres{width:7px;height:7px;border-radius:50%;display:inline-block}
.pres.on{background:var(--ok)}.pres.off{background:var(--ink-4)}
.mrow2{padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper)}
.mrow2 .t{font-size:12.5px;font-weight:600}
.mrow2 .m{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:4px;display:flex;gap:7px;flex-wrap:wrap;align-items:center}
.spill{font-family:var(--mono);font-size:8.5px;padding:1px 6px;display:inline-flex;align-items:center;gap:4px}
.spill .d{width:5px;height:5px}
.spill.done{background:var(--ok-soft);color:oklch(0.42 0.10 150)}.spill.done .d{background:var(--ok)}
.spill.prog{background:var(--accent-soft);color:var(--accent-ink)}.spill.prog .d{background:var(--accent)}
.spill.late{background:var(--warn-soft);color:var(--warn)}.spill.late .d{background:var(--warn)}
.um-grid{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:var(--rule);border:1px solid var(--rule);margin:12px 14px}
.um-cell{background:var(--paper);padding:10px 11px}
.um-cell .k{font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase}
.um-cell .v{font-family:var(--mono);font-size:17px;font-weight:600;margin-top:5px}
.online-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px}
.online-grid .od{aspect-ratio:1;background:var(--paper-sunk);border:1px solid var(--rule)}
.online-grid .od.o1{background:var(--ok-soft)}.online-grid .od.o2{background:oklch(0.78 0.10 150)}.online-grid .od.o3{background:var(--ok)}
',
'screen'=>'
<div class="page-h">
  <h1>مانیتورینگ تیم</h1>
  <div class="sub">گزارش مدیریتی · ۳۰ روز گذشته · آژانس تجریش</div>
  <div class="modtabs" data-tabset>
    <div class="modtab on" data-tab="overview">'.ic('monitor',12).'نمای کلی</div>
    <div class="modtab" data-tab="members">'.ic('users',12).'اعضا</div>
    <div class="modtab" data-tab="projects">'.ic('projects',12).'پروژه‌ها</div>
    <div class="modtab" data-tab="tasks">'.ic('tasks',12).'وظایف</div>
    <div class="modtab" data-tab="customers">'.ic('crm',12).'پرونده‌ها</div>
    <div class="modtab" data-tab="minutes">'.ic('meetings',12).'صورتجلسات</div>
  </div>
</div>
<div data-tabscope>

  <div data-panel="overview" class="on">
    <div class="mnote">'.ic('monitor',13).'<span>مانیتورینگ فقط‌خواندنی است و نیازمند مجوز مانیتورینگ از تنظیمات میزکار.</span></div>
    <div class="kpi2">
      <div class="kp"><div class="k">وظایف ایجادشده</div><div class="v">۴۸۲</div><div class="d up">▲ ۶۴ در ۳۰ روز</div></div>
      <div class="kp"><div class="k">وظایف انجام‌شده</div><div class="v">۳۹۱</div><div class="d up">۸۱٪ نرخ تکمیل</div></div>
      <div class="kp"><div class="k">پرونده‌های ایجادشده</div><div class="v">۹</div><div class="d">در ۳۰ روز</div></div>
      <div class="kp"><div class="k">یادداشت‌های ایجادشده</div><div class="v">۳۷</div><div class="d">در ۳۰ روز</div></div>
    </div>
    <div class="cc"><h3>گفتگوها<span class="rng">۳۰ روز</span></h3><div class="ccin">
      <div class="bars"><div class="b" style="height:40%"></div><div class="b" style="height:55%"></div><div class="b" style="height:48%"></div><div class="b" style="height:62%"></div><div class="b" style="height:58%"></div><div class="b" style="height:71%"></div><div class="b" style="height:66%"></div><div class="b" style="height:78%"></div><div class="b" style="height:60%"></div><div class="b" style="height:84%"></div><div class="b" style="height:72%"></div><div class="b" style="height:90%"></div><div class="b" style="height:82%"></div><div class="b" style="height:95%"></div></div>
      <div class="bars-x"><span>۴ هفته پیش</span><span>این هفته</span></div></div></div>
    <div class="cc"><h3>نامه‌ها<span class="rng">۳۰ روز</span></h3><div class="ccin">
      <div class="bars"><div class="b alt" style="height:30%"></div><div class="b alt" style="height:42%"></div><div class="b alt" style="height:38%"></div><div class="b alt" style="height:50%"></div><div class="b alt" style="height:46%"></div><div class="b alt" style="height:40%"></div><div class="b alt" style="height:62%"></div><div class="b alt" style="height:54%"></div><div class="b alt" style="height:48%"></div><div class="b alt" style="height:66%"></div><div class="b alt" style="height:52%"></div><div class="b alt" style="height:70%"></div><div class="b alt" style="height:60%"></div><div class="b alt" style="height:74%"></div></div>
      <div class="bars-x"><span>۴ هفته پیش</span><span>این هفته</span></div></div></div>
    <div class="cc"><h3>میزان انجام کارها<span class="rng">۳۰ روز</span></h3><div class="ccin">
      <div class="donut-row"><div class="donut"><div class="dc">۸۱٪</div></div>
        <div class="legend">
          <div class="li"><span class="sw" style="background:var(--ok)"></span>تکمیل‌شده<span class="lv">۶۸٪</span></div>
          <div class="li"><span class="sw" style="background:var(--accent)"></span>درجریان<span class="lv">۱۶٪</span></div>
          <div class="li"><span class="sw" style="background:var(--warn)"></span>تأخیر<span class="lv">۸٪</span></div>
          <div class="li"><span class="sw" style="background:var(--paper-sunk)"></span>بازنشده<span class="lv">۸٪</span></div>
        </div></div></div></div>
    <div class="cc"><h3>وضعیت پروژه‌ها<span class="rng">۶ پروژه</span></h3><div class="ccin">
      <div class="pbl"><span class="pn">بازطراحی سایت ملت</span><span class="pp">۶۸٪</span><span class="pt"><i style="width:68%"></i></span></div>
      <div class="pbl"><span class="pn">اپ بانکی پاسارگاد</span><span class="pp">۵۱٪</span><span class="pt"><i class="late" style="width:51%"></i></span></div>
      <div class="pbl"><span class="pn">کمپین ایرانسل</span><span class="pp">۳۴٪</span><span class="pt"><i style="width:34%"></i></span></div>
      <div class="pbl" style="margin-bottom:0"><span class="pn">گزارش سالانه نوین</span><span class="pp">۸۹٪</span><span class="pt"><i class="ok" style="width:89%"></i></span></div>
    </div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="members">
    <div class="mmrow" data-open="dr-usermon"><span class="av r s38" style="background:var(--accent);color:#fff">ن.ک</span>
      <div class="mx"><div class="mn"><span class="pres on"></span>نیما کاظمی</div><div class="mr2">مدیر پروژه</div>
        <div class="mstat" style="margin-top:5px"><span>گفتگو <b>۸۴</b></span><span>وظایف <b>۱۲</b></span><span>انجام <b>۹</b></span></div></div>'.ic('caret',14).'</div>
    <div class="mmrow" data-open="dr-usermon"><span class="av r s38" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
      <div class="mx"><div class="mn"><span class="pres on"></span>مریم احمدی</div><div class="mr2">سرپرست پروژه</div>
        <div class="mstat" style="margin-top:5px"><span>گفتگو <b>۱۱۲</b></span><span>وظایف <b>۱۵</b></span><span>انجام <b>۱۴</b></span></div></div>'.ic('caret',14).'</div>
    <div class="mmrow" data-open="dr-usermon"><span class="av r s38" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
      <div class="mx"><div class="mn"><span class="pres on"></span>علی رحمانی</div><div class="mr2">توسعهٔ بک‌اند</div>
        <div class="mstat" style="margin-top:5px"><span>گفتگو <b>۶۷</b></span><span>وظایف <b>۹</b></span><span>انجام <b>۱۱</b></span></div></div>'.ic('caret',14).'</div>
    <div class="mmrow" data-open="dr-usermon"><span class="av r s38" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
      <div class="mx"><div class="mn"><span class="pres on"></span>سارا فروزان</div><div class="mr2">سرپرست برند</div>
        <div class="mstat" style="margin-top:5px"><span>گفتگو <b>۹۳</b></span><span>وظایف <b>۸</b></span><span>انجام <b>۷</b></span></div></div>'.ic('caret',14).'</div>
    <div class="mmrow" data-open="dr-usermon"><span class="av r s38" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span>
      <div class="mx"><div class="mn"><span class="pres off"></span>رضا یاوری</div><div class="mr2">توسعهٔ فرانت</div>
        <div class="mstat" style="margin-top:5px"><span>گفتگو <b>۵۸</b></span><span>وظایف <b>۱۰</b></span><span>انجام <b>۸</b></span></div></div>'.ic('caret',14).'</div>
    <div class="mmrow" data-open="dr-usermon"><span class="av r s38" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span>
      <div class="mx"><div class="mn"><span class="pres off"></span>نگار میرزایی</div><div class="mr2">موشن دیزاینر</div>
        <div class="mstat" style="margin-top:5px"><span>گفتگو <b>۴۱</b></span><span>وظایف <b>۶</b></span><span>انجام <b>۵</b></span></div></div>'.ic('caret',14).'</div>
    <div class="epad"></div>
  </div>

  <div data-panel="projects">
    <div class="cc"><h3>وضعیت کلی پروژه‌ها</h3><div class="ccin"><div class="donut-row">
      <div class="donut" style="background:conic-gradient(var(--ok) 0 33%,var(--accent) 33% 83%,var(--warn) 83% 100%)"><div class="dc">۶</div></div>
      <div class="legend">
        <div class="li"><span class="sw" style="background:var(--ok)"></span>روی روال<span class="lv">۲</span></div>
        <div class="li"><span class="sw" style="background:var(--accent)"></span>درجریان<span class="lv">۳</span></div>
        <div class="li"><span class="sw" style="background:var(--warn)"></span>دارای تأخیر<span class="lv">۱</span></div>
      </div></div></div></div>
    <div class="cc"><h3>نرخ تکمیل وظایف</h3><div class="ccin">
      <div class="pbl"><span class="pn">بازطراحی ملت</span><span class="pp">۱۱/۱۸</span><span class="pt"><i style="width:61%"></i></span></div>
      <div class="pbl"><span class="pn">اپ پاسارگاد</span><span class="pp">۵/۱۴</span><span class="pt"><i class="late" style="width:36%"></i></span></div>
      <div class="pbl"><span class="pn">کمپین ایرانسل</span><span class="pp">۷/۲۲</span><span class="pt"><i style="width:32%"></i></span></div>
      <div class="pbl" style="margin-bottom:0"><span class="pn">گزارش نوین</span><span class="pp">۲۰/۲۲</span><span class="pt"><i class="ok" style="width:90%"></i></span></div>
    </div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="tasks">
    <div class="toolbar"><span class="chip" data-open="dr-members">'.ic('person',11).'ایجادکننده</span><span class="chip" data-open="dr-members">'.ic('person',11).'مسئول</span><span class="chip">'.ic('check',11).'وضعیت</span><span class="chip">'.ic('target',11).'برچسب</span></div>
    <div class="sl">نتایج<span class="c">۴۸۲ وظیفه</span></div>
    <div class="mrow2"><div class="t">بازنگری wireframe جریان onboarding</div><div class="m"><span>اپ پاسارگاد</span><span>·</span><span>نیما کاظمی</span><span class="spill late"><span class="d"></span>تأخیر</span></div></div>
    <div class="mrow2"><div class="t">ارائهٔ نسخهٔ نهایی هویت بصری</div><div class="m"><span>بازطراحی ملت</span><span>·</span><span>سارا فروزان</span><span class="spill prog"><span class="d"></span>درجریان</span></div></div>
    <div class="mrow2"><div class="t">تنظیم repo و کنترل دسترسی تیم</div><div class="m"><span>بازطراحی ملت</span><span>·</span><span>علی رحمانی</span><span class="spill done"><span class="d"></span>انجام‌شده</span></div></div>
    <div class="mrow2"><div class="t">جمع‌بندی بازخورد کاربران فاز اول</div><div class="m"><span>کمپین ایرانسل</span><span>·</span><span>مریم احمدی</span><span class="spill prog"><span class="d"></span>درجریان</span></div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="customers">
    <div class="toolbar"><span class="chip">'.ic('target',11).'برچسب</span><span class="chip" data-open="dr-members">'.ic('person',11).'ایجادکننده</span><span class="chip">'.ic('calendar',11).'بازهٔ ایجاد</span><span class="chip">'.ic('print',11).'چاپ</span></div>
    <div class="sl">نتایج<span class="c">۲۴ پرونده</span></div>
    <div class="mrow2"><div class="t">بانک ملت</div><div class="m"><span>ایجاد: نیما کاظمی</span><span>·</span><span>۱۰ اردی ۱۴۰۴</span><span>·</span><span>مشتری کلیدی</span></div></div>
    <div class="mrow2"><div class="t">ایرانسل</div><div class="m"><span>ایجاد: سارا فروزان</span><span>·</span><span>۱۴ اردی ۱۴۰۴</span><span>·</span><span>پیگیری فروش</span></div></div>
    <div class="mrow2"><div class="t">دیجی‌کالا</div><div class="m"><span>ایجاد: مریم احمدی</span><span>·</span><span>۲ اردی ۱۴۰۴</span><span>·</span><span>قرارداد فعال</span></div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="minutes">
    <div class="toolbar"><span class="chip" data-open="dr-members">'.ic('person',11).'کارشناس</span><span class="chip" data-open="dr-members">'.ic('person',11).'رئیس</span><span class="chip">'.ic('check',11).'وضعیت</span><span class="chip">'.ic('target',11).'برچسب</span></div>
    <div class="sl">نتایج<span class="c">۹ صورتجلسه</span></div>
    <div class="mrow2"><div class="t">جلسهٔ هماهنگی فاز طراحی</div><div class="m"><span>رئیس: مریم احمدی</span><span>·</span><span>۲۴ اردی</span><span class="spill prog"><span class="d"></span>در حال تشکیل</span></div></div>
    <div class="mrow2"><div class="t">بازبینی بودجهٔ فصلی Q۳</div><div class="m"><span>رئیس: نیما کاظمی</span><span>·</span><span>۲۲ اردی</span><span class="spill late"><span class="d"></span>منتظر امضا</span></div></div>
    <div class="mrow2"><div class="t">کیک‌آف پروژهٔ گزارش نوین</div><div class="m"><span>رئیس: سارا فروزان</span><span>·</span><span>۱۸ اردی</span><span class="spill done"><span class="d"></span>عملیاتی</span></div></div>
    <div class="epad"></div>
  </div>

</div>
',
'drawers'=>'
<div class="drawer" id="dr-usermon"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('back',14).'</button><h3>مانیتورینگ کاربر</h3></div>
  <div class="dbody">
    <div style="display:flex;align-items:center;gap:11px;padding:14px;border-bottom:1px solid var(--rule)">
      <span class="av r s40" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
      <div><div style="font-size:14px;font-weight:600">مریم احمدی</div><div class="mono" style="font-size:9.5px;color:var(--ink-3)">سرپرست پروژه · عضو از فروردین ۱۴۰۳</div></div>
    </div>
    <div style="display:flex;gap:7px;padding:11px 14px;border-bottom:1px solid var(--rule-soft)">
      <button class="btn sm">'.ic('tasks',11).'کارتابل وظایف</button>
      <button class="btn sm">'.ic('clock',11).'سابقهٔ آنلاین</button>
    </div>
    <div class="um-grid">
      <div class="um-cell"><div class="k">عملکرد در گفتگوها</div><div class="v">۱۱۲</div></div>
      <div class="um-cell"><div class="k">عملکرد در نامه‌ها</div><div class="v">۲۸</div></div>
      <div class="um-cell"><div class="k">وظایف مربوط به کاربر</div><div class="v">۱۵</div></div>
      <div class="um-cell"><div class="k">محول‌شده از دیگران</div><div class="v">۹</div></div>
      <div class="um-cell"><div class="k">وظایف انجام‌شده</div><div class="v">۱۴</div></div>
      <div class="um-cell"><div class="k">پرونده‌های ایجادشده</div><div class="v">۲</div></div>
    </div>
    <div class="dsec"><h5>یادداشت‌های ایجادشده</h5><p style="font-family:var(--mono);font-size:12px">۷ یادداشت در ۳۰ روز گذشته</p></div>
    <div class="dsec" style="border-bottom:none"><h5>سابقهٔ آنلاین — ۷ روز کاری اخیر</h5>
      <div class="online-grid">
        <div class="od o3"></div><div class="od o2"></div><div class="od o3"></div><div class="od o1"></div><div class="od o3"></div><div class="od o2"></div><div class="od"></div>
      </div>
      <div style="display:flex;gap:10px;margin-top:8px;font-family:var(--mono);font-size:8.5px;color:var(--ink-3)">
        <span><i style="display:inline-block;width:9px;height:9px;background:var(--ok);vertical-align:-1px"></i> پرحضور</span>
        <span><i style="display:inline-block;width:9px;height:9px;background:var(--ok-soft);vertical-align:-1px"></i> کم‌حضور</span>
        <span><i style="display:inline-block;width:9px;height:9px;background:var(--paper-sunk);border:1px solid var(--rule);vertical-align:-1px"></i> غایب</span>
      </div></div>
  </div>
</div></div>
',
];
