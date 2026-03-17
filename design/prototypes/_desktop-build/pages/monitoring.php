<?php
$P['monitoring'] = [
'title'=>'مانیتورینگ تیم','label'=>'K.01 Team monitoring','active'=>'monitor','search'=>'جستجو در مانیتورینگ…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow:hidden;background:var(--bg);min-width:0;display:grid;grid-template-rows:auto auto 1fr}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 0}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h .h1row{display:flex;align-items:flex-end;gap:14px;padding-bottom:11px}
.page-h h1{margin:0;font-size:23px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:11px;color:var(--ink-3)}
.modtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);padding:0 24px;overflow-x:auto}
.modtab{padding:11px 14px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;display:flex;align-items:center;gap:7px;white-space:nowrap}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.modtab svg{width:14px;height:14px}
.cbody{overflow-y:auto;padding:0}
.mon-note{display:flex;gap:9px;padding:9px 24px;background:var(--accent-soft);font-size:11.5px;color:var(--accent-ink);align-items:center}
.kpi-strip{display:grid;grid-template-columns:repeat(4,1fr);border-bottom:1px solid var(--rule);background:var(--paper)}
.kpi{padding:14px 18px;border-inline-start:1px solid var(--rule)}
.kpi:first-child{border-inline-start:none}
.kpi .k{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.04em}
.kpi .v{font-family:var(--mono);font-size:28px;font-weight:600;line-height:1;margin-top:8px}
.kpi .d{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-top:7px}
.kpi .d.up{color:oklch(0.45 0.10 150)}
.mon-grid{padding:18px 24px 50px;display:grid;grid-template-columns:1fr 1fr;gap:14px;max-width:1080px}
.chartc{border:1px solid var(--rule);background:var(--paper)}
.chartc.wide{grid-column:1/-1}
.chartc h3{margin:0;font-size:13px;font-weight:600;padding:11px 15px;border-bottom:1px solid var(--rule-soft);display:flex;justify-content:space-between;align-items:baseline}
.chartc h3 .rng{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.chartc .ch-in{padding:14px 15px}
.bars{display:flex;align-items:flex-end;gap:3px;height:96px}
.bars .b{flex:1;background:var(--accent);min-height:3px}
.bars .b.alt{background:var(--accent-soft)}
.bars .b.ok{background:var(--ok)}
.bars-x{display:flex;justify-content:space-between;font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:7px}
.donut-row{display:flex;align-items:center;gap:22px}
.donut{width:120px;height:120px;border-radius:50%;flex:0 0 auto;position:relative;
  background:conic-gradient(var(--ok) 0 68%,var(--accent) 68% 84%,var(--warn) 84% 92%,var(--paper-sunk) 92% 100%)}
.donut::after{content:"";position:absolute;inset:24px;background:var(--paper);border-radius:50%}
.donut .dc{position:absolute;inset:0;display:grid;place-items:center;font-family:var(--mono);font-weight:600;font-size:20px;z-index:1}
.legend{display:flex;flex-direction:column;gap:8px}
.legend .li{display:flex;align-items:center;gap:8px;font-size:12px}
.legend .li .sw{width:11px;height:11px;flex:0 0 auto}
.legend .li .lv{margin-inline-start:auto;font-family:var(--mono);font-size:11px;color:var(--ink-2)}
.pbar-list{display:flex;flex-direction:column;gap:11px}
.pbl{display:grid;grid-template-columns:140px 1fr 42px;gap:11px;align-items:center;font-size:12px}
.pbl .pn{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pbl .pt{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.pbl .pt i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.pbl .pt i.late{background:var(--warn)}.pbl .pt i.ok{background:var(--ok)}
.pbl .pp{font-family:var(--mono);font-size:11px;text-align:end}
/* member list */
.mlist{padding:0}
.mrow{display:grid;grid-template-columns:38px 1fr repeat(4,90px) 30px;gap:12px;padding:12px 24px;border-bottom:1px solid var(--rule-soft);align-items:center;cursor:pointer;font-size:12.5px}
.mrow:hover{background:var(--paper-2)}
.mrow.head{background:var(--paper-2);font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.04em;cursor:default;border-bottom:1px solid var(--rule)}
.mrow .av{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:12px}
.mrow .mn{font-weight:600}
.mrow .mr2{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.mrow .mc{font-family:var(--mono);font-size:13px;text-align:center}
.pres{width:8px;height:8px;border-radius:50%;display:inline-block;margin-inline-end:4px}
.pres.on{background:var(--ok)}.pres.off{background:var(--ink-4)}
/* filter bar + result table */
.fbar{display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:12px 24px;background:var(--paper);border-bottom:1px solid var(--rule)}
.fsel{display:flex;align-items:center;gap:7px;border:1px solid var(--rule);background:var(--paper);padding:6px 10px;font-size:12px;cursor:pointer}
.fsel .fk{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.fsel b{font-weight:500}
.fcount{margin-inline-start:auto;font-family:var(--mono);font-size:10.5px;color:var(--ink-3)}
.dtable{margin:18px 24px;border:1px solid var(--rule);background:var(--paper)}
.dth,.dtr{display:grid;align-items:center}
.dth{padding:9px 14px;border-bottom:1px solid var(--rule);background:var(--paper-2);font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase}
.dtr{padding:11px 14px;border-bottom:1px solid var(--rule-soft);font-size:12.5px;cursor:pointer}
.dtr:last-child{border-bottom:none}
.dtr:hover{background:var(--paper-2)}
.task-cols{grid-template-columns:1fr 130px 110px 90px 90px}
.min-cols{grid-template-columns:1fr 120px 110px 100px}
.cust-cols{grid-template-columns:1fr 130px 130px 90px}
.spill{font-family:var(--mono);font-size:9.5px;padding:1px 7px;display:inline-flex;align-items:center;gap:5px}
.spill .d{width:6px;height:6px}
.spill.done{background:var(--ok-soft);color:oklch(0.42 0.10 150)}.spill.done .d{background:var(--ok)}
.spill.prog{background:var(--accent-soft);color:var(--accent-ink)}.spill.prog .d{background:var(--accent)}
.spill.late{background:var(--warn-soft);color:var(--warn)}.spill.late .d{background:var(--warn)}
/* user monitoring overlay */
.um-head{display:flex;align-items:center;gap:12px;padding:16px 18px;border-bottom:1px solid var(--rule)}
.um-head .av{width:48px;height:48px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:15px}
.um-head .un{font-size:15px;font-weight:600}
.um-head .ur{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.um-acts{display:flex;gap:6px;padding:11px 18px;border-bottom:1px solid var(--rule-soft)}
.um-grid{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:var(--rule);border:1px solid var(--rule);margin:14px 18px}
.um-cell{background:var(--paper);padding:11px 13px}
.um-cell .k{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase}
.um-cell .v{font-family:var(--mono);font-size:19px;font-weight:600;margin-top:5px}
.um-sec{padding:13px 18px;border-top:1px solid var(--rule-soft)}
.um-sec h4{margin:0 0 10px;font-family:var(--mono);font-size:10px;text-transform:uppercase;color:var(--ink-3)}
.online-grid{display:grid;grid-template-columns:repeat(14,1fr);gap:3px}
.online-grid .od{aspect-ratio:1;background:var(--paper-sunk);border:1px solid var(--rule)}
.online-grid .od.o1{background:var(--ok-soft)}.online-grid .od.o2{background:oklch(0.78 0.10 150)}.online-grid .od.o3{background:var(--ok)}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>مانیتورینگ تیم</span></div>
  <div class="h1row"><h1>مانیتورینگ تیم</h1><span class="sub">گزارش مدیریتی · ۳۰ روز گذشته · میزکار آژانس تجریش</span></div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="overview">'.ic('monitor',14).'نمای کلی</div>
  <div class="modtab" data-tab="members">'.ic('users',14).'اعضا</div>
  <div class="modtab" data-tab="projects">'.ic('projects',14).'پروژه‌ها</div>
  <div class="modtab" data-tab="tasks">'.ic('tasks',14).'وظایف</div>
  <div class="modtab" data-tab="customers">'.ic('crm',14).'پرونده مشتریان</div>
  <div class="modtab" data-tab="minutes">'.ic('meetings',14).'صورتجلسات</div>
</nav>
<div class="cbody" data-tabscope>

  <div data-panel="overview" class="on">
    <div class="mon-note">'.ic('monitor',14).'<span>مانیتورینگ فقط‌خواندنی است — داده‌ای را که جای دیگر ساخته شده رصد می‌کند. دسترسی نیازمند مجوز مانیتورینگ است.</span></div>
    <div class="kpi-strip">
      <div class="kpi"><div class="k">کل وظایف ایجادشده</div><div class="v">۴۸۲</div><div class="d up">▲ ۶۴ در ۳۰ روز</div></div>
      <div class="kpi"><div class="k">کل وظایف انجام‌شده</div><div class="v">۳۹۱</div><div class="d up">۸۱٪ نرخ تکمیل</div></div>
      <div class="kpi"><div class="k">پرونده‌های ایجادشده</div><div class="v">۹</div><div class="d">در ۳۰ روز</div></div>
      <div class="kpi"><div class="k">یادداشت‌های ایجادشده</div><div class="v">۳۷</div><div class="d">در ۳۰ روز</div></div>
    </div>
    <div class="mon-grid">
      <div class="chartc"><h3>گفتگوها<span class="rng">۳۰ روز گذشته</span></h3><div class="ch-in">
        <div class="bars">
          <div class="b" style="height:40%"></div><div class="b" style="height:55%"></div><div class="b" style="height:48%"></div><div class="b" style="height:62%"></div><div class="b" style="height:58%"></div><div class="b" style="height:71%"></div><div class="b" style="height:44%"></div><div class="b" style="height:66%"></div><div class="b" style="height:78%"></div><div class="b" style="height:60%"></div><div class="b" style="height:84%"></div><div class="b" style="height:72%"></div><div class="b" style="height:90%"></div><div class="b" style="height:68%"></div><div class="b" style="height:82%"></div><div class="b" style="height:95%"></div><div class="b" style="height:74%"></div><div class="b" style="height:88%"></div>
        </div><div class="bars-x"><span>۴ هفته پیش</span><span>این هفته</span></div></div></div>
      <div class="chartc"><h3>نامه‌ها<span class="rng">۳۰ روز گذشته</span></h3><div class="ch-in">
        <div class="bars">
          <div class="b alt" style="height:30%"></div><div class="b alt" style="height:42%"></div><div class="b alt" style="height:38%"></div><div class="b alt" style="height:50%"></div><div class="b alt" style="height:36%"></div><div class="b alt" style="height:58%"></div><div class="b alt" style="height:46%"></div><div class="b alt" style="height:40%"></div><div class="b alt" style="height:62%"></div><div class="b alt" style="height:54%"></div><div class="b alt" style="height:48%"></div><div class="b alt" style="height:66%"></div><div class="b alt" style="height:52%"></div><div class="b alt" style="height:70%"></div><div class="b alt" style="height:60%"></div><div class="b alt" style="height:74%"></div><div class="b alt" style="height:56%"></div><div class="b alt" style="height:64%"></div>
        </div><div class="bars-x"><span>۴ هفته پیش</span><span>این هفته</span></div></div></div>
      <div class="chartc"><h3>میزان انجام کارها<span class="rng">۳۰ روز گذشته</span></h3><div class="ch-in">
        <div class="donut-row">
          <div class="donut"><div class="dc">۸۱٪</div></div>
          <div class="legend">
            <div class="li"><span class="sw" style="background:var(--ok)"></span>تکمیل‌شده<span class="lv">۶۸٪</span></div>
            <div class="li"><span class="sw" style="background:var(--accent)"></span>درجریان<span class="lv">۱۶٪</span></div>
            <div class="li"><span class="sw" style="background:var(--warn)"></span>دارای تأخیر<span class="lv">۸٪</span></div>
            <div class="li"><span class="sw" style="background:var(--paper-sunk)"></span>بازنشده<span class="lv">۸٪</span></div>
          </div>
        </div></div></div>
      <div class="chartc"><h3>وضعیت پروژه‌ها<span class="rng">۶ پروژهٔ فعال</span></h3><div class="ch-in">
        <div class="pbar-list">
          <div class="pbl"><span class="pn">بازطراحی سایت ملت</span><span class="pt"><i style="width:68%"></i></span><span class="pp">۶۸٪</span></div>
          <div class="pbl"><span class="pn">اپ بانکی پاسارگاد</span><span class="pt"><i class="late" style="width:51%"></i></span><span class="pp">۵۱٪</span></div>
          <div class="pbl"><span class="pn">کمپین ایرانسل</span><span class="pt"><i style="width:34%"></i></span><span class="pp">۳۴٪</span></div>
          <div class="pbl"><span class="pn">گزارش سالانه نوین</span><span class="pt"><i class="ok" style="width:89%"></i></span><span class="pp">۸۹٪</span></div>
        </div></div></div>
    </div>
  </div>

  <div data-panel="members">
    <div class="mlist">
      <div class="mrow head"><span></span><span>عضو</span><span class="mc">گفتگو</span><span class="mc">وظایف من</span><span class="mc">انجام‌شده</span><span class="mc">پرونده</span><span></span></div>
      <div class="mrow" data-open="dr-usermon"><span class="av" style="background:var(--accent);color:#fff">ن.ک</span><div><div class="mn"><span class="pres on"></span>نیما کاظمی</div><div class="mr2">مدیر پروژه</div></div><span class="mc">۸۴</span><span class="mc">۱۲</span><span class="mc">۹</span><span class="mc">۳</span><span>'.ic('caret',14).'</span></div>
      <div class="mrow" data-open="dr-usermon"><span class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div><div class="mn"><span class="pres on"></span>مریم احمدی</div><div class="mr2">سرپرست پروژه</div></div><span class="mc">۱۱۲</span><span class="mc">۱۵</span><span class="mc">۱۴</span><span class="mc">۲</span><span>'.ic('caret',14).'</span></div>
      <div class="mrow" data-open="dr-usermon"><span class="av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><div><div class="mn"><span class="pres on"></span>علی رحمانی</div><div class="mr2">توسعهٔ بک‌اند</div></div><span class="mc">۶۷</span><span class="mc">۹</span><span class="mc">۱۱</span><span class="mc">۱</span><span>'.ic('caret',14).'</span></div>
      <div class="mrow" data-open="dr-usermon"><span class="av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><div><div class="mn"><span class="pres on"></span>سارا فروزان</div><div class="mr2">سرپرست برند</div></div><span class="mc">۹۳</span><span class="mc">۸</span><span class="mc">۷</span><span class="mc">۲</span><span>'.ic('caret',14).'</span></div>
      <div class="mrow" data-open="dr-usermon"><span class="av" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><div><div class="mn"><span class="pres off"></span>رضا یاوری</div><div class="mr2">توسعهٔ فرانت</div></div><span class="mc">۵۸</span><span class="mc">۱۰</span><span class="mc">۸</span><span class="mc">۱</span><span>'.ic('caret',14).'</span></div>
      <div class="mrow" data-open="dr-usermon"><span class="av" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span><div><div class="mn"><span class="pres off"></span>نگار میرزایی</div><div class="mr2">موشن دیزاینر</div></div><span class="mc">۴۱</span><span class="mc">۶</span><span class="mc">۵</span><span class="mc">۰</span><span>'.ic('caret',14).'</span></div>
    </div>
  </div>

  <div data-panel="projects">
    <div class="mon-grid">
      <div class="chartc"><h3>وضعیت کلی پروژه‌ها</h3><div class="ch-in"><div class="donut-row">
        <div class="donut" style="background:conic-gradient(var(--ok) 0 33%,var(--accent) 33% 83%,var(--warn) 83% 100%)"><div class="dc">۶</div></div>
        <div class="legend">
          <div class="li"><span class="sw" style="background:var(--ok)"></span>روی روال<span class="lv">۲ پروژه</span></div>
          <div class="li"><span class="sw" style="background:var(--accent)"></span>درجریان<span class="lv">۳ پروژه</span></div>
          <div class="li"><span class="sw" style="background:var(--warn)"></span>دارای تأخیر<span class="lv">۱ پروژه</span></div>
        </div></div></div></div>
      <div class="chartc"><h3>نرخ تکمیل وظایف هر پروژه</h3><div class="ch-in"><div class="pbar-list">
        <div class="pbl"><span class="pn">بازطراحی ملت</span><span class="pt"><i style="width:61%"></i></span><span class="pp">۱۱/۱۸</span></div>
        <div class="pbl"><span class="pn">اپ پاسارگاد</span><span class="pt"><i class="late" style="width:36%"></i></span><span class="pp">۵/۱۴</span></div>
        <div class="pbl"><span class="pn">کمپین ایرانسل</span><span class="pt"><i style="width:32%"></i></span><span class="pp">۷/۲۲</span></div>
        <div class="pbl"><span class="pn">گزارش نوین</span><span class="pt"><i class="ok" style="width:90%"></i></span><span class="pp">۲۰/۲۲</span></div>
      </div></div></div>
      <div class="chartc wide"><h3>روند پیشرفت پروژه‌ها<span class="rng">مقایسهٔ ۳۰ روزه</span></h3><div class="ch-in">
        <div class="bars" style="height:120px">
          <div class="b ok" style="height:40%"></div><div class="b ok" style="height:48%"></div><div class="b ok" style="height:55%"></div><div class="b ok" style="height:61%"></div><div class="b ok" style="height:68%"></div>
          <div class="b" style="height:20%"></div><div class="b" style="height:26%"></div><div class="b" style="height:30%"></div><div class="b" style="height:33%"></div><div class="b" style="height:34%"></div>
          <div class="b alt" style="height:30%"></div><div class="b alt" style="height:38%"></div><div class="b alt" style="height:42%"></div><div class="b alt" style="height:47%"></div><div class="b alt" style="height:51%"></div>
        </div>
        <div class="bars-x"><span>بازطراحی ملت</span><span>کمپین ایرانسل</span><span>اپ پاسارگاد</span></div></div></div>
    </div>
  </div>

  <div data-panel="tasks">
    <div class="fbar">
      <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">فیلتر:</span>
      <span class="fsel" data-open="dr-members"><span class="fk">ایجادکننده</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel" data-open="dr-members"><span class="fk">مسئول</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">وضعیت</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">دسته‌بندی</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">برچسب</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fcount">۴۸۲ وظیفه</span>
    </div>
    <div class="dtable">
      <div class="dth task-cols"><span>عنوان وظیفه</span><span>پروژه</span><span>مسئول</span><span>وضعیت</span><span>سررسید</span></div>
      <div class="dtr task-cols"><span><b style="font-weight:600">بازنگری wireframe جریان onboarding</b></span><span style="color:var(--ink-3)">اپ پاسارگاد</span><span style="color:var(--ink-3)">نیما کاظمی</span><span><span class="spill late"><span class="d"></span>تأخیر</span></span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۲۱ اردی</span></div>
      <div class="dtr task-cols"><span><b style="font-weight:600">ارائهٔ نسخهٔ نهایی هویت بصری</b></span><span style="color:var(--ink-3)">بازطراحی ملت</span><span style="color:var(--ink-3)">سارا فروزان</span><span><span class="spill prog"><span class="d"></span>درجریان</span></span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">امروز</span></div>
      <div class="dtr task-cols"><span><b style="font-weight:600">تنظیم repo و کنترل دسترسی تیم</b></span><span style="color:var(--ink-3)">بازطراحی ملت</span><span style="color:var(--ink-3)">علی رحمانی</span><span><span class="spill done"><span class="d"></span>انجام‌شده</span></span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۲۲ اردی</span></div>
      <div class="dtr task-cols"><span><b style="font-weight:600">جمع‌بندی بازخورد کاربران فاز اول</b></span><span style="color:var(--ink-3)">کمپین ایرانسل</span><span style="color:var(--ink-3)">مریم احمدی</span><span><span class="spill prog"><span class="d"></span>درجریان</span></span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۲۹ اردی</span></div>
    </div>
  </div>

  <div data-panel="customers">
    <div class="fbar">
      <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">فیلتر:</span>
      <span class="fsel"><span class="fk">برچسب</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">قابل مشاهده برای</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel" data-open="dr-members"><span class="fk">ایجادکننده</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">بازهٔ ایجاد</span><b>۳۰ روز</b>'.ic('caret',11).'</span>
      <span class="fcount">۲۴ پرونده</span>
      <button class="btn" style="margin-inline-start:8px">'.ic('print',12).'چاپ / خروجی جدولی</button>
    </div>
    <div class="dtable">
      <div class="dth cust-cols"><span>نام مشتری</span><span>ایجادکننده</span><span>تاریخ ایجاد</span><span>برچسب</span></div>
      <div class="dtr cust-cols"><span><b style="font-weight:600">بانک ملت</b></span><span style="color:var(--ink-3)">نیما کاظمی</span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۱۰ اردی ۱۴۰۴</span><span style="color:var(--ink-3)">مشتری کلیدی</span></div>
      <div class="dtr cust-cols"><span><b style="font-weight:600">ایرانسل</b></span><span style="color:var(--ink-3)">سارا فروزان</span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۱۴ اردی ۱۴۰۴</span><span style="color:var(--ink-3)">پیگیری فروش</span></div>
      <div class="dtr cust-cols"><span><b style="font-weight:600">دیجی‌کالا</b></span><span style="color:var(--ink-3)">مریم احمدی</span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۲ اردی ۱۴۰۴</span><span style="color:var(--ink-3)">قرارداد فعال</span></div>
    </div>
  </div>

  <div data-panel="minutes">
    <div class="fbar">
      <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">فیلتر:</span>
      <span class="fsel"><span class="fk">کارشناس</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">رئیس جلسه</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">عضو جلسه</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fsel"><span class="fk">وضعیت</span><b>همه</b>'.ic('caret',11).'</span>
      <span class="fcount">۹ صورتجلسه</span>
    </div>
    <div class="dtable">
      <div class="dth min-cols"><span>موضوع جلسه</span><span>رئیس جلسه</span><span>تاریخ</span><span>وضعیت</span></div>
      <div class="dtr min-cols"><span><b style="font-weight:600">جلسهٔ هماهنگی فاز طراحی</b></span><span style="color:var(--ink-3)">مریم احمدی</span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۲۴ اردی</span><span><span class="spill prog"><span class="d"></span>در حال تشکیل</span></span></div>
      <div class="dtr min-cols"><span><b style="font-weight:600">بازبینی بودجهٔ فصلی Q۳</b></span><span style="color:var(--ink-3)">نیما کاظمی</span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۲۲ اردی</span><span><span class="spill late"><span class="d"></span>منتظر امضا</span></span></div>
      <div class="dtr min-cols"><span><b style="font-weight:600">کیک‌آف پروژهٔ گزارش نوین</b></span><span style="color:var(--ink-3)">سارا فروزان</span><span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۱۸ اردی</span><span><span class="spill done"><span class="d"></span>عملیاتی</span></span></div>
    </div>
  </div>

</div>',
'drawers'=>'
<div class="overlay" id="dr-usermon"><div class="ov-scrim" data-close></div><div class="ov-card side">
  <div class="ov-h"><h3>مانیتورینگ کاربر</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="um-head"><span class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
      <div><div class="un">مریم احمدی</div><div class="ur">سرپرست پروژه · عضو از فروردین ۱۴۰۳</div></div></div>
    <div class="um-acts">
      <button class="btn">'.ic('tasks',12).'مشاهدهٔ کارتابل وظایف</button>
      <button class="btn">'.ic('clock',12).'سابقهٔ آنلاین</button>
    </div>
    <div class="um-grid">
      <div class="um-cell"><div class="k">عملکرد در گفتگوها</div><div class="v">۱۱۲</div></div>
      <div class="um-cell"><div class="k">عملکرد در نامه‌ها</div><div class="v">۲۸</div></div>
      <div class="um-cell"><div class="k">وظایف مربوط به کاربر</div><div class="v">۱۵</div></div>
      <div class="um-cell"><div class="k">محول‌شده از دیگران</div><div class="v">۹</div></div>
      <div class="um-cell"><div class="k">وظایف انجام‌شده</div><div class="v">۱۴</div></div>
      <div class="um-cell"><div class="k">پرونده‌های ایجادشده</div><div class="v">۲</div></div>
    </div>
    <div class="um-sec"><h4>یادداشت‌های ایجادشده</h4>
      <div style="font-family:var(--mono);font-size:13px">۷ یادداشت در ۳۰ روز گذشته</div></div>
    <div class="um-sec"><h4>سابقهٔ آنلاین — ۱۴ روز کاری اخیر</h4>
      <div class="online-grid">
        <div class="od o3"></div><div class="od o2"></div><div class="od o3"></div><div class="od o1"></div><div class="od o3"></div><div class="od o2"></div><div class="od"></div>
        <div class="od o3"></div><div class="od o3"></div><div class="od o2"></div><div class="od o3"></div><div class="od o1"></div><div class="od o2"></div><div class="od"></div>
      </div>
      <div style="display:flex;gap:12px;margin-top:9px;font-family:var(--mono);font-size:9px;color:var(--ink-3)">
        <span><span class="sw" style="display:inline-block;width:9px;height:9px;background:var(--ok);vertical-align:-1px"></span> پرحضور</span>
        <span><span class="sw" style="display:inline-block;width:9px;height:9px;background:var(--ok-soft);vertical-align:-1px"></span> کم‌حضور</span>
        <span><span class="sw" style="display:inline-block;width:9px;height:9px;background:var(--paper-sunk);border:1px solid var(--rule);vertical-align:-1px"></span> غایب</span>
        <a style="color:var(--accent-ink);margin-inline-start:auto;cursor:pointer">نمایش جدولی</a>
      </div></div>
  </div>
</div></div>
',
];
