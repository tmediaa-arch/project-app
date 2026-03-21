<?php
/* Import flows (Trello / Excel / CSV) — desktop. Customer-app page; a prototype
   navigator (modtabs) switches between the source picker and every wizard step. */

if(!function_exists('isel')){
function isel($opts,$selIdx=0,$extra=''){
  $h='<select class="isel"'.$extra.'>';
  foreach($opts as $i=>$o){ $h.='<option'.($i===$selIdx?' selected':'').'>'.$o.'</option>'; }
  return $h.'</select>';
}}
if(!function_exists('imapRow')){
function imapRow($srcName,$srcMeta,$members,$sel){
  return '<div class="maprow">'
    .'<div class="mr-src"><b>'.$srcName.'</b><span>'.$srcMeta.'</span></div>'
    .'<span class="mr-ar">'.ic('back',14).'</span>'
    .isel($members,$sel).'</div>';
}}
if(!function_exists('ilabRow')){
function ilabRow($srcLabel,$swatch,$opts,$sel){
  return '<div class="maprow">'
    .'<div class="mr-src"><span class="lb-sw" style="background:'.$swatch.'"></span><b>'.$srcLabel.'</b></div>'
    .'<span class="mr-ar">'.ic('back',14).'</span>'
    .isel($opts,$sel).'</div>';
}}

/* Excel / CSV share an identical 4-panel flow — generate both from one template. */
if(!function_exists('efileFlow')){
function efileFlow($kind,$pfx,$members){
  $rules='ستون‌ها باید عنوان داشته باشند · زمان وظیفه میلادی با جداکنندهٔ خط‌تیره · چند برچسب با ویرگول فارسی («،») جدا شوند.';
  $colMeanings=['— انتخاب کنید —','عنوان وظیفه','مسئول','زمان شروع','زمان پایان','برچسب','توضیحات','وزن','بدون استفاده'];

  /* step 1 — sample */
  $s1='<div data-panel="'.$pfx.'-sample"><div class="wiz">'
    .wizStep($kind,1).'
    <div class="wcard"><h3>گام ۱ — دریافت فایل نمونه</h3><div class="wc-in">
      <p class="wtext">فایل نمونهٔ '.$kind.' را دانلود کنید، اطلاعات وظایف را دقیقاً مطابق ساختار آن وارد و سپس ذخیره کنید.</p>
      <button class="btn primary lg">'.ic('download',13).'دانلود فایل نمونهٔ '.$kind.'</button>
      <div class="rules">'.ic('flag',13).'<div><b>قواعد تکمیل فایل</b><span>'.$rules.'</span></div></div>
    </div></div>
    <div class="wiz-foot"><button class="btn" data-goto="source">'.ic('fwd',12).'بازگشت به منابع</button>
      <button class="btn primary" data-goto="'.$pfx.'-up">گام بعد'.ic('back',12).'</button></div>
  </div></div>';

  /* step 2 — upload */
  $s2='<div data-panel="'.$pfx.'-up"><div class="wiz">'
    .wizStep($kind,2).'
    <div class="wcard"><h3>گام ۲ — بارگذاری فایل</h3><div class="wc-in">
      <p class="wtext">فایل '.$kind.' تکمیل‌شده را انتخاب و بارگذاری کنید.</p>
      <div class="dropzone"><span class="dz-ic">'.ic('upload',22).'</span>
        <b>فایل را اینجا رها کنید یا انتخاب کنید</b>
        <span class="dz-m">قالب مجاز: '.($kind==='Excel'?'xlsx, xls':'csv').' — حداکثر ۱۰ مگابایت</span>
        <button class="btn">'.ic('attach',12).'انتخاب فایل</button></div>
      <div class="uploaded"><span class="up-ic">'.ic('doc',13).'</span>
        <div class="up-x"><b>tasks-export.'.($kind==='Excel'?'xlsx':'csv').'</b><span>۴۸ کیلوبایت · ۳۲ ردیف شناسایی شد</span></div>
        <span class="up-ok">'.ic('check',12).'آپلود شد</span></div>
    </div></div>
    <div class="wiz-foot"><button class="btn" data-goto="'.$pfx.'-sample">'.ic('fwd',12).'گام قبل</button>
      <button class="btn primary" data-goto="'.$pfx.'-cols">گام بعد'.ic('back',12).'</button></div>
  </div></div>';

  /* step 3 — column reconciliation (conditional) */
  $colSel=''; foreach(['عنوان وظیفه','مسئول','زمان شروع','زمان پایان','برچسب','— گمشده —'] as $i=>$c){
    $colSel.='<th>'.$c.'<br>'.isel($colMeanings,array_search($c,$colMeanings)!==false?array_search($c,$colMeanings):0).'</th>';
  }
  $s3='<div data-panel="'.$pfx.'-cols"><div class="wiz wide">'
    .wizStep($kind,3).'
    <div class="wcard"><h3>گام ۳ — تطبیق ستون‌های دارای مغایرت <span class="cond">شرطی</span></h3><div class="wc-in">
      <p class="wtext">فایل با ساختار استاندارد مغایرت دارد. معنای هر ستون را از ستون اول تعیین کنید؛ سلول‌های قرمز خطا دارند و بارگذاری نمی‌شوند.</p>
      <div class="coltable-wrap"><table class="coltable">
        <thead><tr>'.$colSel.'</tr></thead>
        <tbody>
          <tr><td>طراحی صفحهٔ فرود</td><td>مریم احمدی</td><td>۲۰۲۵-۰۴-۱۰</td><td>۲۰۲۵-۰۴-۱۸</td><td>طراحی، فوری</td><td class="cell-empty">—</td></tr>
          <tr><td class="cell-err">بدون عنوان</td><td>علی رحمانی</td><td>۲۰۲۵-۰۴-۱۲</td><td>۲۰۲۵-۰۴-۲۰</td><td>دولاپ</td><td class="cell-empty">—</td></tr>
          <tr><td>تست واحد API</td><td>رضا یاوری</td><td>۲۰۲۵-۰۴-۱۵</td><td class="cell-err">۲۰۲۵/۰۴/۲۲</td><td>QA</td><td class="cell-empty">—</td></tr>
        </tbody>
      </table></div>
      <div class="rules warn">'.ic('flag',13).'<div><b>۲ خطا شناسایی شد</b><span>وظیفهٔ بدون عنوان آپلود نمی‌شود · ستون گمشده در صورت تعیین‌نشدن خالی بارگذاری می‌شود.</span></div></div>
    </div></div>
    <div class="wiz-foot"><button class="btn" data-goto="'.$pfx.'-up">'.ic('fwd',12).'گام قبل</button>
      <button class="btn primary" data-goto="'.$pfx.'-map">ادامه — نگاشت'.ic('back',12).'</button></div>
  </div></div>';

  /* step 4 — mapping */
  $s4='<div data-panel="'.$pfx.'-map"><div class="wiz">'
    .wizStep($kind,4).'
    <div class="wcard"><h3>گام ۴ — تکمیل اطلاعات و نگاشت</h3><div class="wc-in">
      <div class="fld"><label>نام پروژه</label><input value="پروژهٔ منتقل‌شده از '.$kind.'"></div>
      <div class="mapsec"><div class="mapsec-h">'.ic('users',12).'نگاشت اعضا<span>هر فرد فایل را با عضو میزکار منطبق کنید؛ افراد نگاشت‌نشده وظیفه‌ای نمی‌گیرند.</span></div>'
      .imapRow('Maryam A.','۸ وظیفه در فایل',$members,1)
      .imapRow('Ali R.','۵ وظیفه در فایل',$members,2)
      .imapRow('reza.y','۴ وظیفه در فایل',$members,0)
      .'</div>
      <div class="mapsec"><div class="mapsec-h">'.ic('tag',12).'نگاشت برچسب‌ها<span>هر برچسب فایل را به برچسب موجود منطبق یا برچسب تازه بسازید.</span></div>'
      .ilabRow('design','oklch(0.55 0.10 240)',['ساخت برچسب جدید: «design»','طراحی','برند','QA'],1)
      .ilabRow('urgent','oklch(0.62 0.13 28)',['ساخت برچسب جدید: «urgent»','فوری','طراحی','QA'],1)
      .ilabRow('dev','oklch(0.58 0.10 150)',['ساخت برچسب جدید: «dev»','دولاپ','طراحی','QA'],0)
      .'</div>
    </div></div>
    <div class="wiz-foot"><button class="btn" data-goto="'.$pfx.'-cols">'.ic('fwd',12).'گام قبل</button>
      <button class="btn primary" data-goto="result">'.ic('check',12).'انتقال اطلاعات</button></div>
  </div></div>';

  return $s1.$s2.$s3.$s4;
}}
if(!function_exists('wizStep')){
function wizStep($kind,$cur){
  $steps = $kind==='Trello'
    ? ['آپلود فایل','نگاشت و انتقال']
    : ['فایل نمونه','بارگذاری','تطبیق ستون','نگاشت و انتقال'];
  $h='<div class="wsteps">';
  foreach($steps as $i=>$s){ $n=$i+1; $c=$n<$cur?'done':($n==$cur?'on':'');
    $h.='<div class="wstep '.$c.'"><span class="wn">'.($c==='done'?'✓':$n).'</span>'.$s.'</div>'; }
  return $h.'</div>';
}}

$members=['— انتخاب عضو میزکار —','نیما کاظمی','مریم احمدی','علی رحمانی','سارا فروزان','رضا یاوری'];

/* ── source picker ── */
$src='<div data-panel="source" class="on"><div class="wiz wide">
  <div class="src-intro"><h2>انتقال اطلاعات وظایف به میزیتو</h2>
    <p>منبع داده را انتخاب کنید. خروجی هر جریان، یک پروژهٔ تازه با وظایف منتقل‌شده است. این قابلیت فقط برای مدیران میزکار فعال است.</p></div>
  <div class="src-grid">
    <div class="src-card"><span class="sc-ic">'.ic('board',22).'</span>
      <h3>انتقال از ترلو</h3>
      <p>فایل خروجی JSON بورد ترلو را بارگذاری کنید.</p>
      <button class="btn primary block" data-goto="tr-up">'.ic('fwd',12).'شروع انتقال از ترلو</button></div>
    <div class="src-card"><span class="sc-ic">'.ic('doc',22).'</span>
      <h3>انتقال از فایل اکسل</h3>
      <p>فایل نمونه را دریافت، تکمیل و بارگذاری کنید.</p>
      <button class="btn primary block" data-goto="xl-sample">'.ic('fwd',12).'شروع انتقال از اکسل</button></div>
    <div class="src-card"><span class="sc-ic">'.ic('list',22).'</span>
      <h3>انتقال از فایل CSV</h3>
      <p>فایل نمونه را دریافت، تکمیل و بارگذاری کنید.</p>
      <button class="btn primary block" data-goto="csv-sample">'.ic('fwd',12).'شروع انتقال از CSV</button></div>
  </div>
</div></div>';

/* ── Trello — upload ── */
$trUp='<div data-panel="tr-up"><div class="wiz">'
  .wizStep('Trello',1).'
  <div class="wcard"><h3>گام ۱ — بارگذاری فایل JSON ترلو</h3><div class="wc-in">
    <div class="guide"><div class="g-h">'.ic('help',12).'چطور خروجی JSON از ترلو بگیریم؟</div>
      <ol><li>بورد موردنظر را در ترلو باز کنید</li><li>از منوی بورد گزینهٔ <b>More</b> را بزنید</li>
      <li><b>Print and export</b> را انتخاب کنید</li><li><b>Export as JSON</b> را بزنید و فایل را ذخیره کنید</li></ol></div>
    <div class="dropzone"><span class="dz-ic">'.ic('upload',22).'</span>
      <b>فایل JSON را اینجا رها کنید یا انتخاب کنید</b>
      <span class="dz-m">فقط فایل خروجی JSON ترلو — حداکثر ۱۰ مگابایت</span>
      <button class="btn">'.ic('attach',12).'انتخاب فایل JSON</button></div>
    <div class="uploaded"><span class="up-ic">'.ic('doc',13).'</span>
      <div class="up-x"><b>trello-board.json</b><span>۱۲۶ کیلوبایت · ۳ ستون · ۲۴ کارت</span></div>
      <span class="up-ok">'.ic('check',12).'آپلود شد</span></div>
  </div></div>
  <div class="wiz-foot"><button class="btn" data-goto="source">'.ic('fwd',12).'بازگشت به منابع</button>
    <button class="btn primary" data-goto="tr-map">گام بعد'.ic('back',12).'</button></div>
</div></div>';

/* ── Trello — map ── */
$trMap='<div data-panel="tr-map"><div class="wiz">'
  .wizStep('Trello',2).'
  <div class="wcard"><h3>گام ۲ — نگاشت، پیش‌نمایش و انتقال</h3><div class="wc-in">
    <div class="fld"><label>نام پروژه</label><input value="بازطراحی سایت ملت"></div>
    <div class="fld"><label>ستون «انجام شده»</label>'
    .isel(['— بدون ستون انجام‌شده —','To Do','In Progress','Done'],3).'
      <div class="hint">تمام کارت‌های این ستون پس از انتقال به‌صورت تکمیل‌شده (تیک‌خورده) وارد می‌شوند.</div></div>
    <div class="mapsec"><div class="mapsec-h">'.ic('users',12).'نگاشت اعضا<span>اعضای بورد ترلو را با اعضای میزکار منطبق کنید.</span></div>'
    .imapRow('maryam (Maryam A.)','۹ کارت',$members,2)
    .imapRow('ali_r','۶ کارت',$members,3)
    .imapRow('reza.dev','۵ کارت',$members,0)
    .'</div>
    <div class="mapsec"><div class="mapsec-h">'.ic('tag',12).'نگاشت برچسب‌ها<span>برچسب‌های ترلو را با برچسب موجود منطبق یا تازه بسازید.</span></div>'
    .ilabRow('Design (purple)','oklch(0.50 0.10 280)',['ساخت برچسب جدید: «Design»','طراحی','برند'],1)
    .ilabRow('Bug (red)','oklch(0.62 0.13 28)',['ساخت برچسب جدید: «Bug»','فوری','QA'],2)
    .'</div>
    <div class="mapsec"><div class="mapsec-h">'.ic('eye',12).'پیش‌نمایش داده<span>۲۴ کارت آمادهٔ انتقال.</span></div>
      <div class="prevtable-wrap"><table class="prevtable">
        <thead><tr><th>عنوان کارت</th><th>ستون</th><th>مسئول</th><th>برچسب</th></tr></thead>
        <tbody>
          <tr><td>طراحی هدر صفحهٔ اصلی</td><td>In Progress</td><td>مریم احمدی</td><td><span class="ptag">طراحی</span></td></tr>
          <tr><td>پیاده‌سازی فرم تماس</td><td>To Do</td><td>علی رحمانی</td><td><span class="ptag">دولاپ</span></td></tr>
          <tr class="prev-done"><td>راه‌اندازی ریپازیتوری</td><td>Done</td><td>علی رحمانی</td><td><span class="ptag">دولاپ</span></td></tr>
        </tbody>
      </table></div></div>
  </div></div>
  <div class="wiz-foot"><button class="btn" data-goto="tr-up">'.ic('fwd',12).'گام قبل</button>
    <button class="btn primary" data-goto="result">'.ic('check',12).'انتقال اطلاعات</button></div>
</div></div>';

/* ── result ── */
$result='<div data-panel="result"><div class="wiz">
  <div class="result-card">
    <span class="rs-ic">'.ic('check',26).'</span>
    <h2>پروژه با موفقیت منتقل شد</h2>
    <p>پروژهٔ تازه از فایل واردشده ساخته شد. وظایف ستون «انجام شده» به‌صورت تکمیل‌شده وارد بورد شده‌اند.</p>
    <div class="rs-stats">
      <div class="rs-st"><span class="k">پروژه</span><span class="v">بازطراحی سایت ملت</span></div>
      <div class="rs-st"><span class="k">وظایف منتقل‌شده</span><span class="v">۲۴</span></div>
      <div class="rs-st"><span class="k">تکمیل‌شده</span><span class="v">۷</span></div>
      <div class="rs-st"><span class="k">ستون‌ها</span><span class="v">۳</span></div>
    </div>
    <div class="rs-acts">
      <button class="btn primary lg" data-href="kanban.html">'.ic('board',13).'مشاهدهٔ بورد پروژه</button>
      <button class="btn lg" data-goto="source">انتقال جدید</button>
    </div>
  </div>
</div></div>';

$P['import'] = [
'title'=>'انتقال اطلاعات (Import)',
'label'=>'L.13 Import flows',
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
.modtab{padding:11px 13px;font-size:12px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.modtab .tg{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-inline-end:5px}
.cbody{overflow-y:auto;padding:0}
.wiz{max-width:680px;margin:0 auto;padding:24px 24px 64px}
.wiz.wide{max-width:920px}

.src-intro{margin-bottom:20px}
.src-intro h2{font-size:19px;font-weight:600;letter-spacing:-.01em}
.src-intro p{font-size:12.5px;color:var(--ink-2);line-height:1.85;margin-top:8px}
.src-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.src-card{border:1px solid var(--rule);background:var(--paper);padding:18px;display:flex;flex-direction:column;gap:9px}
.src-card .sc-ic{width:46px;height:46px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center}
.src-card h3{font-size:14.5px;font-weight:600}
.src-card p{font-size:12px;color:var(--ink-3);line-height:1.75;flex:1}

.wsteps{display:flex;gap:0;margin-bottom:18px;border:1px solid var(--rule);background:var(--paper)}
.wstep{flex:1;display:flex;align-items:center;gap:8px;padding:10px 12px;font-size:12px;color:var(--ink-3);
  border-inline-start:1px solid var(--rule)}
.wstep:first-child{border-inline-start:none}
.wstep .wn{width:20px;height:20px;display:grid;place-items:center;border:1px solid var(--rule-strong);
  font-family:var(--mono);font-size:10px;flex:0 0 auto}
.wstep.on{color:var(--ink);font-weight:600;background:var(--paper-2)}
.wstep.on .wn{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.wstep.done .wn{background:var(--ok);color:#fff;border-color:var(--ok)}

.wcard{border:1px solid var(--rule);background:var(--paper)}
.wcard h3{margin:0;font-size:13px;font-weight:600;padding:12px 16px;border-bottom:1px solid var(--rule-soft);
  display:flex;align-items:center;gap:8px}
.wcard h3 .cond{font-family:var(--mono);font-size:9px;background:var(--today);color:oklch(0.30 0.06 92);padding:2px 7px}
.wc-in{padding:16px}
.wtext{font-size:12.5px;color:var(--ink-2);line-height:1.85;margin-bottom:14px}

.btn.lg{height:38px;padding:0 16px;font-size:13px}
.btn.block{width:100%;justify-content:center}

.guide{border:1px solid var(--rule);background:var(--paper-2);margin-bottom:14px}
.guide .g-h{font-size:12px;font-weight:600;padding:9px 13px;border-bottom:1px solid var(--rule-soft);
  display:flex;align-items:center;gap:7px}
.guide ol{margin:0;padding:11px 13px 11px 30px;font-size:12px;color:var(--ink-2);line-height:2}
.guide ol b{font-family:var(--mono);font-size:11px;background:var(--paper-sunk);padding:1px 5px}

.dropzone{border:1.5px dashed var(--rule-strong);background:var(--paper-2);padding:26px 18px;
  display:flex;flex-direction:column;align-items:center;gap:8px;text-align:center}
.dropzone .dz-ic{width:48px;height:48px;background:var(--paper);border:1px solid var(--rule);
  display:grid;place-items:center;color:var(--ink-3)}
.dropzone b{font-size:13px;font-weight:600}
.dropzone .dz-m{font-family:var(--mono);font-size:10px;color:var(--ink-4)}
.uploaded{display:flex;align-items:center;gap:11px;border:1px solid var(--rule);background:var(--paper);
  padding:11px 13px;margin-top:12px}
.uploaded .up-ic{width:32px;height:32px;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;flex:0 0 auto}
.uploaded .up-x{flex:1}
.uploaded .up-x b{font-size:12.5px;font-weight:600;display:block}
.uploaded .up-x span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.uploaded .up-ok{font-family:var(--mono);font-size:10px;background:var(--ok-soft);color:oklch(0.42 0.10 150);
  padding:3px 8px;display:inline-flex;align-items:center;gap:4px}

.rules{display:flex;gap:9px;padding:11px 13px;background:var(--accent-soft);
  border:1px solid color-mix(in oklch,var(--accent),transparent 72%);margin-top:14px}
.rules svg{flex:0 0 auto;margin-top:2px;color:var(--accent-ink)}
.rules b{font-size:12px;color:var(--accent-ink)}
.rules span{display:block;font-size:11.5px;color:var(--ink-2);line-height:1.7;margin-top:3px}
.rules.warn{background:var(--warn-soft);border-color:color-mix(in oklch,var(--warn),transparent 65%)}
.rules.warn svg,.rules.warn b{color:var(--warn)}

.fld{margin-bottom:14px}
.fld label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld input:focus{border-color:var(--ink);background:var(--paper)}
.fld .hint{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-top:6px;line-height:1.6}

.isel{border:1px solid var(--rule);background:var(--paper-2);padding:8px 9px;font-family:var(--sans);
  font-size:12.5px;color:var(--ink);outline:none;cursor:pointer;width:100%}
.isel:focus{border-color:var(--ink)}

.mapsec{margin-top:16px}
.mapsec-h{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  display:flex;align-items:center;gap:7px;padding-bottom:8px;border-bottom:1px solid var(--rule-soft);margin-bottom:10px;flex-wrap:wrap}
.mapsec-h svg{color:var(--ink-4)}
.mapsec-h span{flex-basis:100%;text-transform:none;color:var(--ink-4);font-size:10px;letter-spacing:0}
.maprow{display:grid;grid-template-columns:1fr 26px 1fr;gap:9px;align-items:center;margin-bottom:8px}
.mr-src{border:1px solid var(--rule);background:var(--paper-2);padding:7px 10px;display:flex;align-items:center;gap:7px}
.mr-src b{font-size:12.5px;font-weight:600}
.mr-src span{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-inline-start:auto}
.mr-ar{display:grid;place-items:center;color:var(--ink-4)}
.lb-sw{width:11px;height:11px;flex:0 0 auto}

.coltable-wrap,.prevtable-wrap{overflow-x:auto;border:1px solid var(--rule)}
.coltable,.prevtable{width:100%;border-collapse:collapse;font-size:12px}
.coltable th,.prevtable th{background:var(--paper-2);border-bottom:1px solid var(--rule);padding:8px 10px;
  text-align:start;font-weight:600;vertical-align:top}
.coltable th .isel{margin-top:6px;font-size:11px;padding:5px 6px}
.coltable td,.prevtable td{border-bottom:1px solid var(--rule-soft);border-inline-start:1px solid var(--rule-soft);
  padding:8px 10px;color:var(--ink-2)}
.coltable td:first-child,.prevtable td:first-child{border-inline-start:none}
.coltable tr:last-child td,.prevtable tr:last-child td{border-bottom:none}
.cell-err{background:var(--warn-soft);color:var(--warn);font-weight:600}
.cell-empty{color:var(--ink-4);text-align:center}
.prev-done td{color:var(--ink-3)}
.prev-done td:first-child{text-decoration:line-through}
.ptag{font-family:var(--mono);font-size:9.5px;border:1px solid var(--rule);background:var(--paper-2);padding:1px 6px}

.wiz-foot{display:flex;justify-content:space-between;gap:10px;max-width:680px;margin:18px auto 0}
.wiz.wide ~ .wiz-foot{max-width:920px}

.result-card{border:1px solid var(--ink);background:var(--paper);padding:34px 26px;text-align:center}
.rs-ic{width:62px;height:62px;margin:0 auto;background:var(--ok-soft);color:oklch(0.42 0.10 150);
  display:grid;place-items:center;border:1px solid color-mix(in oklch,var(--ok),transparent 65%)}
.result-card h2{font-size:20px;font-weight:600;margin-top:16px}
.result-card>p{font-size:12.5px;color:var(--ink-2);line-height:1.85;margin-top:8px;max-width:420px;margin-inline:auto}
.rs-stats{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--rule);margin-top:20px}
.rs-st{padding:12px;border-inline-start:1px solid var(--rule)}
.rs-st:first-child{border-inline-start:none}
.rs-st .k{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:var(--ink-3);display:block}
.rs-st .v{font-family:var(--mono);font-size:15px;font-weight:600;margin-top:6px;display:block}
.rs-acts{display:flex;justify-content:center;gap:10px;margin-top:22px}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>پروژه‌ها</span><span class="sep">/</span><span>انتقال اطلاعات</span></div>
  <h1>انتقال اطلاعات (Import)</h1>
  <div class="sub">پروتوتایپ — جریان‌های انتقال وظایف · فقط مدیران میزکار</div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="source">انتخاب منبع</div>
  <div class="modtab" data-tab="tr-up"><span class="tg">ترلو</span>آپلود JSON</div>
  <div class="modtab" data-tab="tr-map"><span class="tg">ترلو</span>نگاشت و انتقال</div>
  <div class="modtab" data-tab="xl-sample"><span class="tg">اکسل</span>فایل نمونه</div>
  <div class="modtab" data-tab="xl-up"><span class="tg">اکسل</span>بارگذاری</div>
  <div class="modtab" data-tab="xl-cols"><span class="tg">اکسل</span>تطبیق ستون</div>
  <div class="modtab" data-tab="xl-map"><span class="tg">اکسل</span>نگاشت</div>
  <div class="modtab" data-tab="csv-sample"><span class="tg">CSV</span>فایل نمونه</div>
  <div class="modtab" data-tab="csv-up"><span class="tg">CSV</span>بارگذاری</div>
  <div class="modtab" data-tab="csv-cols"><span class="tg">CSV</span>تطبیق ستون</div>
  <div class="modtab" data-tab="csv-map"><span class="tg">CSV</span>نگاشت</div>
  <div class="modtab" data-tab="result">نتیجهٔ انتقال</div>
</nav>
<div class="cbody" data-tabscope>'
  .$src.$trUp.$trMap
  .efileFlow('Excel','xl',$members)
  .efileFlow('CSV','csv',$members)
  .$result
.'</div>',
];
