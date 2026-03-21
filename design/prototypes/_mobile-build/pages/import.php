<?php
/* Import flows (Trello / Excel / CSV) — mobile. Faithful port: every wizard step
   present, sharp desktop-matching style, touch-sized controls. */

if(!function_exists('misel')){
function misel($opts,$selIdx=0){
  $h='<select class="misel">';
  foreach($opts as $i=>$o){ $h.='<option'.($i===$selIdx?' selected':'').'>'.$o.'</option>'; }
  return $h.'</select>';
}}
if(!function_exists('mimapRow')){
function mimapRow($srcName,$srcMeta,$members,$sel){
  return '<div class="mmaprow"><div class="mmr-src">'.ic('person',13)
    .'<b>'.$srcName.'</b><span>'.$srcMeta.'</span></div>'
    .'<div class="mmr-to">'.ic('caret',13).misel($members,$sel).'</div></div>';
}}
if(!function_exists('milabRow')){
function milabRow($srcLabel,$swatch,$opts,$sel){
  return '<div class="mmaprow"><div class="mmr-src"><span class="lb-sw" style="background:'.$swatch.'"></span>'
    .'<b>'.$srcLabel.'</b></div>'
    .'<div class="mmr-to">'.ic('caret',13).misel($opts,$sel).'</div></div>';
}}
if(!function_exists('mwSteps')){
function mwSteps($kind,$cur){
  $steps = $kind==='Trello' ? ['آپلود','نگاشت'] : ['نمونه','آپلود','ستون‌ها','نگاشت'];
  $h='<div class="mwsteps">';
  foreach($steps as $i=>$s){ $n=$i+1; $c=$n<$cur?'done':($n==$cur?'on':'');
    $h.='<div class="mwstep '.$c.'"><span class="wn">'.($c==='done'?'✓':$n).'</span><span class="wl">'.$s.'</span></div>'; }
  return $h.'</div>';
}}
if(!function_exists('mefileFlow')){
function mefileFlow($kind,$pfx,$members){
  $ext = $kind==='Excel'?'xlsx':'csv';
  $colMeanings=['— انتخاب —','عنوان وظیفه','مسئول','زمان شروع','زمان پایان','برچسب','بدون استفاده'];

  $s1='<div data-panel="'.$pfx.'-sample"><div class="mwiz">'
    .mwSteps($kind,1)
    .'<div class="mwcard"><h3>گام ۱ — فایل نمونه</h3><div class="mwc-in">'
    .'<p class="mwtext">فایل نمونهٔ '.$kind.' را دانلود کنید، داده‌ها را مطابق آن وارد و ذخیره کنید.</p>'
    .'<button class="btn block primary">'.ic('download',13).'دانلود فایل نمونهٔ '.$kind.'</button>'
    .'<div class="mrules">'.ic('flag',14).'<div><b>قواعد تکمیل فایل</b><span>ستون‌ها عنوان داشته باشند · زمان میلادی با خط‌تیره · چند برچسب با ویرگول فارسی جدا شوند.</span></div></div>'
    .'</div></div>'
    .'<div class="mwfoot"><button class="btn" data-goto="source">منابع</button>'
    .'<button class="btn primary" data-goto="'.$pfx.'-up">گام بعد</button></div>'
    .'</div></div>';

  $s2='<div data-panel="'.$pfx.'-up"><div class="mwiz">'
    .mwSteps($kind,2)
    .'<div class="mwcard"><h3>گام ۲ — بارگذاری فایل</h3><div class="mwc-in">'
    .'<div class="mdrop"><span class="md-ic">'.ic('upload',22).'</span><b>انتخاب فایل '.$kind.'</b>'
    .'<span class="md-m">قالب: '.($kind==='Excel'?'xlsx, xls':'csv').' · حداکثر ۱۰MB</span>'
    .'<button class="btn">'.ic('attach',12).'انتخاب فایل</button></div>'
    .'<div class="muploaded"><span class="mu-ic">'.ic('doc',14).'</span>'
    .'<div class="mu-x"><b>tasks-export.'.$ext.'</b><span>۴۸KB · ۳۲ ردیف</span></div>'
    .'<span class="mu-ok">'.ic('check',12).'</span></div>'
    .'</div></div>'
    .'<div class="mwfoot"><button class="btn" data-goto="'.$pfx.'-sample">گام قبل</button>'
    .'<button class="btn primary" data-goto="'.$pfx.'-cols">گام بعد</button></div>'
    .'</div></div>';

  $s3='<div data-panel="'.$pfx.'-cols"><div class="mwiz">'
    .mwSteps($kind,3)
    .'<div class="mwcard"><h3>گام ۳ — تطبیق ستون‌ها <span class="cond">شرطی</span></h3><div class="mwc-in">'
    .'<p class="mwtext">فایل با ساختار استاندارد مغایرت دارد. معنای هر ستون را تعیین کنید؛ سلول‌های قرمز خطا دارند.</p>'
    .'<div class="mtbl-wrap"><table class="mtbl">'
    .'<thead><tr><th>ستون ۱'.misel($colMeanings,1).'</th><th>ستون ۲'.misel($colMeanings,2).'</th>'
    .'<th>ستون ۳'.misel($colMeanings,3).'</th><th>ستون ۴'.misel($colMeanings,5).'</th></tr></thead>'
    .'<tbody>'
    .'<tr><td>طراحی صفحهٔ فرود</td><td>مریم احمدی</td><td>۲۰۲۵-۰۴-۱۰</td><td>طراحی، فوری</td></tr>'
    .'<tr><td class="cell-err">بدون عنوان</td><td>علی رحمانی</td><td>۲۰۲۵-۰۴-۱۲</td><td>دولاپ</td></tr>'
    .'<tr><td>تست API</td><td>رضا یاوری</td><td class="cell-err">۲۰۲۵/۰۴/۲۲</td><td>QA</td></tr>'
    .'</tbody></table></div>'
    .'<div class="mrules warn">'.ic('tri',14).'<div><b>۲ خطا شناسایی شد</b><span>وظیفهٔ بدون عنوان آپلود نمی‌شود · ستون گمشده در صورت تعیین‌نشدن خالی بارگذاری می‌شود.</span></div></div>'
    .'</div></div>'
    .'<div class="mwfoot"><button class="btn" data-goto="'.$pfx.'-up">گام قبل</button>'
    .'<button class="btn primary" data-goto="'.$pfx.'-map">ادامه</button></div>'
    .'</div></div>';

  $s4='<div data-panel="'.$pfx.'-map"><div class="mwiz">'
    .mwSteps($kind,4)
    .'<div class="mwcard"><h3>گام ۴ — تکمیل و نگاشت</h3><div class="mwc-in">'
    .'<div class="mfld"><label>نام پروژه</label><input value="پروژهٔ منتقل‌شده از '.$kind.'"></div>'
    .'<div class="mmap-h">'.ic('users',13).'نگاشت اعضا</div>'
    .'<div class="mmap-d">هر فرد فایل را با عضو میزکار منطبق کنید؛ افراد نگاشت‌نشده وظیفه‌ای نمی‌گیرند.</div>'
    .mimapRow('Maryam A.','۸ وظیفه',$members,1)
    .mimapRow('Ali R.','۵ وظیفه',$members,2)
    .mimapRow('reza.y','۴ وظیفه',$members,0)
    .'<div class="mmap-h">'.ic('tag',13).'نگاشت برچسب‌ها</div>'
    .'<div class="mmap-d">هر برچسب فایل را به برچسب موجود منطبق یا تازه بسازید.</div>'
    .milabRow('design','oklch(0.55 0.10 240)',['ساخت جدید: «design»','طراحی','برند','QA'],1)
    .milabRow('urgent','oklch(0.62 0.13 28)',['ساخت جدید: «urgent»','فوری','QA'],1)
    .'</div></div>'
    .'<div class="mwfoot"><button class="btn" data-goto="'.$pfx.'-cols">گام قبل</button>'
    .'<button class="btn primary" data-goto="result">'.ic('check',13).'انتقال</button></div>'
    .'</div></div>';

  return $s1.$s2.$s3.$s4;
}}

$members=['— انتخاب عضو میزکار —','نیما کاظمی','مریم احمدی','علی رحمانی','سارا فروزان','رضا یاوری'];

/* prototype navigator */
$tabs=[
  ['source','انتخاب منبع',''],
  ['tr-up','آپلود JSON','ترلو'],['tr-map','نگاشت','ترلو'],
  ['xl-sample','فایل نمونه','اکسل'],['xl-up','بارگذاری','اکسل'],['xl-cols','تطبیق ستون','اکسل'],['xl-map','نگاشت','اکسل'],
  ['csv-sample','فایل نمونه','CSV'],['csv-up','بارگذاری','CSV'],['csv-cols','تطبیق ستون','CSV'],['csv-map','نگاشت','CSV'],
  ['result','نتیجهٔ انتقال',''],
];
$mt='<div class="modtabs" data-tabset>';
foreach($tabs as $i=>$t){
  $tg=$t[2]!==''?'<span class="tg">'.$t[2].'</span>':'';
  $mt.='<div class="modtab'.($i===0?' on':'').'" data-tab="'.$t[0].'">'.$tg.$t[1].'</div>';
}
$mt.='</div>';

/* source picker */
$src='<div data-panel="source" class="on"><div class="mwiz">'
  .'<div class="src-intro"><h2>انتقال اطلاعات وظایف</h2>'
  .'<p>منبع داده را انتخاب کنید. خروجی هر جریان، یک پروژهٔ تازه با وظایف منتقل‌شده است. فقط برای مدیران میزکار.</p></div>'
  .'<div class="msrc-card"><span class="sc-ic">'.ic('board',20).'</span>'
  .'<div class="sc-x"><h3>انتقال از ترلو</h3><p>بارگذاری فایل خروجی JSON بورد ترلو.</p></div>'
  .'<button class="btn primary" data-goto="tr-up">شروع</button></div>'
  .'<div class="msrc-card"><span class="sc-ic">'.ic('doc',20).'</span>'
  .'<div class="sc-x"><h3>انتقال از اکسل</h3><p>دریافت، تکمیل و بارگذاری فایل نمونهٔ Excel.</p></div>'
  .'<button class="btn primary" data-goto="xl-sample">شروع</button></div>'
  .'<div class="msrc-card"><span class="sc-ic">'.ic('rows',20).'</span>'
  .'<div class="sc-x"><h3>انتقال از CSV</h3><p>دریافت، تکمیل و بارگذاری فایل نمونهٔ CSV.</p></div>'
  .'<button class="btn primary" data-goto="csv-sample">شروع</button></div>'
  .'</div></div>';

/* Trello — upload */
$trUp='<div data-panel="tr-up"><div class="mwiz">'
  .mwSteps('Trello',1)
  .'<div class="mwcard"><h3>گام ۱ — بارگذاری فایل JSON</h3><div class="mwc-in">'
  .'<div class="mguide"><div class="mg-h">'.ic('help',12).'دریافت خروجی JSON از ترلو</div>'
  .'<ol><li>بورد را در ترلو باز کنید</li><li>از منوی بورد <b>More</b> را بزنید</li>'
  .'<li><b>Print and export</b> را انتخاب کنید</li><li><b>Export as JSON</b> را بزنید</li></ol></div>'
  .'<div class="mdrop"><span class="md-ic">'.ic('upload',22).'</span><b>انتخاب فایل JSON</b>'
  .'<span class="md-m">فقط خروجی JSON ترلو · حداکثر ۱۰MB</span>'
  .'<button class="btn">'.ic('attach',12).'انتخاب فایل</button></div>'
  .'<div class="muploaded"><span class="mu-ic">'.ic('doc',14).'</span>'
  .'<div class="mu-x"><b>trello-board.json</b><span>۱۲۶KB · ۳ ستون · ۲۴ کارت</span></div>'
  .'<span class="mu-ok">'.ic('check',12).'</span></div>'
  .'</div></div>'
  .'<div class="mwfoot"><button class="btn" data-goto="source">منابع</button>'
  .'<button class="btn primary" data-goto="tr-map">گام بعد</button></div>'
  .'</div></div>';

/* Trello — map */
$trMap='<div data-panel="tr-map"><div class="mwiz">'
  .mwSteps('Trello',2)
  .'<div class="mwcard"><h3>گام ۲ — نگاشت و انتقال</h3><div class="mwc-in">'
  .'<div class="mfld"><label>نام پروژه</label><input value="بازطراحی سایت ملت"></div>'
  .'<div class="mfld"><label>ستون «انجام شده»</label>'.misel(['— بدون ستون —','To Do','In Progress','Done'],3)
  .'<div class="mhint">تمام کارت‌های این ستون پس از انتقال تیک‌خورده وارد می‌شوند.</div></div>'
  .'<div class="mmap-h">'.ic('users',13).'نگاشت اعضا</div>'
  .'<div class="mmap-d">اعضای بورد ترلو را با اعضای میزکار منطبق کنید.</div>'
  .mimapRow('maryam','۹ کارت',$members,2)
  .mimapRow('ali_r','۶ کارت',$members,3)
  .mimapRow('reza.dev','۵ کارت',$members,0)
  .'<div class="mmap-h">'.ic('tag',13).'نگاشت برچسب‌ها</div>'
  .milabRow('Design','oklch(0.50 0.10 280)',['ساخت جدید: «Design»','طراحی','برند'],1)
  .milabRow('Bug','oklch(0.62 0.13 28)',['ساخت جدید: «Bug»','فوری','QA'],2)
  .'<div class="mmap-h">'.ic('eye',13).'پیش‌نمایش داده</div>'
  .'<div class="mtbl-wrap"><table class="mtbl">'
  .'<thead><tr><th>عنوان کارت</th><th>ستون</th><th>مسئول</th></tr></thead><tbody>'
  .'<tr><td>طراحی هدر</td><td>In Progress</td><td>مریم احمدی</td></tr>'
  .'<tr><td>فرم تماس</td><td>To Do</td><td>علی رحمانی</td></tr>'
  .'<tr class="prev-done"><td>راه‌اندازی ریپو</td><td>Done</td><td>علی رحمانی</td></tr>'
  .'</tbody></table></div>'
  .'</div></div>'
  .'<div class="mwfoot"><button class="btn" data-goto="tr-up">گام قبل</button>'
  .'<button class="btn primary" data-goto="result">'.ic('check',13).'انتقال</button></div>'
  .'</div></div>';

/* result */
$result='<div data-panel="result"><div class="mwiz">'
  .'<div class="mresult"><span class="mrs-ic">'.ic('check',26).'</span>'
  .'<h2>پروژه با موفقیت منتقل شد</h2>'
  .'<p>پروژهٔ تازه از فایل واردشده ساخته شد. وظایف ستون «انجام شده» تیک‌خورده وارد بورد شده‌اند.</p>'
  .'<div class="mrs-stats">'
  .'<div class="mrs-st"><span class="k">پروژه</span><span class="v">بازطراحی سایت ملت</span></div>'
  .'<div class="mrs-st"><span class="k">وظایف</span><span class="v">۲۴</span></div>'
  .'<div class="mrs-st"><span class="k">تکمیل‌شده</span><span class="v">۷</span></div>'
  .'<div class="mrs-st"><span class="k">ستون‌ها</span><span class="v">۳</span></div>'
  .'</div></div>'
  .'<button class="btn block primary" data-href="kanban.html">'.ic('board',13).'مشاهدهٔ بورد پروژه</button>'
  .'<button class="btn block" data-goto="source" style="margin-top:8px">انتقال جدید</button>'
  .'</div></div>';

$P['import'] = [
'title'=>'انتقال اطلاعات (Import)',
'label'=>'L.13 Import flows',
'active'=>'projects',
'back'=>'projects.html',
'topTitle'=>'انتقال اطلاعات',
'topSub'=>'Import وظایف · مدیر میزکار',
'css'=>'
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:11px 14px 0}
.page-h h1{font-size:18px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:4px}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:9px}
.modtabs::-webkit-scrollbar{height:0}
.modtab{padding:9px 11px;font-size:11.5px;color:var(--ink-2);border-bottom:2px solid transparent;
  white-space:nowrap;flex:0 0 auto;display:flex;align-items:center;gap:5px}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.modtab .tg{font-family:var(--mono);font-size:8px;color:var(--ink-4);border:1px solid var(--rule);padding:1px 4px}
.modtab.on .tg{color:var(--accent-ink);border-color:color-mix(in oklch,var(--accent),transparent 60%)}

.mwiz{padding:14px 14px 22px}
.src-intro h2{font-size:17px;font-weight:600;letter-spacing:-.01em}
.src-intro p{font-size:12px;color:var(--ink-2);line-height:1.85;margin-top:7px;margin-bottom:14px}
.msrc-card{display:flex;align-items:center;gap:11px;border:1px solid var(--rule);background:var(--paper);
  padding:13px;margin-bottom:10px}
.msrc-card .sc-ic{width:42px;height:42px;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;flex:0 0 auto}
.msrc-card .sc-x{flex:1;min-width:0}
.msrc-card .sc-x h3{font-size:13.5px;font-weight:600}
.msrc-card .sc-x p{font-size:11px;color:var(--ink-3);line-height:1.65;margin-top:3px}

.mwsteps{display:flex;border:1px solid var(--rule);background:var(--paper);margin-bottom:14px}
.mwstep{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;padding:9px 4px;
  font-size:10px;color:var(--ink-3);border-inline-start:1px solid var(--rule)}
.mwstep:first-child{border-inline-start:none}
.mwstep .wn{width:20px;height:20px;display:grid;place-items:center;border:1px solid var(--rule-strong);
  font-family:var(--mono);font-size:10px}
.mwstep.on{color:var(--ink);font-weight:600;background:var(--paper-2)}
.mwstep.on .wn{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.mwstep.done .wn{background:var(--ok);color:#fff;border-color:var(--ok)}

.mwcard{border:1px solid var(--rule);background:var(--paper)}
.mwcard h3{font-size:12.5px;font-weight:600;padding:11px 12px;border-bottom:1px solid var(--rule-soft);
  display:flex;align-items:center;gap:7px}
.mwcard h3 .cond{font-family:var(--mono);font-size:8.5px;background:var(--today);color:oklch(0.30 0.06 92);padding:2px 6px}
.mwc-in{padding:13px 12px}
.mwtext{font-size:12px;color:var(--ink-2);line-height:1.8;margin-bottom:12px}

.mrules{display:flex;gap:9px;padding:10px 11px;background:var(--accent-soft);
  border:1px solid color-mix(in oklch,var(--accent),transparent 72%);margin-top:13px}
.mrules .i{flex:0 0 auto;margin-top:1px;color:var(--accent-ink)}
.mrules b{font-size:11.5px;color:var(--accent-ink)}
.mrules span{display:block;font-size:11px;color:var(--ink-2);line-height:1.7;margin-top:3px}
.mrules.warn{background:var(--warn-soft);border-color:color-mix(in oklch,var(--warn),transparent 65%)}
.mrules.warn .i,.mrules.warn b{color:var(--warn)}

.mguide{border:1px solid var(--rule);background:var(--paper-2);margin-bottom:13px}
.mguide .mg-h{font-size:11.5px;font-weight:600;padding:8px 11px;border-bottom:1px solid var(--rule-soft);
  display:flex;align-items:center;gap:6px}
.mguide ol{margin:0;padding:9px 11px 9px 28px;font-size:11.5px;color:var(--ink-2);line-height:2}
.mguide ol b{font-family:var(--mono);font-size:10.5px;background:var(--paper-sunk);padding:1px 5px}

.mdrop{border:1.5px dashed var(--rule-strong);background:var(--paper-2);padding:22px 14px;
  display:flex;flex-direction:column;align-items:center;gap:7px;text-align:center}
.mdrop .md-ic{width:46px;height:46px;background:var(--paper);border:1px solid var(--rule);
  display:grid;place-items:center;color:var(--ink-3)}
.mdrop b{font-size:12.5px;font-weight:600}
.mdrop .md-m{font-family:var(--mono);font-size:9px;color:var(--ink-4)}
.muploaded{display:flex;align-items:center;gap:10px;border:1px solid var(--rule);background:var(--paper);
  padding:10px 11px;margin-top:11px}
.muploaded .mu-ic{width:32px;height:32px;background:var(--accent-soft);color:var(--accent-ink);
  display:grid;place-items:center;flex:0 0 auto}
.muploaded .mu-x{flex:1;min-width:0}
.muploaded .mu-x b{font-size:12px;font-weight:600;display:block}
.muploaded .mu-x span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.muploaded .mu-ok{width:26px;height:26px;background:var(--ok-soft);color:oklch(0.42 0.10 150);
  display:grid;place-items:center;flex:0 0 auto}

.mfld{margin-bottom:12px}
.mfld label{display:block;font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.05em;
  color:var(--ink-3);margin-bottom:6px}
.mfld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:11px 10px;
  font-family:var(--sans);font-size:13.5px;outline:none;color:var(--ink)}
.mfld input:focus{border-color:var(--ink)}
.mhint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px;line-height:1.6}

.misel{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:10px 9px;
  font-family:var(--sans);font-size:12.5px;color:var(--ink);outline:none}

.mmap-h{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);
  display:flex;align-items:center;gap:7px;margin-top:15px;padding-bottom:6px;border-bottom:1px solid var(--rule-soft)}
.mmap-h .i{color:var(--ink-4)}
.mmap-d{font-size:10.5px;color:var(--ink-4);line-height:1.65;margin:7px 0 9px}
.mmaprow{border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px;margin-bottom:8px}
.mmr-src{display:flex;align-items:center;gap:7px;margin-bottom:8px}
.mmr-src .i{color:var(--ink-3);flex:0 0 auto}
.mmr-src b{font-size:12.5px;font-weight:600}
.mmr-src span{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-inline-start:auto}
.mmr-to{display:flex;align-items:center;gap:7px}
.mmr-to .i{color:var(--ink-4);flex:0 0 auto}
.lb-sw{width:12px;height:12px;flex:0 0 auto}

.mtbl-wrap{overflow-x:auto;border:1px solid var(--rule);-webkit-overflow-scrolling:touch}
.mtbl{border-collapse:collapse;font-size:11.5px;min-width:100%}
.mtbl th{background:var(--paper-2);border-bottom:1px solid var(--rule);padding:7px 9px;text-align:start;
  font-weight:600;white-space:nowrap;vertical-align:top}
.mtbl th .misel{margin-top:5px;font-size:10.5px;padding:5px 5px;min-width:108px}
.mtbl td{border-bottom:1px solid var(--rule-soft);border-inline-start:1px solid var(--rule-soft);
  padding:7px 9px;color:var(--ink-2);white-space:nowrap}
.mtbl td:first-child{border-inline-start:none}
.mtbl tr:last-child td{border-bottom:none}
.cell-err{background:var(--warn-soft);color:var(--warn);font-weight:600}
.prev-done td{color:var(--ink-3)}
.prev-done td:first-child{text-decoration:line-through}

.mwfoot{display:flex;gap:9px;margin-top:14px}
.mwfoot .btn{flex:1;justify-content:center;height:44px;font-size:13px}

.mresult{border:1px solid var(--ink);background:var(--paper);padding:26px 18px;text-align:center;margin-bottom:12px}
.mrs-ic{width:60px;height:60px;margin:0 auto;background:var(--ok-soft);color:oklch(0.42 0.10 150);
  display:grid;place-items:center;border:1px solid color-mix(in oklch,var(--ok),transparent 65%)}
.mresult h2{font-size:18px;font-weight:600;margin-top:14px}
.mresult>p{font-size:12px;color:var(--ink-2);line-height:1.85;margin-top:8px}
.mrs-stats{display:grid;grid-template-columns:1fr 1fr;border:1px solid var(--rule);margin-top:16px}
.mrs-st{padding:11px;border-inline-start:1px solid var(--rule);border-top:1px solid var(--rule)}
.mrs-st:nth-child(-n+2){border-top:none}
.mrs-st:nth-child(odd){border-inline-start:none}
.mrs-st .k{font-family:var(--mono);font-size:8.5px;text-transform:uppercase;color:var(--ink-3);display:block}
.mrs-st .v{font-family:var(--mono);font-size:14px;font-weight:600;margin-top:5px;display:block}
[data-panel]{display:none}
[data-panel].on{display:block}
',
'screen'=>'<div class="page-h"><h1>انتقال اطلاعات (Import)</h1>'
  .'<div class="sub">پروتوتایپ — جریان‌های انتقال وظایف</div>'.$mt.'</div>'
  .'<div data-tabscope>'
  .$src.$trUp.$trMap
  .mefileFlow('Excel','xl',$members)
  .mefileFlow('CSV','csv',$members)
  .$result
  .'</div>',
];
