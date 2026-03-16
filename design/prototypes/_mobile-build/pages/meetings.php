<?php
$P['meetings'] = [
'title'=>'صورتجلسه‌ها','label'=>'G.01 Meeting Minutes','active'=>'meetings',
'css'=>'
.page-h{padding:12px 14px 10px;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h .h1r{display:flex;align-items:center;justify-content:space-between}
.page-h h1{font-size:20px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:4px}
.page-h .sub b{color:var(--ink-2)}
.mr{display:flex;gap:11px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper)}
.mr:active{background:var(--paper-2)}
.mr .mri{width:32px;height:32px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mr.adv .mri{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.mr .mrx{flex:1;min-width:0}
.mr .mrs{font-size:13px;font-weight:600;line-height:1.5}
.mr .mrm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:4px;display:flex;gap:6px;flex-wrap:wrap}
.mr .mrt{display:flex;gap:5px;margin-top:7px}
.mtag{font-family:var(--mono);font-size:8.5px;padding:1px 6px;border:1px solid var(--rule);background:var(--paper-2);color:var(--ink-2)}
.mtag.adv{background:var(--accent-soft);border-color:transparent;color:var(--accent-ink)}
.mst{font-family:var(--mono);font-size:8.5px;padding:1px 6px;display:inline-flex;align-items:center;gap:4px}
.mst .d{width:5px;height:5px}
.mst.draft{background:var(--paper-2);border:1px solid var(--rule);color:var(--ink-3)}
.mst.forming{background:var(--accent-soft);color:var(--accent-ink)}.mst.forming .d{background:var(--accent)}
.mst.sign{background:var(--warn-soft);color:var(--warn)}.mst.sign .d{background:var(--warn)}
.mst.live{background:var(--ok-soft);color:oklch(0.42 0.10 150)}.mst.live .d{background:var(--ok)}
/* detail drawer */
.mvhead{padding:12px 14px;border-bottom:1px solid var(--rule)}
.mvhead .mvs{font-size:14px;font-weight:600;line-height:1.45}
.mvhead .mvm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:6px;display:flex;gap:8px;flex-wrap:wrap}
.mvhead .mvm b{color:var(--ink-2)}
.mvhead .mva{display:flex;gap:6px;margin-top:9px}
.mvtabs{display:flex;gap:0;overflow-x:auto;background:var(--paper-2);border-bottom:1px solid var(--rule)}
.mvtab{padding:9px 12px;font-size:11.5px;color:var(--ink-2);white-space:nowrap;border-bottom:2px solid transparent;display:flex;align-items:center;gap:5px;flex:0 0 auto}
.mvtab .i{width:12px;height:12px}
.mvtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.msec{margin:12px 14px;border:1px solid var(--rule);background:var(--paper)}
.msec h4{font-size:12px;font-weight:600;padding:9px 11px;border-bottom:1px solid var(--rule-soft);display:flex;justify-content:space-between;align-items:center}
.msec h4 .ha{font-family:var(--mono);font-size:9px;color:var(--accent-ink)}
.msec .mscin{padding:10px 11px}
.agenda{font-size:12px;color:var(--ink-2);line-height:1.95;white-space:pre-line}
.rolegrid{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:var(--rule);border:1px solid var(--rule)}
.rolec{background:var(--paper);padding:8px 9px}
.rolec .rk{font-family:var(--mono);font-size:8.5px;text-transform:uppercase;color:var(--ink-3);margin-bottom:5px}
.rolec .rp{display:flex;align-items:center;gap:6px;font-size:11.5px;font-weight:500}
.mbrow{display:flex;align-items:center;gap:9px;padding:7px 0;border-bottom:1px solid var(--rule-soft)}
.mbrow:last-child{border-bottom:none}
.mbrow .nm{font-size:12px;font-weight:500}
.mbrow .rl{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.extp{font-family:var(--mono);font-size:8px;background:oklch(0.94 0.04 60);border:1px solid oklch(0.86 0.05 60);color:oklch(0.40 0.10 60);padding:1px 5px;margin-inline-start:auto}
.reso{border:1px solid var(--rule);background:var(--paper);margin-bottom:8px}
.reso .rh{display:flex;gap:8px;padding:9px 10px}
.reso .rn{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.reso .rt{font-size:12px;font-weight:500;line-height:1.55;flex:1}
.reso .rf{display:flex;gap:10px;align-items:center;padding:7px 10px;border-top:1px solid var(--rule-soft);font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.reso .rf .urg{color:var(--warn)}
.attr{display:flex;align-items:center;gap:9px;padding:8px 0;border-bottom:1px solid var(--rule-soft)}
.attr:last-child{border-bottom:none}
.attr .nm{flex:1;font-size:12px;font-weight:500}
.attg{display:flex;border:1px solid var(--rule)}
.attg button{min-height:30px;padding:5px 11px;font-size:10px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-3)}
.attg button:first-child{border-inline-start:none}
.attg button.on-p{background:var(--ok);color:#fff}
.attg button.on-a{background:var(--warn);color:#fff}
.reportit{border-inline-start:2px solid var(--accent);background:var(--paper-2);padding:7px 10px;margin-top:8px;font-size:11.5px;line-height:1.7}
.reportit .rih{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);margin-bottom:3px}
.reportit .rih b{color:var(--ink-2)}
.signb{display:flex;align-items:center;gap:12px;padding:11px;border:1px solid var(--rule);background:var(--paper)}
.signb .sr{font-family:var(--mono);font-size:20px;font-weight:600}
.signb .sx{flex:1}
.signb .bar{margin-top:6px}
.notice{display:flex;gap:8px;padding:9px 11px;background:var(--accent-soft);color:var(--accent-ink);font-size:11px;line-height:1.6}
.notice.warn{background:var(--warn-soft);color:var(--warn)}
.wiztabs{display:flex;border-bottom:1px solid var(--rule);background:var(--paper-2)}
.wiztab{flex:1;text-align:center;padding:9px;font-size:11.5px;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.wiztab:first-child{border-inline-start:none}
.wiztab.on{background:var(--paper);color:var(--ink);font-weight:600}
.tmpl{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule-soft)}
.tmpl .ti{width:30px;height:30px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.tmpl b{font-size:12.5px;font-weight:600;display:block}
.tmpl span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
',
'screen'=>'
<div class="page-h">
  <div class="h1r"><h1>صورتجلسه‌ها</h1><button class="btn primary sm" data-open="dr-newmeeting">'.ic('plus',12).'جدید</button></div>
  <div class="sub"><b>۹</b> صورتجلسه · ساده و پیشرفته — ساخته‌شده در پروژه‌ها</div>
</div>
<div class="toolbar" data-select style="background:var(--paper-2)">
  <span class="seg"><button class="on">همه ۹</button><button>ساده ۵</button><button>پیشرفته ۴</button></span>
  <span class="tdiv"></span>
  <button class="chip" data-open="dr-filters">'.ic('filter',11).'فیلتر</button>
</div>

<div class="mr adv" data-open="dr-meetingview">
  <span class="mri">'.ic('meetings',16).'</span>
  <div class="mrx"><div class="mrs">جلسهٔ هماهنگی فاز طراحی — بازطراحی سایت ملت</div>
    <div class="mrm"><span>بازطراحی سایت ملت</span><span>·</span><span>۲۴ اردیبهشت ۱۰:۰۰</span></div>
    <div class="mrt"><span class="mtag adv">پیشرفته</span><span class="mst forming"><span class="d"></span>در حال تشکیل</span></div></div>
</div>
<div class="mr adv" data-open="dr-meetingview">
  <span class="mri">'.ic('meetings',16).'</span>
  <div class="mrx"><div class="mrs">بازبینی بودجهٔ فصلی Q۳ و تخصیص منابع</div>
    <div class="mrm"><span>کمپین ایرانسل</span><span>·</span><span>۲۲ اردیبهشت</span></div>
    <div class="mrt"><span class="mtag adv">پیشرفته</span><span class="mst sign"><span class="d"></span>منتظر امضا</span></div></div>
</div>
<div class="mr" data-open="dr-meetingview">
  <span class="mri">'.ic('doc',16).'</span>
  <div class="mrx"><div class="mrs">جمع‌بندی نشست هفتگی تیم — هفتهٔ ۸</div>
    <div class="mrm"><span>بازطراحی سایت ملت</span><span>·</span><span>۲۰ اردیبهشت</span></div>
    <div class="mrt"><span class="mtag">ساده</span><span class="mst live"><span class="d"></span>ثبت‌شده</span></div></div>
</div>
<div class="mr adv" data-open="dr-meetingview">
  <span class="mri">'.ic('meetings',16).'</span>
  <div class="mrx"><div class="mrs">کیک‌آف پروژهٔ گزارش سالانه نوین</div>
    <div class="mrm"><span>گزارش سالانه نوین</span><span>·</span><span>۱۸ اردیبهشت</span></div>
    <div class="mrt"><span class="mtag adv">پیشرفته</span><span class="mst live"><span class="d"></span>عملیاتی</span></div></div>
</div>
<div class="mr" data-open="dr-meetingview">
  <span class="mri">'.ic('doc',16).'</span>
  <div class="mrx"><div class="mrs">هماهنگی تحویل assetهای برند</div>
    <div class="mrm"><span>بازطراحی سایت ملت</span><span>·</span><span>۱۶ اردیبهشت</span></div>
    <div class="mrt"><span class="mtag">ساده</span><span class="mst live"><span class="d"></span>ثبت‌شده</span></div></div>
</div>
<div class="mr adv" data-open="dr-meetingview">
  <span class="mri">'.ic('meetings',16).'</span>
  <div class="mrx"><div class="mrs">جلسهٔ پیش‌نویس کمیتهٔ کیفیت</div>
    <div class="mrm"><span>بازطراحی سایت ملت</span><span>·</span><span>پیش‌رو ۲۸ اردیبهشت</span></div>
    <div class="mrt"><span class="mtag adv">پیشرفته</span><span class="mst draft"><span class="d"></span>پیش‌نویس</span></div></div>
</div>
<div class="mr" data-open="dr-meetingview">
  <span class="mri">'.ic('doc',16).'</span>
  <div class="mrx"><div class="mrs">بررسی بازخورد کاربران فاز اول</div>
    <div class="mrm"><span>اپ بانکی پاسارگاد</span><span>·</span><span>۱۲ اردیبهشت</span></div>
    <div class="mrt"><span class="mtag">ساده</span><span class="mst live"><span class="d"></span>ثبت‌شده</span></div></div>
</div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-meetingview"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('back',14).'</button><h3>نمای صورتجلسه</h3>
    <button class="dclose" data-open="dr-mtgmenu">'.ic('more',13).'</button></div>
  <div class="mvhead">
    <div class="mvs">جلسهٔ هماهنگی فاز طراحی — بازطراحی سایت ملت</div>
    <div class="mvm"><span>نوع: <b>پیشرفته</b></span><span>·</span><span><b>۲۴ اردیبهشت ۱۴۰۴ ۱۰:۰۰</b></span><span>·</span><span class="mst forming"><span class="d"></span>در حال تشکیل</span></div>
    <div class="mva"><button class="btn sm">'.ic('edit',11).'ویرایش</button><button class="btn sm" data-open="dr-mprint">'.ic('print',11).'چاپ</button><button class="btn sm" data-open="dr-mhistory">'.ic('clock',11).'سابقه</button></div>
  </div>
  <div class="mvtabs" data-tabset>
    <div class="mvtab" data-tab="info">'.ic('doc',12).'اطلاعات</div>
    <div class="mvtab" data-tab="members">'.ic('users',12).'اعضا</div>
    <div class="mvtab on" data-tab="reso">'.ic('check',12).'مصوبات</div>
    <div class="mvtab" data-tab="att">'.ic('person',12).'حضور</div>
    <div class="mvtab" data-tab="reports">'.ic('doc',12).'گزارشات</div>
    <div class="mvtab" data-tab="sms">'.ic('chat',12).'پیامک</div>
    <div class="mvtab" data-tab="final">'.ic('flag',12).'ثبت نهایی</div>
  </div>
  <div class="dbody" data-tabscope>

    <div data-panel="info">
      <div class="msec"><h4>اطلاعات صورتجلسه</h4><div class="mscin">
        <div class="frow"><span class="fk">تاریخ</span><span class="fv">پنج‌شنبه ۲۴ اردیبهشت ۱۴۰۴</span></div>
        <div class="frow"><span class="fk">ساعت</span><span class="fv">۱۰:۰۰</span></div>
        <div class="frow"><span class="fk">مکان</span><span class="fv">اتاق جلسه ۲ — دفتر تجریش</span></div>
        <div class="frow"><span class="fk">برچسب</span><span class="fv"><span class="tag dz">طراحی</span></span></div>
        <div class="frow" style="border-bottom:none"><span class="fk">یادآوری</span><span class="fv">۲ ساعت پیش از جلسه — پیامک</span></div>
      </div></div>
      <div class="msec"><h4>موضوع و دستور جلسه</h4><div class="mscin">
        <div class="agenda">هماهنگی تیم برای ورود به فاز طراحی.
۱) مرور خروجی فاز کشف و جمع‌بندی پرسوناها.
۲) تعیین مسئول هر بخش از سیستم طراحی.
۳) توافق روی تاریخ تحویل وایرفریم‌ها.
۴) بررسی ریسک‌های زمان‌بندی.</div>
      </div></div>
    </div>

    <div data-panel="members">
      <div class="msec"><h4>نقش‌های جلسه</h4><div class="mscin">
        <div class="rolegrid">
          <div class="rolec"><div class="rk">کارشناس</div><div class="rp"><span class="av r s20" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>سارا فروزان</div></div>
          <div class="rolec"><div class="rk">رئیس جلسه</div><div class="rp"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی</div></div>
          <div class="rolec"><div class="rk">دبیر جلسه</div><div class="rp"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی</div></div>
          <div class="rolec"><div class="rk">ناظر اجرا</div><div class="rp"><span class="av r s20" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی</div></div>
        </div>
      </div></div>
      <div class="msec"><h4>اعضای جلسه<span class="ha">۶ نفر</span></h4><div class="mscin">
        <div class="mbrow"><span class="av r s28" style="background:var(--accent);color:#fff">ن.ک</span><div><div class="nm">نیما کاظمی</div><div class="rl">مدیر پروژه · دبیر</div></div></div>
        <div class="mbrow"><span class="av r s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div><div class="nm">مریم احمدی</div><div class="rl">سرپرست · رئیس</div></div></div>
        <div class="mbrow"><span class="av r s28" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><div><div class="nm">سارا فروزان</div><div class="rl">برند · کارشناس</div></div></div>
        <div class="mbrow"><span class="av r s28" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><div><div class="nm">علی رحمانی</div><div class="rl">بک‌اند · ناظر</div></div></div>
        <div class="mbrow"><span class="av r s28" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><div><div class="nm">رضا یاوری</div><div class="rl">فرانت</div></div></div>
        <div class="mbrow"><span class="av r s28" style="background:var(--paper-sunk);color:var(--ink-3)">ح.ک</span><div><div class="nm">حسن کریمی</div><div class="rl">نمایندهٔ کارفرما</div></div><span class="extp">مهمان خارجی</span></div>
      </div></div>
    </div>

    <div data-panel="reso" class="on">
      <div style="padding:12px 14px 0"><div class="notice">'.ic('check',13).'<span>هر مصوبه یک وظیفه می‌سازد؛ پس از عملیاتی‌شدن، وظایف ارجاع می‌شوند.</span></div></div>
      <div class="msec"><h4>مصوبات جلسه<span class="ha" data-open="dr-reso">+ افزودن</span></h4><div class="mscin">
        <div class="reso"><div class="rh"><span class="rn">۱</span><span class="rt">نهایی‌سازی سیستم طراحی و تحویل استایل‌گاید به تیم فرانت.</span></div>
          <div class="rf"><span class="av r s20" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span>سارا فروزان</span><span>سررسید ۳۰ اردی</span></div></div>
        <div class="reso"><div class="rh"><span class="rn">۲</span><span class="rt">آماده‌سازی محیط staging و pipeline استقرار خودکار.</span></div>
          <div class="rf"><span class="av r s20" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><span>علی رحمانی</span><span class="urg">سررسید ۲۸ اردی</span></div></div>
        <div class="reso"><div class="rh"><span class="rn">۳</span><span class="rt">هماهنگی با تیم کارفرما برای محتوای صفحات داخلی.</span></div>
          <div class="rf"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span><span>نیما کاظمی</span><span>سررسید ۲ خرداد</span></div></div>
      </div></div>
    </div>

    <div data-panel="att">
      <div class="msec"><h4>حضور و غیاب<span class="ha">۵ حاضر · ۱ غایب</span></h4><div class="mscin">
        <div class="attr"><span class="av r s24" style="background:var(--accent);color:#fff">ن.ک</span><span class="nm">نیما کاظمی</span><div class="attg"><button class="on-p">حاضر</button><button>غایب</button></div></div>
        <div class="attr"><span class="av r s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="nm">مریم احمدی</span><div class="attg"><button class="on-p">حاضر</button><button>غایب</button></div></div>
        <div class="attr"><span class="av r s24" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span class="nm">سارا فروزان</span><div class="attg"><button class="on-p">حاضر</button><button>غایب</button></div></div>
        <div class="attr"><span class="av r s24" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><span class="nm">علی رحمانی</span><div class="attg"><button class="on-p">حاضر</button><button>غایب</button></div></div>
        <div class="attr"><span class="av r s24" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="nm">رضا یاوری</span><div class="attg"><button class="on-p">حاضر</button><button>غایب</button></div></div>
        <div class="attr"><span class="av r s24" style="background:var(--paper-sunk);color:var(--ink-3)">ح.ک</span><span class="nm">حسن کریمی</span><div class="attg"><button>حاضر</button><button class="on-a">غایب</button></div></div>
      </div></div>
    </div>

    <div data-panel="reports">
      <div class="msec"><h4>ثبت گزارش جدید</h4><div class="mscin">
        <textarea style="width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px;font-size:12px;min-height:64px;resize:none;outline:none;font-family:var(--sans)" placeholder="گزارش جلسه را بنویسید…"></textarea>
        <div style="margin-top:8px;text-align:end"><button class="btn primary sm">'.ic('plus',11).'ثبت گزارش</button></div>
      </div></div>
      <div class="msec"><h4>سابقهٔ گزارشات</h4><div class="mscin">
        <div class="reportit"><div class="rih"><b>نیما کاظمی</b> · ۲۴ اردیبهشت ۱۱:۴۰</div>جلسه طبق دستور پیش رفت. روی تاریخ تحویل وایرفریم توافق شد.</div>
        <div class="reportit"><div class="rih"><b>مریم احمدی</b> · ۲۴ اردیبهشت ۱۱:۵۵</div>ریسک اصلی وابستگی به محتوای کارفرماست.</div>
      </div></div>
    </div>

    <div data-panel="sms">
      <div class="msec"><h4>پیامک به اعضا</h4><div class="mscin">
        <textarea style="width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px;font-size:12px;min-height:74px;resize:none;outline:none;font-family:var(--sans)">با تشکر از حضور شما در جلسهٔ هماهنگی فاز طراحی. مصوبات پس از امضا ابلاغ خواهد شد.</textarea>
        <div style="margin-top:8px;display:flex;align-items:center;gap:9px"><span class="mono" style="font-size:9px;color:var(--ink-3)">گیرندگان: ۶ عضو</span><span class="tb-sp" style="flex:1"></span><button class="btn primary sm">'.ic('chat',11).'ارسال پیامک</button></div>
      </div></div>
    </div>

    <div data-panel="final">
      <div style="padding:12px 14px 0"><div class="notice warn">'.ic('flag',13).'<span>پس از ارسال جهت امضا، صورتجلسه قفل ویرایش می‌شود. با رسیدن امضاها به «نصف به‌علاوهٔ یک» صورتجلسه عملیاتی می‌شود.</span></div></div>
      <div class="msec"><h4>وضعیت امضا</h4><div class="mscin">
        <div class="signb"><span class="sr">۰ / ۵</span><div class="sx"><div style="font-size:11px;color:var(--ink-2)">هنوز ارسال نشده — حد نصاب: <b>۳ امضا</b></div><div class="bar" style="margin-top:6px"><i style="width:0%"></i></div></div></div>
        <div style="margin-top:11px"><button class="btn primary block" data-open="dr-mfinal">'.ic('flag',12).'ارسال جهت امضاء</button></div>
      </div></div>
    </div>

  </div>
</div></div>

<div class="drawer" id="dr-newmeeting"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>صورتجلسهٔ جدید</h3>
    <button class="dclose" data-open="dr-mtemplate" title="کپی از الگو">'.ic('copy',13).'</button>
    <button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody" data-tabscope>
    <div class="fld"><label>نوع صورتجلسه</label><span class="seg" data-select><button class="on">ساده</button><button>پیشرفته</button></span></div>
    <div class="wiztabs" data-tabset><div class="wiztab on" data-tab="w1">۱ · اطلاعات جلسه</div><div class="wiztab" data-tab="w2">۲ · اعضا و مصوبات</div></div>
    <div data-panel="w1" class="on">
      <div class="fld"><label>تاریخ و ساعت جلسه</label><input value="۲۴ اردیبهشت ۱۴۰۴ — ۱۰:۰۰"></div>
      <div class="fld"><label>مکان</label><input placeholder="محل برگزاری…"></div>
      <div class="fld"><label>برچسب</label><input placeholder="برچسب جلسه…"></div>
      <div class="fld" style="border-bottom:none"><label>موضوع و دستور جلسه</label><textarea placeholder="موضوع و دستور کار…"></textarea></div>
    </div>
    <div data-panel="w2">
      <div class="fld"><label>نقش‌ها</label><div class="swrow">
        <span class="chip add">'.ic('plus',11).' کارشناس</span><span class="chip add">'.ic('plus',11).' رئیس</span>
        <span class="chip add">'.ic('plus',11).' دبیر</span><span class="chip add">'.ic('plus',11).' ناظر</span></div></div>
      <div class="fld"><label>اعضای جلسه</label><div class="swrow">
        <span class="pill">نیما کاظمی ×</span><span class="pill">مریم احمدی ×</span><span class="chip add" data-open="dr-members">'.ic('plus',11).' عضو</span></div></div>
      <div class="fld"><label>دعوت فرد خارج از میزکار</label><input placeholder="نام و شمارهٔ تماس مهمان…"></div>
      <div class="fld" style="border-bottom:none"><label>مصوبات</label><button class="btn block sm" data-open="dr-reso">'.ic('plus',11).' افزودن مصوبه</button></div>
    </div>
  </div>
  <div class="dfoot"><button class="btn" data-close>بیخیال</button><button class="btn primary" data-close>ایجاد صورتجلسه</button></div>
</div></div>

<div class="drawer" id="dr-reso"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><span class="dh-pre">مصوبه = یک وظیفه</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>متن مصوبه</label><textarea placeholder="آنچه در جلسه تصویب شد…"></textarea></div>
    <div class="fld"><label>مسئول انجام</label><a data-open="dr-members"><input value="انتخاب فرد…" readonly style="cursor:pointer"></a></div>
    <div class="fld" style="border-bottom:none"><label>سررسید</label><a data-open="dr-daterange"><input value="انتخاب تاریخ…" readonly style="cursor:pointer"></a></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>افزودن مصوبه</button></div>
</div></div>

<div class="drawer" id="dr-mtemplate"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>انتخاب الگوی صورتجلسه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="tmpl" data-close><span class="ti">'.ic('doc',15).'</span><div><b>نشست هفتگی تیم</b><span>ساده · ۴ بار استفاده</span></div></div>
    <div class="tmpl" data-close><span class="ti">'.ic('meetings',15).'</span><div><b>کیک‌آف پروژه</b><span>پیشرفته · اطلاعات + اعضا</span></div></div>
    <div class="tmpl" data-close><span class="ti">'.ic('meetings',15).'</span><div><b>کمیتهٔ کیفیت</b><span>پیشرفته · اطلاعات + اعضا</span></div></div>
  </div>
</div></div>

<div class="drawer" id="dr-mhistory"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>سابقهٔ ویرایش</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('clock',17).'</span><div class="ax"><b>نسخهٔ فعلی</b><span>۲۴ اردیبهشت ۱۱:۵۵ — نیما کاظمی</span></div></a>
    <a class="arow"><span class="i">'.ic('clock',17).'</span><div class="ax"><b>ویرایش دوم</b><span>۲۴ اردیبهشت ۱۰:۴۰ — نیما کاظمی</span></div>'.ic('back',14).'</a>
    <a class="arow"><span class="i">'.ic('clock',17).'</span><div class="ax"><b>نسخهٔ اولیه</b><span>۲۴ اردیبهشت ۰۹:۳۰ — مریم احمدی</span></div>'.ic('back',14).'</a>
  </div>
</div></div>

<div class="drawer" id="dr-mtgmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>گزینه‌های صورتجلسه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('edit',17).'</span><div class="ax"><b>ویرایش محتوا</b></div></a>
    <a class="arow" data-open="dr-mhistory"><span class="i">'.ic('clock',17).'</span><div class="ax"><b>سابقهٔ ویرایش</b></div></a>
    <a class="arow"><span class="i">'.ic('copy',17).'</span><div class="ax"><b>تعریف به عنوان الگو</b></div></a>
    <a class="arow" data-open="dr-mprint"><span class="i">'.ic('print',17).'</span><div class="ax"><b>چاپ صورتجلسه</b></div></a>
    <a class="arow danger"><span class="i">'.ic('close',17).'</span><div class="ax"><b>حذف صورتجلسه</b></div></a>
  </div>
</div></div>

<div class="drawer" id="dr-mprint"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>پیش‌نمای چاپ</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div style="background:#fff;color:#000;border:1px solid var(--rule);margin:12px 14px;padding:18px">
      <div style="text-align:center;font-size:14px;font-weight:600">صورتجلسهٔ هماهنگی فاز طراحی</div>
      <div style="text-align:center;font-family:var(--mono);font-size:9px;color:#666;margin:4px 0 12px;padding-bottom:10px;border-bottom:2px solid #000">آژانس تجریش — بازطراحی سایت ملت — ۲۴ اردیبهشت ۱۴۰۴</div>
      <div style="font-size:11.5px;line-height:2"><b>تاریخ:</b> پنج‌شنبه ۲۴ اردیبهشت ۱۴۰۴ — ۱۰:۰۰<br><b>مکان:</b> اتاق جلسه ۲<br><b>حاضران:</b> نیما، مریم، سارا، علی، رضا<br><b>غایب:</b> حسن کریمی</div>
      <div style="font-size:11.5px;font-weight:600;margin-top:10px">مصوبات:</div>
      <ol style="font-size:11.5px;line-height:1.95;padding-inline-start:18px;margin:5px 0">
        <li>تحویل استایل‌گاید — سارا فروزان — ۳۰ اردیبهشت.</li>
        <li>راه‌اندازی staging — علی رحمانی — ۲۸ اردیبهشت.</li>
        <li>هماهنگی محتوای کارفرما — نیما کاظمی — ۲ خرداد.</li>
      </ol>
    </div>
  </div>
  <div class="dfoot"><button class="btn" data-close>بستن</button><button class="btn primary" data-close>'.ic('print',12).'چاپ</button></div>
</div></div>

<div class="drawer" id="dr-mfinal"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ارسال جهت امضاء</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px;font-size:12.5px;line-height:1.9;color:var(--ink-2)">
    صورتجلسه برای امضای ۵ عضو ارسال می‌شود و درخواست امضا از طریق دستیار میزیتو می‌رسد. پس از ارسال، صورتجلسه <b style="color:var(--warn)">دیگر قابل ویرایش نخواهد بود</b>.</div></div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>تأیید و ارسال</button></div>
</div></div>
',
];
