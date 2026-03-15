<?php
$P['crm-customer'] = [
'title'=>'پروندهٔ مشتری','label'=>'J.02 CRM / Customer detail','active'=>'crm','search'=>'جستجو در این پرونده…',
'cols'=>'220px 360px 1fr',
'css'=>'
/* ── info panel ── */
.cinfo{border-inline-end:1px solid var(--rule);background:var(--paper);overflow-y:auto}
.ci-head{padding:18px 18px 14px;border-bottom:1px solid var(--rule);text-align:center;position:relative}
.ci-head .edit{position:absolute;top:12px;inset-inline-start:12px;width:28px;height:28px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;cursor:pointer;color:var(--ink-3);opacity:0;transition:opacity 100ms}
.cinfo:hover .ci-head .edit{opacity:1}
.ci-head .edit:hover{color:var(--ink);border-color:var(--ink)}
.ci-av{width:64px;height:64px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;font-size:22px;font-weight:600;margin:0 auto 9px}
.ci-nm{font-size:16px;font-weight:600}
.ci-brand{font-family:var(--mono);font-size:10.5px;color:var(--ink-3);margin-top:3px}
.ci-crumb{font-family:var(--mono);font-size:9px;color:var(--ink-4);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px}
.ci-crumb a{color:var(--ink-4)}
.ci-sec{padding:13px 16px;border-bottom:1px solid var(--rule-soft)}
.ci-sec h4{margin:0 0 9px;font-family:var(--mono);font-size:10px;letter-spacing:.06em;text-transform:uppercase;color:var(--ink-3);display:flex;justify-content:space-between;align-items:center}
.ci-sec h4 .add{color:var(--accent-ink);cursor:pointer}
.ci-labels{display:flex;gap:5px;flex-wrap:wrap}
.ctag{font-family:var(--mono);font-size:9.5px;padding:2px 7px;border:1px solid var(--rule);display:inline-flex;align-items:center;gap:4px}
.ctag .d{width:6px;height:6px;border-radius:50%}
.ci-mbr{display:flex;align-items:center;gap:8px;padding:5px 0;font-size:12px}
.ci-mbr .av{width:26px;height:26px;border-radius:50%;display:grid;place-items:center;font-size:9.5px;font-weight:600}
.ci-mbr .rl{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-inline-start:auto}
.ci-btns{display:grid;grid-template-columns:1fr 1fr;gap:6px}
.ci-frow{display:flex;gap:8px;padding:5px 0;font-size:12px}
.ci-frow .fk{font-family:var(--mono);font-size:10px;color:var(--ink-3);min-width:62px}
.rec-card{border:1px solid var(--rule);background:var(--paper);padding:9px 11px;margin-bottom:7px;cursor:pointer}
.rec-card:hover{border-color:var(--ink-3)}
.rec-card .rc-t{font-size:12.5px;font-weight:600;display:flex;justify-content:space-between;gap:8px}
.rec-card .rc-amt{font-family:var(--mono)}
.rec-card .rc-m{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:5px;display:flex;gap:8px;align-items:center}
.rec-card .rc-prob{width:36px;height:4px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;display:inline-block}
.rec-card .rc-prob i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.collapse-h{display:flex;align-items:center;gap:7px;font-size:11.5px;color:var(--ink-3);cursor:pointer;padding:4px 0}
/* ── group chat ── */
.cgroup{display:grid;grid-template-rows:auto 1fr auto;background:var(--bg);overflow:hidden;min-width:0}
.cg-h{padding:11px 22px;border-bottom:1px solid var(--rule);background:var(--paper);display:flex;align-items:center;gap:12px}
.cg-h .av{width:38px;height:38px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;font-weight:600;font-size:13px}
.cg-h .nm{font-size:14px;font-weight:600}
.cg-h .sub{font-size:11px;color:var(--ink-3);font-family:var(--mono);margin-top:2px}
.cg-h .acts{margin-inline-start:auto;display:flex;gap:4px}
.cg-h .acts button{width:32px;height:32px;border:1px solid transparent;background:transparent;display:grid;place-items:center;cursor:pointer;color:var(--ink-2)}
.cg-h .acts button:hover{background:var(--paper-2);color:var(--ink);border-color:var(--rule)}
.cg-body{overflow-y:auto;padding:22px;display:flex;flex-direction:column;gap:10px}
.date-sep{text-align:center;font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.06em;margin:6px 0}
.msg{display:grid;grid-template-columns:30px 1fr;gap:9px;max-width:80%}
.msg .av{width:30px;height:30px;display:grid;place-items:center;font-weight:600;font-size:10.5px;align-self:flex-end}
.msg .author{font-size:11px;font-weight:500;margin-bottom:3px}
.msg .bubble{background:var(--paper);border:1px solid var(--rule);padding:9px 12px;font-size:13px;line-height:1.7}
.msg .meta{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:3px}
/* special cards in chat */
.evt-card{border:1px solid var(--rule);background:var(--paper);max-width:78%}
.evt-card .ev-h{display:flex;align-items:center;gap:8px;padding:8px 11px;border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3)}
.evt-card.call .ev-h{background:oklch(0.95 0.035 240)}
.evt-card.task .ev-h{background:var(--accent-soft);color:var(--accent-ink)}
.evt-card.meet .ev-h{background:oklch(0.95 0.04 150)}
.evt-card .ev-b{padding:10px 12px}
.evt-card .ev-t{font-size:13px;font-weight:600;line-height:1.5}
.evt-card .ev-m{font-family:var(--mono);font-size:10px;color:var(--ink-3);margin-top:6px;display:flex;gap:9px;flex-wrap:wrap}
.evt-card .ev-dir{font-family:var(--mono);font-size:9px;padding:1px 6px;border:1px solid var(--rule)}
.composer{border-top:1px solid var(--rule);background:var(--paper);padding:10px 22px 12px}
.comp-tools{display:flex;gap:2px;margin-bottom:7px}
.comp-tools button{width:32px;height:32px;border:1px solid transparent;background:transparent;display:grid;place-items:center;cursor:pointer;color:var(--ink-2)}
.comp-tools button:hover{background:var(--paper-2);color:var(--ink);border-color:var(--rule)}
.comp-row{display:flex;gap:8px;align-items:flex-end}
.comp-row textarea{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:9px 12px;font-family:var(--sans);font-size:13px;outline:none;resize:none;min-height:38px;line-height:1.6}
.comp-send{width:38px;height:38px;background:var(--ink);color:var(--paper);border:none;display:grid;place-items:center;cursor:pointer}
.fld{padding:11px 18px;border-bottom:1px solid var(--rule-soft)}
.fld>label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input,.fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld textarea{resize:none;min-height:62px;line-height:1.7}
.fld2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.seg2{display:inline-flex;border:1px solid var(--rule)}
.seg2 button{padding:6px 14px;font-family:var(--sans);font-size:12.5px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-2);cursor:pointer}
.seg2 button:first-child{border-inline-start:none}
.seg2 button.on{background:var(--ink);color:var(--paper)}
.gset-row{display:flex;align-items:center;gap:10px;padding:9px 18px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.gset-row .av{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;font-size:10px;font-weight:600}
.sw-toggle{width:36px;height:20px;background:var(--ok);border-radius:10px;position:relative;margin-inline-start:auto}
.sw-toggle::after{content:"";position:absolute;width:14px;height:14px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
',
'main'=>'
<aside class="cinfo">
  <div class="ci-head">
    <button class="edit" data-open="dr-editcustomer" title="ویرایش">'.ic('edit',13).'</button>
    <div class="ci-crumb"><a href="crm.html">پروندهٔ مشتریان</a> / جزئیات</div>
    <div class="ci-av">ب.م</div>
    <div class="ci-nm">بانک ملت</div>
    <div class="ci-brand">شرکت سهامی · CUS-۱۰۲</div>
  </div>
  <div class="ci-sec"><h4>برچسب پرونده <span class="add" data-open="dr-editcustomer">+ افزودن</span></h4>
    <div class="ci-labels"><span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div>
  </div>
  <div class="ci-sec"><h4>اعضای پرونده <span style="font-family:var(--mono);color:var(--ink-4)">۳ نفر</span></h4>
    <div class="ci-mbr"><span class="av" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی<span class="rl">ایجادکننده</span></div>
    <div class="ci-mbr"><span class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی<span class="rl">مدیر</span></div>
    <div class="ci-mbr"><span class="av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی<span class="rl">عضو</span></div>
  </div>
  <div class="ci-sec"><h4>فرصت‌های فروش <span style="font-family:var(--mono);color:var(--ink-4)">۲ مورد · پ</span></h4>
    <div class="ci-btns" style="margin-bottom:9px"><button class="btn" data-open="dr-opportunity">'.ic('chart',12).'فرصت فروش</button><button class="btn" data-open="dr-findoc">'.ic('money',12).'سند مالی</button></div>
    <div class="rec-card"><div class="rc-t"><span>قرارداد فاز ۲ بازطراحی پورتال</span><span class="rc-amt">۴۰۰٬۰۰۰٬۰۰۰</span></div>
      <div class="rc-m"><span class="rc-prob"><i style="width:75%"></i></span><span>۷۵٪</span><span>·</span><span>وزنی ۳۰۰٬۰۰۰٬۰۰۰</span></div></div>
    <div class="rec-card"><div class="rc-t"><span>افزونهٔ ماژول گزارش‌گیری</span><span class="rc-amt">۱۲۰٬۰۰۰٬۰۰۰</span></div>
      <div class="rc-m"><span class="rc-prob"><i style="width:40%"></i></span><span>۴۰٪</span><span>·</span><span>وزنی ۴۸٬۰۰۰٬۰۰۰</span></div></div>
  </div>
  <div class="ci-sec"><h4>اسناد مالی <span style="font-family:var(--mono);color:var(--ink-4)">۳ مورد · پ</span></h4>
    <div class="rec-card"><div class="rc-t"><span>پیش‌پرداخت قرارداد فاز ۱</span><span class="rc-amt" style="color:oklch(0.45 0.10 150)">+۲۴۰٬۰۰۰٬۰۰۰</span></div>
      <div class="rc-m"><span>دریافتی · نقد</span><span>·</span><span>۱۰ اردیبهشت</span></div></div>
    <div class="rec-card"><div class="rc-t"><span>چک تسویهٔ مرحلهٔ دوم</span><span class="rc-amt" style="color:oklch(0.45 0.10 150)">+۱۸۰٬۰۰۰٬۰۰۰</span></div>
      <div class="rc-m"><span>دریافتی · چک (احتمالی)</span><span>·</span><span>۳۰ خرداد</span></div></div>
  </div>
  <div class="ci-sec"><h4>اطلاعات تماس</h4>
    <div class="ci-frow"><span class="fk">تلفن</span><span>۰۲۱-۸۸۲۲۱۱۴۰ — دفتر مرکزی</span></div>
    <div class="ci-frow"><span class="fk">آدرس</span><span>تهران، خیابان ولیعصر، برج ملت</span></div>
  </div>
  <div class="ci-sec" style="border-bottom:none"><div class="collapse-h" data-toggle>'.ic('caret',13).' اطلاعات بیشتر</div>
    <div class="ci-frow"><span class="fk">وب‌سایت</span><span>bankmellat.ir</span></div>
    <div class="ci-frow"><span class="fk">ایمیل</span><span>info@bankmellat.ir</span></div>
    <div class="ci-frow"><span class="fk">کد اقتصادی</span><span>۴۱۱۳۸۸۲۲۰۱</span></div>
  </div>
</aside>

<main class="cgroup">
  <header class="cg-h">
    <div class="av">ب.م</div>
    <div><div class="nm">گروه پروندهٔ بانک ملت</div><div class="sub">۳ عضو · ۲ آنلاین</div></div>
    <div class="acts">
      <button title="فیلتر پیام‌ها" data-open="dr-gfilter">'.ic('filter',16).'</button>
      <button title="تنظیمات گروه" data-open="dr-groupset">'.ic('settings',16).'</button>
    </div>
  </header>
  <div class="cg-body">
    <div class="date-sep">۲۴ اردیبهشت ۱۴۰۴</div>
    <div class="msg" style="align-self:flex-start">
      <div class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</div>
      <div><div class="author" style="color:oklch(0.36 0.10 60)">مریم احمدی</div>
        <div class="bubble">با کارفرما تماس گرفتم؛ روی شروع فاز ۲ توافق اولیه شد. گزارش تماس را ثبت می‌کنم.</div>
        <div class="meta">۱۰:۱۲</div></div>
    </div>
    <div class="evt-card call" style="align-self:flex-start;margin-inline-start:39px">
      <div class="ev-h">'.ic('phone',12).'گزارش تماس<span style="margin-inline-start:auto" class="ev-dir">ورودی</span></div>
      <div class="ev-b"><div class="ev-t">تماس با آقای عابدی — هماهنگی شروع فاز ۲</div>
        <div class="ev-m">'.ic('clock',11).'<span>۲۴ اردیبهشت · ۰۹:۵۰</span><span>·</span><span>مدت ۱۲ دقیقه</span><span>·</span><span>ثبت: مریم احمدی</span></div></div>
    </div>
    <div class="evt-card task" style="align-self:flex-start;margin-inline-start:39px">
      <div class="ev-h">'.ic('tasks',12).'وظیفهٔ پیگیری</div>
      <div class="ev-b"><div class="ev-t">آماده‌سازی پیش‌نویس قرارداد فاز ۲</div>
        <div class="ev-m"><span class="av" style="width:18px;height:18px;display:inline-grid;place-items:center;border-radius:50%;background:var(--accent);color:#fff;font-size:8px">ن.ک</span><span>نیما کاظمی</span><span>·</span><span>سررسید ۲۸ اردیبهشت</span></div></div>
    </div>
    <div class="msg mine" style="align-self:flex-end;grid-template-columns:1fr 30px">
      <div style="order:1"><div class="author" style="text-align:end">شما</div>
        <div class="bubble" style="background:var(--accent-soft);border-color:transparent">عالیه. صورتجلسهٔ نشست را هم ثبت می‌کنم تا مصوبات مستند بماند.</div>
        <div class="meta" style="text-align:end">۱۰:۳۰</div></div>
      <div class="av" style="order:2;background:var(--accent-soft);color:var(--accent-ink)">ن.ک</div>
    </div>
    <div class="evt-card meet" style="align-self:flex-end;margin-inline-end:39px">
      <div class="ev-h">'.ic('meetings',12).'صورتجلسه</div>
      <div class="ev-b"><div class="ev-t">نشست هماهنگی شروع فاز ۲ — بانک ملت</div>
        <div class="ev-m">'.ic('check',11).'<span>۳ مصوبه</span><span>·</span><span>۲۴ اردیبهشت</span><span>·</span><span>اتاق جلسه ۱</span></div></div>
    </div>
  </div>
  <footer class="composer">
    <div class="comp-tools">
      <button title="ایموجی">'.ic('emoji',16).'</button>
      <button title="گزارش تماس" data-open="dr-callreport">'.ic('phone',16).'</button>
      <button title="وظیفه" data-open="dr-newtask2">'.ic('tasks',16).'</button>
      <button title="صورتجلسه" data-open="dr-crmmeeting">'.ic('meetings',16).'</button>
      <button title="افزودن فایل">'.ic('attach',16).'</button>
    </div>
    <div class="comp-row"><textarea rows="1" placeholder="پیام خود را در گروه پرونده بنویسید…"></textarea>
      <button class="comp-send">'.ic('send',16).'</button></div>
  </footer>
</main>',
'drawers'=>'
<div class="overlay" id="dr-editcustomer"><div class="ov-scrim" data-close></div><div class="ov-card wide">
  <div class="ov-h"><h3>ویرایش اطلاعات مشتری</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld fld2"><div><label>نام مشتری</label><input value="بانک ملت"></div><div><label>نام تجاری</label><input value="بانک ملت"></div></div>
    <div class="fld fld2"><div><label>شماره تماس</label><input value="۰۲۱-۸۸۲۲۱۱۴۰"></div><div><label>عنوان شماره</label><input value="دفتر مرکزی"></div></div>
    <div class="fld"><label>آدرس</label><input value="تهران، خیابان ولیعصر، برج ملت"></div>
    <div class="fld"><label>اعضای پرونده — تنها محل تغییر اعضا</label><div style="display:flex;gap:6px;flex-wrap:wrap">
      <span class="ctag" style="background:var(--paper-2)">نیما کاظمی ×</span><span class="ctag" style="background:var(--paper-2)">مریم احمدی ×</span><span class="ctag" style="background:var(--paper-2)">علی رحمانی ×</span>
      <span class="ctag" style="border-style:dashed;cursor:pointer">'.ic('plus',10).' افزودن عضو</span></div></div>
    <div class="fld"><label>توضیحات</label><textarea>کارفرمای راهبردی — پروژهٔ بازطراحی پورتال.</textarea></div>
    <div class="collapse-h" data-toggle style="padding:10px 18px;background:var(--paper-2);border-bottom:1px solid var(--rule-soft)">'.ic('caret',13).' سابقهٔ تغییرات پروندهٔ مشتری</div>
    <div class="fld" style="border-bottom:none"><div style="font-size:11.5px;color:var(--ink-2);line-height:1.95">
      <div><b>نیما کاظمی</b> برچسب «قرارداد فعال» را افزود · <span style="font-family:var(--mono);color:var(--ink-3)">۲۰ اردیبهشت</span> <a style="color:var(--accent-ink);font-family:var(--mono);font-size:10px">بازگردانی</a></div>
      <div><b>مریم احمدی</b> شمارهٔ تماس را به‌روز کرد · <span style="font-family:var(--mono);color:var(--ink-3)">۱۲ اردیبهشت</span> <a style="color:var(--accent-ink);font-family:var(--mono);font-size:10px">بازگردانی</a></div></div></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ذخیرهٔ تغییرات</button></div>
</div></div>

<div class="overlay" id="dr-callreport"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><h3>ثبت گزارش تماس</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>نوع تماس</label><div class="seg2" data-select><button class="seg-btn on">ورودی</button><button class="seg-btn">خروجی</button></div></div>
    <div class="fld fld2"><div><label>تاریخ</label><input value="۲۴ اردیبهشت ۱۴۰۴"></div><div><label>ساعت</label><input value="۰۹:۵۰"></div></div>
    <div class="fld" style="border-bottom:none"><label>گزارش</label><textarea placeholder="شرح تماس…"></textarea></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ارسال گزارش</button></div>
</div></div>

<div class="overlay" id="dr-crmmeeting"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><h3>ثبت صورتجلسه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld fld2"><div><label>تاریخ</label><input placeholder="…"></div><div><label>ساعت</label><input placeholder="…"></div></div>
    <div class="fld"><label>مکان</label><input placeholder="محل جلسه…"></div>
    <div class="fld"><label>موضوع</label><input placeholder="موضوع جلسه…"></div>
    <div class="fld"><label>مشروح جلسه</label><textarea placeholder="شرح جلسه…"></textarea></div>
    <div class="fld" style="border-bottom:none"><label>مصوبات</label><button class="btn">'.ic('plus',12).'افزودن مصوبه</button></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ایجاد صورتجلسه</button></div>
</div></div>

<div class="overlay" id="dr-newtask2"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><h3>وظیفهٔ پیگیری</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>عنوان وظیفه</label><input placeholder="عنوان…"></div>
    <div class="fld fld2"><div><label>مسئول</label><input placeholder="انتخاب فرد…"></div><div><label>سررسید</label><input placeholder="تاریخ…"></div></div>
    <div class="fld" style="border-bottom:none"><label>پروژهٔ مالک</label><input value="پیگیری مشتری — بانک ملت" readonly></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ایجاد وظیفه</button></div>
</div></div>

<div class="overlay" id="dr-opportunity"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">نسخهٔ پیشرفته</span><h3 style="flex:1">ثبت فرصت فروش</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>عنوان فرصت فروش</label><input placeholder="نام فرصت…"></div>
    <div class="fld fld2"><div><label>ارزش اسمی (تومان)</label><input placeholder="۰"></div><div><label>درصد احتمال موفقیت</label><input value="۶۰٪"></div></div>
    <div class="fld fld2"><div><label>مسئول پیگیری</label><input placeholder="انتخاب فرد…"></div><div><label>برچسب</label><input placeholder="برچسب فرصت…"></div></div>
    <div class="fld" style="border-bottom:none"><label>توضیحات</label><textarea></textarea></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت فرصت</button></div>
</div></div>

<div class="overlay" id="dr-findoc"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">نسخهٔ پیشرفته</span><h3 style="flex:1">ثبت سند مالی</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld fld2"><div><label>مبلغ (تومان)</label><input placeholder="۰"></div><div><label>تاریخ</label><input placeholder="…"></div></div>
    <div class="fld"><label>نوع سند</label><div class="seg2" data-select><button class="seg-btn on">دریافتی</button><button class="seg-btn">پرداختی</button></div></div>
    <div class="fld"><label>ابزار</label><div class="seg2" data-select><button class="seg-btn on">نقد</button><button class="seg-btn">چک</button><button class="seg-btn">احتمالی</button></div></div>
    <div class="fld" style="border-bottom:none"><label>شرح سند</label><textarea></textarea></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت سند</button></div>
</div></div>

<div class="overlay" id="dr-gfilter"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:340px">
  <div class="ov-h"><h3>فیلتر پیام‌های گروه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld" style="border-bottom:none"><label>نمایش</label>
      <div style="display:flex;gap:6px;flex-wrap:wrap">
        <span class="ctag on" style="background:var(--ink);color:var(--paper)" data-toggle>همه</span>
        <span class="ctag" data-toggle>گزارش تماس</span><span class="ctag" data-toggle>وظایف</span>
        <span class="ctag" data-toggle>صورتجلسه</span><span class="ctag" data-toggle>تصاویر</span>
        <span class="ctag" data-toggle>فایل‌ها</span></div></div>
  </div>
  <div class="ov-foot"><button class="btn primary" data-close>اعمال</button></div>
</div></div>

<div class="overlay" id="dr-groupset"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>تنظیمات گروه پرونده</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>نام گروه</label><input value="گروه پروندهٔ بانک ملت"></div>
    <div class="gset-row">'.ic('bell',15).'<span>اعلان تغییرات پرونده</span><span class="sw-toggle"></span></div>
    <div class="gset-row">'.ic('pin',15).'<span>پین کردن پرونده</span><span style="margin-inline-start:auto;font-family:var(--mono);font-size:10px;color:var(--ink-3)">۲ از ۳</span></div>
    <div style="padding:11px 18px;border-bottom:1px solid var(--rule-soft)"><div style="font-family:var(--mono);font-size:10px;color:var(--ink-3);margin-bottom:8px">اعضا</div>
      <div class="ci-mbr"><span class="av" style="width:26px;height:26px;background:var(--accent);color:#fff;border-radius:50%;display:grid;place-items:center;font-size:9px;font-weight:600">ن.ک</span>نیما کاظمی<span class="rl" style="margin-inline-start:auto;font-family:var(--mono);font-size:9px;color:var(--ink-3)">ایجادکننده</span></div>
      <div class="ci-mbr"><span class="av" style="width:26px;height:26px;background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-radius:50%;display:grid;place-items:center;font-size:9px;font-weight:600">م.ا</span>مریم احمدی<span class="rl" style="margin-inline-start:auto;color:var(--warn);font-family:var(--mono);font-size:9px;cursor:pointer">حذف</span></div>
      <button class="btn" style="margin-top:8px">'.ic('plus',12).'افزودن عضو جدید</button></div>
    <div style="padding:11px 18px"><button class="btn" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 60%)">'.ic('archive',12).'حذف گروه (آرشیو پرونده)</button></div>
  </div>
</div></div>
',
];
