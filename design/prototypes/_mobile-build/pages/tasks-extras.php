<?php
/* Task sub-flows (§2.8 / §5.11.9) — mobile. Faithful port: recurrence,
   final approver, templates, assignment modes, reopen, change history. */

if(!function_exists('mtxOpt')){
function mtxOpt($title,$desc,$on){
  return '<div class="mtx-opt'.($on?' on':'').'"><span class="mtx-r"></span>'
    .'<div class="mtx-ox"><b>'.$title.'</b><span>'.$desc.'</span></div></div>';
}}

$tabs=[
  ['recurrence','تکرار وظیفه'],['approver','تأییدکنندهٔ نهایی'],['template','الگوهای وظیفه'],
  ['multi','حالت‌های تخصیص'],['reopen','بازگشایی وظیفه'],['history','سابقهٔ تغییرات'],
];
$mt='<div class="modtabs" data-tabset>';
foreach($tabs as $i=>$t){ $mt.='<div class="modtab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$t[1].'</div>'; }
$mt.='</div>';

/* recurrence */
$pRec='<div data-panel="recurrence" class="on"><div class="mtx">
  <div class="mtxc"><h3>تکرار وظیفه <span class="m">#TASK-۲۰۵۱</span></h3><div class="mtxc-in">
    <div class="mtx-fld"><label>الگوی تکرار</label>
      <div class="seg-row" data-select><span class="seg-btn">روزانه</span><span class="seg-btn on">هفتگی</span><span class="seg-btn">ماهانه</span><span class="seg-btn">سالانه</span><span class="seg-btn">سفارشی</span></div></div>
    <div class="mtx-fld"><label>روزهای هفته</label>
      <div class="wd-row" data-multi><span class="wd on">ش</span><span class="wd">ی</span><span class="wd">د</span><span class="wd on">س</span><span class="wd">چ</span><span class="wd">پ</span><span class="wd">ج</span></div></div>
    <div class="mtx-fld"><label>تکرار سفارشی</label>
      <div class="mtx-custom">هر <input class="mtx-num" value="۱"> <select class="mtx-sel"><option>هفته</option><option>روز</option><option>ماه</option></select> یک‌بار</div></div>
    <div class="mtx-fld" style="margin-bottom:0"><label>شرط پایان</label>'
      .mtxOpt('هرگز','تکرار نامحدود تا لغو دستی',true)
      .mtxOpt('پس از تعداد مشخص','پایان پس از ۱۰ بار تکرار',false)
      .mtxOpt('تا تاریخ معین','پایان در ۳۰ اسفند ۱۴۰۴',false)
    .'</div>
  </div></div>
  <div class="mtx-preview">'.ic('clock',13).'<span>این وظیفه <b>هر هفته شنبه و سه‌شنبه</b> تکرار می‌شود — بدون تاریخ پایان.</span></div>
  <div class="mtx-note">'.ic('flag',13).'<span>نمونهٔ بعدی فقط هنگام <b>تکمیل نمونهٔ جاری</b> ساخته می‌شود؛ نمونهٔ ناتمام ساخت بعدی را مسدود می‌کند.</span></div>
  <div class="mtx-foot"><button class="btn" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">لغو تکرار</button>
    <button class="btn primary">'.ic('check',13).'ذخیرهٔ تکرار</button></div>
  <div class="epad"></div>
</div></div>';

/* approver */
$pApp='<div data-panel="approver"><div class="mtx">
  <div class="mtxc"><h3>تأییدکنندهٔ نهایی وظیفه</h3><div class="mtxc-in">
    <div class="mtx-fld" style="margin-bottom:0"><label>تأییدکنندهٔ این وظیفه</label>
      <button class="mtx-pick">'.ic('person',13).'مریم احمدی — مدیر پروژه</button>
      <div class="mtx-hint">با تعیین تأییدکننده، زدن تیک انجام توسط انجام‌دهنده وظیفه را به «منتظر تأیید» می‌برد؛ تنها تأیید تأییدکننده آن را تکمیل می‌کند.</div></div>
  </div></div>
  <div class="mtx-state">
    <div class="mts-step done"><span class="mts-n">'.ic('check',11).'</span><div><b>انجام‌دهنده تیک انجام را زد</b><span>علی رحمانی · ۲۶ اردی ۹:۱۰</span></div></div>
    <div class="mts-step on"><span class="mts-n">'.ic('clock',11).'</span><div><b>منتظر تأیید</b><span>در انتظار اقدام مریم احمدی</span></div></div>
    <div class="mts-step"><span class="mts-n">۳</span><div><b>تکمیل‌شده</b><span>پس از تأیید نهایی</span></div></div>
  </div>
  <div class="mtxc"><h3>اقدام تأییدکننده</h3><div class="mtxc-in">
    <div class="mtx-fld" style="margin-bottom:0"><label>دلیل رد (در صورت بازگرداندن)</label>
      <textarea placeholder="اگر وظیفه را رد می‌کنید دلیل را بنویسید؛ به‌صورت گزارش روی وظیفه ثبت می‌شود…"></textarea></div>
  </div></div>
  <div class="mtx-foot col">
    <button class="btn block primary">'.ic('check',13).'تأیید نهایی و تکمیل</button>
    <button class="btn block" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">'.ic('back',12).'رد و بازگرداندن به جاری</button></div>
  <div class="mtx-note">'.ic('flag',13).'<span>دلایل رد به‌صورت گزارش روی وظیفه ثبت می‌شوند تا انجام‌دهنده اصلاحات را ببیند.</span></div>
  <div class="epad"></div>
</div></div>';

/* templates */
if(!function_exists('mtxTpl')){
function mtxTpl($name,$meta,$fields){
  return '<div class="tpl-row"><div class="tpl-x"><div class="tpl-n">'.ic('copy',12).$name.'</div>'
    .'<div class="tpl-m">'.$meta.'</div><div class="tpl-f">'.$fields.'</div>'
    .'<div class="tpl-act"><button class="btn sm primary">'.ic('plus',11).'ساخت وظیفه</button>'
    .'<button class="bicon sm">'.ic('edit',13).'</button><button class="bicon sm">'.ic('trash',13).'</button></div></div></div>';
}}
$pTpl='<div data-panel="template"><div class="mtx">
  <div class="mtxc"><h3>ذخیرهٔ الگوی جدید</h3><div class="mtxc-in">
    <div class="mtx-fld"><label>نام الگو</label><input placeholder="مثلاً: وظیفهٔ بازبینی طراحی"></div>
    <button class="btn block primary">'.ic('plus',12).'ذخیره از وظیفهٔ فعلی</button>
    <div class="mtx-hint">الگو فیلدهای پیش‌فرض (برچسب، وزن، چک‌لیست) را نگه می‌دارد. الگو را مدیران می‌سازند ولی همهٔ اعضا استفاده می‌کنند.</div>
  </div></div>
  <div class="mtxc"><h3>الگوهای موجود <span class="m">۴ الگو</span></h3>'
    .mtxTpl('بازبینی طراحی','ساختهٔ مریم احمدی','برچسب: طراحی · وزن ★★★ · ۵ چک‌لیست')
    .mtxTpl('گزارش هفتگی پروژه','ساختهٔ نیما کاظمی','برچسب: گزارش · تکرار هفتگی')
    .mtxTpl('انتشار محتوا','ساختهٔ سارا فروزان','برچسب: کپی · وزن ★★ · ۸ چک‌لیست')
    .mtxTpl('تست واحد و QA','ساختهٔ علی رحمانی','برچسب: QA · وزن ★★★★')
  .'</div>
  <div class="epad"></div>
</div></div>';

/* assignment modes */
$pMulti='<div data-panel="multi"><div class="mtx">
  <div class="mtxc"><h3>حالت تخصیص وظیفه</h3><div class="mtxc-in" data-select>'
    .mtxOpt('یک انجام‌دهنده','وظیفه به یک نفر محول می‌شود',false)
    .mtxOpt('بدون انجام‌دهنده','بعداً تخصیص می‌یابد؛ فقط در گروه پروژه دیده می‌شود',false)
    .mtxOpt('وظیفهٔ مشترک چندنفره','چند انجام‌دهنده — رقابت برای تکمیل',true)
    .mtxOpt('کپی برای چند نفر','یک نمونهٔ مجزا برای هر فرد',false)
  .'</div></div>
  <div class="mtxc"><h3>وظیفهٔ مشترک — انجام‌دهندگان</h3>
    <div class="mtx-mnote">'.ic('users',12).'هرکس <b>اول تکمیل کند</b>، وظیفه برای همه برداشته می‌شود.</div>
    <div class="amrow"><span class="av-c" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="am-n">مریم احمدی</span><button class="bicon sm">'.ic('close',12).'</button></div>
    <div class="amrow"><span class="av-c" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span><span class="am-n">علی رحمانی</span><button class="bicon sm">'.ic('close',12).'</button></div>
    <div class="amrow add"><button class="btn sm block">'.ic('plus',11).'افزودن انجام‌دهنده</button></div>
  </div>
  <div class="mtxc"><h3>کپی برای چند نفر</h3>
    <div class="mtx-mnote">'.ic('copy',12).'برای هر فرد یک <b>نمونهٔ مستقل</b> ساخته می‌شود؛ پیشرفت هرکس جداست.</div>
    <div class="amrow"><span class="cbx on"></span><span class="av-c" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span class="am-n">سارا فروزان</span></div>
    <div class="amrow"><span class="cbx on"></span><span class="av-c" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span><span class="am-n">نگار میرزایی</span></div>
    <div class="amrow"><span class="cbx"></span><span class="av-c" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="am-n">رضا یاوری</span></div>
  </div>
  <div class="mtx-foot"><button class="btn">انصراف</button><button class="btn primary">'.ic('check',13).'اعمال</button></div>
  <div class="epad"></div>
</div></div>';

/* reopen */
$pReopen='<div data-panel="reopen"><div class="mtx">
  <div class="mtx-doingcard">
    <div class="dc-h"><span class="dc-badge done">'.ic('check',11).'تکمیل‌شده</span><span class="mono dc-id">#TASK-۲۰۲۹</span></div>
    <div class="dc-t">آپلود نسخهٔ ۲.۳ موکاپ‌ها در بُرد پروژه</div>
    <div class="dc-m">بازطراحی سایت ملت · تکمیل ۲۶ اردی ۹:۲۰ توسط نیما کاظمی</div>
  </div>
  <div class="mtx-state">
    <div class="mts-step done"><span class="mts-n">'.ic('check',11).'</span><div><b>تکمیل‌شده</b><span>حالت فعلی</span></div></div>
    <div class="mts-step on"><span class="mts-n">'.ic('restore',11).'</span><div><b>بازگشت به جاری</b><span>پس از بازگشایی</span></div></div>
  </div>
  <div class="mtx-note">'.ic('flag',13).'<span>تنها <b>مدیر</b> می‌تواند وظیفهٔ تکمیل‌شده را بازگشایی کند. با بازگشایی، وظیفه دوباره به کارتابل انجام‌دهنده بازمی‌گردد و در سابقه ثبت می‌شود.</span></div>
  <div class="mtxc"><h3>دلیل بازگشایی</h3><div class="mtxc-in">
    <div class="mtx-fld" style="margin-bottom:0"><label>یادداشت (اختیاری)</label>
      <textarea placeholder="چرا این وظیفه بازگشایی می‌شود؟…"></textarea></div>
  </div></div>
  <div class="mtx-foot"><button class="btn">انصراف</button><button class="btn primary">'.ic('restore',12).'بازگرداندن به جاری</button></div>
  <div class="epad"></div>
</div></div>';

/* history */
if(!function_exists('mtxH')){
function mtxH($who,$act,$time,$kind=''){
  return '<div class="th-row"><span class="th-dot '.$kind.'"></span>'
    .'<div class="th-x"><div class="th-a"><b>'.$who.'</b> '.$act.'</div><div class="th-t">'.$time.'</div></div></div>';
}}
$pHist='<div data-panel="history"><div class="mtx">
  <div class="mtx-doingcard">
    <div class="dc-h"><span class="dc-badge">'.ic('clock',11).'جاری</span><span class="mono dc-id">#TASK-۲۰۴۱</span></div>
    <div class="dc-t">بازنگری wireframe جریان onboarding اپ پاسارگاد</div>
    <div class="dc-m">سابقهٔ کامل و زمان‌دار هر تغییر روی این وظیفه</div>
  </div>
  <div class="mtxc"><h3>سابقهٔ تغییرات <span class="m">۹ رویداد</span></h3><div class="th-list">'
    .mtxH('مریم احمدی','وظیفه را ساخت و به پروژهٔ «اپ بانکی پاسارگاد» افزود.','۱۵ اردیبهشت ۱۴۰۴ · ۱۰:۲۰','new')
    .mtxH('مریم احمدی','سررسید را روی ۲۱ اردیبهشت تنظیم کرد.','۱۵ اردیبهشت · ۱۰:۲۲')
    .mtxH('مریم احمدی','وزن وظیفه را ★★★★ (۸) قرار داد.','۱۵ اردیبهشت · ۱۰:۲۳')
    .mtxH('نیما کاظمی','به‌عنوان انجام‌دهنده تعیین شد.','۱۶ اردیبهشت · ۹:۰۵')
    .mtxH('علی رحمانی','گزارش پیشرفت ثبت کرد.','۲۱ اردیبهشت · ۱۶:۱۰')
    .mtxH('سیستم','وضعیت به «دارای تأخیر» تغییر کرد.','۲۲ اردیبهشت · ۰۰:۰۱','warn')
    .mtxH('نیما کاظمی','۲ مورد از چک‌لیست را تکمیل کرد.','۲۴ اردیبهشت · ۱۱:۳۰')
    .mtxH('مریم احمدی','برچسب «فوری» را افزود.','۲۵ اردیبهشت · ۸:۴۰')
    .mtxH('نیما کاظمی','وظیفه را باز و مشاهده کرد.','۲۶ اردیبهشت · ۹:۰۲')
  .'</div></div>
  <div class="mtxc"><h3>ردیابی بازدید <span class="m">چه کسی دیده</span></h3>
    <div class="vrow"><span class="av-c" style="background:var(--accent);color:#fff">ن.ک</span><span class="am-n">نیما کاظمی</span><span class="vt">۲۶ اردی ۹:۰۲</span></div>
    <div class="vrow"><span class="av-c" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="am-n">مریم احمدی</span><span class="vt">۲۵ اردی ۸:۴۱</span></div>
    <div class="vrow"><span class="av-c" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="am-n">رضا یاوری</span><span class="vt">هنوز ندیده</span></div>
  </div>
  <div class="epad"></div>
</div></div>';

$P['tasks-extras'] = [
'title'=>'جریان‌های پیشرفتهٔ وظیفه',
'label'=>'F.02 Task sub-flows',
'active'=>'tasks',
'back'=>'tasks.html',
'topTitle'=>'جریان‌های وظیفه',
'topSub'=>'§۲.۸ — تکرار، تأیید، الگو',
'css'=>'
.page-h{padding:11px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:17px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:4px}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:9px}
.modtabs::-webkit-scrollbar{height:0}
.modtab{padding:9px 12px;font-size:11.5px;color:var(--ink-2);border-bottom:2px solid transparent;white-space:nowrap;flex:0 0 auto}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}

.mtx{padding:13px 13px 0}
.mtxc{border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.mtxc h3{font-size:12.5px;font-weight:600;padding:11px 12px;border-bottom:1px solid var(--rule-soft);display:flex;align-items:baseline;gap:7px}
.mtxc h3 .m{font-family:var(--mono);font-size:9px;color:var(--ink-3);font-weight:400}
.mtxc-in{padding:13px 12px}
.mtx-fld{margin-bottom:13px}
.mtx-fld:last-child{margin-bottom:0}
.mtx-fld label{display:block;font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.mtx-fld input,.mtx-fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:11px 10px;font-family:var(--sans);font-size:13.5px;outline:none;color:var(--ink)}
.mtx-fld textarea{resize:none;min-height:64px;line-height:1.7}
.mtx-hint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:8px;line-height:1.75}

.seg-row{display:flex;border:1px solid var(--rule);flex-wrap:wrap}
.seg-btn{flex:1;min-width:54px;padding:9px 4px;font-size:11px;text-align:center;color:var(--ink-2);border-inline-start:1px solid var(--rule);white-space:nowrap}
.seg-btn:first-child{border-inline-start:none}
.seg-btn.on{background:var(--ink);color:var(--paper)}
.wd-row{display:flex;gap:6px}
.wd{flex:1;height:38px;border:1px solid var(--rule);display:grid;place-items:center;font-size:12px;color:var(--ink-2)}
.wd.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.mtx-custom{display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--ink-2);flex-wrap:wrap}
.mtx-num{width:56px!important;text-align:center;font-family:var(--mono)}
.mtx-sel{border:1px solid var(--rule);background:var(--paper-2);padding:10px 9px;font-family:var(--sans);font-size:12.5px;color:var(--ink);outline:none}

.mtx-opt{display:flex;align-items:flex-start;gap:10px;padding:11px 12px;border:1px solid var(--rule);background:var(--paper);margin-bottom:8px}
.mtx-opt:last-child{margin-bottom:0}
.mtx-opt.on{border-color:var(--accent);background:var(--accent-soft)}
.mtx-r{width:18px;height:18px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;margin-top:1px;position:relative}
.mtx-opt.on .mtx-r{border-color:var(--accent)}
.mtx-opt.on .mtx-r::after{content:"";position:absolute;inset:3.5px;border-radius:50%;background:var(--accent)}
.mtx-ox b{font-size:12.5px;font-weight:600;display:block}
.mtx-ox span{font-family:var(--mono);font-size:9px;color:var(--ink-3);display:block;margin-top:3px;line-height:1.5}

.mtx-preview{display:flex;gap:9px;margin:0 0 11px;padding:11px 12px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11.5px;color:var(--accent-ink);line-height:1.7}
.mtx-preview .i{flex:0 0 auto;margin-top:1px}
.mtx-note{display:flex;gap:9px;margin:0 0 12px;padding:11px 12px;background:var(--paper-2);border:1px solid var(--rule);font-size:11px;color:var(--ink-2);line-height:1.75}
.mtx-note .i{flex:0 0 auto;margin-top:1px;color:var(--ink-3)}
.mtx-foot{display:flex;gap:9px;margin-bottom:6px}
.mtx-foot .btn{flex:1;justify-content:center;height:46px}
.mtx-foot.col{flex-direction:column}
.btn.block{width:100%;justify-content:center;height:46px}

.mtx-state{display:flex;flex-direction:column;gap:0;border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.mts-step{display:flex;align-items:center;gap:10px;padding:11px 13px;border-bottom:1px solid var(--rule-soft)}
.mts-step:last-child{border-bottom:none}
.mts-n{width:26px;height:26px;border:1px solid var(--rule-strong);display:grid;place-items:center;font-family:var(--mono);font-size:10px;flex:0 0 auto}
.mts-step.done .mts-n{background:var(--ok);color:#fff;border-color:var(--ok)}
.mts-step.on .mts-n{background:var(--accent);color:#fff;border-color:var(--accent)}
.mts-step b{font-size:12.5px;font-weight:600;display:block}
.mts-step span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.mts-step:not(.on):not(.done) b{color:var(--ink-3)}

.mtx-pick{width:100%;display:flex;align-items:center;gap:8px;font-size:12.5px;border:1px solid var(--rule);
  background:var(--paper-2);padding:11px 11px;color:var(--ink-2)}
.mtx-pick .i{color:var(--ink-3)}

.tpl-row{padding:12px;border-bottom:1px solid var(--rule-soft)}
.tpl-row:last-child{border-bottom:none}
.tpl-n{font-size:13px;font-weight:600;display:flex;align-items:center;gap:7px}
.tpl-n .i{color:var(--ink-3)}
.tpl-m{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin:4px 0}
.tpl-f{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-bottom:9px}
.tpl-act{display:flex;gap:7px}
.tpl-act .btn{flex:1;justify-content:center}

.mtx-mnote{display:flex;align-items:center;gap:7px;padding:9px 12px;background:var(--paper-2);border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:9.5px;color:var(--ink-3);line-height:1.5}
.amrow{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.amrow:last-child{border-bottom:none}
.av-c{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:10px;flex:0 0 auto}
.am-n{flex:1;font-weight:500}
.cbx{width:20px;height:20px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.cbx.on{background:var(--ink);border-color:var(--ink)}
.cbx.on::after{content:"";position:absolute;inset-inline-start:6px;top:1.5px;width:4.5px;height:9px;border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}

.mtx-doingcard{border:1px solid var(--ink);background:var(--paper);padding:13px;margin-bottom:12px}
.dc-h{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.dc-badge{font-family:var(--mono);font-size:9px;background:var(--accent-soft);color:var(--accent-ink);padding:3px 7px;display:inline-flex;align-items:center;gap:4px}
.dc-badge.done{background:var(--ok-soft);color:oklch(0.42 0.10 150)}
.dc-id{font-size:9px;color:var(--ink-3)}
.dc-t{font-size:13.5px;font-weight:600;line-height:1.45}
.dc-m{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:6px;line-height:1.6}

.th-list{padding:5px 12px 9px}
.th-row{display:flex;gap:10px;padding:9px 0;border-bottom:1px solid var(--rule-soft)}
.th-row:last-child{border-bottom:none}
.th-dot{width:8px;height:8px;background:var(--accent);margin-top:4px;flex:0 0 auto}
.th-dot.new{background:var(--ok)}.th-dot.warn{background:var(--warn)}
.th-a{font-size:12px;color:var(--ink-2);line-height:1.65}
.th-a b{font-weight:600;color:var(--ink)}
.th-t{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:2px}
.vrow{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.vrow:last-child{border-bottom:none}
.vt{margin-inline-start:auto;font-family:var(--mono);font-size:9px;color:var(--ink-4)}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'screen'=>'<div class="page-h"><h1>جریان‌های پیشرفتهٔ وظیفه</h1>'
  .'<div class="sub">پروتوتایپ — §۲.۸ · زیرجریان‌های وظیفه</div>'.$mt.'</div>'
  .'<div data-tabscope>'.$pRec.$pApp.$pTpl.$pMulti.$pReopen.$pHist.'</div>',
];
