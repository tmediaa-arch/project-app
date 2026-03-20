<?php
/* Onboarding tour — mobile. Faithful port of the desktop wizard: 9 section cards,
   dots stepper, prev/next. Full-screen phone cards, sharp desktop-matching style. */

if(!function_exists('fa_num')){
function fa_num($n){ return strtr((string)$n,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }}

$steps = [
  ['dashboard','داشبورد','نمای کلی روز کاری شما در یک صفحه — وظایف امروز، رویدادهای پیشِ‌رو، اعلان‌ها و دسترسی سریع به همهٔ بخش‌ها.',
    ['خلاصهٔ وظایف و سررسیدهای امروز','رویدادها و جلسات نزدیک','میان‌بر همهٔ ماژول‌ها']],
  ['workspace','میزکار','میزکار، فضای کاری تیم یا شرکت شماست. همهٔ پروژه‌ها، اعضا و داده‌ها درون میزکار سازمان می‌یابند.',
    ['تفکیک کامل دادهٔ هر سازمان','مدیریت اعضا و نقش‌ها','تنظیمات اختصاصی تیم']],
  ['chat','گفتگو','گفت‌وگوی بی‌درنگ با هم‌تیمی‌ها — پیام مستقیم، گروه‌های پروژه، اشتراک فایل و منشن.',
    ['پیام مستقیم و گروهی','گروه خودکار برای هر پروژه','اشتراک فایل و منشن اعضا']],
  ['projects','مدیریت پروژه','پروژه‌ها را با نمای فهرست، تختهٔ کانبان، تقویم و گانت پیش ببرید و پیشرفت را زنده ببینید.',
    ['چهار نما: فهرست، کانبان، تقویم، گانت','پیشرفت وزنی خودکار','وابستگی و مسیر بحرانی']],
  ['tasks','وظایف','همهٔ کارهای محول‌شده به شما در یک فهرست متمرکز — با اولویت، سررسید، زیر-وظیفه و وزن.',
    ['فهرست یکپارچهٔ وظایف من','اولویت، برچسب و وزن','زیر-وظیفه و چک‌لیست']],
  ['letters','نامه‌ها','مکاتبات رسمی سازمان — دبیرخانه، شمارهٔ نامه، گردش پاراف، ارجاع و پیگیری.',
    ['دبیرخانهٔ وارده و صادره','گردش پاراف و امضا','ارجاع و پیگیری نامه']],
  ['notes','یادداشت‌ها','یادداشت‌های شخصی و تیمی برای سازمان‌دهی دانش، مستندات و ایده‌ها در کنار پروژه‌ها.',
    ['یادداشت شخصی و تیمی','سازمان‌دهی با پوشه و برچسب','پیوند به پروژه و وظیفه']],
  ['crm','پروندهٔ مشتریان','اطلاعات مشتریان، تعاملات و پیگیری‌ها در یک پروندهٔ منسجم برای فروش و پشتیبانی.',
    ['پروندهٔ کامل هر مشتری','تاریخچهٔ تعامل و تماس','پیگیری فرصت‌ها و قرارها']],
  ['monitor','مانیتورینگ تیم','نمای مدیریتی از عملکرد تیم — بار کاری اعضا، پیشرفت پروژه‌ها و گزارش‌های کلیدی.',
    ['بار کاری و ظرفیت اعضا','پیشرفت همهٔ پروژه‌ها','گزارش و شاخص‌های کلیدی']],
];
$total = count($steps);

$dots='';
for($i=1;$i<=$total;$i++){ $dots.='<span class="obdot'.($i===1?' on':'').'" data-tab="s'.$i.'"></span>'; }

$panels='';
foreach($steps as $idx=>$s){
  $n=$idx+1; [$icon,$title,$desc,$bul]=$s;
  $bl='';
  foreach($bul as $b){ $bl.='<li>'.ic('check',13).'<span>'.$b.'</span></li>'; }
  $prevBtn = $n>1
    ? '<button class="obbtn ghost" data-goto="s'.($n-1).'">'.ic('back',14).'قبل</button>'
    : '<button class="obbtn ghost" data-href="index.html">رد کردن</button>';
  $nextBtn = $n<$total
    ? '<button class="obbtn" data-goto="s'.($n+1).'">گام بعد'.ic('fwd',14).'</button>'
    : '<button class="obbtn" data-href="index.html">'.ic('check',14).'شروع کار</button>';
  $panels.='<div data-panel="s'.$n.'"'.($n===1?' class="on"':'').'>'
    .'<div class="obhero">'
    .'<div class="obtag">گام '.fa_num($n).' از '.fa_num($total).'</div>'
    .'<div class="obicon">'.ic($icon,32).'</div>'
    .'</div>'
    .'<div class="obtext">'
    .'<h2>'.$title.'</h2>'
    .'<p>'.$desc.'</p>'
    .'<ul class="obfeat">'.$bl.'</ul>'
    .'</div>'
    .'<div class="obnav">'.$prevBtn.$nextBtn.'</div>'
    .'</div>';
}

$P['onboarding'] = [
'title'=>'راهنمای آشنایی اولیه',
'label'=>'A.02 Onboarding tour',
'bare'=>true,
'css'=>'
.ob-m{display:flex;flex-direction:column;min-height:100%;background:var(--paper)}
.obm-cap{display:flex;align-items:center;gap:9px;padding:13px 16px;border-bottom:1px solid var(--rule);flex:0 0 auto}
.obm-cap .lg{width:22px;height:22px;background:var(--ink);position:relative;flex:0 0 auto}
.obm-cap .lg::after{content:"";position:absolute;inset:4px;background:var(--paper)}
.obm-cap .nm{font-weight:600;font-size:14px}
.obm-cap .pre{margin-inline-start:auto;font-family:var(--mono);font-size:8.5px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);border:1px solid var(--rule);padding:3px 8px}
.obm-body{flex:1}

.obhero{position:relative;height:158px;display:grid;place-items:center;
  background-color:var(--accent-soft);border-bottom:1px solid var(--rule);
  background-image:linear-gradient(color-mix(in oklch,var(--accent),transparent 88%) 1px,transparent 1px),linear-gradient(90deg,color-mix(in oklch,var(--accent),transparent 88%) 1px,transparent 1px);
  background-size:22px 22px}
.obtag{position:absolute;top:13px;inset-inline-start:14px;font-family:var(--mono);font-size:10px;
  color:var(--accent-ink);background:var(--paper);border:1px solid color-mix(in oklch,var(--accent),transparent 70%);padding:3px 9px}
.obicon{width:78px;height:78px;background:var(--paper);border:1px solid var(--ink);
  display:grid;place-items:center;color:var(--ink);box-shadow:0 12px 30px -12px rgba(0,0,0,.3)}
.obicon .i{width:32px;height:32px}

.obtext{padding:20px 18px 4px}
.obtext h2{font-size:22px;font-weight:600;letter-spacing:-.01em}
.obtext p{font-size:13.5px;color:var(--ink-2);line-height:1.9;margin-top:9px}
.obfeat{list-style:none;margin:15px 0 0;padding:0}
.obfeat li{display:flex;align-items:center;gap:10px;font-size:13px;color:var(--ink-2);
  padding:10px 0;border-top:1px solid var(--rule-soft)}
.obfeat li .i{color:var(--ok);flex:0 0 auto}

.obnav{display:flex;gap:9px;padding:18px 18px 22px}
.obbtn{flex:1;height:48px;background:var(--ink);color:var(--paper);border:1px solid var(--ink);
  font-family:var(--sans);font-size:13.5px;font-weight:500;display:flex;align-items:center;
  justify-content:center;gap:6px}
.obbtn:active{background:var(--accent);border-color:var(--accent)}
.obbtn .i{width:14px;height:14px}
.obbtn.ghost{background:var(--paper);color:var(--ink-2);border-color:var(--rule-strong)}

.obm-foot{position:sticky;bottom:0;display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:13px 18px;border-top:1px solid var(--rule);background:var(--paper-2);flex:0 0 auto}
.ob-dots{display:flex;gap:6px}
.obdot{width:9px;height:9px;background:var(--rule-strong);border:1px solid transparent}
.obdot.on{background:var(--ink);width:22px}
.ob-skip{font-family:var(--mono);font-size:11px;color:var(--ink-3)}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'screen'=>'<div class="ob-m" data-tabset data-tabscope>'
  .'<div class="obm-cap"><span class="lg"></span><span class="nm">میزیتو</span><span class="pre">راهنمای آشنایی اولیه</span></div>'
  .'<div class="obm-body">'.$panels.'</div>'
  .'<div class="obm-foot"><div class="ob-dots">'.$dots.'</div>'
  .'<a class="ob-skip" href="index.html">رد کردن راهنما</a></div>'
  .'</div>',
];
