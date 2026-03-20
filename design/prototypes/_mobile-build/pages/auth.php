<?php
/* Authentication & onboarding — mobile. Faithful port of the desktop auth flow:
   every screen present, full-width phone cards, sharp desktop-matching style. */

if(!function_exists('maf')){
function maf($label,$o=[]){
  $req = !empty($o['req']) ? ' <i class="req">*</i>' : '';
  $pfx = isset($o['pfx']) ? '<span class="pfx">'.$o['pfx'].'</span>' : '';
  $type = $o['type'] ?? 'text';
  $eye = $type==='password' ? '<span class="eye" data-toggle>'.ic('eye',16).'</span>' : '';
  $val = isset($o['val']) ? ' value="'.$o['val'].'"' : '';
  $ph  = isset($o['ph'])  ? ' placeholder="'.$o['ph'].'"' : '';
  $hint= isset($o['hint'])? '<div class="fhint">'.$o['hint'].'</div>' : '';
  return '<div class="mfield"><label>'.$label.$req.'</label>'
    .'<div class="minput">'.$pfx.'<input type="'.$type.'"'.$val.$ph.'>'.$eye.'</div>'.$hint.'</div>';
}}
if(!function_exists('maotp')){
function maotp(){
  $h='<div class="motp">';
  for($i=0;$i<6;$i++){ $h.='<input maxlength="1" inputmode="numeric">'; }
  return $h.'</div>';
}}
if(!function_exists('mastep')){
function mastep($total,$cur){
  $h='<div class="mastep">';
  for($i=1;$i<=$total;$i++){ $c=$i<$cur?' done':($i==$cur?' on':''); $h.='<span class="sd'.$c.'"></span>'; }
  return $h.'</div>';
}}
if(!function_exists('mbrand')){
function mbrand($pre){
  return '<div class="mbrand"><div class="lg"></div><div class="nm">میزیتو<span class="lt">MZ</span></div>'
    .'<span class="pre">'.$pre.'</span></div>';
}}

/* prototype navigator */
$tabs = [
  ['login','ورود'],['v2fa','تأیید دومرحله‌ای'],
  ['fp1','بازیابی · شماره'],['fp2','بازیابی · کد'],['fp3','بازیابی · رمز نو'],
  ['rg1','ثبت‌نام · شماره'],['rg2','ثبت‌نام · کد'],['rg3','ثبت‌نام · پروفایل'],
  ['rg4','ثبت‌نام · دعوت همکار'],['rginv','ثبت‌نام با دعوت‌نامه'],['accept','مودال پذیرش دعوت'],
];
$pb='<div class="proto-m" data-tabset><span class="pm-lab"><span class="dt"></span>پروتوتایپ</span>';
foreach($tabs as $i=>$t){ $pb.='<div class="pm-tab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$t[1].'</div>'; }
$pb.='</div>';

/* ── panels ── */

$pLogin='<div data-panel="login" class="on"><div class="mauth">'
  .mbrand('ورود')
  .'<div class="mahead"><h2>ورود به میزیتو</h2><p>با شمارهٔ همراه و رمز عبور وارد میزکار خود شوید.</p></div>'
  .'<div class="mabody">'
  .maf('شماره همراه',['req'=>1,'pfx'=>'+۹۸','val'=>'۹۱۲ ۱۱۱ ۲۲۳۳'])
  .maf('کلمهٔ عبور',['req'=>1,'type'=>'password','val'=>'••••••••••'])
  .'<label class="mcheck on" data-toggle><span class="cb"></span>مرا به خاطر بسپار</label>'
  .'<button class="mbtn">'.ic('logout',15).'ورود به میزکار</button>'
  .'<a class="mlink" data-goto="fp1">کلمهٔ عبور را فراموش کرده‌ام؟</a>'
  .'</div>'
  .'<div class="mafoot">حساب کاربری ندارید؟<a data-goto="rg1">ساخت حساب جدید</a></div>'
  .'</div></div>';

$p2fa='<div data-panel="v2fa"><div class="mauth">'
  .mbrand('امنیت')
  .'<div class="mahead"><h2>تأیید دومرحله‌ای</h2><p>برای این حساب ورود دومرحله‌ای فعال است.</p></div>'
  .'<div class="mabody">'
  .'<div class="mnotice">'.ic('check',15).'<div>رمز عبور تأیید شد. کد ۶ رقمی به شمارهٔ <b>۰۹۱۲•••۲۲۳۳</b> پیامک شد.</div></div>'
  .'<div class="mfield"><label>کد تأیید <i class="req">*</i></label>'.maotp().'</div>'
  .'<div class="mcount"><span>اعتبار کد: <b>۰۱:۳۸</b></span><a class="dim">درخواست مجدد کد</a></div>'
  .'<button class="mbtn">ورود به داشبورد</button>'
  .'<a class="mlink" data-goto="login">'.ic('back',13).'بازگشت به صفحهٔ ورود</a>'
  .'</div>'
  .'</div></div>';

$pFp1='<div data-panel="fp1"><div class="mauth">'
  .mbrand('بازیابی رمز')
  .mastep(3,1)
  .'<div class="mahead"><h2>بازیابی کلمهٔ عبور</h2><p>شمارهٔ همراه حساب خود را وارد کنید تا کد بازیابی پیامک شود.</p></div>'
  .'<div class="mabody">'
  .maf('شماره همراه',['req'=>1,'pfx'=>'+۹۸','ph'=>'۹۱۲ ۱۱۱ ۲۲۳۳','hint'=>'شماره باید متعلق به حسابی ثبت‌شده باشد.'])
  .'<button class="mbtn" data-goto="fp2">درخواست کد بازیابی</button>'
  .'<a class="mlink" data-goto="login">'.ic('back',13).'بازگشت به صفحهٔ ورود</a>'
  .'</div>'
  .'</div></div>';

$pFp2='<div data-panel="fp2"><div class="mauth">'
  .mbrand('بازیابی رمز')
  .mastep(3,2)
  .'<div class="mahead"><h2>تأیید شمارهٔ همراه</h2><p>کد بازیابی پیامک‌شده را وارد کنید.</p></div>'
  .'<div class="mabody">'
  .'<div class="mnotice">'.ic('letters',15).'<div>کد بازیابی به شمارهٔ <b>۰۹۱۲•••۲۲۳۳</b> ارسال شد.</div></div>'
  .'<div class="mfield"><label>کد بازیابی <i class="req">*</i></label>'.maotp().'</div>'
  .'<div class="mcount"><span>اعتبار کد: <b>۰۲:۰۰</b></span><a class="dim">درخواست مجدد کد</a></div>'
  .'<button class="mbtn" data-goto="fp3">تأیید کد</button>'
  .'<a class="mlink" data-goto="fp1">'.ic('back',13).'مرحلهٔ قبل</a>'
  .'</div>'
  .'</div></div>';

$pFp3='<div data-panel="fp3"><div class="mauth">'
  .mbrand('بازیابی رمز')
  .mastep(3,3)
  .'<div class="mahead"><h2>تعیین رمز عبور جدید</h2><p>رمز عبور تازه‌ای برای حساب خود انتخاب کنید.</p></div>'
  .'<div class="mabody">'
  .maf('رمز عبور جدید',['req'=>1,'type'=>'password','hint'=>'حداقل ۸ نویسه شامل حرف و عدد.'])
  .maf('تکرار رمز عبور جدید',['req'=>1,'type'=>'password'])
  .'<button class="mbtn" data-goto="login">'.ic('check',15).'ثبت رمز جدید</button>'
  .'</div>'
  .'<div class="mafoot">پس از ثبت، با رمز جدید وارد شوید.</div>'
  .'</div></div>';

$pRg1='<div data-panel="rg1"><div class="mauth">'
  .mbrand('ثبت‌نام')
  .mastep(4,1)
  .'<div class="mahead"><h2>ساخت حساب کاربری</h2><p>برای آغاز ثبت‌نام، شمارهٔ همراه خود را وارد کنید.</p></div>'
  .'<div class="mabody">'
  .maf('شماره همراه',['req'=>1,'pfx'=>'+۹۸','ph'=>'۹۱۲ ۱۱۱ ۲۲۳۳','hint'=>'این شماره نباید قبلاً ثبت‌نام شده باشد.'])
  .'<button class="mbtn" data-goto="rg2">درخواست کد فعال‌سازی</button>'
  .'</div>'
  .'<div class="mafoot">قبلاً ثبت‌نام کرده‌اید؟<a data-goto="login">ورود به حساب</a></div>'
  .'</div></div>';

$pRg2='<div data-panel="rg2"><div class="mauth">'
  .mbrand('ثبت‌نام')
  .mastep(4,2)
  .'<div class="mahead"><h2>بررسی کد فعال‌سازی</h2><p>کد پیامک‌شده را برای تأیید شماره وارد کنید.</p></div>'
  .'<div class="mabody">'
  .'<div class="mnotice">'.ic('letters',15).'<div>کد فعال‌سازی به شمارهٔ <b>۰۹۱۲•••۲۲۳۳</b> ارسال شد.</div></div>'
  .'<div class="mfield"><label>کد فعال‌سازی <i class="req">*</i></label>'.maotp().'</div>'
  .'<div class="mcount"><span>اعتبار کد: <b>۰۱:۴۵</b></span><a class="dim">درخواست مجدد</a></div>'
  .'<button class="mbtn" data-goto="rg3">بررسی کد فعال‌سازی</button>'
  .'<a class="mlink" data-goto="rg1">'.ic('back',13).'اصلاح شمارهٔ همراه</a>'
  .'</div>'
  .'</div></div>';

$pRg3='<div data-panel="rg3"><div class="mauth">'
  .mbrand('ثبت‌نام')
  .mastep(4,3)
  .'<div class="mahead"><h2>تکمیل اطلاعات و ساخت میزکار</h2><p>پروفایل خود را کامل کنید؛ هم‌زمان نخستین میزکار شما ساخته می‌شود.</p></div>'
  .'<div class="mabody">'
  .'<div class="mgroup">'.ic('person',13).'اطلاعات شخصی</div>'
  .'<div class="mfgrid">'.maf('نام',['req'=>1,'ph'=>'نیما']).maf('نام خانوادگی',['req'=>1,'ph'=>'کاظمی']).'</div>'
  .'<div class="mgroup">'.ic('workspace',13).'میزکار</div>'
  .maf('نام تیم یا شرکت',['req'=>1,'ph'=>'آژانس تجریش','hint'=>'این نام به‌عنوان میزکار شما ثبت می‌شود.'])
  .'<div class="mgroup">'.ic('settings',13).'امنیت</div>'
  .maf('کلمهٔ عبور',['req'=>1,'type'=>'password'])
  .maf('تکرار کلمهٔ عبور',['req'=>1,'type'=>'password'])
  .'<button class="mbtn" data-goto="rg4">'.ic('check',15).'تأیید و ادامه</button>'
  .'</div>'
  .'<div class="mafoot">با ادامه، <a>قوانین</a> و <a>حریم خصوصی</a> را می‌پذیرید.</div>'
  .'</div></div>';

$pRg4='<div data-panel="rg4"><div class="mauth">'
  .mbrand('ثبت‌نام')
  .mastep(4,4)
  .'<div class="mahead"><h2>دعوت همکاران</h2><p>میزکار «آژانس تجریش» آماده است. همکاران خود را دعوت کنید — اختیاری است.</p></div>'
  .'<div class="mabody">'
  .'<div class="mgroup">'.ic('users',13).'فهرست دعوت<span class="mg-c">پلن پیشرفته · تا ۲۵ عضو</span></div>'
  .'<div id="inv-box">'
  .'<div class="minvrow repeat"><input class="iname" placeholder="نام همکار"><input class="iphone" placeholder="شماره همراه" value="۰۹۱۲۳۳۳۴۴۵۵"><button class="del" data-rmrow>'.ic('trash',15).'</button></div>'
  .'<div class="minvrow repeat"><input class="iname" placeholder="نام همکار"><input class="iphone" placeholder="شماره همراه"><button class="del" data-rmrow>'.ic('trash',15).'</button></div>'
  .'</div>'
  .'<div class="maddinv" data-addrow="inv-box">'.ic('plus',14).'افزودن همکار دیگر</div>'
  .'<button class="mbtn" data-href="onboarding.html">'.ic('logout',15).'ورود و ارسال دعوت‌ها</button>'
  .'<button class="mbtn ghost" data-href="onboarding.html">بعداً معرفی می‌کنم</button>'
  .'</div>'
  .'<div class="mafoot">برای هر همکار یک پیامک دعوت ارسال می‌شود.</div>'
  .'</div></div>';

$pRgInv='<div data-panel="rginv"><div class="mauth">'
  .mbrand('دعوت‌نامه')
  .'<div class="mahead"><h2>پیوستن به تیم</h2><p>شما از طریق پیوند دعوت به یک میزکار دعوت شده‌اید.</p></div>'
  .'<div class="mabody">'
  .'<div class="mteam"><span class="ti">'.ic('workspace',20).'</span><div><b>آژانس تجریش</b><span>دعوت‌کننده: مریم احمدی · نقش: عضو عادی</span></div></div>'
  .'<div class="mfgrid">'.maf('نام',['req'=>1,'ph'=>'نام کوچک']).maf('نام خانوادگی',['req'=>1,'ph'=>'نام خانوادگی']).'</div>'
  .maf('کلمهٔ عبور',['req'=>1,'type'=>'password'])
  .maf('تکرار کلمهٔ عبور',['req'=>1,'type'=>'password'])
  .'<button class="mbtn" data-goto="accept">'.ic('check',15).'ساخت حساب و ورود</button>'
  .'</div>'
  .'<div class="mafoot">شماره و تیم مقصد از پیوند دعوت تعیین شده‌اند.</div>'
  .'</div></div>';

$pAccept='<div data-panel="accept"><div class="mauth maccept">'
  .mbrand('مودال')
  .'<div class="acceptbox">'
  .'<div class="acceptav">'.ic('workspace',30).'</div>'
  .'<h2>دعوت به تیم</h2>'
  .'<p>میزکار <b>«آژانس تجریش»</b> شما را به تیم خود دعوت کرده است. با پذیرفتن دعوت، به‌عنوان <span class="rolepill">عضو عادی</span> به این تیم می‌پیوندید.</p>'
  .'</div>'
  .'<div class="mabody">'
  .'<button class="mbtn" data-href="onboarding.html">'.ic('check',15).'پذیرفتن و پیوستن</button>'
  .'<button class="mbtn ghost">رد کردن</button>'
  .'</div>'
  .'</div></div>';

$P['auth'] = [
'title'=>'احراز هویت و شروع کار',
'label'=>'A.01 Authentication',
'bare'=>true,
'css'=>'
.proto-m{position:sticky;top:0;z-index:5;display:flex;align-items:center;background:#000;
  color:var(--tb-fg);height:42px;overflow-x:auto;white-space:nowrap;padding:0 8px}
.proto-m::-webkit-scrollbar{height:0}
.pm-lab{font-family:var(--mono);font-size:9px;letter-spacing:.06em;text-transform:uppercase;
  color:var(--tb-mute);display:flex;align-items:center;gap:6px;padding-inline-end:8px;flex:0 0 auto}
.pm-lab .dt{width:6px;height:6px;background:var(--accent);flex:0 0 auto}
.pm-tab{padding:0 10px;height:42px;display:flex;align-items:center;font-size:11.5px;flex:0 0 auto;
  color:var(--tb-dim);border-bottom:2px solid transparent}
.pm-tab.on{color:#fff;border-bottom-color:var(--accent);font-weight:500}

.mauth{min-height:calc(100dvh - 42px);display:flex;flex-direction:column;background:var(--paper)}
.mbrand{display:flex;align-items:center;gap:9px;padding:16px 16px;border-bottom:1px solid var(--rule)}
.mbrand .lg{width:25px;height:25px;background:var(--ink);position:relative;flex:0 0 auto}
.mbrand .lg::after{content:"";position:absolute;inset:5px;background:var(--paper)}
.mbrand .nm{font-weight:600;font-size:15.5px}
.mbrand .nm .lt{font-family:var(--mono);font-size:10px;color:var(--ink-4);margin-inline-start:5px}
.mbrand .pre{margin-inline-start:auto;font-family:var(--mono);font-size:8.5px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);border:1px solid var(--rule);padding:3px 8px}

.mastep{display:flex;gap:5px;padding:14px 16px 0}
.mastep .sd{flex:1;height:3px;background:var(--rule)}
.mastep .sd.on{background:var(--accent)}
.mastep .sd.done{background:var(--ink)}

.mahead{padding:16px 16px 4px}
.mahead h2{font-size:18px;font-weight:600;letter-spacing:-.01em;line-height:1.4}
.mahead p{font-size:12.5px;color:var(--ink-3);margin-top:6px;line-height:1.8}

.mabody{padding:14px 16px 18px;display:flex;flex-direction:column;gap:13px;flex:1}
.mgroup{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  display:flex;align-items:center;gap:7px;padding-bottom:6px;border-bottom:1px solid var(--rule-soft);margin-top:2px}
.mgroup .i{color:var(--ink-4)}
.mg-c{margin-inline-start:auto;color:var(--ink-4);text-transform:none}

.mfield label{display:block;font-family:var(--mono);font-size:9.5px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.mfield label .req{color:var(--warn);font-style:normal}
.minput{display:flex;align-items:stretch;border:1px solid var(--rule);background:var(--paper-2)}
.minput:focus-within{border-color:var(--ink)}
.minput input{flex:1;min-width:0;border:none;background:transparent;outline:none;padding:12px 11px;
  font-size:14px;font-family:var(--sans)}
.minput .pfx{padding:0 11px;font-family:var(--mono);font-size:12px;color:var(--ink-3);
  display:flex;align-items:center;border-inline-end:1px solid var(--rule);background:var(--paper-sunk)}
.minput .eye{width:44px;display:grid;place-items:center;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.minput .eye.on{color:var(--ink);background:var(--paper-sunk)}
.fhint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px;line-height:1.7}
.mfgrid{display:grid;grid-template-columns:1fr 1fr;gap:11px}

.motp{display:flex;gap:7px;direction:ltr}
.motp input{flex:1;width:0;height:54px;border:1px solid var(--rule);background:var(--paper-2);
  text-align:center;font-family:var(--mono);font-size:21px;outline:none}
.motp input:focus{border-color:var(--ink);background:var(--paper)}

.mcheck{display:flex;align-items:center;gap:9px;font-size:13px;color:var(--ink-2);min-height:34px;user-select:none}
.mcheck .cb{width:20px;height:20px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.mcheck.on .cb{background:var(--ink);border-color:var(--ink)}
.mcheck.on .cb::after{content:"";position:absolute;inset-inline-start:5.5px;top:2px;width:5px;height:9px;
  border:solid #fff;border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}

.mbtn{width:100%;height:48px;background:var(--ink);color:var(--paper);border:1px solid var(--ink);
  font-family:var(--sans);font-size:14px;font-weight:500;display:flex;align-items:center;
  justify-content:center;gap:7px}
.mbtn:active{background:var(--accent);border-color:var(--accent)}
.mbtn .i{width:15px;height:15px}
.mbtn.ghost{background:var(--paper);color:var(--ink);border-color:var(--rule-strong)}

.mlink{display:flex;align-items:center;justify-content:center;gap:5px;min-height:40px;
  font-size:12.5px;color:var(--accent-ink);font-weight:500}
.mlink .i{width:13px;height:13px}

.mafoot{padding:15px 16px;border-top:1px solid var(--rule);background:var(--paper-2);
  display:flex;align-items:center;justify-content:center;gap:6px;font-size:12px;color:var(--ink-3);
  flex-wrap:wrap;flex:0 0 auto}
.mafoot a{color:var(--accent-ink);font-weight:500}

.mcount{display:flex;align-items:center;justify-content:space-between;font-size:12px;color:var(--ink-3)}
.mcount b{font-family:var(--mono);color:var(--ink);font-weight:500}
.mcount a.dim{color:var(--ink-4)}

.mnotice{display:flex;gap:9px;padding:11px 12px;background:var(--accent-soft);
  border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:12px;color:var(--accent-ink);line-height:1.75}
.mnotice .i{flex:0 0 auto;margin-top:2px}
.mnotice b{font-family:var(--mono);font-weight:500}

.minvrow{display:flex;gap:7px}
.minvrow input{flex:1;min-width:0;border:1px solid var(--rule);background:var(--paper-2);
  padding:11px 10px;font-size:13px;outline:none;font-family:var(--sans)}
.minvrow .iphone{flex:0 0 130px;font-family:var(--mono);font-size:11.5px}
.minvrow .del{width:44px;border:1px solid var(--rule);background:var(--paper);display:grid;
  place-items:center;color:var(--ink-3);flex:0 0 auto}
.minvrow .del:active{color:var(--warn);border-color:var(--warn)}
.maddinv{display:flex;align-items:center;gap:7px;min-height:42px;font-size:12.5px;
  color:var(--accent-ink);font-weight:500}

.mteam{display:flex;align-items:center;gap:11px;padding:12px;border:1px solid var(--rule);background:var(--paper-2)}
.mteam .ti{width:42px;height:42px;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;flex:0 0 auto}
.mteam b{font-size:13.5px;font-weight:600;display:block}
.mteam span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}

.maccept .acceptbox{padding:30px 22px 6px;text-align:center;flex:1}
.acceptav{width:66px;height:66px;margin:0 auto;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;border:1px solid color-mix(in oklch,var(--accent),transparent 72%)}
.acceptbox h2{font-size:19px;font-weight:600;margin-top:16px}
.acceptbox p{font-size:13px;color:var(--ink-2);line-height:1.9;margin-top:9px}
.rolepill{font-family:var(--mono);font-size:10px;background:var(--paper-sunk);border:1px solid var(--rule);
  padding:1px 7px;color:var(--ink-2);white-space:nowrap}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'screen'=>$pb.'<div data-tabscope>'
  .$pLogin.$p2fa.$pFp1.$pFp2.$pFp3.$pRg1.$pRg2.$pRg3.$pRg4.$pRgInv.$pAccept
  .'</div>',
];
