<?php
/* Project — settings, lifecycle & online meeting (§5.11.7) — desktop.
   Customer-app page; a prototype navigator switches every screen of the section. */

if(!function_exists('psStep')){
function psStep($cur){
  $s=['شروع','نام پروژه','انتخاب وظایف','تأیید و پردازش'];
  $h='<div class="ps-steps">';
  foreach($s as $i=>$x){ $n=$i+1;$c=$n<$cur?'done':($n==$cur?'on':'');
    $h.='<div class="ps-step '.$c.'"><span class="pss-n">'.($c==='done'?'✓':$n).'</span>'.$x.'</div>'; }
  return $h.'</div>';
}}
if(!function_exists('psMember')){
function psMember($ini,$name,$meta,$bg,$col,$role,$creator){
  $cr=$creator?'<span class="pm-cr">ایجادکننده</span>':'';
  $act=$creator
    ? '<span class="pm-role owner">مدیر پروژه</span>'
    : '<span class="role-seg" data-select><button class="seg-btn'.($role==='عضو'?' on':'').'">عضو</button><button class="seg-btn'.($role==='مدیر'?' on':'').'">مدیر</button></span>'
      .'<button class="pm-rm" data-open="ov-confirm">'.ic('trash',13).'</button>';
  return '<div class="pm-row"><span class="pm-av" style="background:'.$bg.';color:'.$col.'">'.$ini.'</span>'
    .'<div class="pm-x"><div class="pm-n">'.$name.' '.$cr.'</div><div class="pm-m">'.$meta.'</div></div>'
    .'<div class="pm-act">'.$act.'</div></div>';
}}
if(!function_exists('psSet')){
function psSet($title,$desc,$ctrl){
  return '<div class="setrow"><div class="set-x"><b>'.$title.'</b>'.($desc?'<span>'.$desc.'</span>':'').'</div>'.$ctrl.'</div>';
}}

/* ── settings (simple) ── */
$pSettings='<div data-panel="settings" class="on"><div class="ps-wrap">
  <div class="scard"><h3>اطلاعات عمومی پروژه</h3><div class="sc-in">
    <div class="proj-id"><span class="pid-bar" style="background:oklch(0.55 0.10 240)"></span>
      <div><div class="pid-n">بازطراحی سایت ملت</div><div class="pid-m">۲۴ وظیفه · ۵ عضو · پروژهٔ ساده</div></div></div>
    <div class="fld"><label>تغییر نام پروژه</label><input value="بازطراحی سایت ملت"></div>
    <div class="fld"><label>رنگ شناسایی پروژه</label>
      <div class="swrow" data-select>
        <span class="sw-btn on" style="background:oklch(0.55 0.10 240)"></span>
        <span class="sw-btn" style="background:oklch(0.58 0.10 150)"></span>
        <span class="sw-btn" style="background:oklch(0.62 0.13 28)"></span>
        <span class="sw-btn" style="background:oklch(0.70 0.13 95)"></span>
        <span class="sw-btn" style="background:oklch(0.50 0.10 290)"></span>
        <span class="sw-btn" style="background:oklch(0.55 0.07 200)"></span></div></div>
    <div class="fld" style="margin-bottom:0"><label>تصویر پروژه</label>
      <div class="img-set"><span class="img-ph">'.ic('image',18).'</span>
        <button class="btn">'.ic('image',12).'بارگذاری تصویر</button>
        <button class="btn">حذف</button></div></div>
  </div></div>
  <div class="scard"><h3>تنظیمات عمومی پروژه</h3>
    <div class="setrow"><div class="set-x"><b>نوتیفیکیشن پروژه</b><span>دریافت اعلان‌های این پروژه</span></div>
      <span class="tgl on" data-toggle></span></div>
    <div class="setrow"><div class="set-x"><b>افزودن عضو جدید</b><span>افزودن همکار به این پروژه</span></div>
      <button class="btn" data-open="ov-addmember">'.ic('invite',12).'افزودن عضو</button></div>
    <div class="setrow"><div class="set-x"><b>تبدیل به پروژهٔ پیشرفته</b><span>فعال‌سازی تنظیمات پیشرفته — یک‌طرفه</span></div>
      <button class="btn" data-goto="edit">'.ic('edit',12).'ویرایش پروژه</button></div>
    <div class="setrow"><div class="set-x"><b>آرشیو پروژه</b><span>فقط مدیر پروژه — مشروط به تکمیل همهٔ وظایف</span></div>
      <button class="btn" data-goto="archive">'.ic('archive',12).'آرشیو پروژه</button></div>
  </div>
  <div class="scard"><h3>اعضای پروژه <span class="sc-c">۵ عضو</span></h3>'
    .psMember('ن.ک','نیما کاظمی','مدیر محصول','var(--accent)','#fff','مدیر',true)
    .psMember('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)','مدیر',false)
    .psMember('ع.ر','علی رحمانی','توسعهٔ بک‌اند','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)','عضو',false)
    .psMember('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)','عضو',false)
    .psMember('ر.ی','رضا یاوری','مهمان','var(--paper-sunk)','var(--ink-3)','عضو',false)
  .'</div>
  <div class="ps-pad"></div>
</div></div>';

/* ── edit / activate advanced ── */
$pEdit='<div data-panel="edit"><div class="ps-wrap narrow">
  <div class="scard"><h3>ویرایش پروژه</h3><div class="sc-in">
    <div class="conv-row"><div class="conv-x"><b>تبدیل پروژه به پیشرفته</b>
      <span>دسترسی به قواعد ایجاد وظیفه، مهلت، وزن، گانت و صورتجلسهٔ پیشرفته</span></div>
      <span class="conv-done">'.ic('check',12).'فعال شد</span></div>
    <div class="conv-note warn">'.ic('flag',13).'<span>تبدیل به پروژهٔ پیشرفته <b>یک‌طرفه و بازگشت‌ناپذیر</b> است و فقط در نسخهٔ پیشرفتهٔ میزکار در دسترس است.</span></div>
    <div class="setrow" style="border:1px solid var(--rule);margin-top:14px"><div class="set-x"><b>نمایش گزینهٔ تنظیمات پیشرفته</b>
      <span>افزودن «تنظیمات پروژهٔ پیشرفته» به منوی پروژه</span></div><span class="tgl on" data-toggle></span></div>
    <button class="btn primary block lg" data-goto="advanced" style="margin-top:14px">'.ic('settings',13).'دسترسی به تنظیمات پروژهٔ پیشرفته</button>
  </div></div>
  <div class="ps-pad"></div>
</div></div>';

/* ── advanced settings ── */
$pAdvanced='<div data-panel="advanced"><div class="ps-wrap">
  <div class="scard"><h3>قواعد ایجاد و ویرایش وظیفه</h3>'
  .psSet('فقط افراد منتخب می‌توانند وظیفه ایجاد کنند','محدودسازی ایجاد وظیفه به فهرست انتخابی',
    '<button class="member-pick" data-open="ov-people">۳ نفر</button>')
  .psSet('تمامی اعضا مجاز به ایجاد وظیفه هستند','اجازهٔ بدون محدودیت به همهٔ اعضا',
    '<span class="ck-box" data-toggle></span>')
  .psSet('وظایف فقط برای مدیران قابل ویرایش باشند','محدود کردن ویرایش وظیفه به مدیران پروژه',
    '<span class="tgl" data-toggle></span>')
  .psSet('حذف وظیفهٔ تکمیل‌شده با تأیید مدیر','نگه‌داشتن وظایف انجام‌شده در بورد تا تأیید دستی مدیر',
    '<span class="ck-box on" data-toggle></span>')
  .psSet('تمدید زمان انجام وظایف توسط کاربران','اجازه به اعضا برای تعویق و تغییر زمان وظیفه',
    '<span class="tgl on" data-toggle></span>')
  .'</div>
  <div class="scard"><h3>قابلیت‌های وظیفه</h3>'
  .psSet('مهلت انجام وظیفه','فعال‌سازی فیلد «مهلت» جدا از زمان یادآوری','<span class="tgl on" data-toggle></span>')
  .psSet('وزن وظیفه','فعال‌سازی وزن عددی روی وظایف — پیش‌نیاز پیشرفت وزنی','<span class="tgl on" data-toggle></span>')
  .psSet('صورتجلسهٔ پیشرفته','غیرفعال = صورتجلسهٔ عادی · فعال = صورتجلسهٔ پیشرفته','<span class="tgl" data-toggle></span>')
  .'</div>
  <div class="scard"><h3>ماژول‌ها</h3>
    <div class="setrow"><div class="set-x"><b>ماژول گانت چارت</b><span>فعال‌سازی نمودار گانت و دسترسی فقط‌مشاهده</span></div>
      <button class="btn" data-goto="gantt-mod">'.ic('gantt',12).'باز کردن زیرپنل</button></div>
  </div>
  <div class="ps-foot"><button class="btn" data-goto="settings">انصراف</button>
    <button class="btn primary">'.ic('check',12).'تأیید تنظیمات انجام‌شده</button></div>
  <div class="ps-pad"></div>
</div></div>';

/* ── gantt module sub-panel ── */
$pGanttMod='<div data-panel="gantt-mod"><div class="ps-wrap narrow">
  <div class="ps-crumb">'.ic('back',11).'<a data-goto="advanced">تنظیمات پیشرفته</a><span>/</span>ماژول‌ها<span>/</span><b>گانت چارت</b></div>
  <div class="scard"><h3>زیرپنل ماژول گانت چارت</h3>
    <div class="setrow"><div class="set-x"><b>فعال‌سازی گانت چارت</b><span>روشن‌کردن نمودار گانت برای این پروژه</span></div>
      <span class="ck-box on" data-toggle></span></div>
    <div class="sc-in">
      <div class="fld" style="margin-bottom:0"><label>دسترسی «فقط مشاهده» برای اعضا</label>
        <div class="hint" style="margin-bottom:9px">کاربران عادی/مهمان زیر فقط می‌توانند گانت را ببینند و تغییری نمی‌دهند.</div>
        <button class="member-pick" data-open="ov-people">'.ic('eye',11).'۲ نفر با دسترسی فقط‌مشاهده</button></div>
    </div></div>
  <div class="ps-foot"><button class="btn" data-goto="advanced">'.ic('back',11).'بازگشت</button>
    <button class="btn primary">'.ic('check',12).'ذخیرهٔ ماژول</button></div>
  <div class="ps-pad"></div>
</div></div>';

/* ── archive modal ── */
$pArchive='<div data-panel="archive"><div class="ps-center">
  <div class="ps-modal">
    <div class="psm-ic warn">'.ic('archive',24).'</div>
    <h2>آرشیو پروژه</h2>
    <p>پروژهٔ <b>«بازطراحی سایت ملت»</b> آرشیو می‌شود — <b>حذف نمی‌شود</b>. این کار برای حفظ مستندات است و پروژه از فهرست پروژه‌های جاری میزکار خارج می‌شود.</p>
    <div class="psm-note">'.ic('flag',13).'<span>پیش از آرشیو، تمام وظایف پروژه باید تکمیل شده باشند. بازگرداندن پروژهٔ آرشیوشده فقط از طریق مالک میزکار ممکن است.</span></div>
    <div class="psm-block">'.ic('tri',13).'۳ وظیفهٔ ناتمام باقی مانده — تا تکمیل آن‌ها، آرشیو غیرفعال است.</div>
    <div class="psm-foot"><button class="btn" data-goto="settings">انصراف</button>
      <button class="btn" disabled style="opacity:.5">'.ic('archive',12).'تأیید آرشیو</button></div>
  </div>
</div></div>';

/* ── restore (workspace permissions) ── */
$pRestore='<div data-panel="restore"><div class="ps-wrap">
  <div class="ps-crumb">'.ic('back',11).'تنظیمات میزکار<span>/</span>مجوزها<span>/</span><b>اصلاح دسترسی پروژه‌ها</b></div>
  <div class="rs-note">'.ic('person',13).'<span>بازیابی پروژهٔ آرشیوشده با افزودن دسترسی آن به یک کاربر انجام می‌شود — <b>فقط مالک میزکار</b>.</span></div>
  <div class="rs-grid">
    <div class="scard"><h3>۱. انتخاب پروژه / دسته‌بندی</h3>
      <div class="rs-bar">
        <div class="role-seg" data-select><button class="seg-btn on">قابل مشاهده باشد</button><button class="seg-btn">قابل مشاهده نباشد</button></div>
        <span class="rs-count mono">۳ از ۱۸ انتخاب شد</span></div>
      <div class="rs-search">'.ic('search',12).'<input placeholder="جستجوی عنوان پروژه یا دسته‌بندی…"></div>
      <div class="rs-list" data-multi>
        <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.55 0.10 240)"></span>بازطراحی سایت ملت <span class="rs-tag">آرشیو</span></div>
        <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.62 0.13 28)"></span>کمپین نوروز ۱۴۰۴ <span class="rs-tag">آرشیو</span></div>
        <div class="rs-item" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.58 0.10 150)"></span>اپلیکیشن موبایل پاسارگاد</div>
        <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.70 0.13 95)"></span>دستهٔ «پروژه‌های داخلی»</div>
      </div></div>
    <div class="scard"><h3>۲. انتخاب افراد</h3>
      <div class="rs-search">'.ic('search',12).'<input placeholder="جستجوی کاربر…"></div>
      <div class="rs-list" data-multi>
        <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی <span class="rs-tag">خودم</span></div>
        <div class="rs-item" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی</div>
        <div class="rs-item" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی</div>
      </div>
      <div class="rs-acts"><button class="btn">'.ic('close',11).'حذف دسترسی</button>
        <button class="btn primary">'.ic('check',12).'افزودن دسترسی (خروج از آرشیو)</button></div>
    </div>
  </div>
  <div class="ps-pad"></div>
</div></div>';

/* ── copy wizard ── */
$pCopy1='<div data-panel="copy-1"><div class="ps-wrap narrow">'.psStep(1).'
  <div class="scard"><h3>کپی پروژه — شروع</h3><div class="sc-in">
    <p class="ps-text">این ابزار یک پروژه را با <b>تمام جزئیات</b> کپی می‌کند — تنظیمات، اعضا، بورد، وظایف و گانت چارت. گانت چارت به‌صورت خودکار کپی می‌شود.</p>
    <div class="conv-note warn">'.ic('tri',13).'<span><b>احتیاط جدی:</b> پروژه را برای آزمایش کپی نکنید. وظایف کپی‌شده بلافاصله به کارتابل اعضا افزوده می‌شوند و <b>قابل حذف نیستند</b>.</span></div>
    <div class="conv-note">'.ic('copy',13).'<span>کپی از پروژه‌های درحال‌جریان هم ممکن است؛ وظایف از ابتدا و بدون توضیحات و تغییرات قبلی کپی می‌شوند. این قابلیت فقط در نسخهٔ پیشرفته فعال است.</span></div>
  </div></div>
  <div class="ps-foot"><button class="btn" data-goto="settings">انصراف</button>
    <button class="btn primary" data-goto="copy-2">شروع کپی'.ic('back',11).'</button></div>
  <div class="ps-pad"></div>
</div></div>';
$pCopy2='<div data-panel="copy-2"><div class="ps-wrap narrow">'.psStep(2).'
  <div class="scard"><h3>کپی پروژه — نام پروژهٔ جدید</h3><div class="sc-in">
    <div class="fld" style="margin-bottom:0"><label>نام پروژهٔ کپی‌شده</label>
      <input value="بازطراحی سایت ملت — نسخهٔ ۲">
      <div class="hint">نام پروژهٔ جدید الزامی است.</div></div>
  </div></div>
  <div class="ps-foot"><button class="btn" data-goto="copy-1">'.ic('fwd',11).'بازگشت</button>
    <button class="btn primary" data-goto="copy-3">بعدی'.ic('back',11).'</button></div>
  <div class="ps-pad"></div>
</div></div>';
$pCopy3='<div data-panel="copy-3"><div class="ps-wrap narrow">'.psStep(3).'
  <div class="scard"><h3>کپی پروژه — انتخاب وظایف <span class="sc-c">۲۴ وظیفه</span></h3>
    <div class="cp-hint">'.ic('flag',12).'تیک هر وظیفه‌ای که نباید کپی شود را بردارید. حذف وظیفه آن را از گانت پروژهٔ کپی‌شده هم حذف می‌کند.</div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>طراحی هدر صفحهٔ اصلی</b><span>مریم احمدی · فاز ۱</span></div></div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>پیاده‌سازی فرم تماس</b><span>علی رحمانی · فاز ۲</span></div></div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>تست واحد API</b><span>رضا یاوری · فاز ۲</span></div></div>
    <div class="cp-task" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>جلسهٔ هماهنگی آزمایشی</b><span>سارا فروزان · فاز ۳</span></div></div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>بازبینی نهایی محتوا</b><span>مریم احمدی · فاز ۳</span></div></div>
  </div>
  <div class="ps-foot"><button class="btn" data-goto="copy-2">'.ic('fwd',11).'بازگشت</button>
    <button class="btn primary" data-goto="copy-4">'.ic('check',12).'ایجاد پروژه</button></div>
  <div class="ps-pad"></div>
</div></div>';
$pCopy4='<div data-panel="copy-4"><div class="ps-wrap narrow">'.psStep(4).'
  <div class="scard"><h3>کپی پروژه — تأیید و پردازش</h3><div class="sc-in">
    <div class="rev-row"><span class="rv-k">نام پروژهٔ جدید</span><span class="rv-v">بازطراحی سایت ملت — نسخهٔ ۲</span></div>
    <div class="rev-row"><span class="rv-k">وظایف منتخب</span><span class="rv-v">۲۳ از ۲۴ وظیفه</span></div>
    <div class="rev-row"><span class="rv-k">اعضا</span><span class="rv-v">۵ عضو · کپی می‌شوند</span></div>
    <div class="rev-row"><span class="rv-k">گانت چارت</span><span class="rv-v">به‌صورت خودکار کپی می‌شود</span></div>
    <div class="conv-note warn" style="margin-top:14px">'.ic('tri',13).'<span>پس از تأیید مجدد، فرایند آغاز می‌شود و وظایف به کارتابل اعضا می‌روند. این عمل بازگشت‌ناپذیر است.</span></div>
    <div class="cp-progress"><div class="cpp-bar"><i style="width:64%"></i></div>
      <span class="cpp-t mono">در حال ایجاد پروژه… لطفاً تا اتمام مراحل صبر کنید</span></div>
  </div></div>
  <div class="ps-foot"><button class="btn" data-goto="copy-3">'.ic('fwd',11).'بازگشت</button>
    <button class="btn primary">'.ic('check',12).'تأیید مجدد و کپی</button></div>
  <div class="ps-pad"></div>
</div></div>';

/* ── meeting lobby ── */
if(!function_exists('psLobby')){
function psLobby($ini,$name,$role,$bg,$col,$on){
  return '<div class="lb-row'.($on?' on':'').'" data-toggle><span class="lb-ck">'.ic('check',11).'</span>'
    .'<span class="pm-av" style="background:'.$bg.';color:'.$col.'">'.$ini.'</span>'
    .'<div class="lb-x"><b>'.$name.'</b><span>'.$role.'</span></div></div>';
}}
$pLobby='<div data-panel="lobby"><div class="ps-wrap narrow">
  <div class="lb-head"><div class="lb-h-ic">'.ic('video',20).'</div>
    <div><h2>جلسهٔ آنلاین — بازطراحی سایت ملت</h2>
    <span class="lb-sub mono">شرکت‌کنندگان را انتخاب کنید · قابلیت فقط در نسخهٔ پیشرفته</span></div>
    <span class="lb-count">'.ic('users',13).'۴ نفر</span></div>
  <div class="scard"><h3>شرکت‌کنندگان <span class="sc-c">تیک حضور را برای حذف هر فرد بردارید</span></h3>'
    .psLobby('ن.ک','نیما کاظمی','مدیر پروژه · شما','var(--accent)','#fff',true)
    .psLobby('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',true)
    .psLobby('ع.ر','علی رحمانی','توسعهٔ بک‌اند','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',true)
    .psLobby('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',true)
    .psLobby('ر.ی','رضا یاوری','مهمان','var(--paper-sunk)','var(--ink-3)',false)
  .'<div class="lb-add"><button class="btn block" data-open="ov-addmember">'.ic('plus',12).'افزودن کاربر به جلسه</button></div>
  </div>
  <div class="ps-foot"><button class="btn" data-goto="settings">انصراف از جلسه</button>
    <button class="btn primary" data-goto="permission">'.ic('video',12).'شروع تماس تصویری</button></div>
  <div class="ps-pad"></div>
</div></div>';

/* ── mic/cam permission ── */
$pPermission='<div data-panel="permission"><div class="ps-center">
  <div class="perm-card">
    <div class="perm-bar">'.ic('video',13).'office.mizito.ir می‌خواهد</div>
    <div class="perm-body">
      <div class="perm-ic">'.ic('mic',20).ic('video',20).'</div>
      <h3>دسترسی به میکروفون و دوربین</h3>
      <p>برای پیوستن به جلسهٔ آنلاین، میزیتو به میکروفون و دوربین شما نیاز دارد.</p>
      <div class="perm-prev"><span class="pp-self">ن.ک</span><span class="pp-live">'.ic('video',12).'پیش‌نمایش دوربین</span></div>
      <div class="perm-warn">'.ic('flag',12).'سیستم‌های بدون میکروفون یا دوربین قادر به حضور در جلسه نیستند.</div>
    </div>
    <div class="perm-foot"><button class="btn" data-goto="lobby">رد کردن</button>
      <button class="btn primary" data-goto="room">'.ic('check',12).'اجازه دادن و ورود</button></div>
  </div>
</div></div>';

/* ── meeting room ── */
$pRoom='<div data-panel="room"><div class="room">
  <div class="room-stage">
    <div class="rm-main">
      <div class="rm-tile big"><span class="rt-av lg" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
        <span class="rt-name">مریم احمدی <span class="rt-spk">'.ic('mic',10).'</span></span></div>
      <div class="rm-strip">
        <div class="rm-tile"><span class="rt-av" style="background:var(--accent);color:#fff">ن.ک</span>
          <span class="rt-name">نیما (شما)</span><span class="rt-mut">'.ic('micoff',10).'</span></div>
        <div class="rm-tile"><span class="rt-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
          <span class="rt-name">علی رحمانی</span></div>
        <div class="rm-tile camoff"><span class="rt-av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
          <span class="rt-name">سارا فروزان</span><span class="rt-mut">'.ic('videooff',10).'</span></div>
      </div>
    </div>
    <aside class="rm-side">
      <div class="rms-tabs" data-tabset>
        <div class="rms-tab on" data-tab="rm-chat">چت پروژه</div>
        <div class="rms-tab" data-tab="rm-people">حاضران <span class="mono">۴</span></div>
      </div>
      <div class="rms-body" data-tabscope>
        <div data-panel="rm-chat" class="on"><div class="rmc-list">
          <div class="rmc-msg"><b>علی رحمانی</b><span class="rmc-t">۱۰:۰۲</span><p>لینک دیزاین رو می‌فرستم.</p></div>
          <div class="rmc-msg"><b>مریم احمدی</b><span class="rmc-t">۱۰:۰۳</span><p>هدر رو با هم مرور کنیم.</p></div>
        </div>
        <div class="rmc-input"><input placeholder="پیام در چت جلسه…"><button class="btn-icon">'.ic('send',13).'</button></div></div>
        <div data-panel="rm-people"><div class="rmp-list">
          <div class="rmp-row"><span class="pm-av s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی<span class="rmp-st">'.ic('mic',10).'</span></div>
          <div class="rmp-row"><span class="pm-av s24" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی (شما)<span class="rmp-st off">'.ic('micoff',10).'</span></div>
          <div class="rmp-row"><span class="pm-av s24" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی<span class="rmp-st">'.ic('mic',10).'</span></div>
          <div class="rmp-row"><span class="pm-av s24" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>سارا فروزان<span class="rmp-st off">'.ic('videooff',10).'</span></div>
        </div></div>
      </div>
    </aside>
  </div>
  <div class="room-bar">
    <span class="rb-info mono">'.ic('clock',12).' ۱۲:۴۸ · بازطراحی سایت ملت</span>
    <div class="rb-ctrl">
      <button class="rb-btn" data-toggle title="میکروفون">'.ic('mic',17).'</button>
      <button class="rb-btn" data-toggle title="دوربین">'.ic('video',17).'</button>
      <button class="rb-btn" data-toggle title="اشتراک صفحه">'.ic('screen',17).'</button>
      <button class="rb-btn end" data-goto="lobby" title="پایان تماس">'.ic('endcall',17).'</button>
    </div>
    <button class="rb-side" data-toggle>'.ic('chat',13).'پنل پروژه</button>
  </div>
</div></div>';

/* ── overlays ── */
$drawers='
<div class="overlay" id="ov-addmember"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>افزودن عضو به پروژه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div class="sc-in">
    <div class="fld" style="margin-bottom:0"><label>جستجوی عضو میزکار</label><input placeholder="نام یا شمارهٔ موبایل…"></div></div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span>رضا یاوری</div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span>نگار میرزایی</div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>افزودن به پروژه</button></div>
</div></div>

<div class="overlay" id="ov-people"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:360px">
  <div class="ov-h"><h3>انتخاب افراد</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="pm-pick on" data-toggle><span class="rs-ck"></span>نیما کاظمی</div>
    <div class="pm-pick on" data-toggle><span class="rs-ck"></span>مریم احمدی</div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span>علی رحمانی</div>
    <div class="pm-pick on" data-toggle><span class="rs-ck"></span>سارا فروزان</div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span>رضا یاوری</div>
  </div>
  <div class="ov-foot"><button class="btn primary" data-close>اعمال</button></div>
</div></div>

<div class="overlay" id="ov-confirm"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:340px">
  <div class="ov-h"><h3>حذف عضو از پروژه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px;font-size:12.5px;color:var(--ink-2);line-height:1.8">
    دسترسی این عضو به پروژه حذف می‌شود. مشارکت‌های پیشین او در وظایف باقی می‌ماند.</div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button>
    <button class="btn" data-close style="color:var(--warn);border-color:var(--warn)">حذف عضو</button></div>
</div></div>
';

$P['project-settings'] = [
'title'=>'تنظیمات و چرخهٔ حیات پروژه',
'label'=>'L.07 Project settings & meeting',
'active'=>'projects',
'search'=>'جستجو در پروژه‌ها…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow:hidden;background:var(--bg);min-width:0;display:grid;grid-template-rows:auto auto 1fr}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 11px}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h h1{margin:0;font-size:23px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:11px;color:var(--ink-3);margin-top:5px}
.modtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);padding:0 16px;overflow-x:auto}
.modtab{padding:11px 12px;font-size:12px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.modtab .tg{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-inline-end:5px}
.cbody{overflow-y:auto}
.ps-wrap{max-width:680px;margin:0 auto;padding:22px 24px 0}
.ps-wrap.narrow{max-width:540px}
.ps-pad{height:50px}
.ps-center{min-height:100%;display:grid;place-items:center;padding:34px 24px}

.scard{border:1px solid var(--rule);background:var(--paper);margin-bottom:16px}
.scard h3{margin:0;font-size:13px;font-weight:600;padding:12px 16px;border-bottom:1px solid var(--rule-soft);display:flex;align-items:baseline;gap:8px}
.scard h3 .sc-c{font-family:var(--mono);font-size:10px;color:var(--ink-3);font-weight:400}
.sc-in{padding:15px 16px}
.fld{margin-bottom:14px}.fld:last-child{margin-bottom:0}
.fld label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld input:focus{border-color:var(--ink);background:var(--paper)}
.fld .hint{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-top:6px;line-height:1.6}

.proj-id{display:flex;align-items:center;gap:12px;margin-bottom:15px}
.pid-bar{width:5px;height:38px;flex:0 0 auto}
.pid-n{font-size:15px;font-weight:600}
.pid-m{font-family:var(--mono);font-size:10px;color:var(--ink-3);margin-top:3px}
.swrow{display:flex;gap:9px;flex-wrap:wrap}
.sw-btn{width:30px;height:30px;border:1px solid var(--rule);flex:0 0 auto;cursor:pointer}
.sw-btn.on{outline:2px solid var(--ink);outline-offset:2px}
.img-set{display:flex;align-items:center;gap:11px}
.img-ph{width:46px;height:46px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}

.setrow{display:flex;align-items:center;gap:14px;padding:13px 16px;border-bottom:1px solid var(--rule-soft)}
.setrow:last-child{border-bottom:none}
.set-x{flex:1}
.set-x b{font-size:12.5px;font-weight:500}
.set-x span{display:block;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:3px;line-height:1.6}
.tgl{width:40px;height:23px;background:var(--rule-strong);border-radius:12px;position:relative;cursor:pointer;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:17px;height:17px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}
.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.ck-box{width:20px;height:20px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;cursor:pointer;flex:0 0 auto}
.ck-box.on{background:var(--ink);border-color:var(--ink)}
.ck-box.on::after{content:"";position:absolute;inset-inline-start:6px;top:2px;width:5px;height:9px;border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
.member-pick{font-family:var(--mono);font-size:10.5px;border:1px solid var(--rule);padding:6px 11px;color:var(--ink-2);cursor:pointer;background:var(--paper-2);white-space:nowrap;display:inline-flex;align-items:center;gap:6px}
.role-seg{display:inline-flex;border:1px solid var(--rule)}
.role-seg button{padding:5px 11px;font-size:11.5px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-3);cursor:pointer}
.role-seg button:first-child{border-inline-start:none}
.role-seg button.on{background:var(--ink);color:var(--paper)}

.pm-row{display:flex;align-items:center;gap:11px;padding:11px 16px;border-bottom:1px solid var(--rule-soft)}
.pm-row:last-child{border-bottom:none}
.pm-av{width:34px;height:34px;display:grid;place-items:center;font-weight:600;font-size:12px;border-radius:50%;flex:0 0 auto}
.pm-av.s24{width:24px;height:24px;font-size:9.5px}
.pm-x{flex:1;min-width:0}
.pm-n{font-size:13px;font-weight:600;display:flex;align-items:center;gap:7px}
.pm-cr{font-family:var(--mono);font-size:8.5px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 6px}
.pm-m{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:2px}
.pm-act{display:flex;align-items:center;gap:8px}
.pm-role.owner{font-family:var(--mono);font-size:10px;color:var(--ink-3);background:var(--paper-2);border:1px solid var(--rule);padding:4px 9px}
.pm-rm{width:28px;height:28px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center}
.pm-rm:hover{color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 60%)}

.conv-row{display:flex;align-items:center;gap:14px;padding-bottom:14px;border-bottom:1px solid var(--rule-soft);margin-bottom:14px}
.conv-x{flex:1}
.conv-x b{font-size:13px;font-weight:600}
.conv-x span{display:block;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:4px;line-height:1.6}
.conv-done{font-family:var(--mono);font-size:10px;background:var(--ok-soft);color:oklch(0.42 0.10 150);padding:4px 9px;display:inline-flex;align-items:center;gap:5px;white-space:nowrap}
.conv-note{display:flex;gap:9px;padding:11px 13px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11.5px;color:var(--ink-2);line-height:1.7;margin-bottom:10px}
.conv-note:last-child{margin-bottom:0}
.conv-note svg{flex:0 0 auto;margin-top:2px;color:var(--accent-ink)}
.conv-note.warn{background:var(--warn-soft);border-color:color-mix(in oklch,var(--warn),transparent 65%)}
.conv-note.warn svg{color:var(--warn)}
.btn.block{width:100%;justify-content:center}
.btn.lg{height:38px;font-size:13px}

.ps-crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);display:flex;align-items:center;gap:7px;margin-bottom:14px}
.ps-crumb a{color:var(--accent-ink);cursor:pointer}
.ps-crumb b{color:var(--ink)}
.ps-text{font-size:12.5px;color:var(--ink-2);line-height:1.85;margin-bottom:13px}

.ps-foot{display:flex;justify-content:space-between;gap:10px;margin-top:4px}

.ps-steps{display:flex;border:1px solid var(--rule);background:var(--paper);margin-bottom:16px}
.ps-step{flex:1;display:flex;align-items:center;gap:7px;padding:10px 11px;font-size:11.5px;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.ps-step:first-child{border-inline-start:none}
.ps-step .pss-n{width:19px;height:19px;display:grid;place-items:center;border:1px solid var(--rule-strong);font-family:var(--mono);font-size:9.5px;flex:0 0 auto}
.ps-step.on{color:var(--ink);font-weight:600;background:var(--paper-2)}
.ps-step.on .pss-n{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.ps-step.done .pss-n{background:var(--ok);color:#fff;border-color:var(--ok)}

.psm-ic{width:60px;height:60px;display:grid;place-items:center;border:1px solid var(--rule)}
.psm-ic.warn{background:var(--warn-soft);color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 65%)}
.ps-modal{width:440px;max-width:100%;border:1px solid var(--ink);background:var(--paper);padding:28px 26px;text-align:center}
.ps-modal h2{font-size:18px;font-weight:600;margin-top:14px}
.ps-modal>p{font-size:12.5px;color:var(--ink-2);line-height:1.85;margin-top:9px}
.psm-note{display:flex;gap:8px;padding:10px 12px;background:var(--paper-2);border:1px solid var(--rule);font-size:11.5px;color:var(--ink-2);line-height:1.7;text-align:start;margin-top:14px}
.psm-note svg{flex:0 0 auto;margin-top:2px;color:var(--ink-3)}
.psm-block{display:flex;align-items:center;gap:8px;padding:9px 12px;background:var(--warn-soft);color:var(--warn);font-size:11.5px;margin-top:10px;text-align:start}
.psm-foot{display:flex;justify-content:center;gap:10px;margin-top:18px}

.rs-note{display:flex;gap:9px;padding:11px 13px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11.5px;color:var(--ink-2);line-height:1.7;margin-bottom:14px}
.rs-note svg{flex:0 0 auto;margin-top:2px;color:var(--accent-ink)}
.rs-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.rs-bar{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:10px 16px;border-bottom:1px solid var(--rule-soft);flex-wrap:wrap}
.rs-count{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.rs-search{display:flex;align-items:center;gap:8px;margin:11px 16px;border:1px solid var(--rule);background:var(--paper-2);padding:7px 10px}
.rs-search svg{color:var(--ink-3);flex:0 0 auto}
.rs-search input{border:none;background:transparent;outline:none;font-size:12px;font-family:var(--sans);flex:1;min-width:0}
.rs-list{padding:0 8px 10px}
.rs-item{display:flex;align-items:center;gap:9px;padding:9px 8px;font-size:12.5px;cursor:pointer}
.rs-item:hover{background:var(--paper-2)}
.rs-ck{width:17px;height:17px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.rs-item.on .rs-ck,.pm-pick.on .rs-ck{background:var(--ink);border-color:var(--ink)}
.rs-item.on .rs-ck::after,.pm-pick.on .rs-ck::after{content:"";position:absolute;inset-inline-start:4.5px;top:1px;width:4px;height:8px;border:solid #fff;border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.rs-d{width:11px;height:11px;flex:0 0 auto}
.rs-tag{font-family:var(--mono);font-size:8.5px;background:var(--paper-2);border:1px solid var(--rule);padding:1px 6px;color:var(--ink-3);margin-inline-start:auto}
.rs-acts{display:flex;gap:8px;padding:12px 16px;border-top:1px solid var(--rule-soft)}
.rs-acts .btn{flex:1;justify-content:center}

.cp-hint{display:flex;align-items:center;gap:7px;padding:10px 16px;background:var(--paper-2);border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:10px;color:var(--ink-3);line-height:1.6}
.cp-task{display:flex;align-items:center;gap:11px;padding:11px 16px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.cp-task:last-child{border-bottom:none}
.cp-ck{width:19px;height:19px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.cp-task.on .cp-ck{background:var(--ink);border-color:var(--ink)}
.cp-task.on .cp-ck::after{content:"";position:absolute;inset-inline-start:5.5px;top:2px;width:5px;height:9px;border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
.cp-x b{font-size:12.5px;font-weight:500}
.cp-x span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.rev-row{display:flex;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.rev-row:last-of-type{border-bottom:none}
.rv-k{font-family:var(--mono);font-size:10px;text-transform:uppercase;color:var(--ink-3);width:120px;flex:0 0 auto}
.rv-v{color:var(--ink)}
.cp-progress{margin-top:14px}
.cpp-bar{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.cpp-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.cpp-t{display:block;font-size:10px;color:var(--ink-3);margin-top:7px;text-align:center}

.lb-head{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.lb-h-ic{width:42px;height:42px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.lb-head h2{font-size:16px;font-weight:600}
.lb-sub{display:block;font-size:10px;color:var(--ink-3);margin-top:3px}
.lb-count{margin-inline-start:auto;font-family:var(--mono);font-size:11px;color:var(--ink-2);border:1px solid var(--rule);background:var(--paper-2);padding:5px 10px;display:flex;align-items:center;gap:6px;white-space:nowrap}
.lb-row{display:flex;align-items:center;gap:11px;padding:11px 16px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.lb-row:last-of-type{border-bottom:none}
.lb-ck{width:22px;height:22px;border:1.5px solid var(--rule-strong);background:var(--paper);display:grid;place-items:center;color:transparent;flex:0 0 auto}
.lb-row.on .lb-ck{background:var(--ok);border-color:var(--ok);color:#fff}
.lb-x{flex:1}
.lb-x b{font-size:13px;font-weight:600}
.lb-x span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.lb-row:not(.on){opacity:.55}
.lb-add{padding:12px 16px;border-top:1px solid var(--rule-soft)}

.perm-card{width:380px;max-width:100%;border:1px solid var(--ink);background:var(--paper);box-shadow:0 24px 60px -20px rgba(0,0,0,.3)}
.perm-bar{display:flex;align-items:center;gap:7px;padding:9px 14px;background:var(--paper-sunk);border-bottom:1px solid var(--rule);font-family:var(--mono);font-size:10.5px;color:var(--ink-2)}
.perm-body{padding:20px;text-align:center}
.perm-ic{display:flex;justify-content:center;gap:10px;color:var(--accent-ink)}
.perm-body h3{font-size:15px;font-weight:600;margin-top:12px}
.perm-body>p{font-size:12px;color:var(--ink-2);line-height:1.8;margin-top:7px}
.perm-prev{margin-top:14px;height:120px;background:oklch(0.20 0.01 270);display:grid;place-items:center;position:relative}
.pp-self{width:52px;height:52px;border-radius:50%;background:var(--accent);color:#fff;display:grid;place-items:center;font-size:16px;font-weight:600}
.pp-live{position:absolute;bottom:8px;inset-inline-start:8px;font-family:var(--mono);font-size:9px;color:oklch(0.85 0.01 270);display:flex;align-items:center;gap:4px}
.perm-warn{display:flex;align-items:center;gap:7px;justify-content:center;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:12px;line-height:1.6}
.perm-foot{display:flex;gap:9px;padding:13px 18px;border-top:1px solid var(--rule);background:var(--paper-2)}
.perm-foot .btn{flex:1;justify-content:center;height:36px}

.room{height:100%;display:flex;flex-direction:column;background:oklch(0.16 0.01 270)}
.room-stage{flex:1;display:grid;grid-template-columns:1fr 270px;min-height:0}
.rm-main{display:flex;flex-direction:column;padding:16px;gap:12px;min-height:0}
.rm-tile{background:oklch(0.22 0.012 270);border:1px solid oklch(0.30 0.012 270);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:9px;position:relative}
.rm-tile.big{flex:1}
.rm-tile.camoff{background:oklch(0.19 0.01 270)}
.rt-av{width:54px;height:54px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:16px}
.rt-av.lg{width:84px;height:84px;font-size:26px}
.rt-name{position:absolute;bottom:8px;inset-inline-start:10px;font-size:11px;color:oklch(0.92 0.005 270);display:flex;align-items:center;gap:5px}
.rt-spk{color:var(--ok)}
.rt-mut{position:absolute;top:8px;inset-inline-end:10px;color:var(--warn)}
.rm-strip{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;height:128px;flex:0 0 auto}
.rm-side{background:var(--paper);border-inline-start:1px solid oklch(0.30 0.012 270);display:flex;flex-direction:column;min-height:0}
.rms-tabs{display:flex;border-bottom:1px solid var(--rule);flex:0 0 auto}
.rms-tab{flex:1;text-align:center;padding:11px 6px;font-size:12px;color:var(--ink-3);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;display:flex;align-items:center;justify-content:center;gap:5px}
.rms-tab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--accent)}
.rms-body{flex:1;min-height:0;display:flex;flex-direction:column}
.rms-body>[data-panel]{flex:1;min-height:0;flex-direction:column}
.rms-body>[data-panel].on{display:flex}
.rmc-list{flex:1;overflow-y:auto;padding:13px;display:flex;flex-direction:column;gap:11px}
.rmc-msg{font-size:12px}
.rmc-msg b{font-weight:600}
.rmc-msg .rmc-t{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-inline-start:6px}
.rmc-msg p{color:var(--ink-2);line-height:1.6;margin-top:3px}
.rmc-input{display:flex;gap:7px;padding:11px;border-top:1px solid var(--rule);flex:0 0 auto}
.rmc-input input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:8px 10px;font-size:12px;outline:none;font-family:var(--sans)}
.btn-icon{width:32px;height:32px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-2);flex:0 0 auto}
.rmp-list{padding:8px}
.rmp-row{display:flex;align-items:center;gap:9px;padding:9px 8px;font-size:12.5px}
.rmp-st{margin-inline-start:auto;color:var(--ok)}
.rmp-st.off{color:var(--warn)}
.room-bar{flex:0 0 auto;display:flex;align-items:center;gap:14px;padding:11px 18px;background:oklch(0.12 0.01 270);border-top:1px solid oklch(0.30 0.012 270)}
.rb-info{font-family:var(--mono);font-size:10px;color:oklch(0.70 0.008 270);display:flex;align-items:center;gap:6px;flex:1}
.rb-ctrl{display:flex;gap:9px}
.rb-btn{width:42px;height:42px;border:1px solid oklch(0.34 0.012 270);background:oklch(0.24 0.012 270);color:oklch(0.92 0.005 270);display:grid;place-items:center;cursor:pointer;border-radius:50%}
.rb-btn.on{background:oklch(0.40 0.012 270)}
.rb-btn.end{background:var(--warn);border-color:var(--warn);color:#fff}
.rb-side{flex:1;display:flex;align-items:center;justify-content:flex-end;gap:6px;background:transparent;border:none;color:oklch(0.70 0.008 270);font-family:var(--sans);font-size:11.5px;cursor:pointer}
.rb-side svg{width:13px;height:13px}
[data-panel]{display:none}
[data-panel].on{display:block}
[data-panel="room"].on,[data-panel="archive"].on,[data-panel="permission"].on{height:100%}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>پروژه‌ها</span><span class="sep">/</span><span>بازطراحی سایت ملت</span><span class="sep">/</span><span>تنظیمات و چرخهٔ حیات</span></div>
  <h1>تنظیمات، چرخهٔ حیات و جلسهٔ آنلاین پروژه</h1>
  <div class="sub">پروتوتایپ — §۵.۱۱.۷ · تنظیمات ساده/پیشرفته، آرشیو، کپی و جلسهٔ آنلاین</div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="settings">تنظیمات ساده</div>
  <div class="modtab" data-tab="edit">ویرایش / فعال‌سازی پیشرفته</div>
  <div class="modtab" data-tab="advanced">تنظیمات پیشرفته</div>
  <div class="modtab" data-tab="gantt-mod"><span class="tg">ماژول</span>گانت چارت</div>
  <div class="modtab" data-tab="archive">آرشیو پروژه</div>
  <div class="modtab" data-tab="restore">بازیابی پروژه</div>
  <div class="modtab" data-tab="copy-1"><span class="tg">کپی</span>گام ۱</div>
  <div class="modtab" data-tab="copy-2"><span class="tg">کپی</span>گام ۲</div>
  <div class="modtab" data-tab="copy-3"><span class="tg">کپی</span>گام ۳</div>
  <div class="modtab" data-tab="copy-4"><span class="tg">کپی</span>گام ۴</div>
  <div class="modtab" data-tab="lobby"><span class="tg">جلسه</span>پیش از شروع</div>
  <div class="modtab" data-tab="permission"><span class="tg">جلسه</span>دسترسی دستگاه</div>
  <div class="modtab" data-tab="room"><span class="tg">جلسه</span>اتاق تماس</div>
</nav>
<div class="cbody" data-tabscope>'
  .$pSettings.$pEdit.$pAdvanced.$pGanttMod.$pArchive.$pRestore
  .$pCopy1.$pCopy2.$pCopy3.$pCopy4.$pLobby.$pPermission.$pRoom
.'</div>',
'drawers'=>$drawers,
];
