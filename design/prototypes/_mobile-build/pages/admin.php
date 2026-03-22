<?php
/* Super-Admin / Back-office panel — mobile. Faithful port of the desktop console
   with a deliberately distinct visual language (slate + violet). Bare shell.
   NOTE: per the UI guide §5.11.14 this whole area is inferred [فرض]. */

if(!function_exists('mboHead')){
function mboHead($title,$sub,$actions=''){
  return '<div class="mbo-head"><div class="mbh-x"><span class="mbo-badge">BACK-OFFICE</span>'
    .'<b>'.$title.'</b><span class="mbh-s">'.$sub.'</span></div>'
    .($actions?'<div class="mbh-a">'.$actions.'</div>':'').'</div>';
}}
if(!function_exists('mkpi')){
function mkpi($k,$v,$d,$tone=''){
  return '<div class="mkpi"><span class="mk-k">'.$k.'</span><span class="mk-v">'.$v.'</span>'
    .'<span class="mk-d '.$tone.'">'.$d.'</span></div>';
}}
if(!function_exists('mcustCard')){
function mcustCard($ws,$owner,$plan,$used,$cap,$status){
  $st=['فعال'=>'ok','تعلیق'=>'warn','منقضی'=>'idle'][$status];
  $near=$used>=$cap*0.8?' near':'';
  return '<div class="m-row" data-goto="customer">'
    .'<div class="m-row-x"><div class="m-r1"><b>'.$ws.'</b><span class="bo-st '.$st.'">'.$status.'</span></div>'
    .'<div class="m-r2 mono">'.$owner.' · <span class="plan-pill">'.$plan.'</span> · <span class="cap'.$near.'">'.$used.'/'.$cap.' کاربر</span></div></div>'
    .ic('caret',14).'</div>';
}}

/* prototype navigator */
$tabs=[
  ['login','ورود اپراتور'],['dashboard','داشبورد'],['customers','مشتریان'],
  ['customer','جزئیات مشتری'],['new-customer','اکانت جدید'],['plans','پلن‌ها'],
  ['billing','صورت‌حساب'],['support','پشتیبانی'],['operators','اپراتورها'],
  ['audit','لاگ ممیزی'],['impersonation','بنر Impersonation'],
];
$pb='<div class="proto-m" data-tabset><span class="pm-lab"><span class="dt"></span>پنل مدیر سامانه</span>';
foreach($tabs as $i=>$t){ $pb.='<div class="pm-tab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$t[1].'</div>'; }
$pb.='</div>';

/* ── login ── */
$pLogin='<div data-panel="login" class="on"><div class="mbo-login">
  <div class="ml-box">
    <div class="ml-brand"><span class="bo-logo">'.ic('shield',20).'</span>
      <div><b>Mizito</b><span>PLATFORM CONSOLE</span></div></div>
    <div class="ml-body">
      <h2>ورود اپراتور سامانه</h2>
      <p>این پنل از اپلیکیشن مشتری جداست.</p>
      <div class="ml-fld"><label>ایمیل یا نام کاربری</label><input value="reza.m@mizito.platform"></div>
      <div class="ml-fld"><label>رمز عبور</label>
        <div class="ml-pass"><input type="password" value="••••••••••"><span class="ml-eye" data-toggle>'.ic('eye',16).'</span></div></div>
      <div class="ml-note">'.ic('shield',13).'<span>احراز هویت دومرحله‌ای برای پنل اپراتور <b>الزامی</b> است.</span></div>
      <button class="mbo-btn primary block" data-goto="dashboard">'.ic('logout',14).'ورود به کنسول</button>
      <div class="ml-foot">guard جدا از اپلیکیشن مشتری · IP محدودشده</div>
    </div>
  </div>
</div></div>';

/* ── dashboard ── */
$pDash='<div data-panel="dashboard"><div class="mbo">'
  .mboHead('داشبورد پلتفرم','نمای کلان سلامت کسب‌وکار',
    '<button class="mbo-btn primary sm" data-goto="new-customer">'.ic('plus',12).'اکانت جدید</button>')
  .'<div class="mbo-body">
  <div class="mkpi-grid">'
  .mkpi('مشتریان فعال','۲۱','+۳ این ماه','up')
  .mkpi('کاربران کل','۳۴۸','+۲۹','up')
  .mkpi('تعلیق‌شده','۲','نیازمند پیگیری','warn')
  .mkpi('درآمد ماهانه','۴۸٫۵M','+۱۲٪','up')
  .'</div>
  <div class="mbo-card"><div class="mbc-h">روند رشد مشتری و درآمد</div>
    <div class="mbc-in"><div class="m-growth">
      <div class="mg-col"><span class="mg-b" style="height:38%"></span><span class="mg-b ac" style="height:30%"></span></div>
      <div class="mg-col"><span class="mg-b" style="height:48%"></span><span class="mg-b ac" style="height:42%"></span></div>
      <div class="mg-col"><span class="mg-b" style="height:58%"></span><span class="mg-b ac" style="height:52%"></span></div>
      <div class="mg-col"><span class="mg-b" style="height:70%"></span><span class="mg-b ac" style="height:64%"></span></div>
      <div class="mg-col"><span class="mg-b" style="height:84%"></span><span class="mg-b ac" style="height:78%"></span></div>
      <div class="mg-col"><span class="mg-b" style="height:96%"></span><span class="mg-b ac" style="height:90%"></span></div>
    </div><div class="mg-leg"><span><i></i>مشتریان</span><span><i class="ac"></i>درآمد</span></div></div></div>
  <div class="mbo-card"><div class="mbc-h">توزیع پلن‌ها</div>
    <div class="mbc-in"><div class="m-donut-wrap">
      <div class="m-donut" style="background:conic-gradient(var(--ac) 0 52%,oklch(0.62 0.10 200) 52% 81%,oklch(0.80 0.04 80) 81% 100%)"><span><b>۲۱</b></span></div>
      <div class="m-dleg"><div><span class="dd" style="background:var(--ac)"></span>پیشرفته<b>۱۱</b></div>
        <div><span class="dd" style="background:oklch(0.62 0.10 200)"></span>تجاری<b>۶</b></div>
        <div><span class="dd" style="background:oklch(0.80 0.04 80)"></span>پایه<b>۴</b></div></div>
    </div></div></div>
  <div class="mbo-card"><div class="mbc-h">هشدارها<span class="mbc-c">۵ مورد</span></div>
    <div class="m-alert" data-goto="customer"><span class="ma-ic warn">'.ic('flag',12).'</span><div><b>آژانس تجریش به سقف کاربر نزدیک است</b><span>۹ از ۱۵ کاربر</span></div></div>
    <div class="m-alert" data-goto="customer"><span class="ma-ic warn">'.ic('clock',12).'</span><div><b>اشتراک «استودیو نقش» رو به انقضا</b><span>۶ روز مانده</span></div></div>
    <div class="m-alert" data-goto="support"><span class="ma-ic">'.ic('ticket',12).'</span><div><b>۸ تیکت پشتیبانی باز</b><span>۲ مورد اولویت بالا</span></div></div>
  </div>
  </div></div></div>';

/* ── customers ── */
$pCust='<div data-panel="customers"><div class="mbo">'
  .mboHead('مشتریان / میزکارها','۲۴ اکانت',
    '<button class="mbo-btn primary sm" data-goto="new-customer">'.ic('plus',12).'جدید</button>')
  .'<div class="mbo-body">
  <div class="m-toolbar"><div class="m-search">'.ic('search',13).'<input placeholder="جستجوی مشتری…"></div></div>
  <div class="m-chips" data-select><span class="m-chip on">همه</span><span class="m-chip">فعال</span><span class="m-chip">تعلیق</span><span class="m-chip">منقضی</span></div>
  <div class="m-list">'
  .mcustCard('آژانس تجریش','نیما کاظمی','پیشرفته',9,15,'فعال')
  .mcustCard('استودیو نقش','مهسا رستمی','تجاری',7,10,'فعال')
  .mcustCard('داده‌پرداز پویا','کاوه صبوری','پایه',3,5,'تعلیق')
  .mcustCard('شتاب‌دهندهٔ آوا','لیلا فرهی','پیشرفته',14,15,'فعال')
  .mcustCard('گروه معماری بهار','سعید نیک‌خواه','تجاری',5,10,'فعال')
  .mcustCard('چاپ و نشر مهر','حسین عابدی','پایه',5,5,'منقضی')
  .'</div>
  <div class="m-pager mono">نمایش ۱–۶ از ۲۴ · صفحهٔ ۱</div>
  </div></div></div>';

/* ── customer detail ── */
$cdOv='<div data-panel="cd-overview" class="on">
  <div class="cd-fact"><span class="k">پلن جاری</span><span class="v"><span class="plan-pill">پیشرفته</span> سالانه</span></div>
  <div class="cd-fact"><span class="k">تاریخ انقضا</span><span class="v mono">۱۲ اسفند ۱۴۰۴ · ۲۸۷ روز</span></div>
  <div class="cd-fact"><span class="k">مالک</span><span class="v">نیما کاظمی · ۰۹۱۲۱۱۱۲۲۳۳</span></div>
  <div class="cd-fact"><span class="k">تاریخ ساخت</span><span class="v mono">۵ فروردین ۱۴۰۳</span></div>
  <div class="mbo-card" style="margin-top:10px"><div class="mbc-h">feature flagها</div>
    <div class="ff-row"><b>گانت و وابستگی</b><span class="bo-tgl on" data-toggle></span></div>
    <div class="ff-row"><b>دبیرخانه</b><span class="bo-tgl on" data-toggle></span></div>
    <div class="ff-row"><b>CRM پیشرفته</b><span class="bo-tgl on" data-toggle></span></div>
    <div class="ff-row"><b>مانیتورینگ تیم</b><span class="bo-tgl on" data-toggle></span></div>
    <div class="ff-row"><b>تماس تصویری</b><span class="bo-tgl" data-toggle></span></div>
  </div></div>';
$cdMb='<div data-panel="cd-members">
  <div class="m-row"><div class="m-row-x"><div class="m-r1"><b>نیما کاظمی</b><span class="bo-st ac">مالک</span></div><div class="m-r2 mono">مدیر محصول · ۱۲ دقیقه پیش</div></div></div>
  <div class="m-row"><div class="m-row-x"><div class="m-r1"><b>مریم احمدی</b><span class="bo-st">مدیر</span></div><div class="m-r2 mono">سرپرست پروژه · ۱ ساعت پیش</div></div></div>
  <div class="m-row"><div class="m-row-x"><div class="m-r1"><b>علی رحمانی</b><span class="bo-st">عضو</span></div><div class="m-r2 mono">توسعهٔ بک‌اند · دیروز</div></div></div>
  <div class="m-row"><div class="m-row-x"><div class="m-r1"><b>رضا یاوری</b><span class="bo-st idle">مهمان</span></div><div class="m-r2 mono">— · ۳ روز پیش</div></div></div>
  <div class="cd-note">'.ic('eye',12).'این فهرست برای اپراتور فقط‌خواندنی است.</div></div>';
$cdUs='<div data-panel="cd-usage">
  <div class="cd-meter"><div class="cm-h"><span>کاربر</span><span class="mono">۹ / ۱۵</span></div><div class="cm-bar"><i style="width:60%"></i></div></div>
  <div class="cd-meter"><div class="cm-h"><span>فضای فایل</span><span class="mono">۲۱ / ۵۰ گیگابایت</span></div><div class="cm-bar"><i style="width:42%"></i></div></div>
  <div class="cd-meter"><div class="cm-h"><span>پروژهٔ فعال</span><span class="mono">۱۲</span></div><div class="cm-bar"><i style="width:24%"></i></div></div>
  <div class="cd-meter"><div class="cm-h"><span>تماس API ماه</span><span class="mono">۳۸٪ سهمیه</span></div><div class="cm-bar"><i style="width:38%"></i></div></div></div>';
$cdAc='<div data-panel="cd-activity"><div class="m-tl">
  <div class="tl-row"><span class="tl-d"></span><div><b>ارتقا به پلن پیشرفته</b><span class="mono">۵ فروردین ۱۴۰۴ · reza.m</span></div></div>
  <div class="tl-row"><span class="tl-d"></span><div><b>سقف کاربر ۱۰ ← ۱۵</b><span class="mono">۵ فروردین ۱۴۰۴ · reza.m</span></div></div>
  <div class="tl-row"><span class="tl-d"></span><div><b>Impersonation برای تیکت #۲۳۱</b><span class="mono">۲۰ اردیبهشت ۱۴۰۴ · sara.k</span></div></div>
  <div class="tl-row"><span class="tl-d"></span><div><b>فاکتور تمدید صادر شد</b><span class="mono">۲ اسفند ۱۴۰۳ · سیستم</span></div></div>
</div></div>';
$pCustD='<div data-panel="customer"><div class="mbo">'
  .mboHead('جزئیات مشتری','مدیریت اکانت و چرخهٔ عمر',
    '<button class="mbo-btn sm" data-goto="customers">'.ic('back',12).'فهرست</button>')
  .'<div class="mbo-body">
  <div class="m-cdhead"><span class="m-cdav">آ.ت</span>
    <div><div class="m-cdname">آژانس تجریش <span class="bo-st ok">فعال</span></div>
    <div class="mono" style="font-size:9.5px;color:var(--ink-3)">WS-1042 · tajrish.mizito.ir</div></div></div>
  <div class="m-cdacts">
    <button class="mbo-btn sm" data-open="dr-plan">'.ic('star',12).'تغییر پلن</button>
    <button class="mbo-btn sm">'.ic('clock',12).'تمدید</button>
    <button class="mbo-btn sm warn" data-open="dr-suspend">'.ic('archive',12).'تعلیق</button>
    <button class="mbo-btn sm warn" data-open="dr-impersonate">'.ic('eye',12).'Impersonation</button>
  </div>
  <div data-tabscope>
  <div class="modtabs" data-tabset>
    <div class="modtab on" data-tab="cd-overview">نمای کلی</div>
    <div class="modtab" data-tab="cd-members">اعضا</div>
    <div class="modtab" data-tab="cd-usage">مصرف</div>
    <div class="modtab" data-tab="cd-activity">فعالیت</div>
  </div>
  <div class="cd-body">'.$cdOv.$cdMb.$cdUs.$cdAc.'</div>
  </div>
  </div></div></div>';

/* ── new customer wizard ── */
$ncSteps='<div class="m-ncsteps">';
foreach(['میزکار','مالک','پلن','مرور'] as $i=>$x){ $n=$i+1;
  $ncSteps.='<div class="m-ncstep'.($n===1?' on':'').'" data-tab="nc-'.$n.'"><span class="ns-n">'.$n.'</span>'.$x.'</div>'; }
$ncSteps.='</div>';
$nc1='<div data-panel="nc-1" class="on">
  <div class="mbo-card"><div class="mbc-h">گام ۱ — اطلاعات میزکار</div><div class="mbc-in">
    <div class="m-fld"><label>نام میزکار / سازمان</label><input placeholder="مثلاً: آژانس تجریش"></div>
    <div class="m-fld"><label>شناسهٔ فرعی</label><input placeholder="tajrish"></div>
    <div class="m-fld" style="margin-bottom:0"><label>منطقهٔ داده</label>
      <select class="m-sel"><option>ایران — تهران</option><option>اروپا — فرانکفورت</option></select></div>
  </div></div>
  <div class="m-ncfoot"><button class="mbo-btn" data-goto="customers">انصراف</button>
    <button class="mbo-btn primary" data-goto="nc-2">گام بعد</button></div></div>';
$nc2='<div data-panel="nc-2">
  <div class="mbo-card"><div class="mbc-h">گام ۲ — اطلاعات مالک</div><div class="mbc-in">
    <div class="m-fld"><label>نام</label><input placeholder="نام"></div>
    <div class="m-fld"><label>نام خانوادگی</label><input placeholder="نام خانوادگی"></div>
    <div class="m-fld"><label>ایمیل مالک</label><input placeholder="owner@example.com"></div>
    <div class="m-fld" style="margin-bottom:0"><label>روش تنظیم رمز</label>
      <select class="m-sel"><option>ارسال لینک فعال‌سازی به ایمیل</option><option>رمز موقت توسط اپراتور</option></select></div>
  </div></div>
  <div class="m-ncfoot"><button class="mbo-btn" data-goto="nc-1">گام قبل</button>
    <button class="mbo-btn primary" data-goto="nc-3">گام بعد</button></div></div>';
$nc3='<div data-panel="nc-3">
  <div class="mbo-card"><div class="mbc-h">گام ۳ — پلن و سهمیه</div><div class="mbc-in">
    <div class="m-fld"><label>پلن اشتراک</label>
      <div class="m-planpick" data-select>
        <div class="m-pp"><span class="pp-r"></span><b>پایه</b><span>۵ کاربر</span></div>
        <div class="m-pp"><span class="pp-r"></span><b>تجاری</b><span>۱۰ کاربر</span></div>
        <div class="m-pp on"><span class="pp-r"></span><b>پیشرفته</b><span>۱۵ کاربر</span></div>
      </div></div>
    <div class="m-fld"><label>سقف کاربر</label><input value="۱۵"></div>
    <div class="m-fld" style="margin-bottom:0"><label>feature flagها</label>
      <div class="m-ffchips"><span class="ff-chip on" data-toggle>گانت</span><span class="ff-chip on" data-toggle>دبیرخانه</span>
        <span class="ff-chip on" data-toggle>CRM</span><span class="ff-chip on" data-toggle>مانیتورینگ</span>
        <span class="ff-chip" data-toggle>تماس تصویری</span></div></div>
  </div></div>
  <div class="m-ncfoot"><button class="mbo-btn" data-goto="nc-2">گام قبل</button>
    <button class="mbo-btn primary" data-goto="nc-4">گام بعد</button></div></div>';
$nc4='<div data-panel="nc-4">
  <div class="mbo-card"><div class="mbc-h">گام ۴ — مرور و تأیید</div><div class="mbc-in">
    <div class="rev-row"><span class="rv-k">میزکار</span><span class="rv-v">آژانس تجریش</span></div>
    <div class="rev-row"><span class="rv-k">مالک</span><span class="rv-v">نیما کاظمی · owner@example.com</span></div>
    <div class="rev-row"><span class="rv-k">پلن</span><span class="rv-v"><span class="plan-pill">پیشرفته</span> · ۱۵ کاربر</span></div>
    <div class="rev-row"><span class="rv-k">قابلیت‌ها</span><span class="rv-v">گانت، دبیرخانه، CRM، مانیتورینگ</span></div>
    <div class="ml-note" style="margin-top:10px">'.ic('mail',13).'<span>لینک فعال‌سازی به ایمیل مالک ارسال می‌شود.</span></div>
  </div></div>
  <div class="m-ncfoot"><button class="mbo-btn" data-goto="nc-3">گام قبل</button>
    <button class="mbo-btn primary" data-goto="customers">'.ic('check',13).'ساخت اکانت</button></div></div>';
$pNewC='<div data-panel="new-customer"><div class="mbo">'
  .mboHead('ساخت اکانت مشتری','میزکار + مالک + پلن')
  .'<div class="mbo-body"><div class="m-ncwrap" data-tabset data-tabscope>'.$ncSteps.$nc1.$nc2.$nc3.$nc4.'</div></div></div></div>';

/* ── plans ── */
$pPlans='<div data-panel="plans"><div class="mbo">'
  .mboHead('مدیریت پلن‌ها','پلن‌های اشتراک و feature flagها',
    '<button class="mbo-btn primary sm" data-open="dr-plan">'.ic('plus',12).'پلن</button>')
  .'<div class="mbo-body">
  <div class="m-plancard"><div class="mpc-x"><b>پایه</b><span class="mono">۰ تومان · ۵ کاربر</span></div><span class="mono mpc-s">۴ مشترک</span></div>
  <div class="m-plancard"><div class="mpc-x"><b>تجاری</b><span class="mono">۱٫۲M تومان/سال · ۱۰ کاربر</span></div><span class="mono mpc-s">۶ مشترک</span></div>
  <div class="m-plancard cur"><div class="mpc-x"><b>پیشرفته</b><span class="mono">۲٫۴M تومان/سال · ۱۵ کاربر</span></div><span class="mono mpc-s">۱۱ مشترک</span></div>
  <div class="mbo-card"><div class="mbc-h">ماتریس feature flag</div>
    <div class="mtbl-wrap"><table class="mtbl">
      <thead><tr><th>قابلیت</th><th>پایه</th><th>تجاری</th><th>پیشرفته</th></tr></thead><tbody>
      <tr><td>ماژول‌های اصلی</td><td class="y">✓</td><td class="y">✓</td><td class="y">✓</td></tr>
      <tr><td>گانت و وابستگی</td><td class="n">—</td><td class="y">✓</td><td class="y">✓</td></tr>
      <tr><td>دبیرخانه</td><td class="n">—</td><td class="y">✓</td><td class="y">✓</td></tr>
      <tr><td>CRM پیشرفته</td><td class="n">—</td><td class="n">—</td><td class="y">✓</td></tr>
      <tr><td>مانیتورینگ تیم</td><td class="n">—</td><td class="n">—</td><td class="y">✓</td></tr>
    </tbody></table></div></div>
  </div></div></div>';

/* ── billing ── */
if(!function_exists('mInvRow')){
function mInvRow($cust,$amt,$due,$status){
  $map=['پرداخت‌شده'=>'ok','معوق'=>'warn','پیش‌نویس'=>'idle'];
  return '<div class="m-row'.($status==='معوق'?' overdue':'').'" data-open="dr-invoice">'
    .'<div class="m-row-x"><div class="m-r1"><b>'.$cust.'</b><span class="bo-st '.$map[$status].'">'.$status.'</span></div>'
    .'<div class="m-r2 mono">'.$amt.' تومان · سررسید '.$due.'</div></div>'.ic('caret',14).'</div>';
}}
$pBill='<div data-panel="billing"><div class="mbo">'
  .mboHead('صورت‌حساب‌ها','۵ فاکتور معوق · ۳۲M تومان',
    '<button class="mbo-btn primary sm" data-open="dr-invoice">'.ic('plus',12).'فاکتور</button>')
  .'<div class="mbo-body">
  <div class="m-chips" data-select><span class="m-chip on">همه</span><span class="m-chip">پرداخت‌شده</span><span class="m-chip">معوق</span><span class="m-chip">پیش‌نویس</span></div>
  <div class="m-list">'
  .mInvRow('آژانس تجریش','۲٬۴۰۰٬۰۰۰','۱۲ اسفند','پرداخت‌شده')
  .mInvRow('داده‌پرداز پویا','۱٬۲۰۰٬۰۰۰','۸ اردیبهشت','معوق')
  .mInvRow('استودیو نقش','۱٬۲۰۰٬۰۰۰','۲۴ اردیبهشت','پرداخت‌شده')
  .mInvRow('چاپ و نشر مهر','۰','—','پیش‌نویس')
  .mInvRow('شتاب‌دهندهٔ آوا','۲٬۴۰۰٬۰۰۰','۱۷ اردیبهشت','معوق')
  .'</div></div></div></div>';

/* ── support ── */
$pSup='<div data-panel="support"><div class="mbo">'
  .mboHead('صف پشتیبانی','۸ تیکت باز')
  .'<div class="mbo-body">
  <div class="m-toolbar"><div class="m-search">'.ic('search',13).'<input placeholder="جستجوی تیکت…"></div>
    <select class="m-sel sm"><option>باز</option><option>همه</option><option>بسته</option></select></div>
  <div class="m-tklist" data-select>
    <div class="m-tk on"><div class="m-tk-x"><b>گزارش خطا در خروجی گانت</b><span class="mono">آژانس تجریش · #۲۳۱</span></div><span class="bo-st warn">بالا</span></div>
    <div class="m-tk"><div class="m-tk-x"><b>درخواست افزایش سقف کاربر</b><span class="mono">استودیو نقش · #۲۳۰</span></div><span class="bo-st ac">متوسط</span></div>
    <div class="m-tk"><div class="m-tk-x"><b>سؤال دربارهٔ صورت‌حساب</b><span class="mono">شتاب‌دهندهٔ آوا · #۲۲۹</span></div><span class="bo-st idle">پایین</span></div>
  </div>
  <div class="mbo-card"><div class="mbc-h">تیکت #۲۳۱ — آژانس تجریش
    <button class="mbo-btn xs" data-goto="customer">'.ic('building',11).'پرونده</button></div>
    <div class="m-thread">
      <div class="m-msg cust"><div class="m-av">ن.ک</div><div class="m-mb"><div class="m-meta mono">نیما کاظمی · ۹:۲۰</div>
        <p>هنگام خروجی‌گرفتن گانت، فایل خالی دانلود می‌شود.</p></div></div>
      <div class="m-msg op"><div class="m-av op">س.ک</div><div class="m-mb"><div class="m-meta mono">پشتیبانی — سارا · ۹:۴۵</div>
        <p>در حال بررسی هستیم. آیا برای همهٔ پروژه‌ها رخ می‌دهد؟</p></div></div>
    </div>
    <div class="m-reply"><textarea placeholder="نوشتن پاسخ…"></textarea>
      <div class="m-reply-b"><button class="mbo-btn xs">'.ic('attach',11).'ضمیمه</button>
        <select class="m-sel sm"><option>تغییر وضعیت</option><option>در حال بررسی</option><option>بستن تیکت</option></select>
        <button class="mbo-btn primary xs">'.ic('send',11).'ارسال</button></div></div>
  </div>
  </div></div></div>';

/* ── operators ── */
if(!function_exists('mOpRow')){
function mOpRow($name,$email,$role,$active){
  return '<div class="m-row" data-open="dr-operator"><div class="m-row-x">'
    .'<div class="m-r1"><b>'.$name.'</b><span class="bo-st ac">'.$role.'</span>'
    .'<span class="bo-st '.($active?'ok':'idle').'">'.($active?'فعال':'غیرفعال').'</span></div>'
    .'<div class="m-r2 mono">'.$email.'</div></div>'.ic('edit',13).'</div>';
}}
$pOps='<div data-panel="operators"><div class="mbo">'
  .mboHead('اپراتورهای پلتفرم','نقش‌های داخلی سامانه',
    '<button class="mbo-btn primary sm" data-open="dr-operator">'.ic('plus',12).'اپراتور</button>')
  .'<div class="mbo-body"><div class="m-list">'
  .mOpRow('رضا مهدوی','reza.m@mizito.platform','super-admin',true)
  .mOpRow('سارا کریمی','sara.k@mizito.platform','support',true)
  .mOpRow('بهنام اسدی','behnam.a@mizito.platform','billing',true)
  .mOpRow('نگار توکلی','negar.t@mizito.platform','read-only',false)
  .'</div><div class="cd-note">'.ic('shield',12).'مدیریت اپراتورها فقط برای super-admin.</div>'
  .'</div></div></div>';

/* ── audit ── */
if(!function_exists('mAuRow')){
function mAuRow($time,$op,$action,$target,$imp){
  return '<div class="m-au'.($imp?' imp':'').'"><div class="m-au-h">'
    .($imp?'<span class="imp-tag">'.ic('eye',9).'Impersonation</span>':'').'<b>'.$action.'</b></div>'
    .'<div class="m-au-m mono">'.$time.' · '.$op.' → '.$target.'</div></div>';
}}
$pAudit='<div data-panel="audit"><div class="mbo">'
  .mboHead('لاگ ممیزی','append-only · تغییرناپذیر',
    '<button class="mbo-btn sm" >'.ic('download',11).'خروجی</button>')
  .'<div class="mbo-body">
  <div class="m-chips" data-select><span class="m-chip on">همه</span><span class="m-chip">Impersonation</span><span class="m-chip">تغییر پلن</span><span class="m-chip">تعلیق</span></div>
  <div class="m-list">'
  .mAuRow('۲۶ اردی ۹:۵۲','رضا مهدوی','تغییر پلن (تجاری ← پیشرفته)','استودیو نقش',false)
  .mAuRow('۲۶ اردی ۹:۳۰','سارا کریمی','ورود به اکانت مشتری','آژانس تجریش',true)
  .mAuRow('۲۵ اردی ۱۸:۰۴','رضا مهدوی','تعلیق اکانت','داده‌پرداز پویا',false)
  .mAuRow('۲۵ اردی ۱۴:۱۲','بهنام اسدی','ثبت پرداخت فاکتور','استودیو نقش',false)
  .mAuRow('۲۴ اردی ۱۱:۰۰','سارا کریمی','ورود به اکانت مشتری','شتاب‌دهندهٔ آوا',true)
  .'</div><div class="cd-note">'.ic('shield',12).'هیچ ویرایش یا حذفی روی این لاگ ممکن نیست.</div>'
  .'</div></div></div>';

/* ── impersonation ── */
$pImp='<div data-panel="impersonation"><div class="m-impview">
  <div class="m-impban">
    <span class="mib-ic">'.ic('eye',14).'</span>
    <div class="mib-x"><b>ورود به‌عنوان مدیر سامانه</b><span>میزکار: آژانس تجریش · ثبت در لاگ ممیزی</span></div>
    <button class="mib-exit" data-goto="customer">'.ic('logout',12).'خروج</button>
  </div>
  <div class="m-impmock">
    <div class="mim-top"><span class="mim-lg"></span><span class="mim-nm">میزیتو — آژانس تجریش</span></div>
    <div class="mim-body">
      <div class="mim-ph"></div>
      <div class="mim-cards"><div class="mim-cd"></div><div class="mim-cd"></div></div>
      <div class="mim-lines"><span></span><span></span><span></span></div>
    </div>
    <div class="mim-nav"><span class="on"></span><span></span><span></span><span></span></div>
  </div>
  <div class="m-impcap mono">'.ic('shield',11).' بنر همواره و غیرقابل‌بستن است — اپلیکیشن مشتری فقط برای نمایش شبیه‌سازی شده.</div>
</div></div>';

/* ── drawers ── */
$drawers='
<div class="drawer" id="dr-impersonate"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3 style="color:var(--warn)">ورود به اکانت مشتری</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px;font-size:12.5px;color:var(--ink-2);line-height:1.9">
    شما به‌عنوان اپراتور وارد میزکار <b>«آژانس تجریش»</b> می‌شوید و دادهٔ واقعی مشتری را می‌بینید. این نشست در لاگ ممیزی ثبت و بنر هشدار همواره نمایش داده می‌شود.</div></div>
  <div class="m-drfoot"><button class="mbo-btn" data-close>انصراف</button>
    <button class="mbo-btn" data-close style="background:var(--warn);color:#fff;border-color:var(--warn)">تأیید و ورود</button></div>
</div></div>
<div class="drawer" id="dr-suspend"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>تعلیق اکانت مشتری</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px;font-size:12.5px;color:var(--ink-2);line-height:1.9">
    با تعلیق میزکار «آژانس تجریش» دسترسی همهٔ اعضا قطع می‌شود اما داده‌ها حفظ می‌مانند. این اقدام قابل بازگشت است.</div></div>
  <div class="m-drfoot"><button class="mbo-btn" data-close>انصراف</button>
    <button class="mbo-btn warn" data-close>تعلیق اکانت</button></div>
</div></div>
<div class="drawer" id="dr-plan"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>تغییر پلن و سهمیه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px">
    <div class="m-fld"><label>پلن</label><select class="m-sel"><option>پایه</option><option>تجاری</option><option selected>پیشرفته</option></select></div>
    <div class="m-fld"><label>سقف کاربر</label><input value="۱۵"></div>
    <div class="m-fld" style="margin-bottom:0"><label>تاریخ انقضا</label><input value="۱۲ اسفند ۱۴۰۴"></div>
    <div class="ml-note" style="margin-top:10px">'.ic('flag',13).'<span>کاهش سقف به زیر تعداد فعلی اعضا (۹) مسدود است.</span></div>
  </div></div>
  <div class="m-drfoot"><button class="mbo-btn" data-close>انصراف</button><button class="mbo-btn primary" data-close>ذخیره</button></div>
</div></div>
<div class="drawer" id="dr-invoice"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>جزئیات فاکتور</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:6px 14px 14px">
    <div class="rev-row"><span class="rv-k">مشتری</span><span class="rv-v">داده‌پرداز پویا</span></div>
    <div class="rev-row"><span class="rv-k">مبلغ</span><span class="rv-v mono">۱٬۲۰۰٬۰۰۰ تومان</span></div>
    <div class="rev-row"><span class="rv-k">صدور</span><span class="rv-v mono">۱ اردیبهشت ۱۴۰۴</span></div>
    <div class="rev-row"><span class="rv-k">سررسید</span><span class="rv-v mono">۸ اردیبهشت ۱۴۰۴</span></div>
    <div class="rev-row"><span class="rv-k">وضعیت</span><span class="rv-v"><span class="bo-st warn">معوق</span></span></div>
  </div></div>
  <div class="m-drfoot"><button class="mbo-btn" data-close>'.ic('print',12).'چاپ</button><button class="mbo-btn primary" data-close>'.ic('check',12).'ثبت پرداخت</button></div>
</div></div>
<div class="drawer" id="dr-operator"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>اپراتور</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:14px">
    <div class="m-fld"><label>نام و نام خانوادگی</label><input placeholder="نام اپراتور"></div>
    <div class="m-fld"><label>ایمیل</label><input placeholder="operator@mizito.platform"></div>
    <div class="m-fld" style="margin-bottom:0"><label>نقش داخلی</label>
      <select class="m-sel"><option>super-admin</option><option>support</option><option>billing</option><option>read-only</option></select></div>
  </div></div>
  <div class="m-drfoot"><button class="mbo-btn" data-close>انصراف</button><button class="mbo-btn primary" data-close>ذخیره</button></div>
</div></div>
';

$P['admin'] = [
'title'=>'پنل مدیر سامانه',
'label'=>'B.01 Super-Admin / Back-office',
'bare'=>true,
'css'=>'
.bo-root{--ac:oklch(0.55 0.16 292);--ac-soft:oklch(0.95 0.035 292);--ac-ink:oklch(0.44 0.15 292);
  --bo-side:oklch(0.27 0.024 285)}
.screen{display:flex;flex-direction:column}
.proto-m{position:sticky;top:0;z-index:5;display:flex;align-items:center;background:oklch(0.18 0.02 285);
  color:oklch(0.98 0.005 285);height:42px;overflow-x:auto;white-space:nowrap;padding:0 8px;flex:0 0 auto}
.proto-m::-webkit-scrollbar{height:0}
.pm-lab{font-family:var(--mono);font-size:9px;letter-spacing:.05em;text-transform:uppercase;
  color:oklch(0.62 0.02 285);display:flex;align-items:center;gap:6px;padding-inline-end:8px;flex:0 0 auto}
.pm-lab .dt{width:6px;height:6px;background:var(--ac);flex:0 0 auto}
.pm-tab{padding:0 10px;height:42px;display:flex;align-items:center;font-size:11.5px;flex:0 0 auto;
  color:oklch(0.70 0.015 285);border-bottom:2px solid transparent}
.pm-tab.on{color:#fff;border-bottom-color:var(--ac);font-weight:500}
[data-tabscope]>[data-panel]{display:none}
[data-tabscope]>[data-panel].on{display:block}

/* login */
.mbo-login{min-height:calc(100dvh - 42px);display:grid;place-items:center;padding:24px 18px;
  background:oklch(0.21 0.022 285);
  background-image:linear-gradient(oklch(0.24 0.022 285) 1px,transparent 1px),linear-gradient(90deg,oklch(0.24 0.022 285) 1px,transparent 1px);
  background-size:28px 28px}
.ml-box{width:100%;background:var(--paper);border:1px solid oklch(0.12 0.02 285);
  box-shadow:0 30px 70px -25px rgba(0,0,0,.7)}
.ml-brand{display:flex;align-items:center;gap:11px;padding:16px 18px;background:var(--bo-side);color:#fff}
.bo-logo{width:34px;height:34px;background:var(--ac);color:#fff;display:grid;place-items:center;flex:0 0 auto}
.ml-brand b{font-size:15px;font-weight:600;display:block}
.ml-brand span{font-family:var(--mono);font-size:8.5px;letter-spacing:.12em;color:oklch(0.68 0.014 285)}
.ml-body{padding:18px}
.ml-body h2{font-size:17px;font-weight:600}
.ml-body>p{font-size:12px;color:var(--ink-3);margin:6px 0 15px}
.ml-fld{margin-bottom:12px}
.ml-fld label{display:block;font-family:var(--mono);font-size:9px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.ml-fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:11px 10px;
  font-size:13.5px;outline:none;font-family:var(--sans);color:var(--ink)}
.ml-pass{display:flex;border:1px solid var(--rule);background:var(--paper-2)}
.ml-pass input{flex:1;border:none;background:transparent;padding:11px 10px;font-size:13.5px;outline:none}
.ml-eye{width:42px;display:grid;place-items:center;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.ml-eye.on{color:var(--ac);background:var(--paper-sunk)}
.ml-note{display:flex;gap:8px;padding:10px 11px;background:var(--ac-soft);
  border:1px solid color-mix(in oklch,var(--ac),transparent 75%);font-size:11.5px;color:var(--ac-ink);
  line-height:1.7;margin:13px 0}
.ml-note .i{flex:0 0 auto;margin-top:1px}
.ml-foot{font-family:var(--mono);font-size:9px;color:var(--ink-4);text-align:center;margin-top:12px}

/* buttons */
.mbo-btn{height:38px;padding:0 13px;border:1px solid var(--rule);background:var(--paper);
  font-family:var(--sans);font-size:12.5px;color:var(--ink);display:inline-flex;align-items:center;
  gap:6px;white-space:nowrap;flex:0 0 auto}
.mbo-btn .i{width:13px;height:13px}
.mbo-btn:active{background:var(--paper-2)}
.mbo-btn.primary{background:var(--ac);color:#fff;border-color:var(--ac)}
.mbo-btn.warn{color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)}
.mbo-btn.sm{height:32px;padding:0 10px;font-size:11.5px}
.mbo-btn.xs{height:28px;padding:0 9px;font-size:11px}
.mbo-btn.block{width:100%;justify-content:center;height:46px;font-size:13.5px}

/* shell */
.mbo{display:flex;flex-direction:column;min-height:calc(100dvh - 42px)}
.mbo-head{background:var(--bo-side);color:#fff;padding:12px 14px;flex:0 0 auto}
.mbh-x{display:flex;flex-direction:column;gap:2px}
.mbo-badge{font-family:var(--mono);font-size:8px;letter-spacing:.08em;color:oklch(0.70 0.02 285)}
.mbo-head b{font-size:16px;font-weight:600}
.mbh-s{font-family:var(--mono);font-size:9.5px;color:oklch(0.70 0.02 285)}
.mbh-a{display:flex;gap:7px;margin-top:10px;flex-wrap:wrap}
.mbh-a .mbo-btn{background:oklch(0.32 0.026 285);border-color:oklch(0.38 0.022 285);color:#fff}
.mbh-a .mbo-btn.primary{background:var(--ac);border-color:var(--ac)}
.mbo-body{flex:1;padding:14px;background:var(--bg)}

/* kpi */
.mkpi-grid{display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-bottom:12px}
.mkpi{border:1px solid var(--rule);background:var(--paper);padding:11px 12px}
.mk-k{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block}
.mk-v{font-family:var(--mono);font-size:21px;font-weight:600;display:block;margin:6px 0 4px}
.mk-d{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.mk-d.up{color:oklch(0.50 0.10 150)}.mk-d.warn{color:var(--warn)}

.mbo-card{border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.mbo-card:last-child{margin-bottom:0}
.mbc-h{font-size:12.5px;font-weight:600;padding:10px 12px;border-bottom:1px solid var(--rule-soft);
  display:flex;align-items:center;gap:8px}
.mbc-h .mbc-c{margin-inline-start:auto;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);font-weight:400}
.mbc-h .mbo-btn{margin-inline-start:auto}
.mbc-in{padding:13px 12px}

.m-growth{display:flex;gap:9px;align-items:flex-end;height:104px}
.mg-col{flex:1;display:flex;align-items:flex-end;justify-content:center;gap:3px;height:100%}
.mg-b{width:42%;background:oklch(0.62 0.10 200)}
.mg-b.ac{background:var(--ac)}
.mg-leg{display:flex;gap:14px;margin-top:10px}
.mg-leg span{display:flex;align-items:center;gap:5px;font-size:10.5px;color:var(--ink-2)}
.mg-leg i{width:9px;height:9px;background:oklch(0.62 0.10 200)}
.mg-leg i.ac{background:var(--ac)}
.m-donut-wrap{display:flex;align-items:center;gap:16px}
.m-donut{width:96px;height:96px;border-radius:50%;flex:0 0 auto;display:grid;place-items:center}
.m-donut span{width:54px;height:54px;background:var(--paper);border-radius:50%;display:grid;place-items:center}
.m-donut b{font-family:var(--mono);font-size:17px;font-weight:600}
.m-dleg{flex:1;display:grid;gap:8px}
.m-dleg div{display:flex;align-items:center;gap:7px;font-size:12px;color:var(--ink-2)}
.m-dleg .dd{width:10px;height:10px;flex:0 0 auto}
.m-dleg b{margin-inline-start:auto;font-family:var(--mono);color:var(--ink)}

.m-alert{display:flex;align-items:center;gap:10px;padding:10px 12px;border-top:1px solid var(--rule-soft)}
.m-alert .ma-ic{width:26px;height:26px;display:grid;place-items:center;border:1px solid var(--rule);
  background:var(--paper-2);color:var(--ink-3);flex:0 0 auto}
.m-alert .ma-ic.warn{background:var(--warn-soft);color:var(--warn);border-color:transparent}
.m-alert b{font-size:12px;font-weight:600;display:block}
.m-alert span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}

/* toolbar / chips / list */
.m-toolbar{display:flex;gap:8px;margin-bottom:10px}
.m-search{flex:1;display:flex;align-items:center;gap:7px;border:1px solid var(--rule);background:var(--paper);padding:9px 10px}
.m-search .i{color:var(--ink-3);flex:0 0 auto}
.m-search input{flex:1;min-width:0;border:none;background:transparent;outline:none;font-size:12.5px;font-family:var(--sans)}
.m-sel{border:1px solid var(--rule);background:var(--paper);padding:9px 8px;font-family:var(--sans);
  font-size:12px;color:var(--ink);outline:none}
.m-sel.sm{padding:7px 6px;font-size:11.5px}
.m-chips{display:flex;gap:7px;overflow-x:auto;margin-bottom:11px}
.m-chips::-webkit-scrollbar{height:0}
.m-chip{font-family:var(--mono);font-size:11px;border:1px solid var(--rule);background:var(--paper);
  padding:7px 11px;white-space:nowrap;flex:0 0 auto;min-height:32px;display:flex;align-items:center}
.m-chip.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.m-list{border:1px solid var(--rule);background:var(--paper)}
.m-row{display:flex;align-items:center;gap:9px;padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.m-row:last-child{border-bottom:none}
.m-row:active{background:var(--paper-2)}
.m-row.overdue{background:var(--warn-soft)}
.m-row-x{flex:1;min-width:0}
.m-r1{display:flex;align-items:center;gap:7px;flex-wrap:wrap}
.m-r1 b{font-size:13px;font-weight:600}
.m-r2{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:4px}
.m-row>.i{color:var(--ink-4);flex:0 0 auto}
.m-pager{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-align:center;margin-top:10px}
.bo-st{font-family:var(--mono);font-size:9px;padding:2px 7px;white-space:nowrap;
  background:var(--paper-2);border:1px solid var(--rule);color:var(--ink-2)}
.bo-st.ok{background:var(--ok-soft);color:oklch(0.42 0.10 150);border-color:transparent}
.bo-st.warn{background:var(--warn-soft);color:var(--warn);border-color:transparent}
.bo-st.idle{background:var(--paper-sunk);color:var(--ink-3)}
.bo-st.ac{background:var(--ac-soft);color:var(--ac-ink);border-color:transparent}
.plan-pill{font-family:var(--mono);font-size:9.5px;background:var(--ac-soft);color:var(--ac-ink);padding:1px 6px}
.cap.near{color:var(--warn);font-weight:600}

/* customer detail */
.m-cdhead{display:flex;align-items:center;gap:11px;margin-bottom:12px}
.m-cdav{width:44px;height:44px;background:var(--ac);color:#fff;display:grid;place-items:center;
  font-size:14px;font-weight:600;flex:0 0 auto}
.m-cdname{font-size:16px;font-weight:600;display:flex;align-items:center;gap:8px}
.m-cdacts{display:flex;gap:7px;flex-wrap:wrap;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--rule)}
.modtabs{display:flex;overflow-x:auto;border-bottom:1px solid var(--rule);margin-bottom:12px}
.modtabs::-webkit-scrollbar{height:0}
.modtab{padding:9px 13px;font-size:12px;color:var(--ink-2);border-bottom:2px solid transparent;
  white-space:nowrap;flex:0 0 auto}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ac)}
.cd-body>[data-panel]{display:none}
.cd-body>[data-panel].on{display:block}
.cd-fact{border:1px solid var(--rule);background:var(--paper);padding:11px 12px;margin-bottom:8px}
.cd-fact .k{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block}
.cd-fact .v{font-size:12.5px;color:var(--ink);margin-top:5px;display:flex;align-items:center;gap:6px}
.cd-fact .v.mono{font-family:var(--mono);font-size:11px}
.ff-row{display:flex;align-items:center;gap:10px;padding:10px 12px;border-top:1px solid var(--rule-soft);font-size:12.5px}
.ff-row b{flex:1;font-weight:500}
.bo-tgl{width:38px;height:22px;background:var(--rule-strong);border-radius:11px;position:relative;flex:0 0 auto}
.bo-tgl::after{content:"";position:absolute;width:16px;height:16px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.bo-tgl.on{background:var(--ac)}
.bo-tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.cd-meter{border:1px solid var(--rule);background:var(--paper);padding:11px 12px;margin-bottom:8px}
.cm-h{display:flex;justify-content:space-between;font-size:12px;color:var(--ink-2);margin-bottom:7px}
.cm-h .mono{font-family:var(--mono);font-size:11px}
.cm-bar{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.cm-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--ac)}
.cd-note{display:flex;align-items:center;gap:7px;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);
  margin-top:10px;line-height:1.6}
.m-tl{border:1px solid var(--rule);background:var(--paper)}
.tl-row{display:flex;gap:10px;padding:10px 12px;border-bottom:1px solid var(--rule-soft)}
.tl-row:last-child{border-bottom:none}
.tl-d{width:8px;height:8px;background:var(--ac);margin-top:4px;flex:0 0 auto}
.tl-row b{font-size:12px;font-weight:600;display:block}
.tl-row span{font-size:9.5px;color:var(--ink-3)}

/* wizard */
.m-ncsteps{display:flex;border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.m-ncstep{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;padding:9px 3px;
  font-size:10px;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.m-ncstep:first-child{border-inline-start:none}
.m-ncstep .ns-n{width:19px;height:19px;display:grid;place-items:center;border:1px solid var(--rule-strong);
  font-family:var(--mono);font-size:9.5px}
.m-ncstep.on{color:var(--ink);font-weight:600;background:var(--paper-2)}
.m-ncstep.on .ns-n{background:var(--ac);color:#fff;border-color:var(--ac)}
.m-ncwrap>[data-panel]{display:none}
.m-ncwrap>[data-panel].on{display:block}
.m-fld{margin-bottom:11px}
.m-fld label{display:block;font-family:var(--mono);font-size:9px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.m-fld input,.m-fld .m-sel{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:11px 10px;
  font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.m-planpick{display:grid;gap:7px}
.m-pp{display:flex;align-items:center;gap:9px;border:1px solid var(--rule);background:var(--paper);padding:10px 11px}
.m-pp.on{border-color:var(--ac);background:var(--ac-soft)}
.m-pp .pp-r{width:16px;height:16px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;position:relative}
.m-pp.on .pp-r{border-color:var(--ac)}
.m-pp.on .pp-r::after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--ac)}
.m-pp b{font-size:12.5px;font-weight:600}
.m-pp span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-inline-start:auto}
.m-ffchips{display:flex;gap:6px;flex-wrap:wrap}
.ff-chip{font-family:var(--mono);font-size:10.5px;border:1px solid var(--rule);background:var(--paper);
  padding:7px 10px;color:var(--ink-3);min-height:32px;display:flex;align-items:center}
.ff-chip.on{background:var(--ac);color:#fff;border-color:var(--ac)}
.m-ncfoot{display:flex;gap:9px;margin-top:12px}
.m-ncfoot .mbo-btn{flex:1;justify-content:center;height:44px}
.rev-row{display:flex;gap:10px;padding:8px 0;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.rev-row:last-of-type{border-bottom:none}
.rv-k{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);width:64px;flex:0 0 auto}
.rv-v{color:var(--ink);display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.rv-v.mono{font-family:var(--mono);font-size:11px}

/* plans */
.m-plancard{display:flex;align-items:center;gap:10px;border:1px solid var(--rule);background:var(--paper);
  padding:12px;margin-bottom:9px}
.m-plancard.cur{border-color:var(--ac);border-width:2px}
.m-plancard .mpc-x{flex:1}
.m-plancard b{font-size:13.5px;font-weight:600;display:block}
.m-plancard .mono{font-size:9.5px;color:var(--ink-3)}
.mpc-s{font-size:9.5px;color:var(--ink-3)}
.mtbl-wrap{overflow-x:auto;border:1px solid var(--rule)}
.mtbl{border-collapse:collapse;font-size:11.5px;width:100%}
.mtbl th{background:var(--paper-2);border-bottom:1px solid var(--rule);padding:8px 9px;text-align:start;
  font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);font-weight:500;white-space:nowrap}
.mtbl td{border-bottom:1px solid var(--rule-soft);padding:8px 9px;color:var(--ink-2);text-align:center}
.mtbl td:first-child{text-align:start}
.mtbl tr:last-child td{border-bottom:none}
.mtbl td.y{color:oklch(0.45 0.10 150);font-weight:600}
.mtbl td.n{color:var(--ink-4)}

/* support */
.m-tklist{border:1px solid var(--rule);background:var(--paper);margin-bottom:12px}
.m-tk{display:flex;align-items:center;gap:9px;padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.m-tk:last-child{border-bottom:none}
.m-tk.on{background:var(--ac-soft);border-inline-start:2px solid var(--ac)}
.m-tk-x{flex:1;min-width:0}
.m-tk-x b{font-size:12.5px;font-weight:600;display:block}
.m-tk-x span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.m-thread{padding:13px 12px;display:flex;flex-direction:column;gap:11px}
.m-msg{display:flex;gap:8px;max-width:88%}
.m-msg.op{flex-direction:row-reverse;margin-inline-start:auto}
.m-av{width:28px;height:28px;background:var(--paper-sunk);border:1px solid var(--rule);
  display:grid;place-items:center;font-size:9.5px;font-weight:600;flex:0 0 auto}
.m-av.op{background:var(--ac);color:#fff;border-color:var(--ac)}
.m-mb{border:1px solid var(--rule);background:var(--paper-2);padding:8px 10px}
.m-msg.op .m-mb{background:var(--ac-soft);border-color:transparent}
.m-meta{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);margin-bottom:3px}
.m-mb p{font-size:12px;color:var(--ink-2);line-height:1.7}
.m-reply{border-top:1px solid var(--rule-soft);padding:11px 12px}
.m-reply textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px;
  font-family:var(--sans);font-size:12.5px;outline:none;resize:none;min-height:52px;color:var(--ink)}
.m-reply-b{display:flex;align-items:center;gap:7px;margin-top:8px}
.m-reply-b .m-sel{flex:1}

/* audit */
.m-au{padding:11px 12px;border-bottom:1px solid var(--rule-soft)}
.m-au:last-child{border-bottom:none}
.m-au.imp{background:var(--ac-soft)}
.m-au-h{display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.m-au-h b{font-size:12px;font-weight:600}
.imp-tag{font-family:var(--mono);font-size:8.5px;background:var(--ac);color:#fff;padding:2px 6px;
  display:inline-flex;align-items:center;gap:3px}
.m-au-m{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:4px}

/* impersonation */
.m-impview{min-height:calc(100dvh - 42px);display:flex;flex-direction:column;background:var(--paper-sunk)}
.m-impban{display:flex;align-items:center;gap:10px;padding:10px 13px;background:var(--warn);color:#fff;flex:0 0 auto}
.mib-ic{width:28px;height:28px;display:grid;place-items:center;background:rgba(255,255,255,.18);flex:0 0 auto}
.mib-x{flex:1;min-width:0}
.mib-x b{font-size:12px;font-weight:600;display:block}
.mib-x span{font-family:var(--mono);font-size:8.5px;opacity:.92;display:block}
.mib-exit{height:30px;padding:0 10px;background:#fff;color:var(--warn);border:none;font-family:var(--sans);
  font-size:11px;font-weight:600;display:inline-flex;align-items:center;gap:5px;flex:0 0 auto}
.m-impmock{flex:1;margin:14px;border:1px solid var(--rule);background:var(--paper);overflow:hidden;opacity:.6}
.mim-top{display:flex;align-items:center;gap:8px;height:38px;background:#000;padding:0 12px}
.mim-lg{width:16px;height:16px;background:#fff}
.mim-nm{color:#fff;font-size:11px;font-weight:600}
.mim-body{padding:14px}
.mim-ph{height:20px;width:140px;background:var(--rule);margin-bottom:13px}
.mim-cards{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:13px}
.mim-cd{height:60px;border:1px solid var(--rule);background:var(--paper-2)}
.mim-lines{display:grid;gap:8px}
.mim-lines span{height:11px;background:var(--rule-soft)}
.mim-lines span:nth-child(2){width:78%}
.mim-lines span:nth-child(3){width:55%}
.mim-nav{display:flex;gap:0;border-top:1px solid var(--rule)}
.mim-nav span{flex:1;height:34px;border-inline-start:1px solid var(--rule)}
.mim-nav span:first-child{border-inline-start:none}
.mim-nav span.on{background:var(--accent-soft)}
.m-impcap{display:flex;align-items:center;gap:6px;padding:0 14px 14px;font-size:9px;color:var(--ink-3);line-height:1.6}

.m-drfoot{display:flex;gap:8px;padding:12px 14px;border-top:1px solid var(--rule);flex:0 0 auto}
.m-drfoot .mbo-btn{flex:1;justify-content:center;height:42px}
',
'screen'=>$pb.'<div data-tabscope>'
  .$pLogin.$pDash.$pCust.$pCustD.$pNewC.$pPlans.$pBill.$pSup.$pOps.$pAudit.$pImp
  .'</div>',
'drawers'=>$drawers,
];
