<?php
/* Super-Admin / Back-office panel — desktop. Shell-less ("bare"); a deliberately
   distinct visual language (slate console + violet accent) so the operator never
   confuses it with the customer app. A prototype navigator switches every screen.
   NOTE: per the UI guide §5.11.14 this whole area is inferred [فرض]. */

if(!function_exists('boItem')){
function boItem($key,$icon,$label,$active,$badge=''){
  $b=$badge!==''?'<span class="bi-badge">'.$badge.'</span>':'';
  return '<a class="bo-item'.($key===$active?' on':'').'" data-goto="'.$key.'">'
    .'<span class="bi-ic">'.ic($icon,15).'</span><span class="bi-l">'.$label.'</span>'.$b.'</a>';
}}
if(!function_exists('boSide')){
function boSide($active){
  return '<aside class="bo-side">'
    .'<div class="bo-brand"><span class="bo-logo">'.ic('shield',16).'</span>'
    .'<div class="bo-bx"><b>Mizito</b><span>PLATFORM CONSOLE</span></div></div>'
    .'<nav class="bo-nav">'
    .'<div class="bo-navsec"><div class="bo-nl">نمای کلی</div>'
    .boItem('dashboard','dashboard','داشبورد پلتفرم',$active).'</div>'
    .'<div class="bo-navsec"><div class="bo-nl">مدیریت مشتری</div>'
    .boItem('customers','building','مشتریان / میزکارها',$active,'۲۴')
    .boItem('plans','star','پلن‌ها',$active).'</div>'
    .'<div class="bo-navsec"><div class="bo-nl">مالی و پشتیبانی</div>'
    .boItem('billing','money','صورت‌حساب‌ها',$active,'۵')
    .boItem('support','ticket','صف پشتیبانی',$active,'۸').'</div>'
    .'<div class="bo-navsec"><div class="bo-nl">سامانه</div>'
    .boItem('operators','users','اپراتورها',$active)
    .boItem('audit','reports','لاگ ممیزی',$active).'</div>'
    .'<div class="bo-side-foot"><span class="bo-op-av">ر.م</span>'
    .'<div class="bo-op-x"><b>رضا مهدوی</b><span>super-admin</span></div>'
    .ic('logout',14).'</div>'
    .'</aside>';
}}
if(!function_exists('boShell')){
function boShell($active,$title,$sub,$content,$actions=''){
  return '<div class="bo-app">'.boSide($active)
    .'<div class="bo-main"><header class="bo-head">'
    .'<div class="bo-ht"><span class="bo-badge">BACK-OFFICE</span><h1>'.$title.'</h1>'
    .'<span class="bo-hsub">'.$sub.'</span></div>'
    .'<div class="bo-hacts">'.$actions.'</div></header>'
    .'<div class="bo-content">'.$content.'</div></div></div>';
}}
if(!function_exists('kpi')){
function kpi($label,$value,$delta,$tone=''){
  return '<div class="kpi"><div class="kpi-k">'.$label.'</div>'
    .'<div class="kpi-v">'.$value.'</div>'
    .'<div class="kpi-d '.$tone.'">'.$delta.'</div></div>';
}}

/* ───────────── login ───────────── */
$pLogin='<div data-panel="login" class="on"><div class="bo-login">
  <div class="bo-loginbox">
    <div class="bl-brand"><span class="bo-logo lg">'.ic('shield',22).'</span>
      <div><b>Mizito</b><span>PLATFORM CONSOLE</span></div></div>
    <div class="bl-body">
      <h2>ورود اپراتور سامانه</h2>
      <p>این پنل از اپلیکیشن مشتری جداست. ورود فقط برای اپراتورهای پلتفرم.</p>
      <div class="bl-fld"><label>ایمیل یا نام کاربری</label><input value="reza.m@mizito.platform"></div>
      <div class="bl-fld"><label>رمز عبور</label>
        <div class="bl-pass"><input type="password" value="••••••••••"><span class="bl-eye" data-toggle>'.ic('eye',15).'</span></div></div>
      <div class="bl-note">'.ic('shield',13).'<span>احراز هویت دومرحله‌ای برای پنل اپراتور <b>الزامی</b> است؛ پس از ورود، کد یک‌بارمصرف درخواست می‌شود.</span></div>
      <button class="bo-btn primary block" data-goto="dashboard">'.ic('logout',13).'ورود به کنسول</button>
    </div>
    <div class="bl-foot">guard جدا از اپلیکیشن مشتری · IP محدودشده</div>
  </div>
</div></div>';

/* ───────────── dashboard ───────────── */
$dashContent='
<div class="kpi-row">'
  .kpi('مشتریان فعال','۲۱','+۳ این ماه','up')
  .kpi('کاربران کل','۳۴۸','+۲۹ این ماه','up')
  .kpi('میزکارهای تعلیق‌شده','۲','نیازمند پیگیری','warn')
  .kpi('درآمد ماهانه','۴۸٫۵M','+۱۲٪ نسبت به ماه قبل','up')
.'</div>
<div class="dash-grid">
  <div class="bo-card"><div class="bo-card-h"><h3>روند رشد مشتری و درآمد</h3><span class="bo-card-m">۶ ماه گذشته · تقویم جلالی</span></div>
    <div class="bo-card-in"><div class="growth">
      <div class="g-bars">
        <div class="g-col"><span class="g-bar" style="height:38%"></span><span class="g-bar ac" style="height:30%"></span><span class="g-x">آذر</span></div>
        <div class="g-col"><span class="g-bar" style="height:46%"></span><span class="g-bar ac" style="height:40%"></span><span class="g-x">دی</span></div>
        <div class="g-col"><span class="g-bar" style="height:55%"></span><span class="g-bar ac" style="height:48%"></span><span class="g-x">بهمن</span></div>
        <div class="g-col"><span class="g-bar" style="height:62%"></span><span class="g-bar ac" style="height:58%"></span><span class="g-x">اسفند</span></div>
        <div class="g-col"><span class="g-bar" style="height:78%"></span><span class="g-bar ac" style="height:72%"></span><span class="g-x">فروردین</span></div>
        <div class="g-col"><span class="g-bar" style="height:92%"></span><span class="g-bar ac" style="height:88%"></span><span class="g-x">اردیبهشت</span></div>
      </div>
      <div class="g-leg"><span class="g-lk"><i></i>مشتریان</span><span class="g-lk"><i class="ac"></i>درآمد</span></div>
    </div></div></div>
  <div class="bo-card"><div class="bo-card-h"><h3>توزیع پلن‌ها</h3></div>
    <div class="bo-card-in"><div class="donut-wrap">
      <div class="donut" style="background:conic-gradient(var(--ac) 0 52%,oklch(0.62 0.10 200) 52% 81%,oklch(0.80 0.04 80) 81% 100%)"><span class="donut-h"><b>۲۱</b>اکانت</span></div>
      <div class="donut-leg">
        <div class="dl-row"><span class="dl-d" style="background:var(--ac)"></span>پیشرفته<span class="dl-v">۱۱</span></div>
        <div class="dl-row"><span class="dl-d" style="background:oklch(0.62 0.10 200)"></span>تجاری<span class="dl-v">۶</span></div>
        <div class="dl-row"><span class="dl-d" style="background:oklch(0.80 0.04 80)"></span>پایه<span class="dl-v">۴</span></div>
      </div>
    </div></div></div>
</div>
<div class="bo-card"><div class="bo-card-h"><h3>هشدارها و موارد نیازمند توجه</h3><span class="bo-card-m">۵ مورد</span></div>
  <div class="alert-row" data-goto="customer"><span class="al-ic warn">'.ic('flag',13).'</span><div class="al-x"><b>آژانس تجریش به سقف کاربر پلن نزدیک است</b><span>۹ از ۱۵ کاربر — ارتقای پلن پیشنهاد می‌شود</span></div>'.ic('caret',14).'</div>
  <div class="alert-row" data-goto="customer"><span class="al-ic warn">'.ic('clock',13).'</span><div class="al-x"><b>اشتراک «استودیو نقش» تا ۶ روز دیگر منقضی می‌شود</b><span>پلن تجاری — تمدید خودکار غیرفعال</span></div>'.ic('caret',14).'</div>
  <div class="alert-row" data-goto="support"><span class="al-ic">'.ic('ticket',13).'</span><div class="al-x"><b>۸ تیکت پشتیبانی باز</b><span>۲ تیکت با اولویت بالا بدون پاسخ</span></div>'.ic('caret',14).'</div>
  <div class="alert-row" data-goto="customer"><span class="al-ic warn">'.ic('archive',13).'</span><div class="al-x"><b>میزکار «داده‌پرداز پویا» تعلیق شده است</b><span>عدم پرداخت فاکتور — ۱۲ روز</span></div>'.ic('caret',14).'</div>
</div>';
$pDash='<div data-panel="dashboard">'.boShell('dashboard','داشبورد پلتفرم','نمای کلان سلامت کسب‌وکار',
  $dashContent,
  '<button class="bo-btn primary" data-goto="new-customer">'.ic('plus',12).'ساخت اکانت مشتری</button>').'</div>';

/* ───────────── customers ───────────── */
if(!function_exists('custRow')){
function custRow($ws,$owner,$plan,$used,$cap,$status,$exp,$last){
  $st=['فعال'=>'ok','تعلیق'=>'warn','منقضی'=>'idle'][$status];
  $near=$used>=$cap*0.8?' near':'';
  return '<tr data-goto="customer"><td><b>'.$ws.'</b></td><td>'.$owner.'</td>'
    .'<td><span class="plan-pill">'.$plan.'</span></td>'
    .'<td><span class="cap'.$near.'">'.$used.' / '.$cap.'</span></td>'
    .'<td><span class="bo-st '.$st.'">'.$status.'</span></td>'
    .'<td class="mono">'.$exp.'</td><td class="mono dim">'.$last.'</td>'
    .'<td><span class="row-go">'.ic('caret',13).'</span></td></tr>';
}}
$custContent='
<div class="bo-toolbar">
  <div class="bo-search">'.ic('search',13).'<input placeholder="جستجو بر نام میزکار، مالک یا ایمیل…"></div>
  <select class="bo-sel"><option>همهٔ پلن‌ها</option><option>پایه</option><option>تجاری</option><option>پیشرفته</option></select>
  <select class="bo-sel"><option>همهٔ وضعیت‌ها</option><option>فعال</option><option>تعلیق</option><option>منقضی</option></select>
  <span class="bo-tb-c">۲۴ مشتری</span>
</div>
<div class="bo-table-wrap"><table class="bo-table">
  <thead><tr><th>نام میزکار '.ic('caret',10).'</th><th>مالک</th><th>پلن</th><th>کاربر / سقف</th><th>وضعیت</th><th>انقضا</th><th>آخرین فعالیت</th><th></th></tr></thead>
  <tbody>'
  .custRow('آژانس تجریش','نیما کاظمی','پیشرفته',9,15,'فعال','۱۲ اسفند ۱۴۰۴','۱۲ دقیقه پیش')
  .custRow('استودیو نقش','مهسا رستمی','تجاری',7,10,'فعال','۲۴ اردیبهشت ۱۴۰۴','۲ ساعت پیش')
  .custRow('داده‌پرداز پویا','کاوه صبوری','پایه',3,5,'تعلیق','۸ خرداد ۱۴۰۴','۱۲ روز پیش')
  .custRow('شتاب‌دهندهٔ آوا','لیلا فرهی','پیشرفته',14,15,'فعال','۳۰ مهر ۱۴۰۴','دیروز')
  .custRow('گروه معماری بهار','سعید نیک‌خواه','تجاری',5,10,'فعال','۱۹ آبان ۱۴۰۴','۴ ساعت پیش')
  .custRow('چاپ و نشر مهر','حسین عابدی','پایه',5,5,'منقضی','۲ فروردین ۱۴۰۴','۳۱ روز پیش')
  .'</tbody>
</table></div>
<div class="bo-pager"><span class="mono">نمایش ۱–۶ از ۲۴</span>
  <div class="bo-pg"><button class="bo-btn sm">'.ic('fwd',11).'قبلی</button>
    <button class="bo-btn sm on">۱</button><button class="bo-btn sm">۲</button><button class="bo-btn sm">۳</button>
    <button class="bo-btn sm">بعدی'.ic('back',11).'</button></div>
</div>';
$pCust='<div data-panel="customers">'.boShell('customers','مشتریان / میزکارها','یافتن و مدیریت همهٔ اکانت‌های مشتری',
  $custContent,
  '<button class="bo-btn primary" data-goto="new-customer">'.ic('plus',12).'اکانت مشتری جدید</button>').'</div>';

/* ───────────── customer detail ───────────── */
$cdOverview='<div data-panel="cd-overview" class="on"><div class="cd-grid">
  <div class="cd-fact"><span class="k">پلن جاری</span><span class="v"><span class="plan-pill">پیشرفته</span> سالانه</span></div>
  <div class="cd-fact"><span class="k">تاریخ انقضا</span><span class="v mono">۱۲ اسفند ۱۴۰۴ · ۲۸۷ روز</span></div>
  <div class="cd-fact"><span class="k">مالک</span><span class="v">نیما کاظمی · ۰۹۱۲۱۱۱۲۲۳۳</span></div>
  <div class="cd-fact"><span class="k">تاریخ ساخت</span><span class="v mono">۵ فروردین ۱۴۰۳</span></div>
</div>
<div class="bo-card" style="margin-top:14px"><div class="bo-card-h"><h3>feature flagهای این مشتری</h3><span class="bo-card-m">از پلن پیشرفته</span></div>
  <div class="ff-row"><div class="ff-x"><b>گانت و وابستگی وظایف</b></div><span class="bo-tgl on" data-toggle></span></div>
  <div class="ff-row"><div class="ff-x"><b>دبیرخانه و گردش نامه</b></div><span class="bo-tgl on" data-toggle></span></div>
  <div class="ff-row"><div class="ff-x"><b>CRM پیشرفته</b></div><span class="bo-tgl on" data-toggle></span></div>
  <div class="ff-row"><div class="ff-x"><b>مانیتورینگ تیم</b></div><span class="bo-tgl on" data-toggle></span></div>
  <div class="ff-row"><div class="ff-x"><b>تماس تصویری در جلسات</b></div><span class="bo-tgl" data-toggle></span></div>
</div></div>';
$cdMembers='<div data-panel="cd-members"><div class="bo-table-wrap"><table class="bo-table">
  <thead><tr><th>عضو</th><th>نقش</th><th>سمت</th><th>آخرین ورود</th></tr></thead><tbody>
  <tr><td><b>نیما کاظمی</b></td><td><span class="bo-st ac">مالک</span></td><td>مدیر محصول</td><td class="mono dim">۱۲ دقیقه پیش</td></tr>
  <tr><td><b>مریم احمدی</b></td><td><span class="bo-st">مدیر</span></td><td>سرپرست پروژه</td><td class="mono dim">۱ ساعت پیش</td></tr>
  <tr><td><b>علی رحمانی</b></td><td><span class="bo-st">عضو</span></td><td>توسعهٔ بک‌اند</td><td class="mono dim">دیروز</td></tr>
  <tr><td><b>رضا یاوری</b></td><td><span class="bo-st idle">مهمان</span></td><td>—</td><td class="mono dim">۳ روز پیش</td></tr>
</tbody></table></div><div class="cd-note">'.ic('eye',12).'این فهرست برای اپراتور فقط‌خواندنی است.</div></div>';
$cdUsage='<div data-panel="cd-usage"><div class="cd-grid">
  <div class="cd-meter"><div class="cm-h"><span>کاربر</span><span class="mono">۹ / ۱۵</span></div><div class="cm-bar"><i style="width:60%"></i></div></div>
  <div class="cd-meter"><div class="cm-h"><span>فضای فایل</span><span class="mono">۲۱ / ۵۰ گیگابایت</span></div><div class="cm-bar"><i style="width:42%"></i></div></div>
  <div class="cd-meter"><div class="cm-h"><span>پروژهٔ فعال</span><span class="mono">۱۲ / نامحدود</span></div><div class="cm-bar"><i style="width:24%"></i></div></div>
  <div class="cd-meter"><div class="cm-h"><span>تماس API ماه</span><span class="mono">۳۸٪ سهمیه</span></div><div class="cm-bar"><i style="width:38%"></i></div></div>
</div></div>';
$cdActivity='<div data-panel="cd-activity"><div class="bo-tl">
  <div class="tl-row"><span class="tl-dot"></span><div class="tl-x"><b>ارتقا به پلن پیشرفته</b><span class="mono">۵ فروردین ۱۴۰۴ · توسط reza.m</span></div></div>
  <div class="tl-row"><span class="tl-dot"></span><div class="tl-x"><b>سقف کاربر از ۱۰ به ۱۵ افزایش یافت</b><span class="mono">۵ فروردین ۱۴۰۴ · توسط reza.m</span></div></div>
  <div class="tl-row"><span class="tl-dot"></span><div class="tl-x"><b>Impersonation برای رفع تیکت #۲۳۱</b><span class="mono">۲۰ اردیبهشت ۱۴۰۴ · توسط sara.k</span></div></div>
  <div class="tl-row"><span class="tl-dot"></span><div class="tl-x"><b>فاکتور تمدید سالانه صادر شد</b><span class="mono">۲ اسفند ۱۴۰۳ · سیستم</span></div></div>
</div></div>';
$custDetailContent='
<div class="cd-head">
  <div class="cd-hx"><span class="cd-av">آ.ت</span>
    <div><div class="cd-name">آژانس تجریش <span class="bo-st ok">فعال</span></div>
    <div class="cd-meta mono">شناسه: WS-1042 · tajrish.mizito.ir</div></div></div>
</div>
<div class="cd-actions">
  <button class="bo-btn" data-open="ad-plan">'.ic('star',12).'تغییر پلن و سهمیه</button>
  <button class="bo-btn">'.ic('clock',12).'تمدید اشتراک</button>
  <button class="bo-btn warn" data-open="ad-suspend">'.ic('archive',12).'تعلیق اکانت</button>
  <button class="bo-btn warn" data-open="ad-impersonate">'.ic('eye',12).'ورود به اکانت (Impersonation)</button>
</div>
<div data-tabscope>
<nav class="cd-tabs" data-tabset>
  <div class="cd-tab on" data-tab="cd-overview">نمای کلی</div>
  <div class="cd-tab" data-tab="cd-members">اعضا</div>
  <div class="cd-tab" data-tab="cd-usage">مصرف / سهمیه</div>
  <div class="cd-tab" data-tab="cd-activity">فعالیت</div>
</nav>
<div class="cd-body">'.$cdOverview.$cdMembers.$cdUsage.$cdActivity.'</div>
</div>';
$pCustDetail='<div data-panel="customer">'.boShell('customers','جزئیات مشتری','مدیریت اکانت، پلن، چرخهٔ عمر و پشتیبانی',
  $custDetailContent,
  '<button class="bo-btn" data-goto="customers">'.ic('fwd',11).'بازگشت به فهرست</button>').'</div>';

/* ───────────── new customer wizard ───────────── */
$ncSteps='<div class="nc-steps">';
foreach(['اطلاعات میزکار','اطلاعات مالک','پلن و سهمیه','مرور و تأیید'] as $i=>$x){
  $n=$i+1;
  $ncSteps.='<div class="nc-step'.($n===1?' on':'').'" data-tab="nc-'.$n.'"><span class="ns-n">'.$n.'</span>'.$x.'</div>';
}
$ncSteps.='</div>';
$nc1='<div data-panel="nc-1" class="on">
<div class="bo-card"><div class="bo-card-h"><h3>گام ۱ — اطلاعات میزکار</h3></div><div class="bo-card-in">
  <div class="bo-fld"><label>نام میزکار / سازمان</label><input placeholder="مثلاً: آژانس تجریش"></div>
  <div class="bo-fld"><label>شناسه / دامنهٔ فرعی</label><div class="bo-pre-in"><input placeholder="tajrish"><span class="bo-pre">.mizito.ir</span></div></div>
  <div class="bo-fld" style="margin-bottom:0"><label>کشور / منطقهٔ داده</label>
    <select class="bo-sel w"><option>ایران — مرکز داده تهران</option><option>اروپا — فرانکفورت</option></select></div>
</div></div>
<div class="nc-foot"><button class="bo-btn" data-goto="customers">انصراف</button>
  <button class="bo-btn primary" data-goto="nc-2">گام بعد'.ic('back',11).'</button></div></div>';
$nc2='<div data-panel="nc-2">
<div class="bo-card"><div class="bo-card-h"><h3>گام ۲ — اطلاعات مالک اکانت</h3></div><div class="bo-card-in">
  <div class="nc-2col"><div class="bo-fld"><label>نام</label><input placeholder="نام"></div>
    <div class="bo-fld"><label>نام خانوادگی</label><input placeholder="نام خانوادگی"></div></div>
  <div class="bo-fld"><label>ایمیل مالک</label><input placeholder="owner@example.com"></div>
  <div class="bo-fld"><label>شمارهٔ تماس</label><input placeholder="۰۹…"></div>
  <div class="bo-fld" style="margin-bottom:0"><label>روش تنظیم رمز اولیه</label>
    <select class="bo-sel w"><option>ارسال لینک فعال‌سازی به ایمیل مالک</option><option>تعیین رمز موقت توسط اپراتور</option></select></div>
</div></div>
<div class="nc-foot"><button class="bo-btn" data-goto="nc-1">'.ic('fwd',11).'گام قبل</button>
  <button class="bo-btn primary" data-goto="nc-3">گام بعد'.ic('back',11).'</button></div></div>';
$nc3='<div data-panel="nc-3">
<div class="bo-card"><div class="bo-card-h"><h3>گام ۳ — پلن و سهمیه</h3></div><div class="bo-card-in">
  <div class="bo-fld"><label>پلن اشتراک</label>
    <div class="plan-pick" data-select>
      <div class="pp-opt"><span class="pp-r"></span><div><b>پایه</b><span>۵ کاربر · ۵ گیگابایت</span></div></div>
      <div class="pp-opt"><span class="pp-r"></span><div><b>تجاری</b><span>۱۰ کاربر · ۲۰ گیگابایت</span></div></div>
      <div class="pp-opt on"><span class="pp-r"></span><div><b>پیشرفته</b><span>۱۵ کاربر · ۵۰ گیگابایت</span></div></div>
    </div></div>
  <div class="nc-2col"><div class="bo-fld"><label>سقف کاربر</label><input value="۱۵"></div>
    <div class="bo-fld"><label>تاریخ انقضا</label><input class="mono" value="۱۲ اسفند ۱۴۰۴"></div></div>
  <div class="bo-fld" style="margin-bottom:0"><label>feature flagها</label>
    <div class="ff-mini"><span class="ff-chip on" data-toggle>گانت</span><span class="ff-chip on" data-toggle>دبیرخانه</span>
      <span class="ff-chip on" data-toggle>CRM</span><span class="ff-chip on" data-toggle>مانیتورینگ</span>
      <span class="ff-chip" data-toggle>تماس تصویری</span></div></div>
</div></div>
<div class="nc-foot"><button class="bo-btn" data-goto="nc-2">'.ic('fwd',11).'گام قبل</button>
  <button class="bo-btn primary" data-goto="nc-4">گام بعد'.ic('back',11).'</button></div></div>';
$nc4='<div data-panel="nc-4">
<div class="bo-card"><div class="bo-card-h"><h3>گام ۴ — مرور و تأیید</h3></div><div class="bo-card-in">
  <div class="rev-row"><span class="rv-k">میزکار</span><span class="rv-v">آژانس تجریش · tajrish.mizito.ir</span></div>
  <div class="rev-row"><span class="rv-k">مالک</span><span class="rv-v">نیما کاظمی · owner@example.com</span></div>
  <div class="rev-row"><span class="rv-k">پلن</span><span class="rv-v"><span class="plan-pill">پیشرفته</span> · سقف ۱۵ کاربر</span></div>
  <div class="rev-row"><span class="rv-k">انقضا</span><span class="rv-v mono">۱۲ اسفند ۱۴۰۴</span></div>
  <div class="rev-row"><span class="rv-k">قابلیت‌ها</span><span class="rv-v">گانت، دبیرخانه، CRM، مانیتورینگ</span></div>
  <div class="bl-note" style="margin-top:6px">'.ic('mail',13).'<span>پس از ساخت، لینک فعال‌سازی به ایمیل مالک ارسال می‌شود.</span></div>
</div></div>
<div class="nc-foot"><button class="bo-btn" data-goto="nc-3">'.ic('fwd',11).'گام قبل</button>
  <button class="bo-btn primary" data-goto="customers">'.ic('check',12).'ساخت اکانت مشتری</button></div></div>';
$ncContent='<div class="nc-wrap" data-tabset data-tabscope>'.$ncSteps.$nc1.$nc2.$nc3.$nc4.'</div>';
$pNewCust='<div data-panel="new-customer">'.boShell('customers','ساخت اکانت مشتری جدید','ایجاد هم‌زمان میزکار، اکانت مالک و تخصیص پلن',$ncContent).'</div>';

/* ───────────── plans ───────────── */
if(!function_exists('ffCell')){ function ffCell($on){ return '<td class="ff-c">'.($on?'<span class="ff-y">'.ic('check',11).'</span>':'<span class="ff-n">—</span>').'</td>'; } }
$plansContent='
<div class="plan-cards">
  <div class="plan-card-bo"><div class="pc-nm">پایه</div><div class="pc-pr">۰<small>تومان</small></div>
    <div class="pc-cap">۵ کاربر · ۵ گیگابایت</div><div class="pc-sub mono">۴ مشترک</div>
    <button class="bo-btn sm block" data-open="ad-plan">'.ic('edit',11).'ویرایش</button></div>
  <div class="plan-card-bo"><div class="pc-nm">تجاری</div><div class="pc-pr">۱٫۲M<small>تومان / سال</small></div>
    <div class="pc-cap">۱۰ کاربر · ۲۰ گیگابایت</div><div class="pc-sub mono">۶ مشترک</div>
    <button class="bo-btn sm block" data-open="ad-plan">'.ic('edit',11).'ویرایش</button></div>
  <div class="plan-card-bo cur"><div class="pc-nm">پیشرفته</div><div class="pc-pr">۲٫۴M<small>تومان / سال</small></div>
    <div class="pc-cap">۱۵ کاربر · ۵۰ گیگابایت</div><div class="pc-sub mono">۱۱ مشترک</div>
    <button class="bo-btn sm block" data-open="ad-plan">'.ic('edit',11).'ویرایش</button></div>
</div>
<div class="bo-card"><div class="bo-card-h"><h3>ماتریس feature flag</h3><span class="bo-card-m">قابلیت در هر پلن</span></div>
  <div class="bo-table-wrap"><table class="bo-table ff-table">
    <thead><tr><th>قابلیت</th><th>پایه</th><th>تجاری</th><th>پیشرفته</th></tr></thead><tbody>
    <tr><td>ماژول‌های اصلی (پروژه، وظیفه، چت)</td>'.ffCell(1).ffCell(1).ffCell(1).'</tr>
    <tr><td>نمای گانت و وابستگی</td>'.ffCell(0).ffCell(1).ffCell(1).'</tr>
    <tr><td>دبیرخانه و گردش نامه</td>'.ffCell(0).ffCell(1).ffCell(1).'</tr>
    <tr><td>CRM پیشرفته</td>'.ffCell(0).ffCell(0).ffCell(1).'</tr>
    <tr><td>مانیتورینگ تیم</td>'.ffCell(0).ffCell(0).ffCell(1).'</tr>
    <tr><td>تماس تصویری در جلسات</td>'.ffCell(0).ffCell(0).ffCell(1).'</tr>
  </tbody></table></div>
</div>';
$pPlans='<div data-panel="plans">'.boShell('plans','مدیریت پلن‌ها','تعریف پلن‌های اشتراک و feature flagهای آن‌ها',
  $plansContent,
  '<button class="bo-btn primary" data-open="ad-plan">'.ic('plus',12).'پلن جدید</button>').'</div>';

/* ───────────── billing ───────────── */
if(!function_exists('invRow')){
function invRow($cust,$amt,$issue,$due,$status){
  $map=['پرداخت‌شده'=>'ok','معوق'=>'warn','پیش‌نویس'=>'idle'];
  return '<tr'.($status==='معوق'?' class="row-overdue"':'').'><td><b>'.$cust.'</b></td>'
    .'<td class="mono">'.$amt.'</td><td class="mono dim">'.$issue.'</td><td class="mono dim">'.$due.'</td>'
    .'<td><span class="bo-st '.$map[$status].'">'.$status.'</span></td>'
    .'<td><button class="bo-btn xs" data-open="ad-invoice">'.ic('eye',11).'نمایش</button></td></tr>';
}}
$billContent='
<div class="bo-toolbar">
  <select class="bo-sel"><option>همهٔ وضعیت‌ها</option><option>پرداخت‌شده</option><option>معوق</option><option>پیش‌نویس</option></select>
  <select class="bo-sel"><option>اردیبهشت ۱۴۰۴</option><option>فروردین ۱۴۰۴</option><option>اسفند ۱۴۰۳</option></select>
  <span class="bo-tb-c">۵ فاکتور معوق · ۳۲M تومان</span>
</div>
<div class="bo-table-wrap"><table class="bo-table">
  <thead><tr><th>مشتری</th><th>مبلغ (تومان)</th><th>تاریخ صدور</th><th>سررسید</th><th>وضعیت</th><th></th></tr></thead><tbody>'
  .invRow('آژانس تجریش','۲٬۴۰۰٬۰۰۰','۲ اسفند ۱۴۰۳','۱۲ اسفند ۱۴۰۳','پرداخت‌شده')
  .invRow('داده‌پرداز پویا','۱٬۲۰۰٬۰۰۰','۱ اردیبهشت ۱۴۰۴','۸ اردیبهشت ۱۴۰۴','معوق')
  .invRow('استودیو نقش','۱٬۲۰۰٬۰۰۰','۱۰ اردیبهشت ۱۴۰۴','۲۴ اردیبهشت ۱۴۰۴','پرداخت‌شده')
  .invRow('چاپ و نشر مهر','۰','—','—','پیش‌نویس')
  .invRow('شتاب‌دهندهٔ آوا','۲٬۴۰۰٬۰۰۰','۳ اردیبهشت ۱۴۰۴','۱۷ اردیبهشت ۱۴۰۴','معوق')
  .'</tbody></table></div>';
$pBill='<div data-panel="billing">'.boShell('billing','صورت‌حساب‌ها و فاکتورها','پیگیری فاکتورها، پرداخت‌ها و وضعیت مالی',
  $billContent,
  '<button class="bo-btn primary" data-open="ad-invoice">'.ic('plus',12).'صدور فاکتور</button>').'</div>';

/* ───────────── support ───────────── */
if(!function_exists('tkRow')){
function tkRow($cust,$subj,$pri,$on,$open){
  $pm=['بالا'=>'warn','متوسط'=>'ac','پایین'=>'idle'];
  return '<div class="tk-row'.($on?' on':'').'"><div class="tk-x"><b>'.$subj.'</b>'
    .'<span class="tk-m mono">'.$cust.' · '.$open.'</span></div>'
    .'<span class="bo-st '.$pm[$pri].'">'.$pri.'</span></div>';
}}
$supContent='<div class="sup-grid">
  <div class="sup-list" data-select>
    <div class="sup-list-h"><div class="bo-search sm">'.ic('search',12).'<input placeholder="جستجوی تیکت…"></div>
      <select class="bo-sel sm"><option>باز</option><option>همه</option><option>بسته</option></select></div>'
    .tkRow('آژانس تجریش','گزارش خطا در خروجی گانت','بالا',true,'باز')
    .tkRow('استودیو نقش','درخواست افزایش سقف کاربر','متوسط',false,'باز')
    .tkRow('شتاب‌دهندهٔ آوا','سؤال دربارهٔ صورت‌حساب','پایین',false,'باز')
    .tkRow('داده‌پرداز پویا','عدم دسترسی پس از تعلیق','بالا',false,'باز')
  .'</div>
  <div class="sup-thread">
    <div class="th-head"><div><b>گزارش خطا در خروجی گانت</b>
      <span class="mono">#۲۳۱ · آژانس تجریش · اولویت بالا</span></div>
      <button class="bo-btn xs" data-goto="customer">'.ic('building',11).'پروندهٔ مشتری</button></div>
    <div class="th-body">
      <div class="th-msg cust"><div class="th-av">ن.ک</div><div class="th-b"><div class="th-meta mono">نیما کاظمی · ۹:۲۰</div>
        <p>هنگام خروجی‌گرفتن گانت پروژه، فایل خالی دانلود می‌شود. در پلن پیشرفته هستیم.</p></div></div>
      <div class="th-msg op"><div class="th-av op">س.ک</div><div class="th-b"><div class="th-meta mono">پشتیبانی — سارا · ۹:۴۵</div>
        <p>سلام، در حال بررسی هستیم. آیا این مشکل برای همهٔ پروژه‌ها رخ می‌دهد؟</p></div></div>
    </div>
    <div class="th-reply"><textarea placeholder="نوشتن پاسخ…"></textarea>
      <div class="th-reply-b"><button class="bo-btn xs">'.ic('attach',11).'ضمیمه</button>
        <div style="flex:1"></div>
        <select class="bo-sel sm"><option>تغییر وضعیت</option><option>در حال بررسی</option><option>بستن تیکت</option></select>
        <button class="bo-btn primary sm">'.ic('send',11).'ارسال پاسخ</button></div></div>
  </div>
</div>';
$pSupport='<div data-panel="support">'.boShell('support','صف پشتیبانی','رسیدگی به درخواست‌های پشتیبانی مشتریان',$supContent).'</div>';

/* ───────────── operators ───────────── */
if(!function_exists('opRow')){
function opRow($name,$email,$role,$active){
  return '<tr><td><b>'.$name.'</b></td><td class="mono dim">'.$email.'</td>'
    .'<td><span class="bo-st ac">'.$role.'</span></td>'
    .'<td><span class="bo-st '.($active?'ok':'idle').'">'.($active?'فعال':'غیرفعال').'</span></td>'
    .'<td><button class="bo-btn xs" data-open="ad-operator">'.ic('edit',11).'ویرایش</button></td></tr>';
}}
$opContent='
<div class="bo-table-wrap"><table class="bo-table">
  <thead><tr><th>نام</th><th>ایمیل</th><th>نقش داخلی</th><th>وضعیت</th><th></th></tr></thead><tbody>'
  .opRow('رضا مهدوی','reza.m@mizito.platform','super-admin',true)
  .opRow('سارا کریمی','sara.k@mizito.platform','support',true)
  .opRow('بهنام اسدی','behnam.a@mizito.platform','billing',true)
  .opRow('نگار توکلی','negar.t@mizito.platform','read-only',false)
  .'</tbody></table></div>
<div class="cd-note">'.ic('shield',12).'مدیریت اپراتورها فقط برای نقش super-admin در دسترس است.</div>';
$pOperators='<div data-panel="operators">'.boShell('operators','مدیریت کاربران اپراتور','ساخت و مدیریت اپراتورهای پلتفرم و نقش‌هایشان',
  $opContent,
  '<button class="bo-btn primary" data-open="ad-operator">'.ic('plus',12).'اپراتور جدید</button>').'</div>';

/* ───────────── audit log ───────────── */
if(!function_exists('auRow')){
function auRow($time,$op,$action,$target,$detail,$imp){
  return '<tr'.($imp?' class="row-imp"':'').'><td class="mono dim">'.$time.'</td><td>'.$op.'</td>'
    .'<td>'.($imp?'<span class="imp-tag">'.ic('eye',10).'Impersonation</span> ':'').$action.'</td>'
    .'<td><b>'.$target.'</b></td><td class="mono dim">'.$detail.'</td></tr>';
}}
$auContent='
<div class="bo-toolbar">
  <select class="bo-sel"><option>همهٔ اپراتورها</option><option>رضا مهدوی</option><option>سارا کریمی</option></select>
  <select class="bo-sel"><option>همهٔ رویدادها</option><option>Impersonation</option><option>تغییر پلن</option><option>تعلیق</option></select>
  <select class="bo-sel"><option>اردیبهشت ۱۴۰۴</option><option>فروردین ۱۴۰۴</option></select>
  <div style="flex:1"></div>
  <button class="bo-btn sm">'.ic('download',11).'خروجی لاگ</button>
</div>
<div class="bo-table-wrap"><table class="bo-table">
  <thead><tr><th>زمان</th><th>اپراتور</th><th>اقدام</th><th>مشتری هدف</th><th>جزئیات</th></tr></thead><tbody>'
  .auRow('۲۶ اردی ۹:۵۲','رضا مهدوی','تغییر پلن (تجاری ← پیشرفته)','استودیو نقش','سقف ۱۰ ← ۱۵',false)
  .auRow('۲۶ اردی ۹:۳۰','سارا کریمی','ورود به اکانت مشتری','آژانس تجریش','رفع تیکت #۲۳۱',true)
  .auRow('۲۵ اردی ۱۸:۰۴','رضا مهدوی','تعلیق اکانت','داده‌پرداز پویا','عدم پرداخت فاکتور',false)
  .auRow('۲۵ اردی ۱۴:۱۲','بهنام اسدی','ثبت پرداخت فاکتور','استودیو نقش','فاکتور #۴۰۹',false)
  .auRow('۲۴ اردی ۱۱:۰۰','سارا کریمی','ورود به اکانت مشتری','شتاب‌دهندهٔ آوا','بررسی گزارش خطا',true)
  .'</tbody></table></div>
<div class="cd-note">'.ic('shield',12).'این لاگ append-only و تغییرناپذیر است — هیچ ویرایش یا حذفی ممکن نیست.</div>';
$pAudit='<div data-panel="audit">'.boShell('audit','لاگ ممیزی','هر دسترسی اپراتور به دادهٔ مشتری و هر Impersonation',$auContent).'</div>';

/* ───────────── impersonation banner ───────────── */
$pImp='<div data-panel="impersonation"><div class="imp-view">
  <div class="imp-banner">
    <span class="ib-ic">'.ic('eye',15).'</span>
    <div class="ib-x"><b>شما به‌عنوان مدیر سامانه وارد این اکانت شده‌اید</b>
      <span>میزکار در حال مشاهده: آژانس تجریش · اپراتور: رضا مهدوی · این نشست در لاگ ممیزی ثبت می‌شود</span></div>
    <button class="ib-exit" data-goto="customer">'.ic('logout',13).'خروج از Impersonation</button>
  </div>
  <div class="imp-mock">
    <div class="im-top"><span class="im-logo"></span><span class="im-nm">میزیتو — آژانس تجریش</span>
      <div style="flex:1"></div><span class="im-av">ن.ک</span></div>
    <div class="im-body">
      <div class="im-nav"><span class="im-ni on"></span><span class="im-ni"></span><span class="im-ni"></span><span class="im-ni"></span></div>
      <div class="im-main">
        <div class="im-ph"></div>
        <div class="im-cards"><div class="im-cd"></div><div class="im-cd"></div><div class="im-cd"></div></div>
        <div class="im-lines"><span></span><span></span><span></span></div>
      </div>
    </div>
  </div>
  <div class="imp-cap mono">'.ic('shield',12).' بنر همواره و غیرقابل‌بستن است تا نشط Impersonation فعال است — اپلیکیشن مشتری فقط برای نمایش، شبیه‌سازی شده است.</div>
</div></div>';

/* ───────────── prototype navigator ───────────── */
$tabs=[
  ['login','ورود اپراتور'],['dashboard','داشبورد پلتفرم'],['customers','فهرست مشتریان'],
  ['customer','جزئیات مشتری'],['new-customer','اکانت جدید'],['plans','مدیریت پلن‌ها'],
  ['billing','صورت‌حساب‌ها'],['support','صف پشتیبانی'],['operators','اپراتورها'],
  ['audit','لاگ ممیزی'],['impersonation','بنر Impersonation'],
];
$pb='<div class="proto-bar" data-tabset><span class="pb-lab"><span class="dt"></span>پروتوتایپ · پنل مدیر سامانه</span>';
foreach($tabs as $i=>$t){ $pb.='<div class="pb-tab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$t[1].'</div>'; }
$pb.='</div>';

/* ───────────── drawers (overlays) ───────────── */
$drawers='
<div class="overlay" id="ad-impersonate"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:420px;border-color:var(--warn)">
  <div class="ov-h"><span class="ov-pre" style="color:var(--warn)">اقدام حساس</span><h3 style="flex:1">ورود به اکانت مشتری</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px;font-size:12.5px;color:var(--ink-2);line-height:1.9">
    شما به‌عنوان اپراتور وارد میزکار <b>«آژانس تجریش»</b> می‌شوید و دادهٔ واقعی مشتری را می‌بینید. این نشست در <b>لاگ ممیزی</b> ثبت می‌شود و بنر هشدار همواره نمایش داده خواهد شد.</div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button>
    <button class="btn" data-close style="background:var(--warn);color:#fff;border-color:var(--warn)">تأیید و ورود</button></div>
</div></div>

<div class="overlay" id="ad-suspend"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:400px">
  <div class="ov-h"><h3>تعلیق اکانت مشتری</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px;font-size:12.5px;color:var(--ink-2);line-height:1.9">
    با تعلیق میزکار «آژانس تجریش»، دسترسی همهٔ اعضا قطع می‌شود اما داده‌ها حفظ می‌مانند. این اقدام قابل بازگشت است.</div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button>
    <button class="btn" data-close style="color:var(--warn);border-color:var(--warn)">تعلیق اکانت</button></div>
</div></div>

<div class="overlay" id="ad-plan"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:440px">
  <div class="ov-h"><h3>تغییر پلن و سهمیه</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px">
    <div class="bo-fld"><label>پلن</label><select class="bo-sel w"><option>پایه</option><option>تجاری</option><option selected>پیشرفته</option></select></div>
    <div class="bo-fld"><label>سقف کاربر</label><input class="bo-in" value="۱۵"></div>
    <div class="bo-fld" style="margin-bottom:0"><label>تاریخ انقضا</label><input class="bo-in mono" value="۱۲ اسفند ۱۴۰۴"></div>
    <div class="bl-note" style="margin-top:12px">'.ic('flag',13).'<span>کاهش سقف به زیر تعداد فعلی اعضا (۹) مسدود است.</span></div>
  </div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ذخیرهٔ تغییرات</button></div>
</div></div>

<div class="overlay" id="ad-invoice"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:460px">
  <div class="ov-h"><span class="ov-pre">فاکتور</span><h3 style="flex:1">جزئیات فاکتور #۴۱۲</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px">
    <div class="rev-row"><span class="rv-k">مشتری</span><span class="rv-v">داده‌پرداز پویا</span></div>
    <div class="rev-row"><span class="rv-k">مبلغ</span><span class="rv-v mono">۱٬۲۰۰٬۰۰۰ تومان</span></div>
    <div class="rev-row"><span class="rv-k">تاریخ صدور</span><span class="rv-v mono">۱ اردیبهشت ۱۴۰۴</span></div>
    <div class="rev-row"><span class="rv-k">سررسید</span><span class="rv-v mono">۸ اردیبهشت ۱۴۰۴</span></div>
    <div class="rev-row"><span class="rv-k">وضعیت</span><span class="rv-v"><span class="bo-st warn">معوق</span></span></div>
  </div></div>
  <div class="ov-foot"><button class="btn" data-close>'.ic('print',12).'چاپ / PDF</button>
    <button class="btn primary" data-close>'.ic('check',12).'ثبت پرداخت</button></div>
</div></div>

<div class="overlay" id="ad-operator"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:400px">
  <div class="ov-h"><h3>اپراتور جدید</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px">
    <div class="bo-fld"><label>نام و نام خانوادگی</label><input class="bo-in" placeholder="نام اپراتور"></div>
    <div class="bo-fld"><label>ایمیل</label><input class="bo-in" placeholder="operator@mizito.platform"></div>
    <div class="bo-fld" style="margin-bottom:0"><label>نقش داخلی</label>
      <select class="bo-sel w"><option>super-admin</option><option>support</option><option>billing</option><option>read-only</option></select></div>
  </div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ساخت اپراتور</button></div>
</div></div>
';

$P['admin'] = [
'title'=>'پنل مدیر سامانه',
'label'=>'B.01 Super-Admin / Back-office',
'bare'=>true,
'css'=>'
.bo-root{height:100vh;display:flex;flex-direction:column;
  --bo-side:oklch(0.27 0.024 285);--bo-side-2:oklch(0.32 0.026 285);
  --bo-side-ink:oklch(0.97 0.005 285);--bo-side-dim:oklch(0.68 0.014 285);--bo-side-rule:oklch(0.38 0.022 285);
  --ac:oklch(0.55 0.16 292);--ac-soft:oklch(0.95 0.035 292);--ac-ink:oklch(0.44 0.15 292)}
.proto-bar{flex:0 0 auto;display:flex;align-items:center;background:oklch(0.18 0.02 285);
  color:oklch(0.98 0.005 285);padding:0 14px;height:44px;overflow-x:auto;white-space:nowrap}
.proto-bar::-webkit-scrollbar{height:0}
.pb-lab{font-family:var(--mono);font-size:10px;letter-spacing:.06em;text-transform:uppercase;
  color:oklch(0.62 0.02 285);padding-inline-end:16px;display:flex;align-items:center;gap:8px;flex:0 0 auto}
.pb-lab .dt{width:7px;height:7px;background:var(--ac);flex:0 0 auto}
.pb-tab{padding:0 12px;height:44px;display:flex;align-items:center;font-size:12px;flex:0 0 auto;
  color:oklch(0.70 0.015 285);border-bottom:2px solid transparent;cursor:pointer}
.pb-tab:hover{color:#fff}
.pb-tab.on{color:#fff;border-bottom-color:var(--ac);font-weight:500}

.bo-stage{flex:1;min-height:0}
[data-panel]{display:none}
[data-panel].on{display:block;height:100%}

/* login */
.bo-login{height:100%;display:grid;place-items:center;background:oklch(0.21 0.022 285);
  background-image:linear-gradient(oklch(0.24 0.022 285) 1px,transparent 1px),linear-gradient(90deg,oklch(0.24 0.022 285) 1px,transparent 1px);
  background-size:30px 30px}
.bo-loginbox{width:392px;background:var(--paper);border:1px solid oklch(0.12 0.02 285);
  box-shadow:0 40px 100px -30px rgba(0,0,0,.7)}
.bl-brand{display:flex;align-items:center;gap:11px;padding:18px 22px;background:var(--bo-side);color:var(--bo-side-ink)}
.bl-brand b{font-size:16px;font-weight:600;display:block}
.bl-brand span{font-family:var(--mono);font-size:9px;letter-spacing:.12em;color:var(--bo-side-dim)}
.bo-logo{width:30px;height:30px;background:var(--ac);color:#fff;display:grid;place-items:center;flex:0 0 auto}
.bo-logo.lg{width:42px;height:42px}
.bl-body{padding:20px 22px}
.bl-body h2{font-size:18px;font-weight:600}
.bl-body>p{font-size:12px;color:var(--ink-3);line-height:1.7;margin-top:6px;margin-bottom:16px}
.bl-fld{margin-bottom:13px}
.bl-fld label,.bo-fld label{display:block;font-family:var(--mono);font-size:9.5px;text-transform:uppercase;
  letter-spacing:.05em;color:var(--ink-3);margin-bottom:6px}
.bl-fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:10px 11px;
  font-size:13px;outline:none;font-family:var(--sans);color:var(--ink)}
.bl-fld input:focus{border-color:var(--ac)}
.bl-pass{display:flex;border:1px solid var(--rule);background:var(--paper-2)}
.bl-pass:focus-within{border-color:var(--ac)}
.bl-pass input{flex:1;border:none;background:transparent;padding:10px 11px;font-size:13px;outline:none}
.bl-eye{width:38px;display:grid;place-items:center;color:var(--ink-3);cursor:pointer;border-inline-start:1px solid var(--rule)}
.bl-eye.on{color:var(--ac);background:var(--paper-sunk)}
.bl-note{display:flex;gap:8px;padding:10px 11px;background:var(--ac-soft);
  border:1px solid color-mix(in oklch,var(--ac),transparent 75%);font-size:11.5px;color:var(--ac-ink);
  line-height:1.7;margin:14px 0}
.bl-note svg{flex:0 0 auto;margin-top:2px}
.bl-foot{padding:12px 22px;border-top:1px solid var(--rule);background:var(--paper-2);
  font-family:var(--mono);font-size:9.5px;color:var(--ink-4);text-align:center}

/* buttons */
.bo-btn{height:32px;padding:0 12px;border:1px solid var(--rule);background:var(--paper);
  font-family:var(--sans);font-size:12px;color:var(--ink);cursor:pointer;
  display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
.bo-btn:hover{border-color:var(--ink-3);background:var(--paper-2)}
.bo-btn.primary{background:var(--ac);color:#fff;border-color:var(--ac)}
.bo-btn.primary:hover{background:var(--ac-ink);border-color:var(--ac-ink)}
.bo-btn.warn{color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 60%)}
.bo-btn.warn:hover{background:var(--warn-soft)}
.bo-btn.sm{height:28px;padding:0 10px;font-size:11.5px}
.bo-btn.xs{height:25px;padding:0 8px;font-size:11px}
.bo-btn.block{width:100%;justify-content:center}
.bo-btn.sm.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}

/* app shell */
.bo-app{display:grid;grid-template-columns:214px 1fr;height:100%}
.bo-side{background:var(--bo-side);color:var(--bo-side-ink);display:flex;flex-direction:column;overflow-y:auto}
.bo-brand{display:flex;align-items:center;gap:10px;padding:15px 16px;border-bottom:1px solid var(--bo-side-rule)}
.bo-bx b{font-size:14px;font-weight:600;display:block}
.bo-bx span{font-family:var(--mono);font-size:8px;letter-spacing:.13em;color:var(--bo-side-dim)}
.bo-nav{flex:1;padding:8px 0}
.bo-navsec{padding:8px 10px}
.bo-navsec+.bo-navsec{border-top:1px solid var(--bo-side-rule)}
.bo-nl{font-family:var(--mono);font-size:8.5px;letter-spacing:.09em;text-transform:uppercase;
  color:var(--bo-side-dim);padding:4px 8px 8px}
.bo-item{display:flex;align-items:center;gap:10px;padding:8px 9px;color:var(--bo-side-dim);
  cursor:pointer;font-size:12.5px;border:1px solid transparent}
.bo-item:hover{color:var(--bo-side-ink);background:var(--bo-side-2)}
.bo-item .bi-ic{display:grid;place-items:center}
.bo-item .bi-l{flex:1}
.bo-item .bi-badge{font-family:var(--mono);font-size:9px;background:var(--bo-side-2);
  border:1px solid var(--bo-side-rule);padding:0 5px;color:var(--bo-side-dim)}
.bo-item.on{color:#fff;background:var(--bo-side-2);border-color:var(--bo-side-rule)}
.bo-item.on .bi-ic{color:var(--ac)}
.bo-item.on .bi-badge{background:var(--ac);color:#fff;border-color:var(--ac)}
.bo-side-foot{display:flex;align-items:center;gap:9px;padding:12px 14px;border-top:1px solid var(--bo-side-rule);
  color:var(--bo-side-dim)}
.bo-op-av{width:30px;height:30px;background:var(--ac);color:#fff;display:grid;place-items:center;
  font-size:11px;font-weight:600;flex:0 0 auto}
.bo-op-x{flex:1}
.bo-op-x b{font-size:12px;color:var(--bo-side-ink);display:block;font-weight:600}
.bo-op-x span{font-family:var(--mono);font-size:9px;color:var(--bo-side-dim)}

.bo-main{display:flex;flex-direction:column;min-width:0;background:var(--bg)}
.bo-head{display:flex;align-items:center;gap:14px;padding:13px 22px;background:var(--paper);
  border-bottom:1px solid var(--rule);flex:0 0 auto}
.bo-ht{flex:1;display:flex;align-items:baseline;gap:9px;flex-wrap:wrap}
.bo-badge{font-family:var(--mono);font-size:8.5px;letter-spacing:.08em;background:var(--bo-side);
  color:var(--bo-side-ink);padding:3px 7px}
.bo-ht h1{font-size:18px;font-weight:600;letter-spacing:-.01em}
.bo-hsub{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.bo-hacts{display:flex;gap:8px}
.bo-content{flex:1;overflow-y:auto;padding:20px 22px 48px}

/* kpi */
.kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}
.kpi{border:1px solid var(--rule);background:var(--paper);padding:13px 15px}
.kpi-k{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.04em;color:var(--ink-3)}
.kpi-v{font-family:var(--mono);font-size:26px;font-weight:600;line-height:1;margin:9px 0 7px}
.kpi-d{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.kpi-d.up{color:oklch(0.50 0.10 150)}
.kpi-d.warn{color:var(--warn)}

.dash-grid{display:grid;grid-template-columns:1.7fr 1fr;gap:14px;margin-bottom:16px}
.bo-card{border:1px solid var(--rule);background:var(--paper)}
.bo-card-h{display:flex;align-items:baseline;justify-content:space-between;gap:10px;
  padding:11px 15px;border-bottom:1px solid var(--rule-soft)}
.bo-card-h h3{font-size:13px;font-weight:600}
.bo-card-m{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.bo-card-in{padding:15px}

.growth .g-bars{display:flex;gap:14px;align-items:flex-end;height:138px}
.g-col{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:0;height:100%;position:relative}
.g-bar{width:46%;background:oklch(0.62 0.10 200);align-self:flex-end}
.g-col{flex-direction:row;align-items:flex-end;gap:3px}
.g-bar.ac{background:var(--ac)}
.g-x{position:absolute;bottom:-18px;font-family:var(--mono);font-size:8.5px;color:var(--ink-3);left:0;right:0;text-align:center}
.growth{padding-bottom:22px}
.g-leg{display:flex;gap:16px;margin-top:30px}
.g-lk{display:flex;align-items:center;gap:6px;font-size:11px;color:var(--ink-2)}
.g-lk i{width:10px;height:10px;background:oklch(0.62 0.10 200)}
.g-lk i.ac{background:var(--ac)}

.donut-wrap{display:flex;align-items:center;gap:18px}
.donut{width:118px;height:118px;border-radius:50%;flex:0 0 auto;display:grid;place-items:center}
.donut-h{width:66px;height:66px;background:var(--paper);border-radius:50%;display:grid;place-items:center;
  font-family:var(--mono);font-size:9px;color:var(--ink-3);line-height:1.3;text-align:center}
.donut-h b{font-size:19px;color:var(--ink);font-weight:600;display:block}
.donut-leg{flex:1;display:grid;gap:9px}
.dl-row{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--ink-2)}
.dl-d{width:11px;height:11px;flex:0 0 auto}
.dl-v{margin-inline-start:auto;font-family:var(--mono);font-weight:600;color:var(--ink)}

.alert-row{display:flex;align-items:center;gap:11px;padding:11px 15px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.alert-row:last-child{border-bottom:none}
.alert-row:hover{background:var(--paper-2)}
.al-ic{width:28px;height:28px;display:grid;place-items:center;border:1px solid var(--rule);
  background:var(--paper-2);color:var(--ink-3);flex:0 0 auto}
.al-ic.warn{background:var(--warn-soft);color:var(--warn);border-color:transparent}
.al-x{flex:1}
.al-x b{font-size:12.5px;font-weight:600;display:block}
.al-x span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.alert-row svg:last-child{color:var(--ink-4)}

/* toolbar / table */
.bo-toolbar{display:flex;align-items:center;gap:9px;margin-bottom:14px;flex-wrap:wrap}
.bo-search{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper);
  padding:7px 11px;min-width:240px}
.bo-search.sm{min-width:0;flex:1;padding:6px 9px}
.bo-search svg{color:var(--ink-3);flex:0 0 auto}
.bo-search input{border:none;background:transparent;outline:none;font-size:12.5px;font-family:var(--sans);flex:1;min-width:0}
.bo-sel{border:1px solid var(--rule);background:var(--paper);padding:7px 9px;font-family:var(--sans);
  font-size:12px;color:var(--ink);outline:none;cursor:pointer}
.bo-sel.w{width:100%}
.bo-sel.sm{padding:6px 7px;font-size:11.5px}
.bo-tb-c{margin-inline-start:auto;font-family:var(--mono);font-size:10px;color:var(--ink-3)}

.bo-table-wrap{border:1px solid var(--rule);overflow-x:auto;background:var(--paper)}
.bo-table{width:100%;border-collapse:collapse;font-size:12.5px}
.bo-table thead th{background:var(--paper-2);border-bottom:1px solid var(--rule);padding:9px 12px;
  text-align:start;font-family:var(--mono);font-size:9.5px;text-transform:uppercase;
  letter-spacing:.03em;color:var(--ink-3);white-space:nowrap;font-weight:500}
.bo-table tbody td{border-bottom:1px solid var(--rule-soft);padding:10px 12px;color:var(--ink-2)}
.bo-table tbody tr:last-child td{border-bottom:none}
.bo-table tbody tr[data-goto]{cursor:pointer}
.bo-table tbody tr[data-goto]:hover{background:var(--paper-2)}
.bo-table b{font-weight:600;color:var(--ink)}
.bo-table .mono{font-family:var(--mono);font-size:11px}
.bo-table .dim{color:var(--ink-3)}
.row-go{color:var(--ink-4)}
.row-overdue td{background:var(--warn-soft)}
.row-imp td{background:var(--ac-soft)}
.bo-st{font-family:var(--mono);font-size:9.5px;padding:2px 8px;white-space:nowrap;
  background:var(--paper-2);border:1px solid var(--rule);color:var(--ink-2)}
.bo-st.ok{background:var(--ok-soft);color:oklch(0.42 0.10 150);border-color:transparent}
.bo-st.warn{background:var(--warn-soft);color:var(--warn);border-color:transparent}
.bo-st.idle{background:var(--paper-sunk);color:var(--ink-3)}
.bo-st.ac{background:var(--ac-soft);color:var(--ac-ink);border-color:transparent}
.plan-pill{font-family:var(--mono);font-size:10px;background:var(--ac-soft);color:var(--ac-ink);padding:2px 8px}
.cap{font-family:var(--mono);font-size:11px}
.cap.near{color:var(--warn);font-weight:600}
.bo-pager{display:flex;align-items:center;justify-content:space-between;margin-top:13px}
.bo-pager .mono{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.bo-pg{display:flex;gap:5px}

/* customer detail */
.cd-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.cd-hx{display:flex;align-items:center;gap:13px}
.cd-av{width:48px;height:48px;background:var(--ac);color:#fff;display:grid;place-items:center;
  font-size:15px;font-weight:600;flex:0 0 auto}
.cd-name{font-size:18px;font-weight:600;display:flex;align-items:center;gap:9px}
.cd-meta{font-size:10px;color:var(--ink-3);margin-top:3px}
.cd-actions{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px;
  padding-bottom:16px;border-bottom:1px solid var(--rule)}
.cd-tabs{display:flex;gap:0;border-bottom:1px solid var(--rule);margin-bottom:16px}
.cd-tab{padding:9px 14px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px}
.cd-tab:hover{color:var(--ink)}
.cd-tab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ac)}
.cd-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.cd-fact{border:1px solid var(--rule);background:var(--paper);padding:12px 14px}
.cd-fact .k{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block}
.cd-fact .v{font-size:13px;color:var(--ink);margin-top:6px;display:flex;align-items:center;gap:6px}
.cd-fact .v.mono,.cd-fact .v .mono{font-family:var(--mono);font-size:11.5px}
.cd-meter{border:1px solid var(--rule);background:var(--paper);padding:12px 14px}
.cm-h{display:flex;justify-content:space-between;font-size:12px;color:var(--ink-2);margin-bottom:8px}
.cm-h .mono{font-family:var(--mono);font-size:11px}
.cm-bar{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.cm-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--ac)}
.ff-row{display:flex;align-items:center;gap:12px;padding:10px 15px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.ff-row:last-child{border-bottom:none}
.ff-x{flex:1}
.ff-x b{font-weight:500}
.bo-tgl{width:38px;height:22px;background:var(--rule-strong);border-radius:11px;position:relative;cursor:pointer;flex:0 0 auto}
.bo-tgl::after{content:"";position:absolute;width:16px;height:16px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.bo-tgl.on{background:var(--ac)}
.bo-tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.cd-note{display:flex;align-items:center;gap:7px;font-family:var(--mono);font-size:10px;color:var(--ink-3);margin-top:11px}
.bo-tl{border:1px solid var(--rule);background:var(--paper)}
.tl-row{display:flex;gap:11px;padding:11px 15px;border-bottom:1px solid var(--rule-soft)}
.tl-row:last-child{border-bottom:none}
.tl-dot{width:9px;height:9px;background:var(--ac);margin-top:4px;flex:0 0 auto}
.tl-x b{font-size:12.5px;font-weight:600;display:block}
.tl-x span{font-size:10px;color:var(--ink-3)}

/* new customer wizard */
.nc-wrap{max-width:620px}
.nc-steps{display:flex;border:1px solid var(--rule);background:var(--paper);margin-bottom:16px}
.nc-step{flex:1;display:flex;align-items:center;gap:7px;padding:10px 11px;font-size:11.5px;
  color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.nc-step:first-child{border-inline-start:none}
.nc-step .ns-n{width:19px;height:19px;display:grid;place-items:center;border:1px solid var(--rule-strong);
  font-family:var(--mono);font-size:9.5px;flex:0 0 auto}
.nc-step.on{color:var(--ink);font-weight:600;background:var(--paper-2)}
.nc-step.on .ns-n{background:var(--ac);color:#fff;border-color:var(--ac)}
.nc-step.done .ns-n{background:var(--ok);color:#fff;border-color:var(--ok)}
.bo-fld{margin-bottom:13px}
.bo-fld input,.bo-in{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;
  font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.bo-fld input:focus{border-color:var(--ac)}
.bo-pre-in{display:flex;border:1px solid var(--rule);background:var(--paper-2)}
.bo-pre-in input{border:none;flex:1}
.bo-pre{display:flex;align-items:center;padding:0 10px;font-family:var(--mono);font-size:11px;
  color:var(--ink-3);background:var(--paper-sunk);border-inline-start:1px solid var(--rule)}
.nc-2col{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.plan-pick{display:grid;gap:8px}
.pp-opt{display:flex;align-items:center;gap:10px;border:1px solid var(--rule);background:var(--paper);
  padding:10px 12px;cursor:pointer}
.pp-opt.on{border-color:var(--ac);background:var(--ac-soft)}
.pp-r{width:16px;height:16px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;position:relative}
.pp-opt.on .pp-r{border-color:var(--ac)}
.pp-opt.on .pp-r::after{content:"";position:absolute;inset:3px;border-radius:50%;background:var(--ac)}
.pp-opt b{font-size:12.5px;font-weight:600}
.pp-opt span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-inline-start:6px}
.ff-mini{display:flex;gap:7px;flex-wrap:wrap}
.ff-chip{font-family:var(--mono);font-size:10.5px;border:1px solid var(--rule);background:var(--paper);
  padding:5px 10px;cursor:pointer;color:var(--ink-3)}
.ff-chip.on{background:var(--ac);color:#fff;border-color:var(--ac)}
.nc-foot{display:flex;justify-content:space-between;gap:10px;margin-top:16px}
.rev-row{display:flex;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.rev-row:last-of-type{border-bottom:none}
.rv-k{font-family:var(--mono);font-size:10px;text-transform:uppercase;color:var(--ink-3);width:90px;flex:0 0 auto}
.rv-v{color:var(--ink);display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.rv-v.mono{font-family:var(--mono);font-size:11.5px}

/* plans */
.plan-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
.plan-card-bo{border:1px solid var(--rule);background:var(--paper);padding:15px}
.plan-card-bo.cur{border-color:var(--ac);border-width:2px}
.pc-nm{font-size:14px;font-weight:600}
.pc-pr{font-family:var(--mono);font-size:21px;font-weight:600;margin:7px 0}
.pc-pr small{font-size:10px;color:var(--ink-3);margin-inline-start:3px}
.pc-cap{font-size:11.5px;color:var(--ink-2)}
.pc-sub{font-size:10px;color:var(--ink-3);margin:7px 0 11px}
.ff-table .ff-c{text-align:center}
.ff-y{display:inline-grid;place-items:center;width:20px;height:20px;background:var(--ok-soft);color:oklch(0.42 0.10 150)}
.ff-n{color:var(--ink-4)}

/* support */
.sup-grid{display:grid;grid-template-columns:300px 1fr;gap:14px;height:calc(100vh - 200px);min-height:420px}
.sup-list{border:1px solid var(--rule);background:var(--paper);display:flex;flex-direction:column;overflow:hidden}
.sup-list-h{display:flex;gap:7px;padding:9px;border-bottom:1px solid var(--rule)}
.tk-row{display:flex;align-items:center;gap:9px;padding:11px 13px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.tk-row:hover{background:var(--paper-2)}
.tk-row.on{background:var(--ac-soft);border-inline-start:2px solid var(--ac)}
.tk-x{flex:1;min-width:0}
.tk-x b{font-size:12.5px;font-weight:600;display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tk-m{font-size:9.5px;color:var(--ink-3);display:block;margin-top:3px}
.sup-thread{border:1px solid var(--rule);background:var(--paper);display:flex;flex-direction:column;overflow:hidden}
.th-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:12px 15px;
  border-bottom:1px solid var(--rule)}
.th-head b{font-size:13px;font-weight:600;display:block}
.th-head .mono{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.th-body{flex:1;overflow-y:auto;padding:15px;display:flex;flex-direction:column;gap:13px}
.th-msg{display:flex;gap:9px;max-width:78%}
.th-msg.op{align-self:flex-start;flex-direction:row-reverse;margin-inline-start:auto}
.th-av{width:30px;height:30px;background:var(--paper-sunk);color:var(--ink-2);display:grid;place-items:center;
  font-size:10px;font-weight:600;flex:0 0 auto;border:1px solid var(--rule)}
.th-av.op{background:var(--ac);color:#fff;border-color:var(--ac)}
.th-b{border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px}
.th-msg.op .th-b{background:var(--ac-soft);border-color:transparent}
.th-meta{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-bottom:4px}
.th-b p{font-size:12.5px;color:var(--ink-2);line-height:1.7}
.th-reply{border-top:1px solid var(--rule);padding:11px 13px}
.th-reply textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px;
  font-family:var(--sans);font-size:12.5px;outline:none;resize:none;min-height:54px;color:var(--ink)}
.th-reply textarea:focus{border-color:var(--ac)}
.th-reply-b{display:flex;align-items:center;gap:7px;margin-top:8px}

/* impersonation */
.imp-view{height:100%;display:flex;flex-direction:column;background:var(--paper-sunk)}
.imp-banner{display:flex;align-items:center;gap:12px;padding:11px 18px;background:var(--warn);color:#fff;flex:0 0 auto}
.ib-ic{width:30px;height:30px;display:grid;place-items:center;background:rgba(255,255,255,.18);flex:0 0 auto}
.ib-x{flex:1}
.ib-x b{font-size:13px;font-weight:600;display:block}
.ib-x span{font-family:var(--mono);font-size:9.5px;opacity:.92}
.ib-exit{height:32px;padding:0 13px;background:#fff;color:var(--warn);border:none;font-family:var(--sans);
  font-size:12px;font-weight:600;cursor:pointer;display:inline-flex;align-items:center;gap:6px;flex:0 0 auto}
.imp-mock{flex:1;margin:18px;border:1px solid var(--rule);background:var(--paper);overflow:hidden;opacity:.62}
.im-top{display:flex;align-items:center;gap:9px;height:42px;background:#000;padding:0 14px}
.im-logo{width:18px;height:18px;background:#fff}
.im-nm{color:#fff;font-size:12px;font-weight:600}
.im-av{width:24px;height:24px;background:var(--accent);color:#fff;display:grid;place-items:center;font-size:9px}
.im-body{display:grid;grid-template-columns:150px 1fr}
.im-nav{border-inline-end:1px solid var(--rule);background:var(--paper-2);padding:14px 12px;display:grid;gap:9px;align-content:start}
.im-ni{height:11px;background:var(--rule)}
.im-ni.on{background:var(--accent)}
.im-main{padding:18px}
.im-ph{height:22px;width:200px;background:var(--rule);margin-bottom:16px}
.im-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px}
.im-cd{height:74px;border:1px solid var(--rule);background:var(--paper-2)}
.im-lines{display:grid;gap:9px}
.im-lines span{height:13px;background:var(--rule-soft)}
.im-lines span:nth-child(2){width:80%}
.im-lines span:nth-child(3){width:60%}
.imp-cap{display:flex;align-items:center;gap:7px;padding:0 18px 16px;font-size:9.5px;color:var(--ink-3)}
',
'main'=>'<div class="bo-root">'.$pb
  .'<div class="bo-stage" data-tabscope>'
  .$pLogin.$pDash.$pCust.$pCustDetail.$pNewCust.$pPlans.$pBill.$pSupport.$pOperators.$pAudit.$pImp
  .'</div></div>',
'drawers'=>$drawers,
];
