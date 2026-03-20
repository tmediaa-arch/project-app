<?php
/* Authentication & onboarding — desktop. Shell-less ("bare") centered auth cards.
   One file holds the whole auth flow; a prototype navigator strip switches screens. */

if(!function_exists('af')){
function af($label,$o=[]){
  $req = !empty($o['req']) ? ' <span class="req">*</span>' : '';
  $pfx = isset($o['pfx']) ? '<span class="pfx">'.$o['pfx'].'</span>' : '';
  $type = $o['type'] ?? 'text';
  $eye = $type==='password' ? '<span class="eye" data-toggle>'.ic('eye',15).'</span>' : '';
  $val = isset($o['val']) ? ' value="'.$o['val'].'"' : '';
  $ph  = isset($o['ph'])  ? ' placeholder="'.$o['ph'].'"' : '';
  $hint= isset($o['hint'])? '<div class="fhint">'.$o['hint'].'</div>' : '';
  return '<div class="afield"><label>'.$label.$req.'</label>'
    .'<div class="ainput">'.$pfx.'<input type="'.$type.'"'.$val.$ph.'>'.$eye.'</div>'.$hint.'</div>';
}}
if(!function_exists('aotp')){
function aotp($f=''){
  $h='<div class="otp">';
  for($i=0;$i<6;$i++){ $v=($f!==''&&isset($f[$i]))?' value="'.$f[$i].'"':''; $h.='<input maxlength="1" inputmode="numeric"'.$v.'>'; }
  return $h.'</div>';
}}
if(!function_exists('astep')){
function astep($total,$cur){
  $h='<div class="astep">';
  for($i=1;$i<=$total;$i++){ $c=$i<$cur?' done':($i==$cur?' on':''); $h.='<span class="sd'.$c.'"></span>'; }
  return $h.'</div>';
}}
if(!function_exists('abrand')){
function abrand($pre){
  return '<div class="abrand"><div class="lg"></div><div class="nm">میزیتو<span class="lt">MZ</span></div>'
    .'<span class="pre">'.$pre.'</span></div>';
}}

/* ── prototype navigator ── */
$tabs = [
  ['login','ورود'],
  ['v2fa','تأیید دومرحله‌ای'],
  ['fp1','بازیابی · شماره'],
  ['fp2','بازیابی · کد'],
  ['fp3','بازیابی · رمز نو'],
  ['rg1','ثبت‌نام · شماره'],
  ['rg2','ثبت‌نام · کد'],
  ['rg3','ثبت‌نام · پروفایل'],
  ['rg4','ثبت‌نام · دعوت همکار'],
  ['rginv','ثبت‌نام با دعوت‌نامه'],
  ['accept','مودال پذیرش دعوت'],
];
$pb='<div class="proto-bar" data-tabset><span class="pb-lab"><span class="dt"></span>پروتوتایپ · احراز هویت</span>';
foreach($tabs as $i=>$t){ $pb.='<div class="pb-tab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$t[1].'</div>'; }
$pb.='</div>';

/* ── panels ── */

/* login */
$pLogin='<div data-panel="login" class="on"><div class="acard">'
  .abrand('ورود')
  .'<div class="acard-h"><h2>ورود به میزیتو</h2><p>با شمارهٔ همراه و رمز عبور وارد میزکار خود شوید.</p></div>'
  .'<div class="acard-b">'
  .af('شماره همراه',['req'=>1,'pfx'=>'+۹۸','ph'=>'۹۱۲ ۱۱۱ ۲۲۳۳','val'=>'۹۱۲ ۱۱۱ ۲۲۳۳'])
  .af('کلمهٔ عبور',['req'=>1,'type'=>'password','val'=>'••••••••••'])
  .'<div style="display:flex;align-items:center;justify-content:space-between;margin:4px 0 16px">'
  .'<label class="acheck on" data-toggle><span class="cb"></span>مرا به خاطر بسپار</label>'
  .'<a data-goto="fp1" style="font-size:12px;color:var(--accent-ink);font-weight:500;cursor:pointer">کلمهٔ عبور را فراموش کرده‌ام؟</a>'
  .'</div>'
  .'<button class="abtn">'.ic('logout',14).'ورود به میزکار</button>'
  .'</div>'
  .'<div class="acard-f">حساب کاربری ندارید؟<a data-goto="rg1">ساخت حساب جدید</a></div>'
  .'</div></div>';

/* 2fa */
$p2fa='<div data-panel="v2fa"><div class="acard">'
  .abrand('امنیت')
  .'<div class="acard-h"><h2>تأیید دومرحله‌ای</h2><p>برای این حساب ورود دومرحله‌ای فعال است. کد یک‌بارمصرف پیامک‌شده را وارد کنید.</p></div>'
  .'<div class="acard-b">'
  .'<div class="anotice">'.ic('check',14).'<div>رمز عبور تأیید شد. کد ۶ رقمی به شمارهٔ <b>۰۹۱۲•••۲۲۳۳</b> پیامک شد.</div></div>'
  .'<div style="height:14px"></div>'
  .'<div class="afield"><label>کد تأیید <span class="req">*</span></label>'.aotp('').'</div>'
  .'<div class="acountdown"><span>اعتبار کد: <span class="cd">۰۱:۳۸</span></span><a class="dim">درخواست مجدد کد</a></div>'
  .'<div style="height:16px"></div>'
  .'<button class="abtn">'.ic('shield',14).'ورود به داشبورد</button>'
  .'</div>'
  .'<div class="acard-f"><a data-goto="login">'.ic('back',11).'بازگشت به صفحهٔ ورود</a></div>'
  .'</div></div>';

/* forgot password — step 1 */
$pFp1='<div data-panel="fp1"><div class="acard">'
  .abrand('بازیابی رمز')
  .astep(3,1)
  .'<div class="acard-h"><h2>بازیابی کلمهٔ عبور</h2><p>شمارهٔ همراه حساب خود را وارد کنید تا کد بازیابی برایتان پیامک شود.</p></div>'
  .'<div class="acard-b">'
  .af('شماره همراه',['req'=>1,'pfx'=>'+۹۸','ph'=>'۹۱۲ ۱۱۱ ۲۲۳۳','hint'=>'شماره باید متعلق به حسابی ثبت‌شده باشد.'])
  .'<div style="height:6px"></div>'
  .'<button class="abtn" data-goto="fp2">'.ic('mail',14).'درخواست کد بازیابی</button>'
  .'</div>'
  .'<div class="acard-f"><a data-goto="login">'.ic('back',11).'بازگشت به صفحهٔ ورود</a></div>'
  .'</div></div>';

/* forgot password — step 2 */
$pFp2='<div data-panel="fp2"><div class="acard">'
  .abrand('بازیابی رمز')
  .astep(3,2)
  .'<div class="acard-h"><h2>تأیید شمارهٔ همراه</h2><p>کد بازیابی پیامک‌شده را وارد کنید.</p></div>'
  .'<div class="acard-b">'
  .'<div class="anotice">'.ic('mail',14).'<div>کد بازیابی به شمارهٔ <b>۰۹۱۲•••۲۲۳۳</b> ارسال شد.</div></div>'
  .'<div style="height:14px"></div>'
  .'<div class="afield"><label>کد بازیابی <span class="req">*</span></label>'.aotp('').'</div>'
  .'<div class="acountdown"><span>اعتبار کد: <span class="cd">۰۲:۰۰</span></span><a class="dim">درخواست مجدد کد</a></div>'
  .'<div style="height:16px"></div>'
  .'<button class="abtn" data-goto="fp3">تأیید کد</button>'
  .'</div>'
  .'<div class="acard-f"><a data-goto="fp1">'.ic('back',11).'مرحلهٔ قبل</a></div>'
  .'</div></div>';

/* forgot password — step 3 */
$pFp3='<div data-panel="fp3"><div class="acard">'
  .abrand('بازیابی رمز')
  .astep(3,3)
  .'<div class="acard-h"><h2>تعیین رمز عبور جدید</h2><p>رمز عبور تازه‌ای برای حساب خود انتخاب کنید.</p></div>'
  .'<div class="acard-b">'
  .af('رمز عبور جدید',['req'=>1,'type'=>'password','hint'=>'حداقل ۸ نویسه شامل حرف و عدد.'])
  .af('تکرار رمز عبور جدید',['req'=>1,'type'=>'password'])
  .'<div style="height:6px"></div>'
  .'<button class="abtn" data-goto="login">'.ic('check',14).'ثبت رمز جدید</button>'
  .'</div>'
  .'<div class="acard-f">پس از ثبت، با رمز جدید وارد شوید.</div>'
  .'</div></div>';

/* register — step 1 */
$pRg1='<div data-panel="rg1"><div class="acard">'
  .abrand('ثبت‌نام')
  .astep(4,1)
  .'<div class="acard-h"><h2>ساخت حساب کاربری</h2><p>برای آغاز ثبت‌نام، شمارهٔ همراه خود را وارد کنید.</p></div>'
  .'<div class="acard-b">'
  .af('شماره همراه',['req'=>1,'pfx'=>'+۹۸','ph'=>'۹۱۲ ۱۱۱ ۲۲۳۳','hint'=>'این شماره نباید قبلاً ثبت‌نام شده باشد.'])
  .'<div style="height:6px"></div>'
  .'<button class="abtn" data-goto="rg2">'.ic('mail',14).'درخواست کد فعال‌سازی</button>'
  .'</div>'
  .'<div class="acard-f">قبلاً ثبت‌نام کرده‌اید؟<a data-goto="login">ورود به حساب</a></div>'
  .'</div></div>';

/* register — step 2 */
$pRg2='<div data-panel="rg2"><div class="acard">'
  .abrand('ثبت‌نام')
  .astep(4,2)
  .'<div class="acard-h"><h2>بررسی کد فعال‌سازی</h2><p>کد پیامک‌شده را برای تأیید شمارهٔ همراه وارد کنید.</p></div>'
  .'<div class="acard-b">'
  .'<div class="anotice">'.ic('mail',14).'<div>کد فعال‌سازی به شمارهٔ <b>۰۹۱۲•••۲۲۳۳</b> ارسال شد.</div></div>'
  .'<div style="height:14px"></div>'
  .'<div class="afield"><label>کد فعال‌سازی <span class="req">*</span></label>'.aotp('').'</div>'
  .'<div class="acountdown"><span>اعتبار کد: <span class="cd">۰۱:۴۵</span></span><a class="dim">درخواست مجدد</a></div>'
  .'<div style="height:16px"></div>'
  .'<button class="abtn" data-goto="rg3">بررسی کد فعال‌سازی</button>'
  .'</div>'
  .'<div class="acard-f"><a data-goto="rg1">'.ic('back',11).'اصلاح شمارهٔ همراه</a></div>'
  .'</div></div>';

/* register — step 3 */
$pRg3='<div data-panel="rg3"><div class="acard wide">'
  .abrand('ثبت‌نام')
  .astep(4,3)
  .'<div class="acard-h"><h2>تکمیل اطلاعات و ساخت میزکار</h2><p>پروفایل خود را کامل کنید؛ هم‌زمان نخستین میزکار (تیم/شرکت) شما ساخته می‌شود.</p></div>'
  .'<div class="acard-b">'
  .'<div class="agroup">'.ic('person',12).'اطلاعات شخصی</div>'
  .'<div class="afgrid">'.af('نام',['req'=>1,'ph'=>'نیما']).af('نام خانوادگی',['req'=>1,'ph'=>'کاظمی']).'</div>'
  .'<div class="agroup">'.ic('workspace',12).'میزکار</div>'
  .af('نام تیم یا شرکت',['req'=>1,'ph'=>'آژانس تجریش','hint'=>'این نام به‌عنوان میزکار شما در میزیتو ثبت می‌شود.'])
  .'<div class="agroup">'.ic('shield',12).'امنیت</div>'
  .'<div class="afgrid">'.af('کلمهٔ عبور',['req'=>1,'type'=>'password']).af('تکرار کلمهٔ عبور',['req'=>1,'type'=>'password']).'</div>'
  .'<div style="height:8px"></div>'
  .'<button class="abtn" data-goto="rg4">'.ic('check',14).'تأیید و ادامه</button>'
  .'</div>'
  .'<div class="acard-f">با ادامه، <a>قوانین استفاده</a> و <a>حریم خصوصی</a> را می‌پذیرید.</div>'
  .'</div></div>';

/* register — step 4 */
$pRg4='<div data-panel="rg4"><div class="acard">'
  .abrand('ثبت‌نام')
  .astep(4,4)
  .'<div class="acard-h"><h2>دعوت همکاران</h2><p>میزکار «آژانس تجریش» آمادهٔ کار است. همکاران خود را دعوت کنید — این مرحله اختیاری است.</p></div>'
  .'<div class="acard-b">'
  .'<div class="agroup">'.ic('users',12).'فهرست دعوت<span class="agroup-c">پلن پیشرفته · تا ۲۵ عضو</span></div>'
  .'<div id="inv-box">'
  .'<div class="invrow repeat"><input class="iname" placeholder="نام همکار"><input class="iphone" placeholder="شماره همراه" value="۰۹۱۲۳۳۳۴۴۵۵"><button class="del" data-rmrow title="حذف">'.ic('trash',13).'</button></div>'
  .'<div class="invrow repeat"><input class="iname" placeholder="نام همکار"><input class="iphone" placeholder="شماره همراه"><button class="del" data-rmrow title="حذف">'.ic('trash',13).'</button></div>'
  .'</div>'
  .'<div class="addinv" data-addrow="inv-box">'.ic('plus',12).'افزودن همکار دیگر</div>'
  .'<div style="height:10px"></div>'
  .'<button class="abtn" data-href="onboarding.html">'.ic('logout',14).'ورود به میزیتو و ارسال دعوت‌ها</button>'
  .'<div style="height:8px"></div>'
  .'<button class="abtn ghost" data-href="onboarding.html">بعداً همکارانم را معرفی می‌کنم</button>'
  .'</div>'
  .'<div class="acard-f">برای هر همکار یک پیامک دعوت ارسال می‌شود.</div>'
  .'</div></div>';

/* register by invitation */
$pRgInv='<div data-panel="rginv"><div class="acard">'
  .abrand('دعوت‌نامه')
  .'<div class="acard-h"><h2>پیوستن به تیم</h2><p>شما از طریق پیوند دعوت به یک میزکار دعوت شده‌اید. فقط اطلاعات شخصی و رمز خود را وارد کنید.</p></div>'
  .'<div class="acard-b">'
  .'<div class="teamdest"><span class="tdi">'.ic('workspace',18).'</span><div><b>آژانس تجریش</b><span>دعوت‌کننده: مریم احمدی · نقش: عضو عادی</span></div></div>'
  .'<div class="afgrid">'.af('نام',['req'=>1,'ph'=>'نام کوچک']).af('نام خانوادگی',['req'=>1,'ph'=>'نام خانوادگی']).'</div>'
  .'<div class="afgrid">'.af('کلمهٔ عبور',['req'=>1,'type'=>'password']).af('تکرار کلمهٔ عبور',['req'=>1,'type'=>'password']).'</div>'
  .'<div style="height:8px"></div>'
  .'<button class="abtn" data-goto="accept">'.ic('check',14).'ساخت حساب و ورود به میزکار</button>'
  .'</div>'
  .'<div class="acard-f">شمارهٔ همراه و تیم مقصد از پیوند دعوت تعیین شده‌اند.</div>'
  .'</div></div>';

/* accept invitation modal */
$pAccept='<div data-panel="accept"><div class="modal-wrap">'
  .'<div class="acard modalcard">'
  .'<div class="abrand"><div class="lg"></div><div class="nm">میزیتو<span class="lt">MZ</span></div><span class="pre">مودال</span></div>'
  .'<div class="acard-b" style="text-align:center;padding:26px 22px">'
  .'<div class="acceptav">'.ic('workspace',26).'</div>'
  .'<h2 style="font-size:18px;font-weight:600;margin-top:14px">دعوت به تیم</h2>'
  .'<p style="font-size:13px;color:var(--ink-2);line-height:1.8;margin-top:8px">میزکار <b>«آژانس تجریش»</b> شما را به تیم خود دعوت کرده است. با پذیرفتن دعوت، به‌عنوان <span class="rolepill">عضو عادی</span> به این تیم می‌پیوندید.</p>'
  .'</div>'
  .'<div class="modalfoot">'
  .'<button class="abtn ghost" style="flex:1">رد کردن</button>'
  .'<button class="abtn" data-href="onboarding.html" style="flex:2">'.ic('check',14).'پذیرفتن و پیوستن</button>'
  .'</div>'
  .'</div></div></div>';

$P['auth'] = [
'title'=>'احراز هویت و شروع کار',
'label'=>'A.01 Authentication',
'bare'=>true,
'css'=>'
.auth-root{height:100vh;display:flex;flex-direction:column;background:var(--bg)}
.proto-bar{flex:0 0 auto;display:flex;align-items:center;background:#000;color:oklch(0.98 0.005 80);
  padding:0 14px;height:46px;overflow-x:auto;white-space:nowrap}
.proto-bar::-webkit-scrollbar{height:0}
.pb-lab{font-family:var(--mono);font-size:10px;letter-spacing:.07em;text-transform:uppercase;
  color:oklch(0.60 0.010 80);padding-inline-end:16px;display:flex;align-items:center;gap:8px;flex:0 0 auto}
.pb-lab .dt{width:7px;height:7px;background:var(--accent);flex:0 0 auto}
.pb-tab{padding:0 13px;height:46px;display:flex;align-items:center;font-size:12.5px;flex:0 0 auto;
  color:oklch(0.70 0.008 80);border-bottom:2px solid transparent;cursor:pointer}
.pb-tab:hover{color:#fff}
.pb-tab.on{color:#fff;border-bottom-color:var(--accent);font-weight:500}

.auth-stage{flex:1;min-height:0;overflow-y:auto;display:grid;place-items:center;padding:40px 24px;
  background-color:var(--paper-sunk);
  background-image:linear-gradient(var(--rule-soft) 1px,transparent 1px),linear-gradient(90deg,var(--rule-soft) 1px,transparent 1px);
  background-size:30px 30px}

.acard{width:392px;background:var(--paper);border:1px solid var(--ink);
  box-shadow:0 30px 80px -28px rgba(0,0,0,.34);display:flex;flex-direction:column}
.acard.wide{width:564px}
.abrand{display:flex;align-items:center;gap:10px;padding:17px 22px;border-bottom:1px solid var(--rule);flex:0 0 auto}
.abrand .lg{width:26px;height:26px;background:var(--ink);position:relative;flex:0 0 auto}
.abrand .lg::after{content:"";position:absolute;inset:5px;background:var(--paper)}
.abrand .nm{font-weight:600;font-size:16px}
.abrand .nm .lt{font-family:var(--mono);font-size:10.5px;color:var(--ink-4);margin-inline-start:6px;letter-spacing:.05em}
.abrand .pre{margin-inline-start:auto;font-family:var(--mono);font-size:9px;text-transform:uppercase;
  letter-spacing:.06em;color:var(--ink-3);border:1px solid var(--rule);padding:3px 8px}

.acard-h{padding:18px 22px 0}
.acard-h h2{font-size:19px;font-weight:600;letter-spacing:-.01em;line-height:1.35}
.acard-h p{font-size:12.5px;color:var(--ink-3);margin-top:6px;line-height:1.75}

.astep{display:flex;gap:6px;padding:16px 22px 0}
.astep .sd{flex:1;height:3px;background:var(--rule)}
.astep .sd.on{background:var(--accent)}
.astep .sd.done{background:var(--ink)}

.acard-b{padding:18px 22px}
.agroup{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  display:flex;align-items:center;gap:7px;margin:4px 0 11px;padding-bottom:7px;border-bottom:1px solid var(--rule-soft)}
.agroup:not(:first-child){margin-top:18px}
.agroup svg{color:var(--ink-4)}
.agroup-c{margin-inline-start:auto;color:var(--ink-4);text-transform:none}

.afield{margin-bottom:14px}
.afield:last-child{margin-bottom:0}
.afield label{display:block;font-family:var(--mono);font-size:9.5px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.afield label .req{color:var(--warn)}
.ainput{display:flex;align-items:stretch;border:1px solid var(--rule);background:var(--paper-2)}
.ainput:focus-within{border-color:var(--ink)}
.ainput input{flex:1;min-width:0;border:none;background:transparent;outline:none;padding:10px 11px;
  font-size:13.5px;font-family:var(--sans);color:var(--ink)}
.ainput .pfx{padding:0 11px;font-family:var(--mono);font-size:12px;color:var(--ink-3);
  border-inline-end:1px solid var(--rule);display:flex;align-items:center;background:var(--paper-sunk)}
.ainput .eye{width:36px;display:grid;place-items:center;color:var(--ink-3);cursor:pointer;
  border-inline-start:1px solid var(--rule)}
.ainput .eye.on{color:var(--ink);background:var(--paper-sunk)}
.afield .fhint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:5px;line-height:1.6}
.afgrid{display:grid;grid-template-columns:1fr 1fr;gap:13px}

.otp{display:flex;gap:8px;direction:ltr}
.otp input{flex:1;width:0;height:52px;border:1px solid var(--rule);background:var(--paper-2);text-align:center;
  font-family:var(--mono);font-size:21px;color:var(--ink);outline:none}
.otp input:focus{border-color:var(--ink);background:var(--paper)}

.acheck{display:inline-flex;align-items:center;gap:8px;font-size:12.5px;color:var(--ink-2);cursor:pointer;user-select:none}
.acheck .cb{width:17px;height:17px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.acheck.on .cb{background:var(--ink);border-color:var(--ink)}
.acheck.on .cb::after{content:"";position:absolute;inset-inline-start:4.5px;top:1px;width:4px;height:8px;
  border:solid #fff;border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}

.abtn{width:100%;height:43px;background:var(--ink);color:var(--paper);border:1px solid var(--ink);
  font-family:var(--sans);font-size:13.5px;font-weight:500;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:7px}
.abtn:hover{background:var(--accent);border-color:var(--accent)}
.abtn.ghost{background:var(--paper);color:var(--ink);border-color:var(--rule-strong)}
.abtn.ghost:hover{background:var(--paper-2);border-color:var(--ink-3);color:var(--ink)}

.acard-f{padding:14px 22px;border-top:1px solid var(--rule);background:var(--paper-2);
  display:flex;align-items:center;justify-content:center;gap:6px;font-size:12px;color:var(--ink-3);
  flex-wrap:wrap;flex:0 0 auto}
.acard-f a{color:var(--accent-ink);font-weight:500;cursor:pointer;display:inline-flex;align-items:center;gap:4px}
.acard-f a:hover{text-decoration:underline}

.acountdown{display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--ink-3)}
.acountdown .cd{font-family:var(--mono);color:var(--ink)}
.acountdown a{color:var(--ink-4);cursor:default}

.anotice{display:flex;gap:9px;padding:10px 12px;background:var(--accent-soft);
  border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:12px;color:var(--accent-ink);line-height:1.7}
.anotice svg{flex:0 0 auto;margin-top:2px;color:var(--accent-ink)}
.anotice b{font-family:var(--mono);font-weight:500}

.invrow{display:flex;gap:8px;margin-bottom:9px}
.invrow input{flex:1;min-width:0;border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px;
  font-size:13px;outline:none;font-family:var(--sans)}
.invrow input:focus{border-color:var(--ink)}
.invrow .iphone{flex:0 0 150px;font-family:var(--mono);font-size:11.5px}
.invrow .del{width:40px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;
  color:var(--ink-3);cursor:pointer;flex:0 0 auto}
.invrow .del:hover{color:var(--warn);border-color:var(--warn)}
.addinv{display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--accent-ink);
  cursor:pointer;padding:7px 2px;font-weight:500}
.addinv:hover{text-decoration:underline}

.teamdest{display:flex;align-items:center;gap:11px;padding:12px;border:1px solid var(--rule);
  background:var(--paper-2);margin-bottom:16px}
.teamdest .tdi{width:40px;height:40px;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;flex:0 0 auto}
.teamdest b{font-size:13.5px;font-weight:600;display:block}
.teamdest span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}

.modal-wrap{width:100%;display:grid;place-items:center}
.modalcard{width:392px}
.acceptav{width:62px;height:62px;margin:0 auto;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;border:1px solid color-mix(in oklch,var(--accent),transparent 72%)}
.rolepill{font-family:var(--mono);font-size:10px;background:var(--paper-sunk);border:1px solid var(--rule);
  padding:1px 7px;color:var(--ink-2);white-space:nowrap}
.modalfoot{display:flex;gap:9px;padding:14px 22px;border-top:1px solid var(--rule);background:var(--paper-2);flex:0 0 auto}
',
'main'=>'<div class="auth-root">'.$pb
  .'<div class="auth-stage" data-tabscope>'
  .$pLogin.$p2fa.$pFp1.$pFp2.$pFp3.$pRg1.$pRg2.$pRg3.$pRg4.$pRgInv.$pAccept
  .'</div></div>',
];
