<?php
/* Chat sub-screens & modals (§5.11.4) — desktop. Customer-app page; a prototype
   navigator switches every chat modal/panel beyond the two main chat screens. */

if(!function_exists('cxPick')){
function cxPick($ini,$name,$meta,$bg,$col,$on){
  return '<div class="cx-pick'.($on?' on':'').'" data-toggle><span class="cx-ck"></span>'
    .'<span class="cx-av" style="background:'.$bg.';color:'.$col.'">'.$ini.'</span>'
    .'<div class="cx-px"><b>'.$name.'</b>'.($meta?'<span>'.$meta.'</span>':'').'</div></div>';
}}
if(!function_exists('cxTgl')){
function cxTgl($title,$desc,$on){
  return '<div class="cx-trow"><div class="cx-tx"><b>'.$title.'</b>'.($desc?'<span>'.$desc.'</span>':'').'</div>'
    .'<span class="tgl'.($on?' on':'').'" data-toggle></span></div>';
}}

$members=[
  ['ن.ک','نیما کاظمی','مدیر محصول','var(--accent)','#fff'],
  ['م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)'],
  ['ع.ر','علی رحمانی','توسعهٔ بک‌اند','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)'],
  ['س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)'],
  ['ر.ی','رضا یاوری','توسعهٔ فرانت','oklch(0.93 0.03 200)','oklch(0.38 0.10 200)'],
  ['ن.م','نگار میرزایی','موشن دیزاینر','oklch(0.92 0.04 130)','oklch(0.36 0.10 130)'],
];
function cxMemberList($members,$onCount,$av=true){
  $h='';
  foreach($members as $i=>$m){ $h.=cxPick($m[0],$m[1],$av?$m[2]:'',$m[3],$m[4],$i<$onCount); }
  return $h;
}

/* ── direct message modal ── */
$pDirect='<div data-panel="direct" class="on"><div class="cx-stage"><div class="cx-modal">
  <div class="cxm-h"><h3>ارسال پیام شخصی جدید</h3><button class="cxm-x" data-goto="group">'.ic('close',14).'</button></div>
  <div class="cxm-b">
    <div class="cx-search">'.ic('search',13).'<input placeholder="جستجوی نام کاربر…" autofocus></div>
    <div class="cx-hint">فقط کاربرانی که به تیم دعوت شده‌اند نمایش داده می‌شوند. با کلیک روی نام، گفتگوی شخصی باز می‌شود.</div>
    <div class="cx-list">'
    .cxPick('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',false)
    .cxPick('ع.ر','علی رحمانی','توسعهٔ بک‌اند · آنلاین','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',false)
    .cxPick('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',false)
    .cxPick('ر.ی','رضا یاوری','دعوت‌شده — هنوز عضو نشده','var(--paper-sunk)','var(--ink-3)',false)
    .'</div>
  </div>
  <div class="cxm-f"><button class="btn" data-goto="group">انصراف</button></div>
</div></div></div>';

/* ── create group modal ── */
$pGroup='<div data-panel="group"><div class="cx-stage"><div class="cx-modal">
  <div class="cxm-h"><h3>ایجاد گروه گفتگو</h3><button class="cxm-x" data-goto="direct">'.ic('close',14).'</button></div>
  <div class="cxm-b">
    <div class="cx-idrow">
      <button class="cx-imgpick">'.ic('image',18).'<span>نشانه</span></button>
      <div class="cx-fld" style="flex:1"><label>عنوان گروه <i class="rq">*</i></label><input placeholder="مثلاً: تیم بازطراحی"></div>
    </div>
    <div class="cx-trow"><div class="cx-tx"><b>افزودن همهٔ اعضای میزکار</b><span>عضو کردن یکجای همه</span></div>
      <span class="ck-box" data-toggle></span></div>
    <div class="cx-sec">انتخاب اعضا <span class="cx-c">۲ نفر انتخاب شد</span></div>
    <div class="cx-list">'.cxMemberList($members,2).'</div>
  </div>
  <div class="cxm-f"><button class="btn" data-goto="direct">انصراف</button>
    <button class="btn primary">'.ic('check',12).'ایجاد گروه</button></div>
</div></div></div>';

/* ── create channel modal ── */
$pChannel='<div data-panel="channel"><div class="cx-stage"><div class="cx-modal">
  <div class="cxm-h"><h3>ایجاد کانال</h3><button class="cxm-x" data-goto="group">'.ic('close',14).'</button></div>
  <div class="cxm-b">
    <div class="cx-note">'.ic('bell',13).'<span>کانال فضای <b>یک‌طرفه</b> است؛ فقط ایجادکننده/مدیر پیام می‌فرستد و سایرین بیننده‌اند. این گزینه نیازمند مجوز «ایجاد کانال» در تنظیمات میزکار است.</span></div>
    <div class="cx-idrow">
      <button class="cx-imgpick">'.ic('image',18).'<span>نشانه</span></button>
      <div class="cx-fld" style="flex:1"><label>عنوان کانال <i class="rq">*</i></label><input placeholder="مثلاً: اطلاعیه‌های سازمان"></div>
    </div>
    <div class="cx-trow"><div class="cx-tx"><b>افزودن همهٔ اعضای میزکار</b><span>همهٔ اعضا بیننده شوند</span></div>
      <span class="ck-box on" data-toggle></span></div>
    <div class="cx-sec">انتخاب اعضا (بیننده)</div>
    <div class="cx-list">'.cxMemberList($members,6).'</div>
  </div>
  <div class="cxm-f"><button class="btn" data-goto="group">انصراف</button>
    <button class="btn primary">'.ic('check',12).'ایجاد کانال</button></div>
</div></div></div>';

/* ── group/channel settings panel ── */
$pGsettings='<div data-panel="gsettings"><div class="cx-stage"><div class="cx-panel">
  <div class="cxp-h"><button class="cxm-x" data-goto="group">'.ic('close',14).'</button><h3>تنظیمات گروه گفتگو</h3></div>
  <div class="cxp-b">
    <div class="cx-gid">
      <button class="cx-gimg">'.ic('users',20).'<span class="cx-gedit">'.ic('edit',10).'</span></button>
      <div class="cx-fld" style="flex:1"><label>عنوان گروه</label><input value="تیم بازطراحی سایت ملت"></div>
    </div>
    <div class="cx-pgroup">تنظیمات</div>'
    .cxTgl('نوتیفیکیشن گروه','دریافت اعلان پیام‌های این گروه',true)
    .'<div class="cx-trow"><div class="cx-tx"><b>پین کردن گروه</b><span>نمایش در بالای فهرست — حداکثر ۳ گروه</span></div>
      <span class="cx-pinbtn on" data-toggle>'.ic('pin',13).'</span></div>
    <div class="cx-pgroup">اعضا <span class="cx-c">۶ عضو · شما مدیر هستید</span>
      <button class="btn sm" data-goto="group">'.ic('plus',11).'افزودن عضو</button></div>
    <div class="cx-mlist">
      <div class="cx-mrow"><span class="cx-av" style="background:var(--accent);color:#fff">ن.ک</span>
        <div class="cx-mx"><b>نیما کاظمی</b><span>ایجادکننده · مدیر</span></div></div>
      <div class="cx-mrow"><span class="cx-av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
        <div class="cx-mx"><b>مریم احمدی</b><span>مدیر</span></div>
        <button class="cx-mrm" data-open="ov-confirm">'.ic('trash',12).'</button></div>
      <div class="cx-mrow"><span class="cx-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
        <div class="cx-mx"><b>علی رحمانی</b><span>عضو</span></div>
        <button class="btn sm">ارتقا به مدیر</button>
        <button class="cx-mrm" data-open="ov-confirm">'.ic('trash',12).'</button></div>
      <div class="cx-mrow"><span class="cx-av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
        <div class="cx-mx"><b>سارا فروزان</b><span>عضو</span></div>
        <button class="btn sm">ارتقا به مدیر</button>
        <button class="cx-mrm" data-open="ov-confirm">'.ic('trash',12).'</button></div>
    </div>
  </div>
  <div class="cxp-f"><button class="btn block" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)" data-open="ov-confirm">'.ic('trash',12).'حذف کامل گفتگو</button></div>
</div></div></div>';

/* ── mention popover ── */
$pMention='<div data-panel="mention"><div class="cx-stage"><div class="cx-chatframe">
  <div class="cxf-label">پاپ‌اوور منشن — با کلیک روی آیکن @ در نوار ابزار باز می‌شود</div>
  <div class="cx-composer">
    <div class="cx-pop">
      <div class="cx-pop-h">'.ic('at',12).'منشن اعضا<span>چندانتخابی</span></div>
      <div class="cx-pop-s">'.ic('search',12).'<input placeholder="جستجوی عضو…"></div>'
      .cxPick('م.ا','مریم احمدی','','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',true)
      .cxPick('ع.ر','علی رحمانی','','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',false)
      .cxPick('س.ف','سارا فروزان','','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',true)
      .'<div class="cx-pop-f"><button class="btn primary sm block">درج منشن</button></div>
    </div>
    <div class="cx-inputbar">
      <input placeholder="پیام خود را بنویسید… @مریم" >
      <div class="cx-tools"><span class="on">'.ic('at',15).'</span></div>
      <button class="cx-send">'.ic('send',14).'</button>
    </div>
  </div>
  <div class="cxf-note">'.ic('flag',12).'منشن فقط در گروه گفتگو فعال است؛ منشن‌های خوانده‌نشده در فیلتر «دستیار میزیتو» نمایش داده می‌شوند.</div>
</div></div></div>';

/* ── poll create modal ── */
$pPollNew='<div data-panel="poll-new"><div class="cx-stage"><div class="cx-modal wide">
  <div class="cxm-h"><span class="cxm-pre">نوار ابزار پیام · '.ic('poll',11).' نظرسنجی</span><h3>ایجاد نظرسنجی</h3>
    <button class="cxm-x" data-goto="poll-card">'.ic('close',14).'</button></div>
  <div class="cxm-b">
    <div class="cx-fld"><label>عنوان پرسش <i class="rq">*</i></label><input placeholder="سؤال نظرسنجی را بنویسید…"></div>
    <div class="cx-fld"><label>گزینه‌ها</label>
      <div id="poll-opts">
        <div class="poll-opt repeat"><span class="po-rk">'.ic('check',11).'</span><input class="iopt" placeholder="عنوان گزینه ۱"><button class="po-del" data-rmrow>'.ic('close',12).'</button></div>
        <div class="poll-opt repeat"><span class="po-rk">'.ic('check',11).'</span><input class="iopt" placeholder="عنوان گزینه ۲"><button class="po-del" data-rmrow>'.ic('close',12).'</button></div>
      </div>
      <button class="cx-addopt" data-addrow="poll-opts">'.ic('plus',11).'ایجاد گزینهٔ جدید</button>
      <div class="hint">انتخابگر «گزینهٔ صحیح» فقط در حالت آزمون فعال است.</div></div>
    <div class="cx-fld"><label>توضیحات نظرسنجی</label><textarea placeholder="شرح تکمیلی (اختیاری)…"></textarea></div>
    <div class="cx-pgroup">تنظیمات نظرسنجی</div>'
    .cxTgl('رأی‌گیری محرمانه','رأی افراد برای دیگران دیده نشود',false)
    .'<div class="cx-trow sub"><div class="cx-tx"><b>نمایش نتایج به مدیر گروه</b><span>زیرگزینهٔ حالت محرمانه</span></div>
      <span class="ck-box" data-toggle></span></div>'
    .cxTgl('انتخاب چند پاسخ','اعضا بتوانند چند گزینه را انتخاب کنند',false)
    .cxTgl('حالت آزمون','تعیین گزینهٔ صحیح برای هر سؤال',false)
    .cxTgl('پرسشنامهٔ چندسواله','افزودن چند سؤال پیاپی',false)
    .cxTgl('ذخیره به‌عنوان الگوی نظرسنجی','این فرم را برای استفادهٔ مجدد ذخیره کن',false)
  .'</div>
  <div class="cxm-f"><button class="btn" data-goto="poll-card">انصراف</button>
    <button class="btn">'.ic('plus',12).'سؤال جدید</button>
    <button class="btn primary">'.ic('check',12).'ایجاد نظرسنجی</button></div>
</div></div></div>';

/* ── poll card in chat ── */
$pPollCard='<div data-panel="poll-card"><div class="cx-stage"><div class="cx-chatframe">
  <div class="cxf-label">کارت نظرسنجی درون جریان پیام‌های گفتگو — حالت «در حال اجرا»</div>
  <div class="cx-msgrow">
    <span class="cx-av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
    <div class="poll-card">
      <div class="pc-h"><span class="pc-badge">'.ic('poll',11).'نظرسنجی · در حال اجرا</span>
        <button class="pc-i" data-goto="poll-results">'.ic('help',13).'</button></div>
      <div class="pc-q">سایز هدر صفحهٔ اصلی چقدر باشد؟</div>
      <div class="pc-opts" data-select>
        <div class="pc-opt on"><span class="pc-r"></span><span class="pc-l">۹۶ پیکسل</span><span class="pc-bar"><i style="width:58%"></i></span><span class="pc-pct">۵۸٪</span></div>
        <div class="pc-opt"><span class="pc-r"></span><span class="pc-l">۱۲۰ پیکسل</span><span class="pc-bar"><i style="width:33%"></i></span><span class="pc-pct">۳۳٪</span></div>
        <div class="pc-opt"><span class="pc-r"></span><span class="pc-l">۸۰ پیکسل</span><span class="pc-bar"><i style="width:9%"></i></span><span class="pc-pct">۹٪</span></div>
      </div>
      <div class="pc-foot"><span class="pc-meta mono">۱۲ رأی · ایجاد: مریم احمدی</span>
        <button class="pc-undo">پس گرفتن نظر</button></div>
    </div>
  </div>
  <div class="cxf-note">'.ic('flag',12).'شرکت‌کنندهٔ عادی فقط رأی خود و نتیجهٔ کلی را می‌بیند. چرخهٔ وضعیت: Draft ← Started ← Ended.</div>
</div></div></div>';

/* ── poll results ── */
$pPollResults='<div data-panel="poll-results"><div class="cx-stage"><div class="cx-modal">
  <div class="cxm-h"><span class="cxm-pre">نظرسنجی · پایان‌یافته</span><h3>نتایج نظرسنجی</h3>
    <button class="cxm-x" data-goto="poll-card">'.ic('close',14).'</button></div>
  <div class="cxm-b">
    <div class="pr-q">سایز هدر صفحهٔ اصلی چقدر باشد؟</div>
    <div class="pr-bars">
      <div class="pr-b"><div class="pr-bt"><b>۹۶ پیکسل</b><span>۷ رأی · ۵۸٪</span></div><div class="pr-bg"><i style="width:58%"></i></div></div>
      <div class="pr-b"><div class="pr-bt"><b>۱۲۰ پیکسل</b><span>۴ رأی · ۳۳٪</span></div><div class="pr-bg"><i style="width:33%"></i></div></div>
      <div class="pr-b"><div class="pr-bt"><b>۸۰ پیکسل</b><span>۱ رأی · ۹٪</span></div><div class="pr-bg"><i style="width:9%"></i></div></div>
    </div>
    <div class="cx-pgroup">رأی افراد <span class="cx-c">جزئیات — به‌جز حالت محرمانه</span></div>
    <div class="pr-vlist">
      <div class="pr-v"><span class="cx-av" style="background:var(--accent);color:#fff">ن.ک</span>
        <div class="pr-vx"><b>نیما کاظمی</b><span>۹۶ پیکسل</span></div><span class="pr-vt mono">۹:۴۲</span></div>
      <div class="pr-v"><span class="cx-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
        <div class="pr-vx"><b>علی رحمانی</b><span>۱۲۰ پیکسل</span></div><span class="pr-vt mono">۹:۵۵</span></div>
      <div class="pr-v"><span class="cx-av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
        <div class="pr-vx"><b>سارا فروزان</b><span>هنوز رأی نداده</span></div><span class="pr-vt mono">—</span></div>
    </div>
  </div>
  <div class="cxm-f"><button class="btn" data-toggle>'.ic('pin',12).'پین نظرسنجی</button>
    <button class="btn" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">'.ic('trash',12).'حذف</button>
    <button class="btn primary">'.ic('check',12).'اتمام نظرسنجی</button></div>
</div></div></div>';

/* ── assistant ── */
$pAssistant='<div data-panel="assistant"><div class="cx-asst">
  <div class="asst-side">
    <div class="asst-bot"><span class="asst-ic">'.ic('sparkle',16).'</span>
      <div><b>دستیار میزیتو</b><span class="mono">ربات راهنما و یادآور</span></div></div>
    <div class="asst-filters" data-select>
      <div class="asst-f on">'.ic('chat',13).'مکالمه</div>
      <div class="asst-f">'.ic('at',13).'منشن‌ها<span class="asst-c">۳</span></div>
      <div class="asst-f">'.ic('meetings',13).'صورت‌جلسات<span class="asst-c">۲</span></div>
      <div class="asst-f">'.ic('help',13).'راهنما</div>
    </div>
  </div>
  <div class="asst-main">
    <div class="asst-stream">
      <div class="asst-msg bot"><span class="asst-av">'.ic('sparkle',13).'</span>
        <div class="asst-b">سلام نیما 👋 برای دیدن گزینه‌های راهنما «راهنما» را بزنید یا سؤالتان را بنویسید.</div></div>
      <div class="asst-msg user"><div class="asst-b">سلام</div></div>
      <div class="asst-card"><div class="asst-ct">'.ic('tasks',12).'یادآوری وظایف به ضرب‌الاجل رسیده</div>
        <div class="asst-li"><span class="d warn"></span>ارائهٔ هویت بصری <span class="mono">— امروز ۱۴:۰۰</span></div>
        <div class="asst-li"><span class="d warn"></span>بازنگری wireframe پاسارگاد <span class="mono">— ۵ روز تأخیر</span></div></div>
      <div class="asst-card"><div class="asst-ct">'.ic('at',12).'منشن‌های خوانده‌نشده</div>
        <div class="asst-li"><span class="d"></span><b>مریم احمدی</b> شما را در گروه پروژهٔ ملت منشن کرد</div>
        <div class="asst-li read"><span class="d"></span><b>سارا فروزان</b> — منشن خوانده‌شده</div></div>
      <div class="asst-msg bot"><span class="asst-av">'.ic('sparkle',13).'</span>
        <div class="asst-b">۲ صورت‌جلسهٔ آمادهٔ امضا دارید. از فیلتر «صورت‌جلسات» مشاهده کنید.</div></div>
    </div>
    <div class="asst-input"><button class="btn sm">'.ic('help',11).'راهنما</button>
      <input placeholder="پیام به دستیار…"><button class="cx-send">'.ic('send',14).'</button></div>
  </div>
</div></div>';

/* ── message filter panel ── */
$pMsgFilter='<div data-panel="msg-filter"><div class="cx-stage"><div class="cx-panel">
  <div class="cxp-h"><button class="cxm-x" data-goto="assistant">'.ic('close',14).'</button><h3>فیلتر پیام‌ها</h3></div>
  <div class="cxp-b">
    <div class="cx-fld"><label>فیلتر متن</label>
      <div class="cx-search">'.ic('search',12).'<input placeholder="جستجوی کلمه میان پیام‌ها…"></div></div>
    <div class="cx-pgroup">بر اساس نوع محتوا</div>
    <div class="filt-grid" data-select>
      <div class="filt-opt">'.ic('person',14).'بر اساس کاربر</div>
      <div class="filt-opt">'.ic('image',14).'تصویر</div>
      <div class="filt-opt">'.ic('video',14).'ویدئو</div>
      <div class="filt-opt">'.ic('attach',14).'فایل</div>
      <div class="filt-opt">'.ic('calendar',14).'تاریخ (تقویم)</div>
      <div class="filt-opt">'.ic('tasks',14).'وظایف</div>
    </div>
    <div class="cx-note">'.ic('flag',13).'<span>فیلترهای «وظایف» و «صورت‌جلسات» فقط در گفتگوهای پروژه فعال‌اند.</span></div>
  </div>
  <div class="cxp-f"><button class="btn block" data-goto="assistant">بیخیال — نمایش همهٔ پیام‌ها</button></div>
</div></div></div>';

/* ── message detail menu ── */
$pMsgDetail='<div data-panel="msg-detail"><div class="cx-stage"><div class="cx-chatframe">
  <div class="cxf-label">منوی جزئیات پیام — با کلیک روی آیکن (i) کنار پیام باز می‌شود</div>
  <div class="cx-msgrow self">
    <div class="cx-bubble">سایز هدر را ۹۶px تنظیم کردم؛ لطفاً تأیید کنید.
      <span class="cx-bt mono">۹:۳۸ ✓✓</span></div>
    <div class="cx-msgmenu">
      <div class="cxd-act">'.ic('reply',13).'پاسخ</div>
      <div class="cxd-act">'.ic('edit',13).'ویرایش پیام<span class="cxd-dim">تا پیش از دیده‌شدن</span></div>
      <div class="cxd-act">'.ic('tasks',13).'تبدیل پیام به وظیفه</div>
      <div class="cxd-act">'.ic('copy',13).'کپی متن پیام</div>
      <div class="cxd-act warn">'.ic('trash',13).'حذف پیام<span class="cxd-dim">فقط مدیر میزکار</span></div>
      <div class="cxd-sep"></div>
      <div class="cxd-info"><span class="mono">زمان دقیق ارسال</span><b>۲۶ اردیبهشت ۱۴۰۴ · ۹:۳۸:۱۲</b></div>
      <div class="cxd-read"><span class="mono">خوانده‌شده توسط</span>
        <div class="cxd-rrow"><span class="cx-av s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی<span class="mono">۹:۴۰</span></div>
        <div class="cxd-rrow"><span class="cx-av s22" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی<span class="mono">۹:۵۲</span></div>
      </div>
    </div>
  </div>
</div></div></div>';

/* ── message toolbar & voice ── */
$pToolbar='<div data-panel="toolbar"><div class="cx-stage"><div class="cx-chatframe">
  <div class="cxf-label">نوار ابزار پیام — ارسال پیام غیرمتنی</div>
  <div class="cx-composer">
    <div class="cx-inputbar full">
      <input placeholder="پیام خود را بنویسید…">
      <div class="cx-tools">
        <span title="اشتراک فایل پیشین">'.ic('copy',15).'</span>
        <span title="ایموجی">'.ic('emoji',15).'</span>
        <span title="پیوست فایل">'.ic('attach',15).'</span>
        <span title="میکروفون">'.ic('mic',15).'</span>
        <span data-goto="mention" title="منشن">'.ic('at',15).'</span>
        <span data-goto="poll-new" title="نظرسنجی">'.ic('poll',15).'</span>
      </div>
      <button class="cx-send">'.ic('send',14).'</button>
    </div>
  </div>
  <div class="cxf-label" style="margin-top:18px">پیش‌نمایش آپلود تصویر — افزودن عنوان</div>
  <div class="cx-upload">
    <div class="cx-upthumb">'.ic('image',20).'</div>
    <div class="cx-upx"><div class="cx-fld" style="margin:0"><label>عنوان تصویر</label><input placeholder="عنوان برای تصویر…"></div>
      <div class="mono" style="font-size:9px;color:var(--ink-4);margin-top:6px">header-mockup.png · ۲٫۴ مگابایت</div></div>
    <button class="cx-send">'.ic('send',14).'</button>
  </div>
  <div class="cxf-label" style="margin-top:18px">زیرنمای ضبط پیام صوتی</div>
  <div class="cx-voice">
    <span class="cv-rec"><span class="cv-dot"></span>در حال ضبط</span>
    <span class="cv-wave"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
    <span class="cv-time mono">۰۰:۱۲</span>
    <div class="cv-acts">
      <button class="cv-btn" title="حذف">'.ic('trash',13).'</button>
      <button class="cv-btn" title="توقف">'.ic('mic',13).'</button>
      <button class="cv-btn" title="ادامهٔ ضبط">'.ic('plus',13).'</button>
      <button class="cv-btn send" title="ارسال">'.ic('send',13).'</button>
    </div>
  </div>
</div></div></div>';

/* ── overlays ── */
$drawers='
<div class="overlay" id="ov-confirm"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:340px">
  <div class="ov-h"><h3>تأیید عملیات</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px;font-size:12.5px;color:var(--ink-2);line-height:1.85">
    این عملیات نیازمند تأیید است. حذف افراد و حذف کامل گفتگو فقط برای ایجادکننده/مدیر مجاز است.</div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button>
    <button class="btn" data-close style="color:var(--warn);border-color:var(--warn)">تأیید</button></div>
</div></div>
';

$P['chat-extras'] = [
'title'=>'مودال‌ها و پنل‌های گفتگو',
'label'=>'L.04 Chat modals & panels',
'active'=>'chat',
'search'=>'جستجو در گفتگوها…',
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
.cx-stage{min-height:100%;display:flex;justify-content:center;align-items:flex-start;
  padding:30px 24px 60px;background-color:var(--paper-sunk);
  background-image:linear-gradient(var(--rule-soft) 1px,transparent 1px),linear-gradient(90deg,var(--rule-soft) 1px,transparent 1px);
  background-size:30px 30px}

.cx-modal{width:456px;max-width:100%;background:var(--paper);border:1px solid var(--ink);
  box-shadow:0 28px 70px -24px rgba(0,0,0,.34);display:flex;flex-direction:column}
.cx-modal.wide{width:540px}
.cx-panel{width:380px;max-width:100%;background:var(--paper);border:1px solid var(--ink);
  box-shadow:0 28px 70px -24px rgba(0,0,0,.34);display:flex;flex-direction:column}
.cxm-h,.cxp-h{display:flex;align-items:center;gap:10px;padding:13px 18px;border-bottom:1px solid var(--rule);flex:0 0 auto}
.cxm-h h3,.cxp-h h3{font-size:14.5px;font-weight:600;flex:1}
.cxm-pre{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3)}
.cxm-x{width:28px;height:28px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center}
.cxm-x:hover{border-color:var(--rule);color:var(--ink)}
.cxm-b,.cxp-b{padding:16px 18px;overflow-y:auto}
.cxm-f,.cxp-f{display:flex;gap:8px;justify-content:flex-end;padding:13px 18px;border-top:1px solid var(--rule);background:var(--paper-2);flex:0 0 auto}
.cxp-f .btn.block{flex:1;justify-content:center}

.cx-search{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px}
.cx-search svg{color:var(--ink-3);flex:0 0 auto}
.cx-search input{border:none;background:transparent;outline:none;font-size:12.5px;font-family:var(--sans);flex:1;min-width:0}
.cx-hint,.hint{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);line-height:1.7;margin-top:9px}
.cx-list{margin-top:11px;border:1px solid var(--rule)}
.cx-pick{display:flex;align-items:center;gap:10px;padding:9px 11px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.cx-pick:last-child{border-bottom:none}
.cx-pick:hover{background:var(--paper-2)}
.cx-ck{width:18px;height:18px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.cx-pick.on .cx-ck{background:var(--ink);border-color:var(--ink)}
.cx-pick.on .cx-ck::after{content:"";position:absolute;inset-inline-start:5px;top:1px;width:4px;height:9px;border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
.cx-av{width:32px;height:32px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:11px;flex:0 0 auto}
.cx-av.s22{width:22px;height:22px;font-size:9px}
.cx-px{flex:1;min-width:0}
.cx-px b{font-size:12.5px;font-weight:600;display:block}
.cx-px span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}

.cx-fld{margin-bottom:13px}
.cx-fld label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.cx-fld label .rq{color:var(--warn);font-style:normal}
.cx-fld input,.cx-fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.cx-fld textarea{resize:none;min-height:58px;line-height:1.6}
.cx-fld input:focus,.cx-fld textarea:focus{border-color:var(--ink);background:var(--paper)}
.cx-idrow{display:flex;gap:11px;align-items:flex-start;margin-bottom:13px}
.cx-imgpick{width:62px;height:62px;border:1.5px dashed var(--rule-strong);background:var(--paper-2);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:3px;cursor:pointer;color:var(--ink-3);flex:0 0 auto}
.cx-imgpick span{font-family:var(--mono);font-size:8px}
.cx-sec,.cx-pgroup{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  display:flex;align-items:center;gap:8px;margin:14px 0 9px;padding-bottom:7px;border-bottom:1px solid var(--rule-soft)}
.cx-sec .cx-c,.cx-pgroup .cx-c{text-transform:none;color:var(--ink-4);font-size:10px}
.cx-pgroup .btn{margin-inline-start:auto}
.cx-trow{display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid var(--rule-soft)}
.cx-trow.sub{padding-inline-start:14px;background:var(--paper-2);padding:10px 14px;border:1px solid var(--rule-soft);border-top:none}
.cx-tx{flex:1}
.cx-tx b{font-size:12.5px;font-weight:500}
.cx-tx span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px}
.tgl{width:40px;height:23px;background:var(--rule-strong);border-radius:12px;position:relative;cursor:pointer;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:17px;height:17px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.ck-box{width:20px;height:20px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;cursor:pointer;flex:0 0 auto}
.ck-box.on{background:var(--ink);border-color:var(--ink)}
.ck-box.on::after{content:"";position:absolute;inset-inline-start:6px;top:2px;width:5px;height:9px;border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
.cx-note{display:flex;gap:9px;padding:10px 12px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11.5px;color:var(--ink-2);line-height:1.7;margin-bottom:13px}
.cx-note svg{flex:0 0 auto;margin-top:2px;color:var(--accent-ink)}

.cx-gid{display:flex;gap:11px;align-items:flex-start;margin-bottom:6px}
.cx-gimg{width:54px;height:54px;border:1px solid var(--rule);background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;position:relative;cursor:pointer;flex:0 0 auto}
.cx-gedit{position:absolute;bottom:-6px;inset-inline-end:-6px;width:20px;height:20px;background:var(--ink);color:var(--paper);display:grid;place-items:center;border:2px solid var(--paper)}
.cx-pinbtn{width:32px;height:32px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-3);flex:0 0 auto}
.cx-pinbtn.on{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.cx-mlist{border:1px solid var(--rule)}
.cx-mrow{display:flex;align-items:center;gap:10px;padding:9px 11px;border-bottom:1px solid var(--rule-soft)}
.cx-mrow:last-child{border-bottom:none}
.cx-mx{flex:1;min-width:0}
.cx-mx b{font-size:12.5px;font-weight:600;display:block}
.cx-mx span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.cx-mrm{width:28px;height:28px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center;flex:0 0 auto}
.cx-mrm:hover{color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 60%)}

.cx-chatframe{width:540px;max-width:100%}
.cxf-label{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  margin-bottom:10px;display:flex;align-items:center;gap:7px}
.cxf-label::before{content:"";flex:0 0 18px;height:1px;background:var(--rule-strong)}
.cxf-note{display:flex;gap:7px;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);line-height:1.7;margin-top:12px}
.cxf-note svg{flex:0 0 auto;margin-top:1px}
.cx-msgrow{display:flex;gap:9px;align-items:flex-start}
.cx-msgrow.self{justify-content:flex-end;position:relative}
.cx-bubble{background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 80%);padding:9px 12px;font-size:12.5px;color:var(--ink);max-width:300px;line-height:1.7}
.cx-bt{display:block;font-size:9px;color:var(--ink-3);margin-top:4px}

.cx-composer{position:relative}
.cx-inputbar{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper);padding:8px 10px}
.cx-inputbar input{flex:1;border:none;background:transparent;outline:none;font-size:13px;font-family:var(--sans)}
.cx-tools{display:flex;gap:3px}
.cx-tools span{width:30px;height:30px;display:grid;place-items:center;color:var(--ink-3);cursor:pointer;border:1px solid transparent}
.cx-tools span:hover,.cx-tools span.on{color:var(--accent-ink);background:var(--accent-soft)}
.cx-send{width:34px;height:34px;background:var(--ink);color:var(--paper);border:none;display:grid;place-items:center;cursor:pointer;flex:0 0 auto}
.cx-pop{position:absolute;bottom:48px;inset-inline-start:0;width:260px;background:var(--paper);border:1px solid var(--ink);box-shadow:0 18px 44px -16px rgba(0,0,0,.3)}
.cx-pop-h{display:flex;align-items:center;gap:7px;padding:9px 12px;border-bottom:1px solid var(--rule);font-size:12px;font-weight:600}
.cx-pop-h span{margin-inline-start:auto;font-family:var(--mono);font-size:9px;color:var(--ink-3);font-weight:400}
.cx-pop-s{display:flex;align-items:center;gap:7px;margin:9px 11px;border:1px solid var(--rule);background:var(--paper-2);padding:6px 9px}
.cx-pop-s svg{color:var(--ink-3)}
.cx-pop-s input{border:none;background:transparent;outline:none;font-size:12px;flex:1;min-width:0;font-family:var(--sans)}
.cx-pop .cx-pick{padding:8px 11px}
.cx-pop-f{padding:9px 11px;border-top:1px solid var(--rule)}
.btn.block{width:100%;justify-content:center}

.poll-card{border:1px solid var(--rule);background:var(--paper);width:340px}
.pc-h{display:flex;align-items:center;gap:8px;padding:9px 12px;border-bottom:1px solid var(--rule-soft)}
.pc-badge{font-family:var(--mono);font-size:9px;background:var(--accent-soft);color:var(--accent-ink);padding:3px 8px;display:inline-flex;align-items:center;gap:5px}
.pc-i{margin-inline-start:auto;width:26px;height:26px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-3)}
.pc-q{font-size:13px;font-weight:600;padding:11px 12px 9px}
.pc-opts{padding:0 12px 8px;display:grid;gap:7px}
.pc-opt{display:flex;align-items:center;gap:8px;padding:8px 9px;border:1px solid var(--rule);cursor:pointer;font-size:12px}
.pc-opt.on{border-color:var(--accent);background:var(--accent-soft)}
.pc-r{width:15px;height:15px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;position:relative}
.pc-opt.on .pc-r{border-color:var(--accent)}
.pc-opt.on .pc-r::after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--accent)}
.pc-l{flex:0 0 auto}
.pc-bar{flex:1;height:6px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.pc-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.pc-pct{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.pc-foot{display:flex;align-items:center;justify-content:space-between;padding:9px 12px;border-top:1px solid var(--rule-soft)}
.pc-meta{font-size:9.5px;color:var(--ink-3)}
.pc-undo{font-family:var(--sans);font-size:10.5px;color:var(--accent-ink);background:none;border:none;cursor:pointer}

.pr-q{font-size:14px;font-weight:600;margin-bottom:13px}
.pr-bars{display:grid;gap:11px}
.pr-bt{display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px}
.pr-bt span{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.pr-bg{height:9px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.pr-bg i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.pr-vlist{border:1px solid var(--rule)}
.pr-v{display:flex;align-items:center;gap:10px;padding:9px 11px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.pr-v:last-child{border-bottom:none}
.pr-vx{flex:1}
.pr-vx b{font-weight:600;display:block}
.pr-vx span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.pr-vt{font-size:10px;color:var(--ink-4)}

.poll-opt{display:flex;align-items:center;gap:8px;margin-bottom:7px}
.po-rk{width:24px;height:24px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-4);flex:0 0 auto}
.poll-opt input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:8px 10px;font-size:12.5px;outline:none;font-family:var(--sans);min-width:0}
.po-del{width:30px;height:30px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-3);flex:0 0 auto}
.po-del:hover{color:var(--warn);border-color:var(--warn)}
.cx-addopt{display:inline-flex;align-items:center;gap:6px;font-size:11.5px;color:var(--accent-ink);background:none;border:none;cursor:pointer;padding:5px 0;font-weight:500}

.cx-asst{height:100%;display:grid;grid-template-columns:228px 1fr}
.asst-side{border-inline-end:1px solid var(--rule);background:var(--paper);padding:14px 12px}
.asst-bot{display:flex;align-items:center;gap:9px;padding-bottom:12px;border-bottom:1px solid var(--rule-soft);margin-bottom:10px}
.asst-ic{width:34px;height:34px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.asst-bot b{font-size:13px;font-weight:600;display:block}
.asst-bot span{font-size:9px;color:var(--ink-3)}
.asst-f{display:flex;align-items:center;gap:9px;padding:8px 9px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border:1px solid transparent}
.asst-f:hover{background:var(--paper-2)}
.asst-f.on{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.asst-f svg{flex:0 0 auto}
.asst-c{margin-inline-start:auto;font-family:var(--mono);font-size:9.5px;background:var(--ink);color:var(--paper);padding:0 5px;min-width:17px;text-align:center}
.asst-main{display:flex;flex-direction:column;min-width:0;background:var(--bg)}
.asst-stream{flex:1;overflow-y:auto;padding:18px;display:flex;flex-direction:column;gap:12px}
.asst-msg{display:flex;gap:8px;max-width:78%}
.asst-msg.user{align-self:flex-end;flex-direction:row-reverse}
.asst-av{width:28px;height:28px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.asst-b{background:var(--paper);border:1px solid var(--rule);padding:9px 12px;font-size:12.5px;color:var(--ink-2);line-height:1.75}
.asst-msg.user .asst-b{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.asst-card{border:1px solid var(--rule);background:var(--paper);max-width:78%}
.asst-ct{display:flex;align-items:center;gap:7px;padding:8px 12px;border-bottom:1px solid var(--rule-soft);font-size:11.5px;font-weight:600;font-family:var(--mono)}
.asst-li{display:flex;align-items:center;gap:8px;padding:8px 12px;font-size:12px;color:var(--ink-2);border-bottom:1px solid var(--rule-soft)}
.asst-li:last-child{border-bottom:none}
.asst-li.read{color:var(--ink-4)}
.asst-li .d{width:7px;height:7px;background:var(--accent);flex:0 0 auto}
.asst-li .d.warn{background:var(--warn)}
.asst-li .mono{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-inline-start:auto}
.asst-input{display:flex;align-items:center;gap:8px;padding:12px;border-top:1px solid var(--rule);background:var(--paper)}
.asst-input input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px;font-size:12.5px;outline:none;font-family:var(--sans)}

.filt-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:4px}
.filt-opt{display:flex;align-items:center;gap:8px;padding:11px 10px;border:1px solid var(--rule);background:var(--paper);font-size:12px;cursor:pointer;color:var(--ink-2)}
.filt-opt:hover{border-color:var(--ink-3)}
.filt-opt.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.filt-opt svg{flex:0 0 auto}

.cx-msgmenu{position:absolute;top:0;inset-inline-start:0;width:240px;background:var(--paper);border:1px solid var(--ink);box-shadow:0 18px 44px -16px rgba(0,0,0,.3)}
.cxd-act{display:flex;align-items:center;gap:9px;padding:9px 12px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border-bottom:1px solid var(--rule-soft)}
.cxd-act:hover{background:var(--paper-2)}
.cxd-act.warn{color:var(--warn)}
.cxd-dim{margin-inline-start:auto;font-family:var(--mono);font-size:8.5px;color:var(--ink-4)}
.cxd-sep{height:1px;background:var(--rule)}
.cxd-info{padding:9px 12px;border-bottom:1px solid var(--rule-soft)}
.cxd-info .mono{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block}
.cxd-info b{font-size:11.5px;font-family:var(--mono);margin-top:3px;display:block}
.cxd-read{padding:9px 12px}
.cxd-read>.mono{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block;margin-bottom:7px}
.cxd-rrow{display:flex;align-items:center;gap:8px;font-size:11.5px;padding:4px 0}
.cxd-rrow .mono{margin-inline-start:auto;font-size:9px;color:var(--ink-4)}

.cx-upload{display:flex;align-items:center;gap:11px;border:1px solid var(--rule);background:var(--paper);padding:11px}
.cx-upthumb{width:54px;height:54px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.cx-upx{flex:1;min-width:0}
.cx-voice{display:flex;align-items:center;gap:11px;border:1px solid var(--rule);background:var(--paper);padding:10px 12px}
.cv-rec{display:flex;align-items:center;gap:6px;font-family:var(--mono);font-size:10.5px;color:var(--warn);flex:0 0 auto}
.cv-dot{width:8px;height:8px;border-radius:50%;background:var(--warn)}
.cv-wave{flex:1;display:flex;align-items:center;gap:3px;height:24px}
.cv-wave i{flex:1;background:var(--rule-strong)}
.cv-wave i:nth-child(odd){height:60%}.cv-wave i:nth-child(even){height:95%}
.cv-wave i:nth-child(3n){height:40%}
.cv-time{font-family:var(--mono);font-size:11px;color:var(--ink-2);flex:0 0 auto}
.cv-acts{display:flex;gap:5px;flex:0 0 auto}
.cv-btn{width:32px;height:32px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;cursor:pointer;color:var(--ink-2)}
.cv-btn.send{background:var(--ink);color:var(--paper);border-color:var(--ink)}
[data-panel]{display:none}
[data-panel].on{display:block}
[data-panel="assistant"].on{height:100%}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>گفتگو</span><span class="sep">/</span><span>مودال‌ها و پنل‌ها</span></div>
  <h1>مودال‌ها و پنل‌های ماژول گفتگو</h1>
  <div class="sub">پروتوتایپ — §۵.۱۱.۴ · نماهای فرعی گفتگو، نظرسنجی و دستیار میزیتو</div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="direct">پیام شخصی جدید</div>
  <div class="modtab" data-tab="group">ایجاد گروه گفتگو</div>
  <div class="modtab" data-tab="channel">ایجاد کانال</div>
  <div class="modtab" data-tab="gsettings">تنظیمات گروه/کانال</div>
  <div class="modtab" data-tab="mention">پاپ‌اوور منشن</div>
  <div class="modtab" data-tab="poll-new"><span class="tg">نظرسنجی</span>ایجاد</div>
  <div class="modtab" data-tab="poll-card"><span class="tg">نظرسنجی</span>کارت در گفتگو</div>
  <div class="modtab" data-tab="poll-results"><span class="tg">نظرسنجی</span>نتایج</div>
  <div class="modtab" data-tab="assistant">دستیار میزیتو</div>
  <div class="modtab" data-tab="msg-filter">فیلتر پیام‌ها</div>
  <div class="modtab" data-tab="msg-detail">جزئیات پیام</div>
  <div class="modtab" data-tab="toolbar">نوار ابزار و صوت</div>
</nav>
<div class="cbody" data-tabscope>'
  .$pDirect.$pGroup.$pChannel.$pGsettings.$pMention.$pPollNew.$pPollCard.$pPollResults
  .$pAssistant.$pMsgFilter.$pMsgDetail.$pToolbar
.'</div>',
'drawers'=>$drawers,
];
