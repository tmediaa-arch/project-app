<?php
/* Task sub-flows (§2.8 / §5.11.9) — desktop. Customer-app page; a prototype
   navigator switches the task sub-flows missing from the main tasks screen:
   recurrence, final approver, templates, assignment modes, reopen, history. */

if(!function_exists('txOpt')){
function txOpt($title,$desc,$on){
  return '<div class="tx-opt'.($on?' on':'').'"><span class="tx-r"></span>'
    .'<div class="tx-ox"><b>'.$title.'</b><span>'.$desc.'</span></div></div>';
}}

/* ── recurrence ── */
$pRec='<div data-panel="recurrence" class="on"><div class="tx-wrap">
  <div class="txc"><h3>تکرار وظیفه <span class="txc-m">#TASK-۲۰۵۱ · نهایی‌سازی spec هدر</span></h3><div class="txc-in">
    <div class="tx-fld"><label>الگوی تکرار</label>
      <div class="seg-row" data-select><span class="seg-btn">روزانه</span><span class="seg-btn on">هفتگی</span><span class="seg-btn">ماهانه</span><span class="seg-btn">سالانه</span><span class="seg-btn">سفارشی</span></div></div>
    <div class="tx-fld"><label>روزهای هفته</label>
      <div class="wd-row" data-multi><span class="wd on">ش</span><span class="wd">ی</span><span class="wd">د</span><span class="wd on">س</span><span class="wd">چ</span><span class="wd">پ</span><span class="wd">ج</span></div></div>
    <div class="tx-fld"><label>تکرار سفارشی</label>
      <div class="tx-custom">هر <input class="tx-num" value="۱"> <select class="tx-sel"><option>هفته</option><option>روز</option><option>ماه</option></select> یک‌بار</div></div>
    <div class="tx-fld" style="margin-bottom:0"><label>شرط پایان</label>
      <div class="end-row" data-select>'
        .txOpt('هرگز','تکرار نامحدود تا لغو دستی',true)
        .txOpt('پس از تعداد مشخص','پایان پس از ۱۰ بار تکرار',false)
        .txOpt('تا تاریخ معین','پایان در ۳۰ اسفند ۱۴۰۴',false)
      .'</div></div>
  </div></div>
  <div class="tx-preview">'.ic('clock',13).'<span>این وظیفه <b>هر هفته شنبه و سه‌شنبه</b> تکرار می‌شود — بدون تاریخ پایان.</span></div>
  <div class="tx-note">'.ic('flag',13).'<span>نمونهٔ بعدی فقط هنگام <b>تکمیل نمونهٔ جاری</b> ساخته می‌شود؛ نمونهٔ ناتمام یا دارای تأخیر، ساخت نمونهٔ بعدی را مسدود می‌کند.</span></div>
  <div class="tx-foot"><button class="btn" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">لغو تکرار</button>
    <button class="btn primary">'.ic('check',12).'ذخیرهٔ تکرار</button></div>
</div></div>';

/* ── approver ── */
$pApp='<div data-panel="approver"><div class="tx-wrap">
  <div class="txc"><h3>تأییدکنندهٔ نهایی وظیفه</h3><div class="txc-in">
    <div class="tx-fld" style="margin-bottom:0"><label>تأییدکنندهٔ این وظیفه</label>
      <button class="member-pick">'.ic('person',12).'مریم احمدی — مدیر پروژه</button>
      <div class="tx-hint">با تعیین تأییدکننده، زدن تیک انجام توسط انجام‌دهنده وظیفه را به حالت «منتظر تأیید» می‌برد؛ تنها تأیید تأییدکننده آن را تکمیل می‌کند.</div></div>
  </div></div>
  <div class="tx-state">
    <div class="ts-step done"><span class="ts-n">'.ic('check',11).'</span><div><b>انجام‌دهنده تیک انجام را زد</b><span class="mono">علی رحمانی · ۲۶ اردیبهشت ۹:۱۰</span></div></div>
    <div class="ts-step on"><span class="ts-n">'.ic('clock',11).'</span><div><b>منتظر تأیید تأییدکننده</b><span class="mono">در انتظار اقدام مریم احمدی</span></div></div>
    <div class="ts-step"><span class="ts-n">۳</span><div><b>تکمیل‌شده</b><span class="mono">پس از تأیید نهایی</span></div></div>
  </div>
  <div class="txc"><h3>اقدام تأییدکننده</h3><div class="txc-in">
    <div class="tx-fld"><label>دلیل رد (در صورت بازگرداندن)</label>
      <textarea placeholder="اگر وظیفه را رد می‌کنید، دلیل را بنویسید؛ این متن به‌صورت گزارش روی وظیفه ثبت می‌شود…"></textarea></div>
    <div class="tx-twobtn">
      <button class="btn block" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">'.ic('back',12).'رد و بازگرداندن به جاری</button>
      <button class="btn primary block">'.ic('check',12).'تأیید نهایی و تکمیل</button></div>
  </div></div>
  <div class="tx-note">'.ic('flag',13).'<span>دلایل رد به‌صورت گزارش روی وظیفه ثبت می‌شوند تا انجام‌دهنده اصلاحات لازم را ببیند.</span></div>
</div></div>';

/* ── templates ── */
if(!function_exists('txTpl')){
function txTpl($name,$meta,$fields){
  return '<div class="tpl-row"><div class="tpl-x"><div class="tpl-n">'.ic('copy',12).$name.'</div>'
    .'<div class="tpl-m">'.$meta.'</div><div class="tpl-f">'.$fields.'</div></div>'
    .'<div class="tpl-act"><button class="btn sm primary">'.ic('plus',11).'ساخت وظیفه</button>'
    .'<button class="btn-icon" title="ویرایش">'.ic('edit',13).'</button>'
    .'<button class="btn-icon" title="حذف">'.ic('trash',13).'</button></div></div>';
}}
$pTpl='<div data-panel="template"><div class="tx-wrap">
  <div class="txc"><h3>ذخیرهٔ الگوی جدید</h3><div class="txc-in">
    <div class="tx-row2">
      <div class="tx-fld" style="flex:1;margin:0"><label>نام الگو</label><input placeholder="مثلاً: وظیفهٔ بازبینی طراحی"></div>
      <button class="btn primary" style="align-self:flex-end;height:34px">'.ic('plus',12).'ذخیره از وظیفهٔ فعلی</button></div>
    <div class="tx-hint">الگو، فیلدهای پیش‌فرض (برچسب، وزن، چک‌لیست، توضیحات) را نگه می‌دارد. الگوها را مدیران می‌سازند ولی همهٔ اعضای پروژه می‌توانند از آن‌ها وظیفه بسازند.</div>
  </div></div>
  <div class="txc"><h3>الگوهای موجود <span class="txc-m">۴ الگو</span></h3>'
    .txTpl('بازبینی طراحی','ساختهٔ مریم احمدی','برچسب: طراحی · وزن ★★★ · ۵ مورد چک‌لیست')
    .txTpl('گزارش هفتگی پروژه','ساختهٔ نیما کاظمی','برچسب: گزارش · تکرار هفتگی · ۳ مورد چک‌لیست')
    .txTpl('انتشار محتوا','ساختهٔ سارا فروزان','برچسب: کپی · وزن ★★ · ۸ مورد چک‌لیست')
    .txTpl('تست واحد و QA','ساختهٔ علی رحمانی','برچسب: QA · وزن ★★★★ · ۶ مورد چک‌لیست')
  .'</div>
</div></div>';

/* ── assignment modes ── */
$pMulti='<div data-panel="multi"><div class="tx-wrap">
  <div class="txc"><h3>حالت تخصیص وظیفه</h3><div class="txc-in" data-select>
    '.txOpt('یک انجام‌دهنده','وظیفه به یک نفر محول می‌شود',false)
    .txOpt('بدون انجام‌دهنده','بعداً تخصیص می‌یابد؛ فقط در گروه پروژه دیده می‌شود',false)
    .txOpt('وظیفهٔ مشترک چندنفره','چند انجام‌دهنده — رقابت برای تکمیل',true)
    .txOpt('کپی برای چند نفر','یک نمونهٔ مجزا برای هر فرد',false).'
  </div></div>
  <div class="txc"><h3>وظیفهٔ مشترک — انجام‌دهندگان</h3>
    <div class="tx-mnote">'.ic('users',12).'هرکس <b>اول تکمیل کند</b>، وظیفه برای همه برداشته می‌شود.</div>
    <div class="amrow"><span class="av-c" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="am-n">مریم احمدی</span><button class="btn-icon">'.ic('close',12).'</button></div>
    <div class="amrow"><span class="av-c" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><span class="am-n">علی رحمانی</span><button class="btn-icon">'.ic('close',12).'</button></div>
    <div class="amrow add"><button class="btn sm">'.ic('plus',11).'افزودن انجام‌دهنده</button></div>
  </div>
  <div class="txc"><h3>کپی برای چند نفر</h3>
    <div class="tx-mnote">'.ic('copy',12).'برای هر فرد یک <b>نمونهٔ مستقل</b> از وظیفه ساخته می‌شود؛ پیشرفت هرکس جداست.</div>
    <div class="amrow"><span class="cbx on"></span><span class="av-c" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span class="am-n">سارا فروزان</span></div>
    <div class="amrow"><span class="cbx on"></span><span class="av-c" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span><span class="am-n">نگار میرزایی</span></div>
    <div class="amrow"><span class="cbx"></span><span class="av-c" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="am-n">رضا یاوری</span></div>
  </div>
  <div class="tx-foot"><button class="btn">انصراف</button><button class="btn primary">'.ic('check',12).'اعمال حالت تخصیص</button></div>
</div></div>';

/* ── reopen ── */
$pReopen='<div data-panel="reopen"><div class="tx-wrap">
  <div class="tx-doingcard">
    <div class="dc-h"><span class="dc-badge done">'.ic('check',11).'تکمیل‌شده</span>
      <span class="mono" style="font-size:10px;color:var(--ink-3)">#TASK-۲۰۲۹</span></div>
    <div class="dc-t">آپلود نسخهٔ ۲.۳ موکاپ‌ها در بُرد پروژه</div>
    <div class="dc-m mono">بازطراحی سایت ملت · تکمیل‌شده ۲۶ اردیبهشت ۹:۲۰ توسط نیما کاظمی</div>
  </div>
  <div class="tx-state">
    <div class="ts-step done"><span class="ts-n">'.ic('check',11).'</span><div><b>تکمیل‌شده</b><span class="mono">حالت فعلی</span></div></div>
    <div class="ts-arrow">'.ic('back',13).'</div>
    <div class="ts-step on"><span class="ts-n">'.ic('restore',11).'</span><div><b>بازگشت به جاری</b><span class="mono">پس از بازگشایی</span></div></div>
  </div>
  <div class="tx-note">'.ic('flag',13).'<span>تنها <b>مدیر</b> می‌تواند یک وظیفهٔ تکمیل‌شده را بازگشایی کند. با بازگشایی، وظیفه دوباره به کارتابل انجام‌دهنده بازمی‌گردد و در سابقهٔ تغییرات ثبت می‌شود.</span></div>
  <div class="txc"><h3>دلیل بازگشایی</h3><div class="txc-in">
    <div class="tx-fld" style="margin-bottom:0"><label>یادداشت (اختیاری)</label>
      <textarea placeholder="چرا این وظیفه بازگشایی می‌شود؟…"></textarea></div>
  </div></div>
  <div class="tx-foot"><button class="btn">انصراف</button>
    <button class="btn primary">'.ic('restore',12).'بازگرداندن به جاری</button></div>
</div></div>';

/* ── history ── */
if(!function_exists('txH')){
function txH($who,$act,$time,$kind=''){
  return '<div class="th-row"><span class="th-dot '.$kind.'"></span>'
    .'<div class="th-x"><div class="th-a"><b>'.$who.'</b> '.$act.'</div><div class="th-t mono">'.$time.'</div></div></div>';
}}
$pHist='<div data-panel="history"><div class="tx-wrap">
  <div class="tx-doingcard">
    <div class="dc-h"><span class="dc-badge">'.ic('clock',11).'جاری</span>
      <span class="mono" style="font-size:10px;color:var(--ink-3)">#TASK-۲۰۴۱</span></div>
    <div class="dc-t">بازنگری wireframe جریان onboarding اپ پاسارگاد</div>
    <div class="dc-m mono">سابقهٔ کامل و زمان‌دار هر تغییر روی این وظیفه</div>
  </div>
  <div class="txc"><h3>سابقهٔ تغییرات <span class="txc-m">۹ رویداد</span></h3><div class="th-list">'
    .txH('مریم احمدی','وظیفه را ساخت و به پروژهٔ «اپ بانکی پاسارگاد» افزود.','۱۵ اردیبهشت ۱۴۰۴ · ۱۰:۲۰','new')
    .txH('مریم احمدی','سررسید را روی ۲۱ اردیبهشت تنظیم کرد.','۱۵ اردیبهشت · ۱۰:۲۲')
    .txH('مریم احمدی','وزن وظیفه را ★★★★ (۸) قرار داد.','۱۵ اردیبهشت · ۱۰:۲۳')
    .txH('نیما کاظمی','به‌عنوان انجام‌دهنده تعیین شد.','۱۶ اردیبهشت · ۹:۰۵')
    .txH('علی رحمانی','گزارش پیشرفت ثبت کرد: «نقاط ریزش تحلیل شد».','۲۱ اردیبهشت · ۱۶:۱۰')
    .txH('سیستم','وضعیت به «دارای تأخیر» تغییر کرد.','۲۲ اردیبهشت · ۰۰:۰۱','warn')
    .txH('نیما کاظمی','۲ مورد از چک‌لیست را تکمیل کرد.','۲۴ اردیبهشت · ۱۱:۳۰')
    .txH('مریم احمدی','برچسب «فوری» را افزود.','۲۵ اردیبهشت · ۸:۴۰')
    .txH('نیما کاظمی','وظیفه را باز و مشاهده کرد.','۲۶ اردیبهشت · ۹:۰۲')
  .'</div></div>
  <div class="txc"><h3>ردیابی بازدید <span class="txc-m">چه کسی این وظیفه را دیده</span></h3>
    <div class="vrow"><span class="av-c" style="background:var(--accent);color:#fff">ن.ک</span><span class="am-n">نیما کاظمی</span><span class="mono vt">۲۶ اردی · ۹:۰۲</span></div>
    <div class="vrow"><span class="av-c" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="am-n">مریم احمدی</span><span class="mono vt">۲۵ اردی · ۸:۴۱</span></div>
    <div class="vrow"><span class="av-c" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="am-n">رضا یاوری</span><span class="mono vt">هنوز ندیده</span></div>
  </div>
</div></div>';

$P['tasks-extras'] = [
'title'=>'جریان‌های پیشرفتهٔ وظیفه',
'label'=>'F.02 Task sub-flows',
'active'=>'tasks',
'search'=>'جستجو در وظایف…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow:hidden;background:var(--bg);min-width:0;display:grid;grid-template-rows:auto auto 1fr}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 11px}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h h1{margin:0;font-size:23px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:11px;color:var(--ink-3);margin-top:5px}
.modtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);padding:0 16px;overflow-x:auto}
.modtab{padding:11px 13px;font-size:12px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.cbody{overflow-y:auto}
.tx-wrap{max-width:600px;margin:0 auto;padding:22px 24px 64px}

.txc{border:1px solid var(--rule);background:var(--paper);margin-bottom:14px}
.txc h3{margin:0;font-size:13px;font-weight:600;padding:12px 15px;border-bottom:1px solid var(--rule-soft);display:flex;align-items:baseline;gap:8px}
.txc h3 .txc-m{font-family:var(--mono);font-size:10px;color:var(--ink-3);font-weight:400}
.txc-in{padding:15px}
.tx-fld{margin-bottom:14px}
.tx-fld:last-child{margin-bottom:0}
.tx-fld label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:8px}
.tx-fld input,.tx-fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.tx-fld textarea{resize:none;min-height:62px;line-height:1.7}
.tx-fld input:focus,.tx-fld textarea:focus{border-color:var(--ink)}
.tx-hint{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-top:7px;line-height:1.7}
.tx-row2{display:flex;gap:10px;align-items:flex-end}

.seg-row{display:flex;border:1px solid var(--rule);flex-wrap:wrap}
.seg-btn{flex:1;padding:8px 6px;font-size:11.5px;text-align:center;color:var(--ink-2);border-inline-start:1px solid var(--rule);cursor:pointer;white-space:nowrap}
.seg-btn:first-child{border-inline-start:none}
.seg-btn.on{background:var(--ink);color:var(--paper)}
.wd-row{display:flex;gap:7px}
.wd{width:34px;height:34px;border:1px solid var(--rule);display:grid;place-items:center;font-size:12px;cursor:pointer;color:var(--ink-2)}
.wd.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.tx-custom{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--ink-2)}
.tx-num{width:54px!important;text-align:center;font-family:var(--mono)}
.tx-sel{border:1px solid var(--rule);background:var(--paper-2);padding:8px 9px;font-family:var(--sans);font-size:12.5px;color:var(--ink);outline:none}

.tx-opt,.end-row .tx-opt{display:flex;align-items:flex-start;gap:10px;padding:11px 12px;border:1px solid var(--rule);background:var(--paper);cursor:pointer;margin-bottom:8px}
.tx-opt:last-child{margin-bottom:0}
.tx-opt.on{border-color:var(--accent);background:var(--accent-soft)}
.tx-r{width:16px;height:16px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;margin-top:1px;position:relative}
.tx-opt.on .tx-r{border-color:var(--accent)}
.tx-opt.on .tx-r::after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--accent)}
.tx-ox b{font-size:12.5px;font-weight:600;display:block}
.tx-ox span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);display:block;margin-top:3px}

.tx-preview{display:flex;gap:9px;padding:11px 13px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:12px;color:var(--accent-ink);line-height:1.7;margin-bottom:12px}
.tx-preview svg{flex:0 0 auto;margin-top:2px}
.tx-note{display:flex;gap:9px;padding:11px 13px;background:var(--paper-2);border:1px solid var(--rule);font-size:11.5px;color:var(--ink-2);line-height:1.75;margin-bottom:14px}
.tx-note svg{flex:0 0 auto;margin-top:2px;color:var(--ink-3)}
.tx-foot{display:flex;justify-content:space-between;gap:10px}
.tx-twobtn{display:flex;gap:10px}
.btn.block{width:100%;justify-content:center}

.tx-state{display:flex;align-items:center;gap:10px;border:1px solid var(--rule);background:var(--paper);padding:13px 15px;margin-bottom:14px}
.ts-step{display:flex;align-items:center;gap:9px;flex:1}
.ts-n{width:24px;height:24px;border:1px solid var(--rule-strong);display:grid;place-items:center;font-family:var(--mono);font-size:10px;flex:0 0 auto}
.ts-step.done .ts-n{background:var(--ok);color:#fff;border-color:var(--ok)}
.ts-step.on .ts-n{background:var(--accent);color:#fff;border-color:var(--accent)}
.ts-step b{font-size:12px;font-weight:600;display:block}
.ts-step span{font-size:9px;color:var(--ink-3)}
.ts-step.done b,.ts-step:not(.on):not(.done) b{color:var(--ink-3)}
.ts-arrow{color:var(--ink-4);flex:0 0 auto}

.member-pick{font-family:var(--mono);font-size:10.5px;border:1px solid var(--rule);padding:7px 11px;color:var(--ink-2);cursor:pointer;background:var(--paper-2);display:inline-flex;align-items:center;gap:7px}

.tpl-row{display:flex;align-items:center;gap:12px;padding:12px 15px;border-bottom:1px solid var(--rule-soft)}
.tpl-row:last-child{border-bottom:none}
.tpl-x{flex:1;min-width:0}
.tpl-n{font-size:13px;font-weight:600;display:flex;align-items:center;gap:7px}
.tpl-n svg{color:var(--ink-3)}
.tpl-m{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin:3px 0}
.tpl-f{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.tpl-act{display:flex;gap:6px;flex:0 0 auto}
.btn-icon{width:30px;height:30px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-2)}
.btn-icon:hover{color:var(--ink);border-color:var(--ink)}

.tx-mnote{display:flex;align-items:center;gap:7px;padding:9px 15px;background:var(--paper-2);border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.amrow{display:flex;align-items:center;gap:10px;padding:10px 15px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.amrow:last-child{border-bottom:none}
.amrow.add{padding:9px 15px}
.av-c{width:28px;height:28px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:10px;flex:0 0 auto}
.am-n{flex:1;font-weight:500}
.cbx{width:18px;height:18px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative;cursor:pointer}
.cbx.on{background:var(--ink);border-color:var(--ink)}
.cbx.on::after{content:"";position:absolute;inset-inline-start:5px;top:1px;width:4px;height:8px;border:solid #fff;border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}

.tx-doingcard{border:1px solid var(--ink);background:var(--paper);padding:14px 16px;margin-bottom:14px}
.dc-h{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.dc-badge{font-family:var(--mono);font-size:9.5px;background:var(--accent-soft);color:var(--accent-ink);padding:3px 8px;display:inline-flex;align-items:center;gap:5px}
.dc-badge.done{background:var(--ok-soft);color:oklch(0.42 0.10 150)}
.dc-t{font-size:14.5px;font-weight:600;line-height:1.45}
.dc-m{font-size:10px;color:var(--ink-3);margin-top:6px}

.th-list{padding:6px 15px 11px}
.th-row{display:flex;gap:11px;padding:9px 0;border-bottom:1px solid var(--rule-soft)}
.th-row:last-child{border-bottom:none}
.th-dot{width:9px;height:9px;background:var(--accent);margin-top:4px;flex:0 0 auto}
.th-dot.new{background:var(--ok)}
.th-dot.warn{background:var(--warn)}
.th-a{font-size:12.5px;color:var(--ink-2);line-height:1.6}
.th-a b{font-weight:600;color:var(--ink)}
.th-t{font-size:9.5px;color:var(--ink-4);margin-top:2px}
.vrow{display:flex;align-items:center;gap:10px;padding:10px 15px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.vrow:last-child{border-bottom:none}
.vt{margin-inline-start:auto;font-size:9.5px;color:var(--ink-4)}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>وظایف</span><span class="sep">/</span><span>جریان‌های پیشرفته</span></div>
  <h1>جریان‌های پیشرفتهٔ وظیفه</h1>
  <div class="sub">پروتوتایپ — §۲.۸ · تکرار، تأییدکننده، الگو، تخصیص، بازگشایی و سابقه</div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="recurrence">تکرار وظیفه</div>
  <div class="modtab" data-tab="approver">تأییدکنندهٔ نهایی</div>
  <div class="modtab" data-tab="template">الگوهای وظیفه</div>
  <div class="modtab" data-tab="multi">حالت‌های تخصیص</div>
  <div class="modtab" data-tab="reopen">بازگشایی وظیفه</div>
  <div class="modtab" data-tab="history">سابقهٔ تغییرات</div>
</nav>
<div class="cbody" data-tabscope>'
  .$pRec.$pApp.$pTpl.$pMulti.$pReopen.$pHist
.'</div>',
];
