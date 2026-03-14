<?php
$P['meetings'] = [
'title'=>'صورتجلسه‌ها','label'=>'G.01 Meeting Minutes','active'=>'meetings','search'=>'جستجو در صورتجلسه‌ها…',
'cols'=>'220px 340px 1fr',
'css'=>'
/* ── list column ── */
.mlist{border-inline-end:1px solid var(--rule);background:var(--paper);display:flex;flex-direction:column;min-width:0}
.ml-h{padding:13px 16px 10px;border-bottom:1px solid var(--rule-soft)}
.ml-title{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.ml-title h2{margin:0;font-size:16px;font-weight:600}
.ml-new{width:28px;height:28px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;cursor:pointer;color:var(--ink-2)}
.ml-new:hover{color:var(--ink);border-color:var(--ink)}
.ml-search{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper-2);padding:6px 10px}
.ml-search input{border:none;background:transparent;outline:none;font-family:var(--sans);font-size:12.5px;flex:1;color:var(--ink)}
.ml-tabs{display:grid;grid-template-columns:1fr 1fr 1fr;border-bottom:1px solid var(--rule);background:var(--paper-2)}
.ml-tab{text-align:center;padding:9px 4px;font-size:12px;color:var(--ink-3);cursor:pointer;border-inline-start:1px solid var(--rule-soft);position:relative}
.ml-tab:first-child{border-inline-start:none}
.ml-tab.on{background:var(--paper);color:var(--ink);font-weight:500}
.ml-tab.on::after{content:"";position:absolute;inset-inline:0;bottom:-1px;height:2px;background:var(--accent)}
.ml-body{overflow-y:auto;flex:1}
.mrow{display:grid;grid-template-columns:32px 1fr;gap:11px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);cursor:pointer;position:relative}
.mrow:hover{background:var(--paper-2)}
.mrow.active{background:var(--paper-sunk)}
.mrow.active::before{content:"";position:absolute;inset-inline-end:0;top:0;bottom:0;width:2px;background:var(--accent)}
.mrow .mr-ic{width:32px;height:32px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.mrow.adv .mr-ic{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.mrow .mr-sub{font-size:13px;font-weight:600;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.mrow .mr-meta{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:4px;display:flex;gap:7px;flex-wrap:wrap}
.mrow .mr-tags{display:flex;gap:5px;margin-top:7px}
.mtag{font-family:var(--mono);font-size:9px;padding:1px 6px;border:1px solid var(--rule);background:var(--paper-2);color:var(--ink-2)}
.mtag.adv{background:var(--accent-soft);border-color:transparent;color:var(--accent-ink)}
.mst{font-family:var(--mono);font-size:9px;padding:1px 6px;display:inline-flex;align-items:center;gap:4px}
.mst .d{width:6px;height:6px}
.mst.draft{background:var(--paper-2);border:1px solid var(--rule);color:var(--ink-3)}
.mst.forming{background:var(--accent-soft);color:var(--accent-ink)}.mst.forming .d{background:var(--accent)}
.mst.sign{background:var(--warn-soft);color:var(--warn)}.mst.sign .d{background:var(--warn)}
.mst.live{background:var(--ok-soft);color:oklch(0.42 0.10 150)}.mst.live .d{background:var(--ok)}
/* ── reading pane ── */
.mview{display:grid;grid-template-rows:auto auto 1fr;overflow:hidden;background:var(--bg);min-width:0}
.mv-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 0}
.mv-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.mv-h .crumb .sep{color:var(--ink-4)}
.mv-h .mv-top{display:flex;align-items:flex-start;gap:14px}
.mv-h h1{margin:0;font-size:19px;font-weight:600;line-height:1.35;flex:1;letter-spacing:-.005em}
.mv-h .mv-acts{display:flex;gap:6px}
.mv-h .mv-meta{display:flex;gap:14px;flex-wrap:wrap;font-family:var(--mono);font-size:10.5px;color:var(--ink-3);margin:9px 0 11px}
.mv-h .mv-meta b{color:var(--ink-2);font-weight:500}
.mv-tabs{background:var(--paper);border-bottom:1px solid var(--rule);display:flex;padding:0 24px;overflow-x:auto}
.mtab{padding:10px 14px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap;display:flex;align-items:center;gap:6px}
.mtab:hover{color:var(--ink)}
.mtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.mtab .cnt{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.mv-body{overflow-y:auto;padding:20px 24px 50px}
.mv-doc{max-width:760px;margin:0 auto}
.mv-sec{background:var(--paper);border:1px solid var(--rule);margin-bottom:14px}
.mv-sec h3{margin:0;font-size:13px;font-weight:600;padding:11px 16px;border-bottom:1px solid var(--rule-soft);display:flex;justify-content:space-between;align-items:center}
.mv-sec h3 .sh-act{font-family:var(--mono);font-size:10px;color:var(--accent-ink);cursor:pointer}
.mv-sec .sec-in{padding:14px 16px}
.mfield{display:grid;grid-template-columns:96px 1fr;gap:12px;padding:7px 0;font-size:13px;align-items:baseline}
.mfield .fk{font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.04em;color:var(--ink-3)}
.mfield .fv{color:var(--ink)}
.agenda-text{font-size:13px;color:var(--ink-2);line-height:1.95}
.role-grid{display:grid;grid-template-columns:1fr 1fr;gap:1px;background:var(--rule);border:1px solid var(--rule)}
.role-cell{background:var(--paper);padding:10px 12px}
.role-cell .rk{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);margin-bottom:6px}
.role-cell .person{display:flex;align-items:center;gap:8px;font-size:12.5px;font-weight:500}
.av{display:inline-grid;place-items:center;font-weight:600;border-radius:50%}
.av.s22{width:22px;height:22px;font-size:9px}.av.s26{width:26px;height:26px;font-size:10px}.av.s30{width:30px;height:30px;font-size:11px}
.mbr-row{display:grid;grid-template-columns:30px 1fr auto;gap:10px;padding:8px 0;border-bottom:1px solid var(--rule-soft);align-items:center}
.mbr-row:last-child{border-bottom:none}
.mbr-row .nm{font-size:12.5px;font-weight:500}
.mbr-row .rl{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.ext-pill{font-family:var(--mono);font-size:9px;background:oklch(0.94 0.04 60);border:1px solid oklch(0.86 0.05 60);color:oklch(0.40 0.10 60);padding:1px 6px}
.reso{border:1px solid var(--rule);background:var(--paper);margin-bottom:9px}
.reso .rs-h{display:flex;gap:9px;padding:10px 12px;align-items:flex-start}
.reso .rs-n{font-family:var(--mono);font-size:11px;color:var(--ink-3);padding-top:1px}
.reso .rs-t{font-size:13px;font-weight:500;line-height:1.55;flex:1}
.reso .rs-f{display:flex;gap:14px;padding:8px 12px;border-top:1px solid var(--rule-soft);font-family:var(--mono);font-size:10px;color:var(--ink-3);align-items:center}
.reso .rs-f .due.urg{color:var(--warn)}
.att-row{display:grid;grid-template-columns:30px 1fr auto 1fr;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule-soft);align-items:center}
.att-row:last-child{border-bottom:none}
.att-toggle{display:flex;border:1px solid var(--rule)}
.att-toggle button{padding:4px 11px;font-family:var(--sans);font-size:11px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-3);cursor:pointer}
.att-toggle button:first-child{border-inline-start:none}
.att-toggle button.on-p{background:var(--ok);color:#fff}
.att-toggle button.on-a{background:var(--warn);color:#fff}
.att-row .att-note{border:1px solid var(--rule);background:var(--paper-2);padding:5px 8px;font-size:11.5px;font-family:var(--sans);outline:none}
.report-new textarea,.sms-area textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:12.5px;outline:none;resize:none;min-height:72px;line-height:1.7}
.report-item{border-inline-start:2px solid var(--accent);background:var(--paper-2);padding:8px 11px;margin-top:9px;font-size:12px}
.report-item .ri-h{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-bottom:4px}
.report-item .ri-h b{color:var(--ink-2)}
.sign-board{display:flex;align-items:center;gap:14px;padding:14px 16px;border:1px solid var(--rule);background:var(--paper)}
.sign-ring{font-family:var(--mono);font-size:22px;font-weight:600}
.sign-prog{flex:1}
.sign-prog .bar-c{height:6px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;margin-top:6px}
.sign-prog .bar-c i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--ok)}
.sign-list{display:flex;gap:6px;flex-wrap:wrap;margin-top:12px}
.sign-chip{display:flex;align-items:center;gap:6px;border:1px solid var(--rule);padding:4px 9px;font-size:11.5px}
.sign-chip.signed{background:var(--ok-soft);border-color:transparent;color:oklch(0.40 0.10 150)}
.notice{display:flex;gap:9px;padding:10px 13px;background:var(--accent-soft);font-size:12px;color:var(--accent-ink);line-height:1.6;margin-bottom:14px}
.notice.warn{background:var(--warn-soft);color:var(--warn)}
/* modal form bits */
.fld{padding:11px 18px;border-bottom:1px solid var(--rule-soft)}
.fld>label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input,.fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld textarea{resize:none;min-height:74px;line-height:1.75}
.fld2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.seg2{display:inline-flex;border:1px solid var(--rule)}
.seg2 button{padding:6px 14px;font-family:var(--sans);font-size:12.5px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-2);cursor:pointer}
.seg2 button:first-child{border-inline-start:none}
.seg2 button.on{background:var(--ink);color:var(--paper)}
.wiz-tabs{display:flex;border-bottom:1px solid var(--rule);background:var(--paper-2)}
.wiz-tab{flex:1;text-align:center;padding:10px;font-size:12.5px;color:var(--ink-3);cursor:pointer;border-inline-start:1px solid var(--rule)}
.wiz-tab:first-child{border-inline-start:none}
.wiz-tab.on{background:var(--paper);color:var(--ink);font-weight:600}
.wiz-tab .wn{font-family:var(--mono);font-size:10px;background:var(--ink);color:var(--paper);padding:0 5px;margin-inline-end:6px}
.wiz-tab.on .wn{background:var(--accent)}
.tmpl-row{display:flex;align-items:center;gap:10px;padding:11px 18px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.tmpl-row:hover{background:var(--paper-2)}
.tmpl-row .ti{width:30px;height:30px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.tmpl-row .tt{flex:1}
.tmpl-row .tt b{font-size:13px;font-weight:600;display:block}
.tmpl-row .tt span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.hist-row{display:flex;align-items:center;gap:11px;padding:11px 18px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.hist-row:hover{background:var(--paper-2)}
.hist-row.on{background:var(--accent-soft)}
.hist-row .hd{font-family:var(--mono);font-size:11px;flex:1}
.hist-row .hd span{color:var(--ink-3);font-size:10px}
.print-paper{background:#fff;border:1px solid var(--rule);padding:30px 34px;max-width:600px;margin:0 auto;color:#000}
.print-paper h2{margin:0 0 4px;font-size:17px;text-align:center}
.print-paper .pp-sub{text-align:center;font-family:var(--mono);font-size:10px;color:#666;margin-bottom:18px;padding-bottom:14px;border-bottom:2px solid #000}
.print-paper .pp-row{display:flex;gap:10px;font-size:12.5px;margin-bottom:6px}
.print-paper .pp-row b{min-width:80px}
.print-paper ol{margin:10px 0;padding-inline-start:20px;font-size:12.5px;line-height:2}
',
'main'=>'
<aside class="mlist">
  <div class="ml-h">
    <div class="ml-title"><h2>صورتجلسه‌ها</h2><button class="ml-new" data-open="dr-newmeeting" title="صورتجلسهٔ جدید">'.ic('plus',14).'</button></div>
    <div class="ml-search">'.ic('search',13).'<input placeholder="جستجو در صورتجلسه‌ها…"></div>
  </div>
  <div class="ml-tabs" data-select>
    <div class="ml-tab on">همه <span style="font-family:var(--mono);font-size:10px;color:var(--ink-4)">۹</span></div>
    <div class="ml-tab">ساده <span style="font-family:var(--mono);font-size:10px;color:var(--ink-4)">۵</span></div>
    <div class="ml-tab">پیشرفته <span style="font-family:var(--mono);font-size:10px;color:var(--ink-4)">۴</span></div>
  </div>
  <div class="ml-body">
    <div class="mrow adv active">
      <div class="mr-ic">'.ic('meetings',16).'</div>
      <div><div class="mr-sub">جلسهٔ هماهنگی فاز طراحی — بازطراحی سایت ملت</div>
        <div class="mr-meta"><span>بازطراحی سایت ملت</span><span>·</span><span>۲۴ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag adv">پیشرفته</span><span class="mst forming"><span class="d"></span>در حال تشکیل</span></div></div>
    </div>
    <div class="mrow adv">
      <div class="mr-ic">'.ic('meetings',16).'</div>
      <div><div class="mr-sub">بازبینی بودجهٔ فصلی Q۳ و تخصیص منابع</div>
        <div class="mr-meta"><span>کمپین ایرانسل</span><span>·</span><span>۲۲ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag adv">پیشرفته</span><span class="mst sign"><span class="d"></span>منتظر امضا</span></div></div>
    </div>
    <div class="mrow">
      <div class="mr-ic">'.ic('doc',16).'</div>
      <div><div class="mr-sub">جمع‌بندی نشست هفتگی تیم — هفتهٔ ۸</div>
        <div class="mr-meta"><span>بازطراحی سایت ملت</span><span>·</span><span>۲۰ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag">ساده</span><span class="mst live"><span class="d"></span>ثبت‌شده</span></div></div>
    </div>
    <div class="mrow adv">
      <div class="mr-ic">'.ic('meetings',16).'</div>
      <div><div class="mr-sub">کیک‌آف پروژهٔ گزارش سالانه نوین</div>
        <div class="mr-meta"><span>گزارش سالانه نوین</span><span>·</span><span>۱۸ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag adv">پیشرفته</span><span class="mst live"><span class="d"></span>عملیاتی</span></div></div>
    </div>
    <div class="mrow">
      <div class="mr-ic">'.ic('doc',16).'</div>
      <div><div class="mr-sub">هماهنگی تحویل assetهای برند</div>
        <div class="mr-meta"><span>بازطراحی سایت ملت</span><span>·</span><span>۱۶ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag">ساده</span><span class="mst live"><span class="d"></span>ثبت‌شده</span></div></div>
    </div>
    <div class="mrow adv">
      <div class="mr-ic">'.ic('meetings',16).'</div>
      <div><div class="mr-sub">جلسهٔ پیش‌نویس کمیتهٔ کیفیت</div>
        <div class="mr-meta"><span>بازطراحی سایت ملت</span><span>·</span><span>پیش‌رو ۲۸ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag adv">پیشرفته</span><span class="mst draft"><span class="d"></span>پیش‌نویس</span></div></div>
    </div>
    <div class="mrow">
      <div class="mr-ic">'.ic('doc',16).'</div>
      <div><div class="mr-sub">بررسی بازخورد کاربران فاز اول</div>
        <div class="mr-meta"><span>اپ بانکی پاسارگاد</span><span>·</span><span>۱۲ اردیبهشت</span></div>
        <div class="mr-tags"><span class="mtag">ساده</span><span class="mst live"><span class="d"></span>ثبت‌شده</span></div></div>
    </div>
  </div>
</aside>

<main class="mview" data-tabscope>
  <header class="mv-h">
    <div class="crumb"><a href="projects.html">پروژه‌ها</a><span class="sep">/</span><span>بازطراحی سایت ملت</span><span class="sep">/</span><span>صورتجلسه</span></div>
    <div class="mv-top">
      <h1>جلسهٔ هماهنگی فاز طراحی — بازطراحی سایت ملت</h1>
      <div class="mv-acts">
        <span class="mst forming" style="align-self:center;font-size:10px"><span class="d"></span>در حال تشکیل</span>
        <button class="btn">'.ic('edit',12).'ویرایش</button>
        <button class="btn-icon" title="چاپ" data-open="dr-mprint">'.ic('print',13).'</button>
        <button class="btn-icon" title="گزینه‌ها" data-open="dr-mtgmenu">'.ic('more',13).'</button>
      </div>
    </div>
    <div class="mv-meta"><span>نوع: <b>پیشرفته</b></span><span>تاریخ: <b>۲۴ اردیبهشت ۱۴۰۴ · ۱۰:۰۰</b></span><span>مکان: <b>اتاق جلسه ۲</b></span><span>دبیر: <b>نیما کاظمی</b></span></div>
  </header>

  <nav class="mv-tabs" data-tabset>
    <div class="mtab" data-tab="info">'.ic('doc',13).'اطلاعات جلسه</div>
    <div class="mtab" data-tab="members">'.ic('users',13).'اعضا<span class="cnt">۶</span></div>
    <div class="mtab on" data-tab="reso">'.ic('check',13).'مصوبات<span class="cnt">۳</span></div>
    <div class="mtab" data-tab="att">'.ic('person',13).'حضور و غیاب</div>
    <div class="mtab" data-tab="reports">'.ic('chart',13).'گزارشات</div>
    <div class="mtab" data-tab="sms">'.ic('chat',13).'پیامک به اعضا</div>
    <div class="mtab" data-tab="final">'.ic('flag',13).'ثبت نهایی</div>
  </nav>

  <div class="mv-body">
    <div class="mv-doc">

      <div data-panel="info">
        <div class="mv-sec"><h3>اطلاعات صورتجلسه</h3><div class="sec-in">
          <div class="mfield"><span class="fk">تاریخ</span><span class="fv">پنج‌شنبه ۲۴ اردیبهشت ۱۴۰۴</span></div>
          <div class="mfield"><span class="fk">ساعت</span><span class="fv">۱۰:۰۰</span></div>
          <div class="mfield"><span class="fk">مکان</span><span class="fv">اتاق جلسه ۲ — دفتر تجریش</span></div>
          <div class="mfield"><span class="fk">برچسب</span><span class="fv"><span class="mtag" style="background:oklch(0.94 0.04 240);border-color:transparent;color:oklch(0.32 0.10 240)">طراحی</span></span></div>
          <div class="mfield"><span class="fk">یادآوری</span><span class="fv">۲ ساعت پیش از جلسه — پیامک</span></div>
        </div></div>
        <div class="mv-sec"><h3>موضوع و دستور جلسه</h3><div class="sec-in">
          <div class="agenda-text">هماهنگی تیم برای ورود به فاز طراحی پروژهٔ بازطراحی سایت ملت.
دستور جلسه:
۱) مرور خروجی فاز کشف و جمع‌بندی پرسوناها.
۲) تعیین مسئول هر بخش از سیستم طراحی.
۳) توافق روی تاریخ تحویل وایرفریم‌ها و موکاپ نهایی.
۴) بررسی ریسک‌های زمان‌بندی و وابستگی به تیم کارفرما.</div>
        </div></div>
      </div>

      <div data-panel="members">
        <div class="mv-sec"><h3>نقش‌های جلسه</h3><div class="sec-in">
          <div class="role-grid">
            <div class="role-cell"><div class="rk">کارشناس جلسه</div><div class="person"><span class="av s22" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>سارا فروزان</div></div>
            <div class="role-cell"><div class="rk">رئیس جلسه</div><div class="person"><span class="av s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی</div></div>
            <div class="role-cell"><div class="rk">دبیر جلسه</div><div class="person"><span class="av s22" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی</div></div>
            <div class="role-cell"><div class="rk">ناظر اجرا</div><div class="person"><span class="av s22" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی</div></div>
          </div>
        </div></div>
        <div class="mv-sec"><h3>اعضای جلسه <span class="sh-act" data-open="dr-newmeeting">+ افزودن عضو</span></h3><div class="sec-in">
          <div class="mbr-row"><span class="av s30" style="background:var(--accent);color:#fff">ن.ک</span><div><div class="nm">نیما کاظمی</div><div class="rl">مدیر پروژه · دبیر</div></div><span></span></div>
          <div class="mbr-row"><span class="av s30" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div><div class="nm">مریم احمدی</div><div class="rl">سرپرست پروژه · رئیس</div></div><span></span></div>
          <div class="mbr-row"><span class="av s30" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><div><div class="nm">سارا فروزان</div><div class="rl">سرپرست برند · کارشناس</div></div><span></span></div>
          <div class="mbr-row"><span class="av s30" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><div><div class="nm">علی رحمانی</div><div class="rl">توسعهٔ بک‌اند · ناظر</div></div><span></span></div>
          <div class="mbr-row"><span class="av s30" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><div><div class="nm">رضا یاوری</div><div class="rl">توسعهٔ فرانت</div></div><span></span></div>
          <div class="mbr-row"><span class="av s30" style="background:var(--paper-sunk);color:var(--ink-3)">ح.ک</span><div><div class="nm">حسن کریمی</div><div class="rl">نمایندهٔ کارفرما — ۰۹۱۲xxxxxxx</div></div><span class="ext-pill">مهمان خارجی</span></div>
        </div></div>
      </div>

      <div data-panel="reso" class="on">
        <div class="notice">'.ic('check',14).'<span>هر مصوبه یک وظیفه می‌سازد؛ پس از عملیاتی‌شدن صورتجلسه، وظایف به‌صورت خودکار به انجام‌دهندگان ارجاع می‌شوند.</span></div>
        <div class="mv-sec"><h3>مصوبات جلسه <span class="sh-act" data-open="dr-reso">+ افزودن مصوبه</span></h3><div class="sec-in">
          <div class="reso">
            <div class="rs-h"><span class="rs-n">۱</span><span class="rs-t">نهایی‌سازی سیستم طراحی و تحویل استایل‌گاید به تیم فرانت تا پایان هفته.</span></div>
            <div class="rs-f"><span class="av s22" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span>مسئول: سارا فروزان</span><span class="due">سررسید ۳۰ اردیبهشت</span></div>
          </div>
          <div class="reso">
            <div class="rs-h"><span class="rs-n">۲</span><span class="rs-t">آماده‌سازی محیط staging و راه‌اندازی pipeline استقرار خودکار.</span></div>
            <div class="rs-f"><span class="av s22" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><span>مسئول: علی رحمانی</span><span class="due urg">سررسید ۲۸ اردیبهشت</span></div>
          </div>
          <div class="reso">
            <div class="rs-h"><span class="rs-n">۳</span><span class="rs-t">هماهنگی با تیم کارفرما برای دریافت محتوای صفحات داخلی.</span></div>
            <div class="rs-f"><span class="av s22" style="background:var(--accent);color:#fff">ن.ک</span><span>مسئول: نیما کاظمی</span><span class="due">سررسید ۲ خرداد</span></div>
          </div>
        </div></div>
      </div>

      <div data-panel="att">
        <div class="mv-sec"><h3>حضور و غیاب <span class="sh-act">۵ حاضر · ۱ غایب</span></h3><div class="sec-in">
          <div class="att-row"><span class="av s30" style="background:var(--accent);color:#fff">ن.ک</span><div><div class="nm">نیما کاظمی</div></div>
            <div class="att-toggle"><button class="on-p">حاضر</button><button>غایب</button></div><input class="att-note" placeholder="توضیح…" value="—"></div>
          <div class="att-row"><span class="av s30" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div><div class="nm">مریم احمدی</div></div>
            <div class="att-toggle"><button class="on-p">حاضر</button><button>غایب</button></div><input class="att-note" placeholder="توضیح…" value="—"></div>
          <div class="att-row"><span class="av s30" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><div><div class="nm">سارا فروزان</div></div>
            <div class="att-toggle"><button class="on-p">حاضر</button><button>غایب</button></div><input class="att-note" placeholder="توضیح…" value="—"></div>
          <div class="att-row"><span class="av s30" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><div><div class="nm">علی رحمانی</div></div>
            <div class="att-toggle"><button class="on-p">حاضر</button><button>غایب</button></div><input class="att-note" placeholder="توضیح…" value="—"></div>
          <div class="att-row"><span class="av s30" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><div><div class="nm">رضا یاوری</div></div>
            <div class="att-toggle"><button class="on-p">حاضر</button><button>غایب</button></div><input class="att-note" placeholder="توضیح…" value="—"></div>
          <div class="att-row"><span class="av s30" style="background:var(--paper-sunk);color:var(--ink-3)">ح.ک</span><div><div class="nm">حسن کریمی</div></div>
            <div class="att-toggle"><button>حاضر</button><button class="on-a">غایب</button></div><input class="att-note" value="با عذرخواهی — مأموریت"></div>
        </div></div>
      </div>

      <div data-panel="reports">
        <div class="mv-sec"><h3>ثبت گزارش جدید</h3><div class="sec-in report-new">
          <textarea placeholder="گزارش جلسه را بنویسید…"></textarea>
          <div style="margin-top:9px;text-align:end"><button class="btn primary">'.ic('plus',12).'ثبت گزارش</button></div>
        </div></div>
        <div class="mv-sec"><h3>سابقهٔ گزارشات</h3><div class="sec-in">
          <div class="report-item"><div class="ri-h"><b>نیما کاظمی</b> · ۲۴ اردیبهشت ۱۱:۴۰</div>جلسه طبق دستور پیش رفت. روی تاریخ تحویل وایرفریم (۲۷ اردیبهشت) توافق شد. تیم کارفرما تا پنج‌شنبه محتوای صفحات را ارسال می‌کند.</div>
          <div class="report-item"><div class="ri-h"><b>مریم احمدی</b> · ۲۴ اردیبهشت ۱۱:۵۵</div>ریسک اصلی، وابستگی به محتوای کارفرماست؛ ناظر اجرا پیگیری روزانه را بر عهده گرفت.</div>
        </div></div>
      </div>

      <div data-panel="sms">
        <div class="mv-sec"><h3>پیامک به اعضا</h3><div class="sec-in sms-area">
          <textarea placeholder="متن پیامک…">با تشکر از حضور شما در جلسهٔ هماهنگی فاز طراحی. مصوبات جلسه پس از امضا ابلاغ خواهد شد.</textarea>
          <div style="margin-top:9px;display:flex;align-items:center;gap:10px">
            <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">گیرندگان: ۶ عضو</span>
            <span style="flex:1"></span>
            <button class="btn primary">'.ic('chat',12).'ارسال پیامک</button>
          </div>
        </div></div>
      </div>

      <div data-panel="final">
        <div class="notice warn">'.ic('flag',14).'<span>پس از ارسال جهت امضا، صورتجلسه قفلِ ویرایش می‌شود. با رسیدن امضاها به «نصف به‌علاوهٔ یک»، صورتجلسه عملیاتی و مصوبات ابلاغ می‌شوند.</span></div>
        <div class="mv-sec"><h3>وضعیت امضا</h3><div class="sec-in">
          <div class="sign-board">
            <div class="sign-ring">۰ / ۵</div>
            <div class="sign-prog"><div style="font-size:12px;color:var(--ink-2)">هنوز برای امضا ارسال نشده — حد نصاب لازم: <b>۳ امضا</b></div>
              <div class="bar-c"><i style="width:0%"></i></div></div>
          </div>
          <div class="sign-list">
            <span class="sign-chip"><span class="av s22" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی</span>
            <span class="sign-chip"><span class="av s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی</span>
            <span class="sign-chip"><span class="av s22" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>سارا فروزان</span>
            <span class="sign-chip"><span class="av s22" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی</span>
            <span class="sign-chip"><span class="av s22" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span>رضا یاوری</span>
          </div>
        </div></div>
        <div style="text-align:center;padding:6px"><button class="btn primary" style="height:36px;padding:0 20px" data-open="dr-mfinal">'.ic('flag',12).'ارسال جهت امضاء</button></div>
      </div>

    </div>
  </div>
</main>',
'drawers'=>'
<div class="overlay" id="dr-newmeeting"><div class="ov-scrim" data-close></div><div class="ov-card wide">
  <div class="ov-h"><h3>صورتجلسهٔ جدید</h3>
    <button class="btn" data-open="dr-mtemplate">'.ic('copy',12).'کپی از الگو</button>
    <button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body" data-tabscope>
    <div class="fld" style="display:flex;align-items:center;gap:12px">
      <label style="margin:0">نوع صورتجلسه</label>
      <div class="seg2" data-select><button class="seg-btn on">ساده</button><button class="seg-btn">پیشرفته (چندمرحله‌ای)</button></div>
    </div>
    <div class="wiz-tabs" data-tabset>
      <div class="wiz-tab on" data-tab="w1"><span class="wn">۱</span>اطلاعات جلسه</div>
      <div class="wiz-tab" data-tab="w2"><span class="wn">۲</span>اعضا و مصوبات</div>
    </div>
    <div data-panel="w1" class="on">
      <div class="fld fld2"><div><label>تاریخ جلسه</label><input value="۲۴ اردیبهشت ۱۴۰۴"></div><div><label>ساعت</label><input value="۱۰:۰۰"></div></div>
      <div class="fld fld2"><div><label>مکان</label><input placeholder="محل برگزاری…"></div><div><label>برچسب</label><input placeholder="برچسب جلسه…"></div></div>
      <div class="fld"><label>موضوع و دستور جلسه</label><textarea placeholder="موضوع جلسه و دستور کار…"></textarea></div>
      <div class="fld"><label>یادآوری پیامکی (پیشرفته)</label><input value="۲ ساعت پیش از جلسه"></div>
    </div>
    <div data-panel="w2">
      <div class="fld fld2"><div><label>کارشناس جلسه</label><input placeholder="انتخاب فرد…"></div><div><label>رئیس جلسه</label><input placeholder="انتخاب فرد…"></div></div>
      <div class="fld fld2"><div><label>دبیر جلسه</label><input placeholder="انتخاب فرد…"></div><div><label>ناظر اجرا</label><input placeholder="انتخاب فرد…"></div></div>
      <div class="fld"><label>اعضای جلسه</label><div style="display:flex;gap:6px;flex-wrap:wrap">
        <span class="mtag">نیما کاظمی ×</span><span class="mtag">مریم احمدی ×</span><span class="mtag">سارا فروزان ×</span>
        <span class="mtag" style="border-style:dashed;cursor:pointer">'.ic('plus',10).' افزودن از میزکار</span></div></div>
      <div class="fld"><label>دعوت فرد خارج از میزکار</label><div class="fld2" style="padding:0"><input placeholder="نام مهمان…"><input placeholder="شمارهٔ تماس…"></div></div>
      <div class="fld" style="border-bottom:none"><label>مصوبات (صورتجلسهٔ ساده)</label>
        <button class="btn" data-open="dr-reso">'.ic('plus',12).'افزودن مصوبه</button></div>
    </div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>بیخیال</button><button class="btn primary" data-close>ایجاد صورتجلسه</button></div>
</div></div>

<div class="overlay" id="dr-reso"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">مصوبه = یک وظیفه</span><h3 style="flex:1">افزودن مصوبه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>متن مصوبه</label><textarea placeholder="آنچه در جلسه تصویب شد…"></textarea></div>
    <div class="fld fld2"><div><label>مسئول انجام</label><input placeholder="انتخاب فرد…"></div><div><label>سررسید</label><input placeholder="انتخاب تاریخ…"></div></div>
    <div class="fld" style="border-bottom:none"><label>پروژهٔ مالک وظیفه</label><input value="بازطراحی سایت ملت" readonly></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>افزودن مصوبه</button></div>
</div></div>

<div class="overlay" id="dr-mtemplate"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:420px">
  <div class="ov-h"><h3>انتخاب الگوی صورتجلسه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="tmpl-row" data-close><span class="ti">'.ic('doc',15).'</span><div class="tt"><b>نشست هفتگی تیم</b><span>ساده · ۴ بار استفاده</span></div></div>
    <div class="tmpl-row" data-close><span class="ti">'.ic('meetings',15).'</span><div class="tt"><b>کیک‌آف پروژه</b><span>پیشرفته · اطلاعات + اعضا · ۲ بار استفاده</span></div></div>
    <div class="tmpl-row" data-close><span class="ti">'.ic('meetings',15).'</span><div class="tt"><b>کمیتهٔ کیفیت</b><span>پیشرفته · اطلاعات + اعضا</span></div></div>
  </div>
</div></div>

<div class="overlay" id="dr-mhistory"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:420px">
  <div class="ov-h"><h3>سابقهٔ ویرایش صورتجلسه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="hist-row on"><span>'.ic('clock',14).'</span><div class="hd">نسخهٔ فعلی <span>· ۲۴ اردیبهشت ۱۱:۵۵ — نیما کاظمی</span></div></div>
    <div class="hist-row"><span>'.ic('clock',14).'</span><div class="hd">ویرایش دوم <span>· ۲۴ اردیبهشت ۱۰:۴۰ — نیما کاظمی</span></div><button class="btn" style="height:24px">'.ic('restore',11).'بازگردانی</button></div>
    <div class="hist-row"><span>'.ic('clock',14).'</span><div class="hd">نسخهٔ اولیه <span>· ۲۴ اردیبهشت ۰۹:۳۰ — مریم احمدی</span></div><button class="btn" style="height:24px">'.ic('restore',11).'بازگردانی</button></div>
  </div>
</div></div>

<div class="overlay" id="dr-mtgmenu"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:300px">
  <div class="ov-h"><h3>گزینه‌ها</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="tmpl-row" data-close data-open="dr-mhistory"><span class="ti">'.ic('clock',15).'</span><div class="tt"><b>سابقهٔ ویرایش</b></div></div>
    <div class="tmpl-row" data-close><span class="ti">'.ic('copy',15).'</span><div class="tt"><b>تعریف به عنوان الگو</b></div></div>
    <div class="tmpl-row" data-close data-open="dr-mprint"><span class="ti">'.ic('print',15).'</span><div class="tt"><b>چاپ صورتجلسه</b></div></div>
    <div class="tmpl-row" data-close><span class="ti" style="color:var(--warn)">'.ic('close',15).'</span><div class="tt"><b style="color:var(--warn)">حذف صورتجلسه</b></div></div>
  </div>
</div></div>

<div class="overlay" id="dr-mprint"><div class="ov-scrim" data-close></div><div class="ov-card wide">
  <div class="ov-h"><h3>پیش‌نمای چاپ</h3><button class="btn primary">'.ic('print',12).'چاپ</button><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body" style="padding:24px;background:var(--paper-sunk)">
    <div class="print-paper">
      <h2>صورتجلسهٔ هماهنگی فاز طراحی</h2>
      <div class="pp-sub">آژانس تجریش — پروژهٔ بازطراحی سایت ملت — ۲۴ اردیبهشت ۱۴۰۴</div>
      <div class="pp-row"><b>تاریخ و ساعت:</b><span>پنج‌شنبه ۲۴ اردیبهشت ۱۴۰۴ — ۱۰:۰۰</span></div>
      <div class="pp-row"><b>مکان:</b><span>اتاق جلسه ۲ — دفتر تجریش</span></div>
      <div class="pp-row"><b>حاضران:</b><span>نیما کاظمی، مریم احمدی، سارا فروزان، علی رحمانی، رضا یاوری</span></div>
      <div class="pp-row"><b>غایبان:</b><span>حسن کریمی (با عذرخواهی)</span></div>
      <div class="pp-row" style="margin-top:12px"><b>مصوبات:</b></div>
      <ol>
        <li>نهایی‌سازی سیستم طراحی و تحویل استایل‌گاید به تیم فرانت — سارا فروزان — ۳۰ اردیبهشت.</li>
        <li>آماده‌سازی محیط staging و pipeline استقرار — علی رحمانی — ۲۸ اردیبهشت.</li>
        <li>هماهنگی با تیم کارفرما برای محتوای صفحات داخلی — نیما کاظمی — ۲ خرداد.</li>
      </ol>
    </div>
  </div>
</div></div>

<div class="overlay" id="dr-mfinal"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:400px">
  <div class="ov-h"><h3>ارسال جهت امضاء</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:18px;font-size:13px;line-height:1.9;color:var(--ink-2)">
    صورتجلسه برای امضای ۵ عضو جلسه ارسال می‌شود و درخواست امضا از طریق دستیار میزیتو به آنان می‌رسد.
    پس از ارسال، صورتجلسه <b style="color:var(--warn)">دیگر قابل ویرایش نخواهد بود</b>.</div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>تأیید و ارسال</button></div>
</div></div>
',
];
