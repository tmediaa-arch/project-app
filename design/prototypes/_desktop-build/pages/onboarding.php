<?php
/* Onboarding tour — desktop. Shell-less ("bare") wizard overlay: 9 section cards
   with a dots stepper. amCharts-style sharp visuals matching the design system. */

if(!function_exists('fa_num')){
function fa_num($n){ return strtr((string)$n,['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']); }}

$steps = [
  ['dashboard','داشبورد','نمای کلی روز کاری شما در یک صفحه — وظایف امروز، رویدادهای پیشِ‌رو، اعلان‌ها و دسترسی سریع به همهٔ بخش‌های میزیتو.',
    ['خلاصهٔ وظایف و سررسیدهای امروز','رویدادها و جلسات نزدیک','میان‌برِ همهٔ ماژول‌ها']],
  ['workspace','میزکار','میزکار، فضای کاری تیم یا شرکت شماست. همهٔ پروژه‌ها، اعضا، نامه‌ها و داده‌ها درون میزکار سازمان می‌یابند.',
    ['تفکیک کامل دادهٔ هر سازمان','مدیریت اعضا و نقش‌ها','تنظیمات اختصاصی تیم']],
  ['chat','گفتگو','گفت‌وگوی بی‌درنگ با هم‌تیمی‌ها — پیام مستقیم، گروه‌های پروژه، اشتراک فایل، منشن و واکنش.',
    ['پیام مستقیم و گروهی','گروهِ خودکار برای هر پروژه','اشتراک فایل و منشن اعضا']],
  ['projects','مدیریت پروژه','پروژه‌ها را با نمای فهرست، تختهٔ کانبان، تقویم و گانت پیش ببرید و پیشرفت را زنده دنبال کنید.',
    ['چهار نما: فهرست، کانبان، تقویم، گانت','پیشرفت وزنی خودکار','وابستگی و مسیر بحرانی']],
  ['tasks','وظایف','همهٔ کارهای محول‌شده به شما در یک فهرست متمرکز — با اولویت، سررسید، زیر-وظیفه و وزن.',
    ['فهرست یکپارچهٔ وظایف من','اولویت، برچسب و وزن','زیر-وظیفه و چک‌لیست']],
  ['letters','نامه‌ها','مکاتبات رسمی سازمان — دبیرخانه، شمارهٔ نامه، گردش پاراف، ارجاع و پیگیری.',
    ['دبیرخانهٔ وارده و صادره','گردش پاراف و امضا','ارجاع و پیگیری نامه']],
  ['notes','یادداشت‌ها','یادداشت‌های شخصی و تیمی برای سازمان‌دهی دانش، مستندات و ایده‌ها در کنار پروژه‌ها.',
    ['یادداشت شخصی و تیمی','سازمان‌دهی با پوشه و برچسب','پیوند به پروژه و وظیفه']],
  ['crm','پروندهٔ مشتریان','اطلاعات مشتریان، تعاملات و پیگیری‌ها در یک پروندهٔ منسجم برای تیم فروش و پشتیبانی.',
    ['پروندهٔ کامل هر مشتری','تاریخچهٔ تعامل و تماس','پیگیری فرصت‌ها و قرارها']],
  ['monitor','مانیتورینگ تیم','نمای مدیریتی از عملکرد تیم — بار کاری اعضا، پیشرفت پروژه‌ها و گزارش‌های کلیدی.',
    ['بار کاری و ظرفیت اعضا','پیشرفت همهٔ پروژه‌ها','گزارش و شاخص‌های کلیدی']],
];
$total = count($steps);

/* dots (constant footer) */
$dots='';
for($i=1;$i<=$total;$i++){ $dots.='<span class="obdot'.($i===1?' on':'').'" data-tab="s'.$i.'"></span>'; }

/* panels */
$panels='';
foreach($steps as $idx=>$s){
  $n=$idx+1; [$icon,$title,$desc,$bul]=$s;
  $prev = $n>1 ? 's'.($n-1) : '';
  $next = $n<$total ? 's'.($n+1) : '';
  $bl='';
  foreach($bul as $b){ $bl.='<li>'.ic('check',12).'<span>'.$b.'</span></li>'; }
  $prevBtn = $n>1
    ? '<button class="obbtn ghost" data-goto="'.$prev.'">'.ic('back',13).'گام قبل</button>'
    : '<button class="obbtn ghost" data-href="index.html">رد کردن راهنما</button>';
  $nextBtn = $n<$total
    ? '<button class="obbtn" data-goto="'.$next.'">گام بعد'.ic('fwd',13).'</button>'
    : '<button class="obbtn" data-href="index.html">'.ic('check',13).'شروع کار با میزیتو</button>';
  $panels.='<div data-panel="s'.$n.'"'.($n===1?' class="on"':'').'>'
    .'<div class="obhero">'
    .'<div class="obtag">گام '.fa_num($n).' از '.fa_num($total).'</div>'
    .'<div class="obicon">'.ic($icon,34).'</div>'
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
.ob-root{height:100vh;display:grid;place-items:center;overflow:auto;padding:34px 22px;
  background-color:oklch(0.22 0.012 270);
  background-image:linear-gradient(oklch(0.26 0.012 270) 1px,transparent 1px),linear-gradient(90deg,oklch(0.26 0.012 270) 1px,transparent 1px);
  background-size:34px 34px}
.ob-card{width:472px;background:var(--paper);border:1px solid var(--ink);
  box-shadow:0 40px 100px -30px rgba(0,0,0,.6);display:flex;flex-direction:column}
.ob-cap{display:flex;align-items:center;gap:9px;padding:13px 20px;border-bottom:1px solid var(--rule);flex:0 0 auto}
.ob-cap .lg{width:22px;height:22px;background:var(--ink);position:relative;flex:0 0 auto}
.ob-cap .lg::after{content:"";position:absolute;inset:4px;background:var(--paper)}
.ob-cap .nm{font-weight:600;font-size:14px}
.ob-cap .pre{margin-inline-start:auto;font-family:var(--mono);font-size:9px;text-transform:uppercase;
  letter-spacing:.07em;color:var(--ink-3);border:1px solid var(--rule);padding:3px 8px}

.obhero{position:relative;height:148px;display:grid;place-items:center;
  background-color:var(--accent-soft);border-bottom:1px solid var(--rule);
  background-image:linear-gradient(color-mix(in oklch,var(--accent),transparent 88%) 1px,transparent 1px),linear-gradient(90deg,color-mix(in oklch,var(--accent),transparent 88%) 1px,transparent 1px);
  background-size:22px 22px}
.obtag{position:absolute;top:12px;inset-inline-start:14px;font-family:var(--mono);font-size:10px;
  letter-spacing:.04em;color:var(--accent-ink);background:var(--paper);border:1px solid color-mix(in oklch,var(--accent),transparent 70%);padding:3px 9px}
.obicon{width:74px;height:74px;background:var(--paper);border:1px solid var(--ink);
  display:grid;place-items:center;color:var(--ink);box-shadow:0 12px 30px -12px rgba(0,0,0,.3)}
.obicon svg{width:34px;height:34px}

.obtext{padding:20px 22px 4px}
.obtext h2{font-size:21px;font-weight:600;letter-spacing:-.01em}
.obtext p{font-size:13px;color:var(--ink-2);line-height:1.85;margin-top:8px}
.obfeat{list-style:none;margin:14px 0 0;padding:0;display:grid;gap:2px}
.obfeat li{display:flex;align-items:center;gap:9px;font-size:12.5px;color:var(--ink-2);
  padding:7px 0;border-top:1px solid var(--rule-soft)}
.obfeat li svg{color:var(--ok);flex:0 0 auto}

.obnav{display:flex;gap:9px;padding:18px 22px 20px}
.obbtn{flex:1;height:42px;background:var(--ink);color:var(--paper);border:1px solid var(--ink);
  font-family:var(--sans);font-size:13px;font-weight:500;cursor:pointer;
  display:flex;align-items:center;justify-content:center;gap:6px}
.obbtn:hover{background:var(--accent);border-color:var(--accent)}
.obbtn.ghost{background:var(--paper);color:var(--ink-2);border-color:var(--rule-strong)}
.obbtn.ghost:hover{background:var(--paper-2);color:var(--ink);border-color:var(--ink-3)}

.ob-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:13px 22px;border-top:1px solid var(--rule);background:var(--paper-2);flex:0 0 auto}
.ob-dots{display:flex;gap:6px}
.obdot{width:9px;height:9px;background:var(--rule-strong);cursor:pointer;border:1px solid transparent}
.obdot:hover{border-color:var(--ink-3)}
.obdot.on{background:var(--ink);width:22px}
.ob-skip{font-family:var(--mono);font-size:11px;color:var(--ink-3);cursor:pointer}
.ob-skip:hover{color:var(--ink)}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'main'=>'<div class="ob-root"><div class="ob-card" data-tabset data-tabscope>'
  .'<div class="ob-cap"><span class="lg"></span><span class="nm">میزیتو</span><span class="pre">راهنمای آشنایی اولیه</span></div>'
  .'<div class="ob-body">'.$panels.'</div>'
  .'<div class="ob-foot"><div class="ob-dots">'.$dots.'</div>'
  .'<a class="ob-skip" href="index.html">رد کردن و ورود به میزکار</a></div>'
  .'</div></div>',
];
