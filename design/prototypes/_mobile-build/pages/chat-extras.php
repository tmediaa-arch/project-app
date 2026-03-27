<?php
/* Chat sub-screens & modals (§5.11.4) — mobile. Faithful port of every chat
   modal/panel beyond the two main chat screens; sharp desktop-matching style. */

if(!function_exists('mcxPick')){
function mcxPick($ini,$name,$meta,$bg,$col,$on){
  return '<div class="mcx-pick'.($on?' on':'').'" data-toggle><span class="mcx-ck"></span>'
    .'<span class="mcx-av" style="background:'.$bg.';color:'.$col.'">'.$ini.'</span>'
    .'<div class="mcx-px"><b>'.$name.'</b>'.($meta?'<span>'.$meta.'</span>':'').'</div></div>';
}}
if(!function_exists('mcxTgl')){
function mcxTgl($title,$desc,$on){
  return '<div class="mcx-trow"><div class="mcx-tx"><b>'.$title.'</b>'.($desc?'<span>'.$desc.'</span>':'').'</div>'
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
function mcxList($members,$onCount){
  $h=''; foreach($members as $i=>$m){ $h.=mcxPick($m[0],$m[1],$m[2],$m[3],$m[4],$i<$onCount); }
  return $h;
}

$tabs=[
  ['direct','پیام شخصی جدید',''],['group','ایجاد گروه گفتگو',''],['channel','ایجاد کانال',''],
  ['gsettings','تنظیمات گروه/کانال',''],['mention','پاپ‌اوور منشن',''],
  ['poll-new','ایجاد','نظرسنجی'],['poll-card','کارت در گفتگو','نظرسنجی'],['poll-results','نتایج','نظرسنجی'],
  ['assistant','دستیار میزیتو',''],['msg-filter','فیلتر پیام‌ها',''],['msg-detail','جزئیات پیام',''],['toolbar','نوار ابزار و صوت',''],
];
$mt='<div class="modtabs" data-tabset>';
foreach($tabs as $i=>$t){
  $tg=$t[2]!==''?'<span class="tg">'.$t[2].'</span>':'';
  $mt.='<div class="modtab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$tg.$t[1].'</div>';
}
$mt.='</div>';

/* ── direct ── */
$pDirect='<div data-panel="direct" class="on"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>ارسال پیام شخصی جدید</h3></div>
  <div class="mcx-cb">
    <div class="mcx-search">'.ic('search',14).'<input placeholder="جستجوی نام کاربر…"></div>
    <div class="mcx-hint">فقط کاربران دعوت‌شده به تیم نمایش داده می‌شوند. کلیک روی نام، گفتگوی شخصی را باز می‌کند.</div>
  </div>
  <div class="mcx-list">'
  .mcxPick('م.ا','مریم احمدی','سرپرست پروژه','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',false)
  .mcxPick('ع.ر','علی رحمانی','توسعهٔ بک‌اند · آنلاین','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',false)
  .mcxPick('س.ف','سارا فروزان','سرپرست برند','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',false)
  .mcxPick('ر.ی','رضا یاوری','دعوت‌شده — هنوز عضو نشده','var(--paper-sunk)','var(--ink-3)',false)
  .'</div></div><div class="mcx-pad"></div>
</div></div>';

/* ── group ── */
$pGroup='<div data-panel="group"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>ایجاد گروه گفتگو</h3></div>
  <div class="mcx-cb">
    <div class="mcx-idrow">
      <button class="mcx-imgpick">'.ic('image',18).'</button>
      <div class="mcx-fld" style="flex:1"><label>عنوان گروه <i class="rq">*</i></label><input placeholder="مثلاً: تیم بازطراحی"></div>
    </div>
    <div class="mcx-trow"><div class="mcx-tx"><b>افزودن همهٔ اعضای میزکار</b><span>عضو کردن یکجای همه</span></div>
      <span class="ck-box" data-toggle></span></div>
  </div>
  <div class="mcx-sec">انتخاب اعضا <span class="mcx-c">۲ نفر</span></div>
  <div class="mcx-list">'.mcxList($members,2).'</div>
  <div class="mcx-foot"><button class="btn" data-goto="direct">انصراف</button>
    <button class="btn primary" data-goto="gsettings">'.ic('check',13).'ایجاد گروه</button></div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── channel ── */
$pChannel='<div data-panel="channel"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>ایجاد کانال</h3></div>
  <div class="mcx-cb">
    <div class="mcx-note">'.ic('bell',13).'<span>کانال فضای <b>یک‌طرفه</b> است؛ فقط مدیر پیام می‌فرستد. نیازمند مجوز «ایجاد کانال» در تنظیمات میزکار.</span></div>
    <div class="mcx-idrow">
      <button class="mcx-imgpick">'.ic('image',18).'</button>
      <div class="mcx-fld" style="flex:1"><label>عنوان کانال <i class="rq">*</i></label><input placeholder="مثلاً: اطلاعیه‌ها"></div>
    </div>
    <div class="mcx-trow"><div class="mcx-tx"><b>افزودن همهٔ اعضا</b><span>همه بیننده شوند</span></div>
      <span class="ck-box on" data-toggle></span></div>
  </div>
  <div class="mcx-sec">انتخاب اعضا (بیننده)</div>
  <div class="mcx-list">'.mcxList($members,6).'</div>
  <div class="mcx-foot"><button class="btn" data-goto="group">انصراف</button>
    <button class="btn primary">'.ic('check',13).'ایجاد کانال</button></div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── gsettings ── */
$pGsettings='<div data-panel="gsettings"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>تنظیمات گروه گفتگو</h3></div>
  <div class="mcx-cb">
    <div class="mcx-gid">
      <button class="mcx-gimg">'.ic('users',20).'<span class="mcx-ge">'.ic('edit',9).'</span></button>
      <div class="mcx-fld" style="flex:1"><label>عنوان گروه</label><input value="تیم بازطراحی سایت ملت"></div>
    </div>
  </div>
  <div class="mcx-sec">تنظیمات</div>'
  .mcxTgl('نوتیفیکیشن گروه','دریافت اعلان پیام‌های گروه',true)
  .'<div class="mcx-trow"><div class="mcx-tx"><b>پین کردن گروه</b><span>نمایش در بالای فهرست — حداکثر ۳</span></div>
    <span class="mcx-pin on" data-toggle>'.ic('pin',13).'</span></div>
  <div class="mcx-sec">اعضا <span class="mcx-c">۶ عضو · شما مدیر</span></div>
  <div class="mcx-mlist">
    <div class="mcx-mrow"><span class="mcx-av" style="background:var(--accent);color:#fff">ن.ک</span>
      <div class="mcx-mx"><b>نیما کاظمی</b><span>ایجادکننده · مدیر</span></div></div>
    <div class="mcx-mrow"><span class="mcx-av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
      <div class="mcx-mx"><b>مریم احمدی</b><span>مدیر</span></div>
      <button class="mcx-mrm" data-open="dr-confirm">'.ic('trash',13).'</button></div>
    <div class="mcx-mrow"><span class="mcx-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
      <div class="mcx-mx"><b>علی رحمانی</b><span>عضو</span></div>
      <button class="btn sm">ارتقا</button>
      <button class="mcx-mrm" data-open="dr-confirm">'.ic('trash',13).'</button></div>
  </div>
  <div class="mcx-cb"><button class="btn block" data-goto="group">'.ic('plus',12).'افزودن عضو جدید</button>
    <button class="btn block" style="margin-top:8px;color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)" data-open="dr-confirm">'.ic('trash',12).'حذف کامل گفتگو</button></div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── mention ── */
$pMention='<div data-panel="mention"><div class="mcx">
  <div class="mcx-flabel">پاپ‌اوور منشن — با کلیک روی @ در نوار ابزار باز می‌شود</div>
  <div class="mcx-card">
    <div class="mcx-ch"><h3>'.ic('at',13).' منشن اعضا</h3><span class="mcx-pre">چندانتخابی</span></div>
    <div class="mcx-cb"><div class="mcx-search">'.ic('search',14).'<input placeholder="جستجوی عضو…"></div></div>
    <div class="mcx-list">'
    .mcxPick('م.ا','مریم احمدی','','oklch(0.92 0.04 60)','oklch(0.36 0.10 60)',true)
    .mcxPick('ع.ر','علی رحمانی','','oklch(0.93 0.03 30)','oklch(0.38 0.10 30)',false)
    .mcxPick('س.ف','سارا فروزان','','oklch(0.92 0.04 280)','oklch(0.38 0.10 280)',true)
    .'</div>
    <div class="mcx-foot"><button class="btn primary block">درج منشن در پیام</button></div>
  </div>
  <div class="mcx-inbar">
    <input placeholder="پیام شما… @مریم">
    <span class="mcx-tool on">'.ic('at',16).'</span>
    <button class="mcx-send">'.ic('send',15).'</button>
  </div>
  <div class="mcx-fnote">'.ic('flag',12).'منشن فقط در گروه گفتگو فعال است؛ منشن‌های خوانده‌نشده در «دستیار میزیتو» دیده می‌شوند.</div>
  <div class="mcx-pad"></div>
</div></div>';

/* ── poll-new ── */
$pPollNew='<div data-panel="poll-new"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>ایجاد نظرسنجی</h3><span class="mcx-pre">'.ic('poll',11).' نوار ابزار</span></div>
  <div class="mcx-cb">
    <div class="mcx-fld"><label>عنوان پرسش <i class="rq">*</i></label><input placeholder="سؤال نظرسنجی…"></div>
    <div class="mcx-fld"><label>گزینه‌ها</label>
      <div id="mpoll-opts">
        <div class="mpoll-opt repeat"><span class="mpo-rk">'.ic('check',11).'</span><input placeholder="عنوان گزینه ۱"><button class="mpo-del" data-rmrow>'.ic('close',13).'</button></div>
        <div class="mpoll-opt repeat"><span class="mpo-rk">'.ic('check',11).'</span><input placeholder="عنوان گزینه ۲"><button class="mpo-del" data-rmrow>'.ic('close',13).'</button></div>
      </div>
      <button class="mcx-addopt" data-addrow="mpoll-opts">'.ic('plus',12).'ایجاد گزینهٔ جدید</button></div>
    <div class="mcx-fld" style="margin-bottom:0"><label>توضیحات نظرسنجی</label><textarea placeholder="شرح تکمیلی (اختیاری)…"></textarea></div>
  </div>
  <div class="mcx-sec">تنظیمات نظرسنجی</div>'
  .mcxTgl('رأی‌گیری محرمانه','رأی افراد دیده نشود',false)
  .'<div class="mcx-trow sub"><div class="mcx-tx"><b>نمایش نتایج به مدیر گروه</b><span>زیرگزینهٔ محرمانه</span></div>
    <span class="ck-box" data-toggle></span></div>'
  .mcxTgl('انتخاب چند پاسخ','چند گزینه قابل انتخاب باشد',false)
  .mcxTgl('حالت آزمون','تعیین گزینهٔ صحیح',false)
  .mcxTgl('پرسشنامهٔ چندسواله','افزودن چند سؤال پیاپی',false)
  .mcxTgl('ذخیره به‌عنوان الگوی نظرسنجی','استفادهٔ مجدد از این فرم',false)
  .'<div class="mcx-foot triple"><button class="btn" data-goto="poll-card">انصراف</button>
    <button class="btn">'.ic('plus',12).'سؤال جدید</button>
    <button class="btn primary">'.ic('check',12).'ایجاد</button></div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── poll-card ── */
$pPollCard='<div data-panel="poll-card"><div class="mcx">
  <div class="mcx-flabel">کارت نظرسنجی درون جریان پیام‌ها — حالت «در حال اجرا»</div>
  <div class="mcx-msgrow">
    <span class="mcx-av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
    <div class="mpoll-card">
      <div class="mpc-h"><span class="mpc-badge">'.ic('poll',10).'نظرسنجی · در حال اجرا</span>
        <button class="mpc-i" data-goto="poll-results">'.ic('help',13).'</button></div>
      <div class="mpc-q">سایز هدر صفحهٔ اصلی چقدر باشد؟</div>
      <div class="mpc-opts" data-select>
        <div class="mpc-opt on"><span class="mpc-r"></span><span class="mpc-l">۹۶ پیکسل</span><span class="mpc-bar"><i style="width:58%"></i></span><b>۵۸٪</b></div>
        <div class="mpc-opt"><span class="mpc-r"></span><span class="mpc-l">۱۲۰ پیکسل</span><span class="mpc-bar"><i style="width:33%"></i></span><b>۳۳٪</b></div>
        <div class="mpc-opt"><span class="mpc-r"></span><span class="mpc-l">۸۰ پیکسل</span><span class="mpc-bar"><i style="width:9%"></i></span><b>۹٪</b></div>
      </div>
      <div class="mpc-foot"><span class="mono">۱۲ رأی · مریم احمدی</span><button class="mpc-undo">پس گرفتن نظر</button></div>
    </div>
  </div>
  <div class="mcx-fnote">'.ic('flag',12).'شرکت‌کنندهٔ عادی فقط رأی خود و نتیجهٔ کلی را می‌بیند. چرخه: Draft ← Started ← Ended.</div>
  <div class="mcx-pad"></div>
</div></div>';

/* ── poll-results ── */
$pPollResults='<div data-panel="poll-results"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>نتایج نظرسنجی</h3><span class="mcx-pre">پایان‌یافته</span></div>
  <div class="mcx-cb">
    <div class="mpr-q">سایز هدر صفحهٔ اصلی چقدر باشد؟</div>
    <div class="mpr-b"><div class="mpr-bt"><b>۹۶ پیکسل</b><span>۷ رأی · ۵۸٪</span></div><div class="mpr-bg"><i style="width:58%"></i></div></div>
    <div class="mpr-b"><div class="mpr-bt"><b>۱۲۰ پیکسل</b><span>۴ رأی · ۳۳٪</span></div><div class="mpr-bg"><i style="width:33%"></i></div></div>
    <div class="mpr-b"><div class="mpr-bt"><b>۸۰ پیکسل</b><span>۱ رأی · ۹٪</span></div><div class="mpr-bg"><i style="width:9%"></i></div></div>
  </div>
  <div class="mcx-sec">رأی افراد <span class="mcx-c">به‌جز حالت محرمانه</span></div>
  <div class="mcx-list">
    <div class="mpr-v"><span class="mcx-av" style="background:var(--accent);color:#fff">ن.ک</span>
      <div class="mpr-vx"><b>نیما کاظمی</b><span>۹۶ پیکسل</span></div><span class="mono">۹:۴۲</span></div>
    <div class="mpr-v"><span class="mcx-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
      <div class="mpr-vx"><b>علی رحمانی</b><span>۱۲۰ پیکسل</span></div><span class="mono">۹:۵۵</span></div>
    <div class="mpr-v"><span class="mcx-av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
      <div class="mpr-vx"><b>سارا فروزان</b><span>هنوز رأی نداده</span></div><span class="mono">—</span></div>
  </div>
  <div class="mcx-foot triple"><button class="btn" data-toggle>'.ic('pin',12).'پین</button>
    <button class="btn" style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">'.ic('trash',12).'حذف</button>
    <button class="btn primary">'.ic('check',12).'اتمام</button></div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── assistant ── */
$pAssistant='<div data-panel="assistant"><div class="masst">
  <div class="masst-bot"><span class="masst-ic">'.ic('sparkle',16).'</span>
    <div><b>دستیار میزیتو</b><span class="mono">ربات راهنما و یادآور</span></div></div>
  <div class="masst-filters" data-select>
    <div class="masst-f on">'.ic('chat',12).'مکالمه</div>
    <div class="masst-f">'.ic('at',12).'منشن‌ها<span class="masst-c">۳</span></div>
    <div class="masst-f">'.ic('meetings',12).'صورت‌جلسات<span class="masst-c">۲</span></div>
    <div class="masst-f">'.ic('help',12).'راهنما</div>
  </div>
  <div class="masst-stream">
    <div class="masst-msg bot"><span class="masst-av">'.ic('sparkle',12).'</span>
      <div class="masst-b">سلام نیما 👋 «راهنما» را بزنید یا سؤالتان را بنویسید.</div></div>
    <div class="masst-msg user"><div class="masst-b">سلام</div></div>
    <div class="masst-card"><div class="masst-ct">'.ic('tasks',11).'یادآوری وظایف به ضرب‌الاجل رسیده</div>
      <div class="masst-li"><span class="d warn"></span>ارائهٔ هویت بصری<span class="mono">امروز ۱۴:۰۰</span></div>
      <div class="masst-li"><span class="d warn"></span>بازنگری wireframe پاسارگاد<span class="mono">۵ روز تأخیر</span></div></div>
    <div class="masst-card"><div class="masst-ct">'.ic('at',11).'منشن‌های خوانده‌نشده</div>
      <div class="masst-li"><span class="d"></span><b>مریم احمدی</b> در گروه پروژهٔ ملت</div>
      <div class="masst-li read"><span class="d"></span><b>سارا فروزان</b> — خوانده‌شده</div></div>
  </div>
  <div class="masst-input"><button class="btn sm">'.ic('help',11).'راهنما</button>
    <input placeholder="پیام به دستیار…"><button class="mcx-send">'.ic('send',15).'</button></div>
</div></div>';

/* ── msg-filter ── */
$pMsgFilter='<div data-panel="msg-filter"><div class="mcx">
  <div class="mcx-card"><div class="mcx-ch"><h3>فیلتر پیام‌ها</h3></div>
  <div class="mcx-cb">
    <div class="mcx-fld"><label>فیلتر متن</label>
      <div class="mcx-search">'.ic('search',13).'<input placeholder="جستجوی کلمه میان پیام‌ها…"></div></div>
  </div>
  <div class="mcx-sec">بر اساس نوع محتوا</div>
  <div class="mfilt-grid" data-select>
    <div class="mfilt-opt">'.ic('person',15).'بر اساس کاربر</div>
    <div class="mfilt-opt">'.ic('image',15).'تصویر</div>
    <div class="mfilt-opt">'.ic('video',15).'ویدئو</div>
    <div class="mfilt-opt">'.ic('attach',15).'فایل</div>
    <div class="mfilt-opt">'.ic('calendar',15).'تاریخ</div>
    <div class="mfilt-opt">'.ic('tasks',15).'وظایف</div>
  </div>
  <div class="mcx-cb"><div class="mcx-note">'.ic('flag',13).'<span>فیلترهای «وظایف» و «صورت‌جلسات» فقط در گفتگوهای پروژه فعال‌اند.</span></div>
    <button class="btn block" data-goto="assistant">بیخیال — نمایش همهٔ پیام‌ها</button></div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── msg-detail ── */
$pMsgDetail='<div data-panel="msg-detail"><div class="mcx">
  <div class="mcx-flabel">منوی جزئیات پیام — با لمس آیکن (i) کنار پیام</div>
  <div class="mcx-msgrow self"><div class="mcx-bubble">سایز هدر را ۹۶px تنظیم کردم؛ لطفاً تأیید کنید.
    <span class="mcx-bt mono">۹:۳۸ ✓✓</span></div></div>
  <div class="mcx-menu">
    <div class="mcxd-act">'.ic('reply',14).'پاسخ</div>
    <div class="mcxd-act">'.ic('edit',14).'ویرایش پیام<span class="mcxd-dim">تا پیش از دیده‌شدن</span></div>
    <div class="mcxd-act">'.ic('tasks',14).'تبدیل پیام به وظیفه</div>
    <div class="mcxd-act">'.ic('copy',14).'کپی متن پیام</div>
    <div class="mcxd-act warn">'.ic('trash',14).'حذف پیام<span class="mcxd-dim">فقط مدیر میزکار</span></div>
  </div>
  <div class="mcx-card"><div class="mcx-ch"><h3>اطلاعات پیام</h3></div>
    <div class="mcxd-info"><span class="mono">زمان دقیق ارسال</span><b>۲۶ اردیبهشت ۱۴۰۴ · ۹:۳۸:۱۲</b></div>
    <div class="mcx-sec">خوانده‌شده توسط</div>
    <div class="mcx-list">
      <div class="mcxd-rrow"><span class="mcx-av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی<span class="mono">۹:۴۰</span></div>
      <div class="mcxd-rrow"><span class="mcx-av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی<span class="mono">۹:۵۲</span></div>
    </div>
  </div><div class="mcx-pad"></div>
</div></div>';

/* ── toolbar ── */
$pToolbar='<div data-panel="toolbar"><div class="mcx">
  <div class="mcx-flabel">نوار ابزار پیام — ارسال پیام غیرمتنی</div>
  <div class="mcx-composer">
    <div class="mcx-inbar full"><input placeholder="پیام خود را بنویسید…"><button class="mcx-send">'.ic('send',15).'</button></div>
    <div class="mcx-toolrow">
      <span title="اشتراک فایل پیشین">'.ic('copy',16).'</span>
      <span title="ایموجی">'.ic('emoji',16).'</span>
      <span title="پیوست فایل">'.ic('attach',16).'</span>
      <span title="میکروفون">'.ic('mic',16).'</span>
      <span data-goto="mention" title="منشن">'.ic('at',16).'</span>
      <span data-goto="poll-new" title="نظرسنجی">'.ic('poll',16).'</span>
    </div>
  </div>
  <div class="mcx-flabel" style="margin-top:16px">پیش‌نمایش آپلود تصویر — افزودن عنوان</div>
  <div class="mcx-upload">
    <div class="mcx-upthumb">'.ic('image',20).'</div>
    <div class="mcx-upx"><div class="mcx-fld" style="margin:0"><label>عنوان تصویر</label><input placeholder="عنوان برای تصویر…"></div>
      <div class="mono" style="font-size:8.5px;color:var(--ink-4);margin-top:5px">header-mockup.png · ۲٫۴ مگابایت</div></div>
  </div>
  <div class="mcx-flabel" style="margin-top:16px">زیرنمای ضبط پیام صوتی</div>
  <div class="mcx-voice">
    <span class="mcv-rec"><span class="mcv-dot"></span>در حال ضبط</span>
    <span class="mcv-wave"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
    <span class="mono mcv-t">۰۰:۱۲</span>
  </div>
  <div class="mcx-vacts">
    <button class="mcv-btn">'.ic('trash',14).'حذف</button>
    <button class="mcv-btn">'.ic('mic',14).'توقف</button>
    <button class="mcv-btn">'.ic('plus',14).'ادامه</button>
    <button class="mcv-btn send">'.ic('send',14).'ارسال</button>
  </div>
  <div class="mcx-pad"></div>
</div></div>';

/* ── drawers ── */
$drawers='
<div class="drawer" id="dr-confirm"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>تأیید عملیات</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px;font-size:12.5px;color:var(--ink-2);line-height:1.85">
    این عملیات نیازمند تأیید است. حذف افراد و حذف کامل گفتگو فقط برای ایجادکننده/مدیر مجاز است.</div></div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button>
    <button class="btn" data-close style="color:var(--warn);border-color:var(--warn)">تأیید</button></div>
</div></div>
';

$P['chat-extras'] = [
'title'=>'مودال‌ها و پنل‌های گفتگو',
'label'=>'L.04 Chat modals & panels',
'active'=>'chat',
'back'=>'chat.html',
'topTitle'=>'مودال‌های گفتگو',
'topSub'=>'§۵.۱۱.۴ — نماهای فرعی',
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

.mcx{padding:13px 13px 0}
.mcx-pad{height:20px}
.mcx-card{border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.mcx-ch{display:flex;align-items:center;gap:8px;padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.mcx-ch h3{font-size:13px;font-weight:600;flex:1;display:flex;align-items:center;gap:6px}
.mcx-pre{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3)}
.mcx-cb{padding:13px 12px}
.mcx-sec{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  padding:13px 12px 7px;display:flex;align-items:center;gap:8px}
.mcx-sec .mcx-c{text-transform:none;color:var(--ink-4);font-size:10px;margin-inline-start:auto}
.mcx-search{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper-2);padding:10px 11px}
.mcx-search .i{color:var(--ink-3);flex:0 0 auto}
.mcx-search input{border:none;background:transparent;outline:none;font-size:12.5px;font-family:var(--sans);flex:1;min-width:0}
.mcx-hint{font-family:var(--mono);font-size:9px;color:var(--ink-4);line-height:1.7;margin-top:9px}
.mcx-list{border-top:1px solid var(--rule-soft)}
.mcx-pick{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.mcx-pick:last-child{border-bottom:none}
.mcx-pick:active{background:var(--paper-2)}
.mcx-ck{width:20px;height:20px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.mcx-pick.on .mcx-ck{background:var(--ink);border-color:var(--ink)}
.mcx-pick.on .mcx-ck::after{content:"";position:absolute;inset-inline-start:6px;top:2px;width:5px;height:9px;border:solid #fff;border-width:0 1.7px 1.7px 0;transform:rotate(45deg)}
.mcx-av{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:11px;flex:0 0 auto}
.mcx-px{flex:1;min-width:0}
.mcx-px b{font-size:12.5px;font-weight:600;display:block}
.mcx-px span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}

.mcx-fld{margin-bottom:12px}
.mcx-fld label{display:block;font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.mcx-fld label .rq{color:var(--warn);font-style:normal}
.mcx-fld input,.mcx-fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:11px 10px;font-family:var(--sans);font-size:13.5px;outline:none;color:var(--ink)}
.mcx-fld textarea{resize:none;min-height:56px;line-height:1.6}
.mcx-idrow{display:flex;gap:10px;align-items:flex-start}
.mcx-imgpick{width:58px;height:58px;border:1.5px dashed var(--rule-strong);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mcx-trow{display:flex;align-items:center;gap:11px;padding:12px;border-top:1px solid var(--rule-soft)}
.mcx-trow.sub{background:var(--paper-2);padding-inline-start:20px}
.mcx-tx{flex:1}
.mcx-tx b{font-size:12.5px;font-weight:500}
.mcx-tx span{display:block;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px}
.tgl{width:42px;height:24px;background:var(--rule-strong);border-radius:12px;position:relative;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:18px;height:18px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.ck-box{width:22px;height:22px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.ck-box.on{background:var(--ink);border-color:var(--ink)}
.ck-box.on::after{content:"";position:absolute;inset-inline-start:7px;top:2px;width:5px;height:10px;border:solid #fff;border-width:0 1.7px 1.7px 0;transform:rotate(45deg)}
.mcx-note{display:flex;gap:9px;padding:10px 11px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11px;color:var(--ink-2);line-height:1.7;margin-bottom:11px}
.mcx-note .i{flex:0 0 auto;margin-top:1px;color:var(--accent-ink)}
.mcx-foot{display:flex;gap:8px;padding:12px;border-top:1px solid var(--rule-soft)}
.mcx-foot .btn{flex:1;justify-content:center;height:42px}
.mcx-foot.triple .btn{padding:0 6px;font-size:11.5px}
.btn.block{width:100%;justify-content:center;height:42px}

.mcx-gid{display:flex;gap:10px;align-items:flex-start}
.mcx-gimg{width:52px;height:52px;border:1px solid var(--rule);background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;position:relative;flex:0 0 auto}
.mcx-ge{position:absolute;bottom:-6px;inset-inline-end:-6px;width:20px;height:20px;background:var(--ink);color:var(--paper);display:grid;place-items:center;border:2px solid var(--paper)}
.mcx-pin{width:36px;height:36px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mcx-pin.on{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.mcx-mlist{border-top:1px solid var(--rule-soft)}
.mcx-mrow{display:flex;align-items:center;gap:10px;padding:10px 12px;border-bottom:1px solid var(--rule-soft)}
.mcx-mrow:last-child{border-bottom:none}
.mcx-mx{flex:1;min-width:0}
.mcx-mx b{font-size:12.5px;font-weight:600;display:block}
.mcx-mx span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.mcx-mrm{width:34px;height:34px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.btn.sm{height:30px;padding:0 9px;font-size:11px}

.mcx-flabel{font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:9px;line-height:1.6}
.mcx-fnote{display:flex;gap:7px;font-family:var(--mono);font-size:9px;color:var(--ink-3);line-height:1.7;margin-top:11px}
.mcx-fnote .i{flex:0 0 auto;margin-top:1px}
.mcx-msgrow{display:flex;gap:8px;align-items:flex-start;margin-bottom:4px}
.mcx-msgrow.self{justify-content:flex-end}
.mcx-bubble{background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 80%);padding:10px 12px;font-size:13px;color:var(--ink);line-height:1.7;max-width:80%}
.mcx-bt{display:block;font-size:9px;color:var(--ink-3);margin-top:4px}

.mcx-inbar{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper);padding:8px 10px;margin-top:10px}
.mcx-inbar input{flex:1;border:none;background:transparent;outline:none;font-size:13px;font-family:var(--sans)}
.mcx-tool{width:34px;height:34px;display:grid;place-items:center;color:var(--accent-ink);background:var(--accent-soft);flex:0 0 auto}
.mcx-send{width:38px;height:38px;background:var(--ink);color:var(--paper);border:none;display:grid;place-items:center;flex:0 0 auto}
.mcx-composer{}
.mcx-inbar.full{margin-top:0}
.mcx-toolrow{display:flex;gap:4px;margin-top:8px;border:1px solid var(--rule);background:var(--paper);padding:6px}
.mcx-toolrow span{flex:1;height:40px;display:grid;place-items:center;color:var(--ink-3)}
.mcx-toolrow span:active{color:var(--accent-ink);background:var(--accent-soft)}

.mpoll-opt{display:flex;align-items:center;gap:8px;margin-bottom:8px}
.mpo-rk{width:30px;height:30px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-4);flex:0 0 auto}
.mpoll-opt input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:10px;font-size:12.5px;outline:none;font-family:var(--sans);min-width:0}
.mpo-del{width:34px;height:34px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mcx-addopt{display:flex;align-items:center;gap:6px;font-size:11.5px;color:var(--accent-ink);background:none;border:none;min-height:38px;font-weight:500}

.mpoll-card{border:1px solid var(--rule);background:var(--paper);flex:1;min-width:0}
.mpc-h{display:flex;align-items:center;gap:7px;padding:9px 11px;border-bottom:1px solid var(--rule-soft)}
.mpc-badge{font-family:var(--mono);font-size:8.5px;background:var(--accent-soft);color:var(--accent-ink);padding:3px 7px;display:inline-flex;align-items:center;gap:4px}
.mpc-i{margin-inline-start:auto;width:28px;height:28px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mpc-q{font-size:13px;font-weight:600;padding:10px 11px 8px}
.mpc-opts{padding:0 11px 8px;display:grid;gap:7px}
.mpc-opt{display:flex;align-items:center;gap:7px;padding:9px;border:1px solid var(--rule);font-size:11.5px}
.mpc-opt.on{border-color:var(--accent);background:var(--accent-soft)}
.mpc-r{width:15px;height:15px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;position:relative}
.mpc-opt.on .mpc-r{border-color:var(--accent)}
.mpc-opt.on .mpc-r::after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--accent)}
.mpc-l{flex:0 0 auto}
.mpc-bar{flex:1;height:6px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.mpc-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.mpc-opt b{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.mpc-foot{display:flex;align-items:center;justify-content:space-between;padding:9px 11px;border-top:1px solid var(--rule-soft)}
.mpc-foot .mono{font-size:9px;color:var(--ink-3)}
.mpc-undo{font-family:var(--sans);font-size:10.5px;color:var(--accent-ink);background:none;border:none}

.mpr-q{font-size:13.5px;font-weight:600;margin-bottom:12px}
.mpr-b{margin-bottom:10px}
.mpr-bt{display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px}
.mpr-bt span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.mpr-bg{height:9px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.mpr-bg i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.mpr-v{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.mpr-v:last-child{border-bottom:none}
.mpr-vx{flex:1}
.mpr-vx b{font-weight:600;display:block}
.mpr-vx span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.mpr-v .mono{font-size:9.5px;color:var(--ink-4)}

.masst{display:flex;flex-direction:column;min-height:calc(100dvh - 52px - 110px)}
.masst-bot{display:flex;align-items:center;gap:9px;padding:12px 13px;background:var(--paper);border-bottom:1px solid var(--rule)}
.masst-ic{width:34px;height:34px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.masst-bot b{font-size:13px;font-weight:600;display:block}
.masst-bot span{font-size:9px;color:var(--ink-3)}
.masst-filters{display:flex;gap:7px;padding:10px 13px;overflow-x:auto;background:var(--paper);border-bottom:1px solid var(--rule)}
.masst-filters::-webkit-scrollbar{height:0}
.masst-f{display:flex;align-items:center;gap:6px;padding:7px 11px;font-size:11.5px;color:var(--ink-2);border:1px solid var(--rule);white-space:nowrap;flex:0 0 auto;min-height:32px}
.masst-f.on{background:var(--accent-soft);color:var(--accent-ink);border-color:transparent}
.masst-c{font-family:var(--mono);font-size:9px;background:var(--ink);color:var(--paper);padding:0 5px;min-width:16px;text-align:center}
.masst-f.on .masst-c{background:var(--accent-ink)}
.masst-stream{flex:1;padding:14px 13px;display:flex;flex-direction:column;gap:11px;background:var(--bg)}
.masst-msg{display:flex;gap:8px;max-width:86%}
.masst-msg.user{align-self:flex-end;flex-direction:row-reverse}
.masst-av{width:28px;height:28px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.masst-b{background:var(--paper);border:1px solid var(--rule);padding:9px 12px;font-size:12.5px;color:var(--ink-2);line-height:1.75}
.masst-msg.user .masst-b{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.masst-card{border:1px solid var(--rule);background:var(--paper)}
.masst-ct{display:flex;align-items:center;gap:7px;padding:8px 11px;border-bottom:1px solid var(--rule-soft);font-size:11px;font-weight:600;font-family:var(--mono)}
.masst-li{display:flex;align-items:center;gap:8px;padding:9px 11px;font-size:12px;color:var(--ink-2);border-bottom:1px solid var(--rule-soft)}
.masst-li:last-child{border-bottom:none}
.masst-li.read{color:var(--ink-4)}
.masst-li .d{width:7px;height:7px;background:var(--accent);flex:0 0 auto}
.masst-li .d.warn{background:var(--warn)}
.masst-li .mono{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-inline-start:auto}
.masst-input{display:flex;align-items:center;gap:8px;padding:11px 13px;border-top:1px solid var(--rule);background:var(--paper)}
.masst-input input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:10px;font-size:12.5px;outline:none;font-family:var(--sans)}

.mfilt-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:0 12px 12px}
.mfilt-opt{display:flex;align-items:center;gap:8px;padding:13px 10px;border:1px solid var(--rule);background:var(--paper);font-size:12px;color:var(--ink-2)}
.mfilt-opt.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.mfilt-opt .i{flex:0 0 auto}

.mcx-menu{border:1px solid var(--ink);background:var(--paper);margin-bottom:12px}
.mcxd-act{display:flex;align-items:center;gap:9px;padding:12px;font-size:12.5px;color:var(--ink-2);border-bottom:1px solid var(--rule-soft)}
.mcxd-act:last-child{border-bottom:none}
.mcxd-act.warn{color:var(--warn)}
.mcxd-act .i{flex:0 0 auto}
.mcxd-dim{margin-inline-start:auto;font-family:var(--mono);font-size:8.5px;color:var(--ink-4)}
.mcxd-info{padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.mcxd-info .mono{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block}
.mcxd-info b{font-size:11.5px;font-family:var(--mono);margin-top:3px;display:block}
.mcxd-rrow{display:flex;align-items:center;gap:9px;font-size:12px;padding:10px 12px;border-bottom:1px solid var(--rule-soft)}
.mcxd-rrow:last-child{border-bottom:none}
.mcxd-rrow .mcx-av{width:24px;height:24px;font-size:9px}
.mcxd-rrow .mono{margin-inline-start:auto;font-size:9px;color:var(--ink-4)}

.mcx-upload{display:flex;align-items:center;gap:11px;border:1px solid var(--rule);background:var(--paper);padding:11px}
.mcx-upthumb{width:54px;height:54px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.mcx-upx{flex:1;min-width:0}
.mcx-voice{display:flex;align-items:center;gap:10px;border:1px solid var(--rule);background:var(--paper);padding:11px 12px}
.mcv-rec{display:flex;align-items:center;gap:6px;font-family:var(--mono);font-size:10px;color:var(--warn);flex:0 0 auto}
.mcv-dot{width:8px;height:8px;border-radius:50%;background:var(--warn)}
.mcv-wave{flex:1;display:flex;align-items:center;gap:3px;height:24px}
.mcv-wave i{flex:1;background:var(--rule-strong)}
.mcv-wave i:nth-child(odd){height:55%}.mcv-wave i:nth-child(even){height:95%}
.mcv-t{font-size:11px;color:var(--ink-2);flex:0 0 auto}
.mcx-vacts{display:flex;gap:7px;margin-top:8px}
.mcv-btn{flex:1;height:42px;border:1px solid var(--rule);background:var(--paper);display:flex;align-items:center;justify-content:center;gap:5px;font-family:var(--sans);font-size:11.5px;color:var(--ink-2)}
.mcv-btn .i{width:14px;height:14px}
.mcv-btn.send{background:var(--ink);color:var(--paper);border-color:var(--ink)}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'screen'=>'<div class="page-h"><h1>مودال‌ها و پنل‌های گفتگو</h1>'
  .'<div class="sub">پروتوتایپ — §۵.۱۱.۴ · نظرسنجی و دستیار میزیتو</div>'.$mt.'</div>'
  .'<div data-tabscope>'
  .$pDirect.$pGroup.$pChannel.$pGsettings.$pMention.$pPollNew.$pPollCard.$pPollResults
  .$pAssistant.$pMsgFilter.$pMsgDetail.$pToolbar
  .'</div>',
'drawers'=>$drawers,
];
