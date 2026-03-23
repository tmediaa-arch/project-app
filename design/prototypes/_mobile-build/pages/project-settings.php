<?php
/* Project — settings, lifecycle & online meeting (§5.11.7) — mobile.
   Faithful port: every screen of the section, sharp desktop-matching style. */

if(!function_exists('mpsStep')){
function mpsStep($cur){
  $s=['شروع','نام','وظایف','تأیید'];
  $h='<div class="mps-steps">';
  foreach($s as $i=>$x){ $n=$i+1;$c=$n<$cur?'done':($n==$cur?'on':'');
    $h.='<div class="mps-step '.$c.'"><span class="n">'.($c==='done'?'✓':$n).'</span>'.$x.'</div>'; }
  return $h.'</div>';
}}
if(!function_exists('mpsMember')){
function mpsMember($ini,$name,$meta,$bg,$col,$role,$creator){
  $cr=$creator?'<span class="pm-cr">ایجادکننده</span>':'';
  $act=$creator
    ? '<span class="pm-role">مدیر پروژه</span>'
    : '<span class="role-seg" data-select><button class="seg-btn'.($role==='عضو'?' on':'').'">عضو</button><button class="seg-btn'.($role==='مدیر'?' on':'').'">مدیر</button></span>';
  return '<div class="pm-row"><span class="pm-av" style="background:'.$bg.';color:'.$col.'">'.$ini.'</span>'
    .'<div class="pm-x"><div class="pm-n">'.$name.' '.$cr.'</div><div class="pm-m">'.$meta.'</div></div></div>'
    .'<div class="pm-act">'.$act.($creator?'':'<button class="pm-rm" data-open="dr-confirm">'.ic('trash',14).'</button>').'</div>';
}}
if(!function_exists('mpsSet')){
function mpsSet($title,$desc,$ctrl){
  return '<div class="setrow"><div class="set-x"><b>'.$title.'</b>'.($desc?'<span>'.$desc.'</span>':'').'</div>'.$ctrl.'</div>';
}}

/* prototype navigator */
$tabs=[
  ['settings','تنظیمات ساده',''],['edit','ویرایش / پیشرفته',''],['advanced','تنظیمات پیشرفته',''],
  ['gantt-mod','گانت چارت','ماژول'],['archive','آرشیو پروژه',''],['restore','بازیابی پروژه',''],
  ['copy-1','گام ۱','کپی'],['copy-2','گام ۲','کپی'],['copy-3','گام ۳','کپی'],['copy-4','گام ۴','کپی'],
  ['lobby','پیش از شروع','جلسه'],['permission','دسترسی دستگاه','جلسه'],['room','اتاق تماس','جلسه'],
];
$mt='<div class="modtabs" data-tabset>';
foreach($tabs as $i=>$t){
  $tg=$t[2]!==''?'<span class="tg">'.$t[2].'</span>':'';
  $mt.='<div class="modtab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$tg.$t[1].'</div>';
}
$mt.='</div>';

/* ── settings (simple) ── */
$pSettings='<div data-panel="settings" class="on"><div class="mps">
  <div class="mcard"><h3>اطلاعات عمومی پروژه</h3><div class="mc-in">
    <div class="proj-id"><span class="pid-bar" style="background:oklch(0.55 0.10 240)"></span>
      <div><div class="pid-n">بازطراحی سایت ملت</div><div class="pid-m">۲۴ وظیفه · ۵ عضو · پروژهٔ ساده</div></div></div>
    <div class="mfld"><label>تغییر نام پروژه</label><input value="بازطراحی سایت ملت"></div>
    <div class="mfld"><label>رنگ شناسایی پروژه</label>
      <div class="swrow" data-select>
        <span class="sw-btn on" style="background:oklch(0.55 0.10 240)"></span>
        <span class="sw-btn" style="background:oklch(0.58 0.10 150)"></span>
        <span class="sw-btn" style="background:oklch(0.62 0.13 28)"></span>
        <span class="sw-btn" style="background:oklch(0.70 0.13 95)"></span>
        <span class="sw-btn" style="background:oklch(0.50 0.10 290)"></span>
        <span class="sw-btn" style="background:oklch(0.55 0.07 200)"></span></div></div>
    <div class="mfld" style="margin-bottom:0"><label>تصویر پروژه</label>
      <div class="img-set"><span class="img-ph">'.ic('doc',18).'</span>
        <button class="btn">بارگذاری</button><button class="btn">حذف</button></div></div>
  </div></div>
  <div class="mcard"><h3>تنظیمات عمومی پروژه</h3>
    <div class="setrow"><div class="set-x"><b>نوتیفیکیشن پروژه</b><span>دریافت اعلان‌های این پروژه</span></div><span class="tgl on" data-toggle></span></div>
    <div class="setrow"><div class="set-x"><b>افزودن عضو جدید</b><span>افزودن همکار به پروژه</span></div>
      <button class="btn sm" data-open="dr-addmember">'.ic('invite',12).'افزودن</button></div>
    <div class="setrow"><div class="set-x"><b>تبدیل به پروژهٔ پیشرفته</b><span>یک‌طرفه — فعال‌سازی تنظیمات پیشرفته</span></div>
      <button class="btn sm" data-goto="edit">'.ic('edit',12).'ویرایش</button></div>
    <div class="setrow"><div class="set-x"><b>آرشیو پروژه</b><span>فقط مدیر — مشروط به تکمیل وظایف</span></div>
      <button class="btn sm" data-goto="archive">'.ic('archive',12).'آرشیو</button></div>
  </div>
  <div class="mcard"><h3>اعضای پروژه <span class="mc-c">۵ عضو</span></h3>'
    .mpsMember('ن.ک','نیما کاظمی','مدیر محصول','var(--accent)','#fff','مدیر',true)
    .mpsMember('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)','مدیر',false)
    .mpsMember('ع.ر','علی رحمانی','توسعهٔ بک‌اند','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)','عضو',false)
    .mpsMember('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)','عضو',false)
    .mpsMember('ر.ی','رضا یاوری','مهمان','var(--paper-sunk)','var(--ink-3)','عضو',false)
  .'</div><div class="mps-pad"></div>
</div></div>';

/* ── edit ── */
$pEdit='<div data-panel="edit"><div class="mps">
  <div class="mcard"><h3>ویرایش پروژه</h3><div class="mc-in">
    <div class="conv-row"><div class="conv-x"><b>تبدیل پروژه به پیشرفته</b>
      <span>دسترسی به قواعد وظیفه، مهلت، وزن، گانت و صورتجلسهٔ پیشرفته</span></div>
      <span class="conv-done">'.ic('check',11).'فعال شد</span></div>
    <div class="conv-note warn">'.ic('flag',13).'<span>تبدیل به پروژهٔ پیشرفته <b>یک‌طرفه و بازگشت‌ناپذیر</b> است.</span></div>
    <div class="setrow" style="border:1px solid var(--rule);margin-top:12px"><div class="set-x"><b>نمایش تنظیمات پیشرفته</b>
      <span>افزودن گزینه به منوی پروژه</span></div><span class="tgl on" data-toggle></span></div>
    <button class="btn block primary" data-goto="advanced" style="margin-top:12px">'.ic('settings',13).'دسترسی به تنظیمات پیشرفته</button>
  </div></div><div class="mps-pad"></div>
</div></div>';

/* ── advanced ── */
$pAdvanced='<div data-panel="advanced"><div class="mps">
  <div class="mcard"><h3>قواعد ایجاد و ویرایش وظیفه</h3>'
  .mpsSet('فقط افراد منتخب وظیفه ایجاد کنند','محدودسازی به فهرست انتخابی','<button class="member-pick" data-open="dr-people">۳ نفر</button>')
  .mpsSet('تمامی اعضا مجاز به ایجاد وظیفه','اجازهٔ بدون محدودیت','<span class="ck-box" data-toggle></span>')
  .mpsSet('ویرایش وظیفه فقط برای مدیران','محدود کردن ویرایش به مدیران پروژه','<span class="tgl" data-toggle></span>')
  .mpsSet('حذف وظیفهٔ تکمیل‌شده با تأیید مدیر','نگه‌داشتن وظایف انجام‌شده تا تأیید دستی','<span class="ck-box on" data-toggle></span>')
  .mpsSet('تمدید زمان وظیفه توسط کاربران','اجازه به اعضا برای تغییر زمان وظیفه','<span class="tgl on" data-toggle></span>')
  .'</div>
  <div class="mcard"><h3>قابلیت‌های وظیفه</h3>'
  .mpsSet('مهلت انجام وظیفه','فیلد مهلت جدا از زمان یادآوری','<span class="tgl on" data-toggle></span>')
  .mpsSet('وزن وظیفه','وزن عددی — پیش‌نیاز پیشرفت وزنی','<span class="tgl on" data-toggle></span>')
  .mpsSet('صورتجلسهٔ پیشرفته','فعال = صورتجلسهٔ پیشرفته','<span class="tgl" data-toggle></span>')
  .'</div>
  <div class="mcard"><h3>ماژول‌ها</h3>
    <div class="setrow"><div class="set-x"><b>ماژول گانت چارت</b><span>فعال‌سازی گانت و دسترسی فقط‌مشاهده</span></div>
      <button class="btn sm" data-goto="gantt-mod">'.ic('gantt',12).'باز کردن</button></div>
  </div>
  <div class="mps-foot"><button class="btn" data-goto="settings">انصراف</button>
    <button class="btn primary" data-goto="settings">'.ic('check',12).'تأیید تنظیمات</button></div>
  <div class="mps-pad"></div>
</div></div>';

/* ── gantt module ── */
$pGantt='<div data-panel="gantt-mod"><div class="mps">
  <div class="mps-crumb">'.ic('back',11).'<span data-goto="advanced">تنظیمات پیشرفته</span> / ماژول‌ها / <b>گانت چارت</b></div>
  <div class="mcard"><h3>زیرپنل ماژول گانت چارت</h3>
    <div class="setrow"><div class="set-x"><b>فعال‌سازی گانت چارت</b><span>روشن‌کردن نمودار گانت برای پروژه</span></div>
      <span class="ck-box on" data-toggle></span></div>
    <div class="mc-in"><div class="mfld" style="margin-bottom:0"><label>دسترسی «فقط مشاهده»</label>
      <div class="mhint" style="margin-bottom:8px">کاربران زیر فقط می‌توانند گانت را ببینند.</div>
      <button class="member-pick block" data-open="dr-people">'.ic('eye',12).'۲ نفر با دسترسی فقط‌مشاهده</button></div></div>
  </div>
  <div class="mps-foot"><button class="btn" data-goto="advanced">'.ic('back',11).'بازگشت</button>
    <button class="btn primary" data-goto="advanced">'.ic('check',12).'ذخیره</button></div>
  <div class="mps-pad"></div>
</div></div>';

/* ── archive ── */
$pArchive='<div data-panel="archive"><div class="mps">
  <div class="m-modal">
    <div class="mm-ic warn">'.ic('archive',24).'</div>
    <h2>آرشیو پروژه</h2>
    <p>پروژهٔ <b>«بازطراحی سایت ملت»</b> آرشیو می‌شود — <b>حذف نمی‌شود</b>. برای حفظ مستندات و خروج از فهرست پروژه‌های جاری.</p>
    <div class="mm-note">'.ic('flag',13).'<span>پیش از آرشیو همهٔ وظایف باید تکمیل شوند. بازگرداندن فقط توسط مالک میزکار ممکن است.</span></div>
    <div class="mm-block">'.ic('tri',13).'۳ وظیفهٔ ناتمام باقی مانده — آرشیو غیرفعال است.</div>
  </div>
  <div class="mps-foot"><button class="btn" data-goto="settings">انصراف</button>
    <button class="btn" disabled style="opacity:.5;flex:1;justify-content:center">'.ic('archive',12).'تأیید آرشیو</button></div>
  <div class="mps-pad"></div>
</div></div>';

/* ── restore ── */
$pRestore='<div data-panel="restore"><div class="mps">
  <div class="mps-crumb">تنظیمات میزکار / مجوزها / <b>اصلاح دسترسی پروژه‌ها</b></div>
  <div class="rs-note">'.ic('person',13).'<span>بازیابی پروژهٔ آرشیوشده با افزودن دسترسی آن به یک کاربر انجام می‌شود — <b>فقط مالک میزکار</b>.</span></div>
  <div class="mcard"><h3>۱. انتخاب پروژه / دسته‌بندی</h3>
    <div class="rs-bar">
      <div class="role-seg" data-select><button class="seg-btn on">قابل مشاهده</button><button class="seg-btn">غیرقابل مشاهده</button></div>
      <span class="rs-count mono">۳ از ۱۸</span></div>
    <div class="rs-search">'.ic('search',12).'<input placeholder="جستجوی عنوان پروژه…"></div>
    <div class="rs-list" data-multi>
      <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.55 0.10 240)"></span>بازطراحی سایت ملت<span class="rs-tag">آرشیو</span></div>
      <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.62 0.13 28)"></span>کمپین نوروز ۱۴۰۴<span class="rs-tag">آرشیو</span></div>
      <div class="rs-item" data-toggle><span class="rs-ck"></span><span class="rs-d" style="background:oklch(0.58 0.10 150)"></span>اپ موبایل پاسارگاد</div>
    </div>
  </div>
  <div class="mcard"><h3>۲. انتخاب افراد</h3>
    <div class="rs-search">'.ic('search',12).'<input placeholder="جستجوی کاربر…"></div>
    <div class="rs-list" data-multi>
      <div class="rs-item on" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی<span class="rs-tag">خودم</span></div>
      <div class="rs-item" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی</div>
    </div>
  </div>
  <div class="mps-foot"><button class="btn" data-goto="settings">'.ic('close',11).'حذف دسترسی</button>
    <button class="btn primary" data-goto="settings">'.ic('check',12).'افزودن دسترسی</button></div>
  <div class="mps-pad"></div>
</div></div>';

/* ── copy wizard ── */
$pCopy1='<div data-panel="copy-1"><div class="mps">'.mpsStep(1).'
  <div class="mcard"><h3>کپی پروژه — شروع</h3><div class="mc-in">
    <p class="mps-text">این ابزار پروژه را با <b>تمام جزئیات</b> کپی می‌کند — تنظیمات، اعضا، بورد، وظایف و گانت چارت.</p>
    <div class="conv-note warn">'.ic('tri',13).'<span><b>احتیاط جدی:</b> پروژه را برای آزمایش کپی نکنید. وظایف بلافاصله به کارتابل اعضا افزوده و <b>غیرقابل حذف</b> می‌شوند.</span></div>
    <div class="conv-note">'.ic('copy',13).'<span>کپی از پروژه‌های جاری هم ممکن است. این قابلیت فقط در نسخهٔ پیشرفته فعال است.</span></div>
  </div></div>
  <div class="mps-foot"><button class="btn" data-goto="settings">انصراف</button>
    <button class="btn primary" data-goto="copy-2">شروع کپی</button></div><div class="mps-pad"></div>
</div></div>';
$pCopy2='<div data-panel="copy-2"><div class="mps">'.mpsStep(2).'
  <div class="mcard"><h3>کپی پروژه — نام جدید</h3><div class="mc-in">
    <div class="mfld" style="margin-bottom:0"><label>نام پروژهٔ کپی‌شده</label>
      <input value="بازطراحی سایت ملت — نسخهٔ ۲"><div class="mhint">نام پروژهٔ جدید الزامی است.</div></div>
  </div></div>
  <div class="mps-foot"><button class="btn" data-goto="copy-1">بازگشت</button>
    <button class="btn primary" data-goto="copy-3">بعدی</button></div><div class="mps-pad"></div>
</div></div>';
$pCopy3='<div data-panel="copy-3"><div class="mps">'.mpsStep(3).'
  <div class="mcard"><h3>انتخاب وظایف <span class="mc-c">۲۴ وظیفه</span></h3>
    <div class="cp-hint">'.ic('flag',12).'تیک هر وظیفه‌ای که نباید کپی شود را بردارید.</div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>طراحی هدر صفحهٔ اصلی</b><span>مریم احمدی · فاز ۱</span></div></div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>پیاده‌سازی فرم تماس</b><span>علی رحمانی · فاز ۲</span></div></div>
    <div class="cp-task on" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>تست واحد API</b><span>رضا یاوری · فاز ۲</span></div></div>
    <div class="cp-task" data-toggle><span class="cp-ck"></span><div class="cp-x"><b>جلسهٔ آزمایشی</b><span>سارا فروزان · فاز ۳</span></div></div>
  </div>
  <div class="mps-foot"><button class="btn" data-goto="copy-2">بازگشت</button>
    <button class="btn primary" data-goto="copy-4">'.ic('check',12).'ایجاد پروژه</button></div><div class="mps-pad"></div>
</div></div>';
$pCopy4='<div data-panel="copy-4"><div class="mps">'.mpsStep(4).'
  <div class="mcard"><h3>تأیید و پردازش</h3><div class="mc-in">
    <div class="rev-row"><span class="rv-k">نام جدید</span><span class="rv-v">بازطراحی سایت ملت — نسخهٔ ۲</span></div>
    <div class="rev-row"><span class="rv-k">وظایف</span><span class="rv-v">۲۳ از ۲۴</span></div>
    <div class="rev-row"><span class="rv-k">گانت</span><span class="rv-v">خودکار کپی می‌شود</span></div>
    <div class="conv-note warn" style="margin-top:12px">'.ic('tri',13).'<span>پس از تأیید، فرایند آغاز می‌شود و بازگشت‌ناپذیر است.</span></div>
    <div class="cp-progress"><div class="cpp-bar"><i style="width:64%"></i></div>
      <span class="cpp-t mono">در حال ایجاد پروژه… صبر کنید</span></div>
  </div></div>
  <div class="mps-foot"><button class="btn" data-goto="copy-3">بازگشت</button>
    <button class="btn primary">'.ic('check',12).'تأیید مجدد و کپی</button></div><div class="mps-pad"></div>
</div></div>';

/* ── lobby ── */
if(!function_exists('mpsLobby')){
function mpsLobby($ini,$name,$role,$bg,$col,$on){
  return '<div class="lb-row'.($on?' on':'').'" data-toggle><span class="lb-ck">'.ic('check',12).'</span>'
    .'<span class="pm-av" style="background:'.$bg.';color:'.$col.'">'.$ini.'</span>'
    .'<div class="lb-x"><b>'.$name.'</b><span>'.$role.'</span></div></div>';
}}
$pLobby='<div data-panel="lobby"><div class="mps">
  <div class="lb-head"><span class="lb-ic">'.ic('video',18).'</span>
    <div class="lb-hx"><b>جلسهٔ آنلاین — بازطراحی سایت ملت</b><span class="mono">قابلیت فقط در نسخهٔ پیشرفته</span></div>
    <span class="lb-count">'.ic('users',12).'۴</span></div>
  <div class="mcard"><h3>شرکت‌کنندگان <span class="mc-c">تیک حضور را بردارید</span></h3>'
    .mpsLobby('ن.ک','نیما کاظمی','مدیر پروژه · شما','var(--accent)','#fff',true)
    .mpsLobby('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',true)
    .mpsLobby('ع.ر','علی رحمانی','توسعهٔ بک‌اند','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',true)
    .mpsLobby('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',true)
    .mpsLobby('ر.ی','رضا یاوری','مهمان','var(--paper-sunk)','var(--ink-3)',false)
  .'<div class="lb-add"><button class="btn block" data-open="dr-addmember">'.ic('plus',12).'افزودن کاربر به جلسه</button></div>
  </div>
  <div class="mps-foot"><button class="btn" data-goto="settings">انصراف</button>
    <button class="btn primary" data-goto="permission">'.ic('video',12).'شروع تماس</button></div>
  <div class="mps-pad"></div>
</div></div>';

/* ── permission ── */
$pPermission='<div data-panel="permission"><div class="mps">
  <div class="perm-card">
    <div class="perm-bar">'.ic('video',12).'office.mizito.ir می‌خواهد</div>
    <div class="perm-body">
      <div class="perm-ic">'.ic('mic',20).ic('video',20).'</div>
      <h3>دسترسی به میکروفون و دوربین</h3>
      <p>برای پیوستن به جلسهٔ آنلاین، میزیتو به میکروفون و دوربین شما نیاز دارد.</p>
      <div class="perm-prev"><span class="pp-self">ن.ک</span><span class="pp-live">'.ic('video',11).'پیش‌نمایش دوربین</span></div>
      <div class="perm-warn">'.ic('flag',12).'سیستم‌های بدون میکروفون/دوربین قادر به حضور نیستند.</div>
    </div>
    <div class="perm-foot"><button class="btn" data-goto="lobby">رد کردن</button>
      <button class="btn primary" data-goto="room">'.ic('check',12).'اجازه و ورود</button></div>
  </div><div class="mps-pad"></div>
</div></div>';

/* ── room ── */
$pRoom='<div data-panel="room"><div class="m-room">
  <div class="rm-stage">
    <div class="rm-tile big"><span class="rt-av lg" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
      <span class="rt-name">مریم احمدی <span class="rt-spk">'.ic('mic',9).'</span></span></div>
    <div class="rm-strip">
      <div class="rm-tile"><span class="rt-av" style="background:var(--accent);color:#fff">ن.ک</span>
        <span class="rt-mut">'.ic('micoff',9).'</span></div>
      <div class="rm-tile"><span class="rt-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div>
      <div class="rm-tile camoff"><span class="rt-av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
        <span class="rt-mut">'.ic('videooff',9).'</span></div>
    </div>
  </div>
  <div class="rm-meta mono">'.ic('clock',11).' ۱۲:۴۸ · بازطراحی سایت ملت · ۴ حاضر</div>
  <div class="rm-bar">
    <button class="rb-btn on" data-toggle>'.ic('mic',18).'</button>
    <button class="rb-btn on" data-toggle>'.ic('video',18).'</button>
    <button class="rb-btn" data-toggle>'.ic('screen',18).'</button>
    <button class="rb-btn" data-open="dr-roompanel">'.ic('chat',18).'</button>
    <button class="rb-btn end" data-goto="lobby">'.ic('endcall',18).'</button>
  </div>
  <div class="mps-pad"></div>
</div></div>';

/* ── drawers ── */
$drawers='
<div class="drawer" id="dr-addmember"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>افزودن عضو</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld" style="border-bottom:1px solid var(--rule)"><input placeholder="جستجوی عضو میزکار…"></div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span>رضا یاوری</div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span><span class="pm-av s24" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span>نگار میرزایی</div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>افزودن</button></div>
</div></div>
<div class="drawer" id="dr-people"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>انتخاب افراد</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="pm-pick on" data-toggle><span class="rs-ck"></span>نیما کاظمی</div>
    <div class="pm-pick on" data-toggle><span class="rs-ck"></span>مریم احمدی</div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span>علی رحمانی</div>
    <div class="pm-pick on" data-toggle><span class="rs-ck"></span>سارا فروزان</div>
    <div class="pm-pick" data-toggle><span class="rs-ck"></span>رضا یاوری</div>
  </div>
  <div class="dfoot"><button class="btn primary block" data-close>اعمال</button></div>
</div></div>
<div class="drawer" id="dr-confirm"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>حذف عضو از پروژه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px;font-size:12.5px;color:var(--ink-2);line-height:1.85">
    دسترسی این عضو به پروژه حذف می‌شود. مشارکت‌های پیشین او باقی می‌ماند.</div></div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button>
    <button class="btn" data-close style="color:var(--warn);border-color:var(--warn)">حذف عضو</button></div>
</div></div>
<div class="drawer" id="dr-roompanel"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="ctx-tabs" data-select><div class="ctx-tab on">چت پروژه</div><div class="ctx-tab">حاضران <span class="cnt">۴</span></div></div>
  <div class="dbody">
    <div class="rmc-msg"><b>علی رحمانی</b><span class="rmc-t">۱۰:۰۲</span><p>لینک دیزاین رو می‌فرستم.</p></div>
    <div class="rmc-msg"><b>مریم احمدی</b><span class="rmc-t">۱۰:۰۳</span><p>هدر رو با هم مرور کنیم.</p></div>
  </div>
  <div class="rmc-input"><input placeholder="پیام در چت جلسه…"><button class="btn primary sm">'.ic('send',12).'</button></div>
</div></div>
';

$P['project-settings'] = [
'title'=>'تنظیمات و چرخهٔ حیات پروژه',
'label'=>'L.07 Project settings & meeting',
'active'=>'projects',
'back'=>'projects.html',
'topTitle'=>'تنظیمات پروژه',
'topSub'=>'چرخهٔ حیات و جلسهٔ آنلاین',
'css'=>'
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:11px 14px 0}
.page-h h1{font-size:17px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:4px}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:9px}
.modtabs::-webkit-scrollbar{height:0}
.modtab{padding:9px 11px;font-size:11.5px;color:var(--ink-2);border-bottom:2px solid transparent;
  white-space:nowrap;flex:0 0 auto;display:flex;align-items:center;gap:5px}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.modtab .tg{font-family:var(--mono);font-size:8px;color:var(--ink-4);border:1px solid var(--rule);padding:1px 4px}
.modtab.on .tg{color:var(--accent-ink);border-color:color-mix(in oklch,var(--accent),transparent 60%)}

.mps{padding:13px 13px 0}
.mps-pad{height:20px}
.mcard{border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.mcard h3{font-size:12.5px;font-weight:600;padding:10px 12px;border-bottom:1px solid var(--rule-soft);
  display:flex;align-items:baseline;gap:7px}
.mcard h3 .mc-c{font-family:var(--mono);font-size:9px;color:var(--ink-3);font-weight:400}
.mc-in{padding:13px 12px}
.mfld{margin-bottom:12px}.mfld:last-child{margin-bottom:0}
.mfld label{display:block;font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.mfld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:11px 10px;font-family:var(--sans);font-size:13.5px;outline:none;color:var(--ink)}
.mhint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px;line-height:1.6}

.proj-id{display:flex;align-items:center;gap:11px;margin-bottom:13px}
.pid-bar{width:5px;height:34px;flex:0 0 auto}
.pid-n{font-size:14px;font-weight:600}
.pid-m{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px}
.swrow{display:flex;gap:9px;flex-wrap:wrap}
.sw-btn{width:32px;height:32px;border:1px solid var(--rule);flex:0 0 auto}
.sw-btn.on{outline:2px solid var(--ink);outline-offset:2px}
.img-set{display:flex;align-items:center;gap:9px}
.img-ph{width:44px;height:44px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}

.setrow{display:flex;align-items:center;gap:11px;padding:12px;border-bottom:1px solid var(--rule-soft)}
.setrow:last-child{border-bottom:none}
.set-x{flex:1;min-width:0}
.set-x b{font-size:12.5px;font-weight:500}
.set-x span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px;line-height:1.6}
.tgl{width:42px;height:24px;background:var(--rule-strong);border-radius:12px;position:relative;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:18px;height:18px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}
.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.ck-box{width:22px;height:22px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.ck-box.on{background:var(--ink);border-color:var(--ink)}
.ck-box.on::after{content:"";position:absolute;inset-inline-start:7px;top:2px;width:5px;height:10px;border:solid #fff;border-width:0 1.7px 1.7px 0;transform:rotate(45deg)}
.member-pick{font-family:var(--mono);font-size:10.5px;border:1px solid var(--rule);padding:8px 11px;color:var(--ink-2);background:var(--paper-2);white-space:nowrap;display:inline-flex;align-items:center;gap:6px}
.member-pick.block{width:100%;justify-content:center}
.role-seg{display:inline-flex;border:1px solid var(--rule);flex:0 0 auto}
.role-seg button{min-height:32px;padding:5px 10px;font-size:11px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-3)}
.role-seg button:first-child{border-inline-start:none}
.role-seg button.on{background:var(--ink);color:var(--paper)}

.pm-row{display:flex;align-items:center;gap:10px;padding:10px 12px;border-bottom:1px solid var(--rule-soft)}
.pm-av{width:34px;height:34px;display:grid;place-items:center;font-weight:600;font-size:12px;border-radius:50%;flex:0 0 auto}
.pm-av.s24{width:24px;height:24px;font-size:9px}
.pm-x{flex:1;min-width:0}
.pm-n{font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.pm-cr{font-family:var(--mono);font-size:8px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 5px}
.pm-m{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.pm-act{display:flex;align-items:center;gap:8px;padding:0 12px 10px;justify-content:flex-end;
  border-bottom:1px solid var(--rule-soft)}
.pm-row+.pm-act{margin-top:-1px}
.pm-role{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);background:var(--paper-2);border:1px solid var(--rule);padding:5px 9px}
.pm-rm{width:34px;height:34px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mcard h3+.pm-row{border-top:none}
.pm-act:last-child{border-bottom:none}

.conv-row{display:flex;align-items:flex-start;gap:11px;padding-bottom:12px;border-bottom:1px solid var(--rule-soft);margin-bottom:12px}
.conv-x{flex:1}
.conv-x b{font-size:12.5px;font-weight:600}
.conv-x span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:4px;line-height:1.6}
.conv-done{font-family:var(--mono);font-size:9.5px;background:var(--ok-soft);color:oklch(0.42 0.10 150);padding:4px 8px;display:inline-flex;align-items:center;gap:4px;white-space:nowrap;flex:0 0 auto}
.conv-note{display:flex;gap:9px;padding:10px 11px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11px;color:var(--ink-2);line-height:1.7;margin-bottom:9px}
.conv-note:last-child{margin-bottom:0}
.conv-note .i{flex:0 0 auto;margin-top:1px;color:var(--accent-ink)}
.conv-note.warn{background:var(--warn-soft);border-color:color-mix(in oklch,var(--warn),transparent 65%)}
.conv-note.warn .i{color:var(--warn)}
.btn.block{width:100%;justify-content:center;height:42px}

.mps-crumb{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-bottom:11px;line-height:1.7}
.mps-crumb b{color:var(--ink)}
.mps-crumb span[data-goto]{color:var(--accent-ink)}
.mps-text{font-size:12px;color:var(--ink-2);line-height:1.85;margin-bottom:11px}
.mps-foot{display:flex;gap:9px;margin-top:2px}
.mps-foot .btn{flex:1;justify-content:center;height:44px}

.mps-steps{display:flex;border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.mps-step{flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;padding:8px 3px;font-size:9.5px;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.mps-step:first-child{border-inline-start:none}
.mps-step .n{width:19px;height:19px;display:grid;place-items:center;border:1px solid var(--rule-strong);font-family:var(--mono);font-size:9.5px}
.mps-step.on{color:var(--ink);font-weight:600;background:var(--paper-2)}
.mps-step.on .n{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.mps-step.done .n{background:var(--ok);color:#fff;border-color:var(--ok)}

.m-modal{border:1px solid var(--ink);background:var(--paper);padding:24px 18px;text-align:center;margin-bottom:12px}
.mm-ic{width:56px;height:56px;margin:0 auto;display:grid;place-items:center;border:1px solid var(--rule)}
.mm-ic.warn{background:var(--warn-soft);color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 65%)}
.m-modal h2{font-size:17px;font-weight:600;margin-top:13px}
.m-modal>p{font-size:12px;color:var(--ink-2);line-height:1.85;margin-top:8px}
.mm-note{display:flex;gap:8px;padding:9px 11px;background:var(--paper-2);border:1px solid var(--rule);font-size:11px;color:var(--ink-2);line-height:1.7;text-align:start;margin-top:13px}
.mm-note .i{flex:0 0 auto;margin-top:1px;color:var(--ink-3)}
.mm-block{display:flex;align-items:center;gap:8px;padding:9px 11px;background:var(--warn-soft);color:var(--warn);font-size:11px;margin-top:9px;text-align:start;line-height:1.6}

.rs-note{display:flex;gap:9px;padding:10px 11px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11px;color:var(--ink-2);line-height:1.7;margin-bottom:12px}
.rs-note .i{flex:0 0 auto;margin-top:1px;color:var(--accent-ink)}
.rs-bar{display:flex;align-items:center;justify-content:space-between;gap:9px;padding:10px 12px;border-bottom:1px solid var(--rule-soft);flex-wrap:wrap}
.rs-count{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.rs-search{display:flex;align-items:center;gap:7px;margin:10px 12px;border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px}
.rs-search .i{color:var(--ink-3);flex:0 0 auto}
.rs-search input{border:none;background:transparent;outline:none;font-size:12px;font-family:var(--sans);flex:1;min-width:0}
.rs-list{padding:0 6px 8px}
.rs-item{display:flex;align-items:center;gap:9px;padding:10px 7px;font-size:12.5px;border-bottom:1px solid var(--rule-soft)}
.rs-item:last-child{border-bottom:none}
.rs-ck{width:19px;height:19px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.rs-item.on .rs-ck,.pm-pick.on .rs-ck{background:var(--ink);border-color:var(--ink)}
.rs-item.on .rs-ck::after,.pm-pick.on .rs-ck::after{content:"";position:absolute;inset-inline-start:5px;top:1.5px;width:5px;height:9px;border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
.rs-d{width:11px;height:11px;flex:0 0 auto}
.rs-tag{font-family:var(--mono);font-size:8px;background:var(--paper-2);border:1px solid var(--rule);padding:1px 6px;color:var(--ink-3);margin-inline-start:auto}

.cp-hint{display:flex;align-items:center;gap:7px;padding:9px 12px;background:var(--paper-2);border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:9.5px;color:var(--ink-3);line-height:1.6}
.cp-task{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.cp-task:last-child{border-bottom:none}
.cp-ck{width:22px;height:22px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.cp-task.on .cp-ck{background:var(--ink);border-color:var(--ink)}
.cp-task.on .cp-ck::after{content:"";position:absolute;inset-inline-start:7px;top:2px;width:5px;height:10px;border:solid #fff;border-width:0 1.7px 1.7px 0;transform:rotate(45deg)}
.cp-x b{font-size:12.5px;font-weight:500}
.cp-x span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.rev-row{display:flex;gap:10px;padding:9px 0;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.rev-row:last-of-type{border-bottom:none}
.rv-k{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);width:78px;flex:0 0 auto}
.rv-v{color:var(--ink)}
.cp-progress{margin-top:12px}
.cpp-bar{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.cpp-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.cpp-t{display:block;font-size:9.5px;color:var(--ink-3);margin-top:7px;text-align:center}

.lb-head{display:flex;align-items:center;gap:10px;margin-bottom:12px}
.lb-ic{width:40px;height:40px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.lb-hx{flex:1;min-width:0}
.lb-hx b{font-size:13.5px;font-weight:600;display:block}
.lb-hx span{font-size:9px;color:var(--ink-3)}
.lb-count{font-family:var(--mono);font-size:11px;color:var(--ink-2);border:1px solid var(--rule);background:var(--paper-2);padding:5px 9px;display:flex;align-items:center;gap:5px;flex:0 0 auto}
.lb-row{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.lb-row:last-of-type{border-bottom:none}
.lb-ck{width:24px;height:24px;border:1.5px solid var(--rule-strong);background:var(--paper);display:grid;place-items:center;color:transparent;flex:0 0 auto}
.lb-row.on .lb-ck{background:var(--ok);border-color:var(--ok);color:#fff}
.lb-row:not(.on){opacity:.5}
.lb-x{flex:1}
.lb-x b{font-size:13px;font-weight:600}
.lb-x span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.lb-add{padding:11px 12px;border-top:1px solid var(--rule-soft)}

.perm-card{border:1px solid var(--ink);background:var(--paper);margin-bottom:12px}
.perm-bar{display:flex;align-items:center;gap:7px;padding:9px 12px;background:var(--paper-sunk);border-bottom:1px solid var(--rule);font-family:var(--mono);font-size:10px;color:var(--ink-2)}
.perm-body{padding:18px;text-align:center}
.perm-ic{display:flex;justify-content:center;gap:9px;color:var(--accent-ink)}
.perm-body h3{font-size:15px;font-weight:600;margin-top:11px}
.perm-body>p{font-size:12px;color:var(--ink-2);line-height:1.8;margin-top:7px}
.perm-prev{margin-top:13px;height:128px;background:oklch(0.20 0.01 270);display:grid;place-items:center;position:relative}
.pp-self{width:52px;height:52px;border-radius:50%;background:var(--accent);color:#fff;display:grid;place-items:center;font-size:16px;font-weight:600}
.pp-live{position:absolute;bottom:8px;inset-inline-start:8px;font-family:var(--mono);font-size:8.5px;color:oklch(0.85 0.01 270);display:flex;align-items:center;gap:4px}
.perm-warn{display:flex;align-items:center;gap:6px;justify-content:center;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:11px;line-height:1.6}
.perm-foot{display:flex;gap:8px;padding:12px;border-top:1px solid var(--rule);background:var(--paper-2)}
.perm-foot .btn{flex:1;justify-content:center;height:42px}

.m-room{background:oklch(0.16 0.01 270);margin:-13px -13px 0;padding:13px}
.rm-stage{display:flex;flex-direction:column;gap:10px}
.rm-tile{background:oklch(0.22 0.012 270);border:1px solid oklch(0.30 0.012 270);display:flex;align-items:center;justify-content:center;position:relative}
.rm-tile.big{height:230px}
.rm-tile.camoff{background:oklch(0.19 0.01 270)}
.rt-av{width:46px;height:46px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:14px}
.rt-av.lg{width:78px;height:78px;font-size:24px}
.rm-strip{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.rm-strip .rm-tile{height:78px}
.rt-name{position:absolute;bottom:7px;inset-inline-start:8px;font-size:10px;color:oklch(0.92 0.005 270);display:flex;align-items:center;gap:4px}
.rt-spk{color:var(--ok)}
.rt-mut{position:absolute;top:6px;inset-inline-end:7px;color:var(--warn)}
.rm-meta{display:flex;align-items:center;gap:6px;justify-content:center;font-size:9.5px;color:oklch(0.70 0.008 270);margin-top:12px}
.rm-bar{display:flex;justify-content:center;gap:10px;margin-top:13px;padding-top:13px;border-top:1px solid oklch(0.30 0.012 270)}
.rb-btn{width:48px;height:48px;border:1px solid oklch(0.34 0.012 270);background:oklch(0.24 0.012 270);color:oklch(0.92 0.005 270);display:grid;place-items:center;border-radius:50%}
.rb-btn.on{background:oklch(0.42 0.012 270)}
.rb-btn.end{background:var(--warn);border-color:var(--warn);color:#fff}

.rmc-msg{font-size:12px;padding:10px 14px;border-bottom:1px solid var(--rule-soft)}
.rmc-msg b{font-weight:600}
.rmc-msg .rmc-t{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-inline-start:6px}
.rmc-msg p{color:var(--ink-2);line-height:1.65;margin-top:4px}
.rmc-input{display:flex;gap:8px;padding:11px 14px;border-top:1px solid var(--rule);align-items:center}
.rmc-input input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:10px;font-size:12.5px;outline:none;font-family:var(--sans)}
.ctx-tabs{display:flex;border-bottom:1px solid var(--rule);background:var(--paper-2)}
.ctx-tab{flex:1;text-align:center;padding:11px 4px;font-size:12px;color:var(--ink-3)}
.ctx-tab.on{color:var(--ink);font-weight:600;background:var(--paper)}
.ctx-tab .cnt{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-inline-start:3px}

.pm-pick{display:flex;align-items:center;gap:9px;padding:12px 14px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'screen'=>'<div class="page-h"><h1>تنظیمات و چرخهٔ حیات پروژه</h1>'
  .'<div class="sub">پروتوتایپ — §۵.۱۱.۷ · بازطراحی سایت ملت</div>'.$mt.'</div>'
  .'<div data-tabscope>'
  .$pSettings.$pEdit.$pAdvanced.$pGantt.$pArchive.$pRestore
  .$pCopy1.$pCopy2.$pCopy3.$pCopy4.$pLobby.$pPermission.$pRoom
  .'</div>',
'drawers'=>$drawers,
];
