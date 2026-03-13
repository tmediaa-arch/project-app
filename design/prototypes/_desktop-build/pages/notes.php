<?php
$P['notes'] = [
'title'=>'یادداشت‌ها','label'=>'I.01 Notes / Board','active'=>'notes','search'=>'جستجو در یادداشت‌ها…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow-y:auto;background:var(--bg);min-width:0}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:14px 24px 16px}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);letter-spacing:.06em;text-transform:uppercase;display:flex;gap:8px;margin-bottom:8px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h .h1row{display:flex;align-items:baseline;gap:14px}
.page-h h1{margin:0;font-size:24px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:11px;color:var(--ink-3)}
.page-h .sub b{color:var(--ink-2)}
.notes-wrap{max-width:1080px;margin:0 auto;padding:20px 24px 60px}
/* compose box */
.add-note{background:var(--paper);border:1px solid var(--rule);box-shadow:0 2px 10px -6px rgba(0,0,0,.12)}
.add-note .an-top{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule-soft)}
.add-note .an-top input{flex:1;border:none;background:transparent;outline:none;font-family:var(--sans);font-size:15px;font-weight:600;color:var(--ink)}
.add-note .an-top .pin-ic{color:var(--ink-4)}
.add-note textarea{width:100%;border:none;background:transparent;outline:none;resize:none;font-family:var(--sans);
  font-size:13px;color:var(--ink-2);padding:11px 14px;min-height:54px;line-height:1.7}
.an-foot{display:flex;align-items:center;gap:6px;padding:9px 12px;border-top:1px solid var(--rule-soft);background:var(--paper-2)}
.an-tool{width:30px;height:30px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center}
.an-tool:hover{border-color:var(--rule);color:var(--ink)}
.an-swatches{display:flex;gap:5px;margin-inline-start:4px}
.sw{width:20px;height:20px;border:1px solid var(--rule-strong);cursor:pointer}
.sw.on{outline:1.5px solid var(--ink);outline-offset:1px}
/* yellow filter bar */
.notes-filter{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:16px;padding:8px 12px;
  background:oklch(0.96 0.055 95);border:1px solid oklch(0.86 0.06 95)}
.fbar-btn{display:inline-flex;align-items:center;gap:6px;padding:5px 11px;border:1px solid transparent;background:transparent;
  cursor:pointer;font-family:var(--sans);font-size:12.5px;color:oklch(0.42 0.06 95)}
.fbar-btn svg{width:13px;height:13px}
.fbar-btn:hover{background:oklch(0.93 0.06 95)}
.fbar-btn.on{background:oklch(0.30 0.05 95);color:oklch(0.97 0.03 95)}
.fbar-div{width:1px;height:20px;background:oklch(0.84 0.06 95);margin:0 4px}
.lbl-chip{display:inline-flex;align-items:center;gap:6px;padding:4px 9px;border:1px solid oklch(0.84 0.06 95);
  background:oklch(0.97 0.04 95);cursor:pointer;font-size:12px;color:oklch(0.40 0.05 95)}
.lbl-chip .ld{width:8px;height:8px;border-radius:50%}
.lbl-chip .lpencil{opacity:0;color:oklch(0.55 0.05 95)}
.lbl-chip:hover .lpencil{opacity:1}
.lbl-chip.on{background:oklch(0.30 0.05 95);color:#fff;border-color:transparent}
.fbar-new{margin-inline-start:auto;display:inline-flex;align-items:center;gap:5px;padding:5px 10px;
  border:1px dashed oklch(0.78 0.06 95);background:transparent;cursor:pointer;font-size:11.5px;color:oklch(0.42 0.06 95)}
/* note grid (masonry) */
.notes-grid{column-width:248px;column-gap:14px;margin-top:16px}
.note-card{break-inside:avoid;margin-bottom:14px;border:1px solid var(--rule);background:var(--paper);position:relative;cursor:pointer}
.note-card:hover{border-color:var(--ink-3)}
.note-card.c-yellow{background:oklch(0.96 0.055 95);border-color:oklch(0.88 0.055 95)}
.note-card.c-green{background:oklch(0.95 0.045 150);border-color:oklch(0.87 0.045 150)}
.note-card.c-blue{background:oklch(0.95 0.035 240);border-color:oklch(0.87 0.04 240)}
.note-card.c-pink{background:oklch(0.95 0.04 10);border-color:oklch(0.88 0.045 10)}
.note-card.c-purple{background:oklch(0.95 0.035 300);border-color:oklch(0.88 0.04 300)}
.nc-img{height:118px;border-bottom:1px solid var(--rule);background:linear-gradient(135deg,oklch(0.84 0.07 240),oklch(0.78 0.06 200))}
.nc-img.g2{background:linear-gradient(135deg,oklch(0.86 0.06 95),oklch(0.80 0.07 60))}
.nc-body{padding:12px 13px 10px}
.nc-title{font-size:14px;font-weight:600;line-height:1.5}
.nc-text{font-size:12.5px;color:var(--ink-2);line-height:1.75;margin-top:5px;white-space:pre-line}
.nc-text.mono{font-family:var(--mono);font-size:11.5px}
.nc-check{margin-top:9px;display:flex;flex-direction:column;gap:5px}
.nc-ci{display:flex;align-items:center;gap:8px;font-size:12px}
.nc-ci .box{width:14px;height:14px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.nc-ci.done .box{background:var(--ok);border-color:var(--ok)}
.nc-ci.done .box::after{content:"";position:absolute;inset-inline-start:3.5px;top:0;width:4px;height:8px;border:solid #fff;border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.nc-ci.done span{color:var(--ink-3);text-decoration:line-through}
.nc-labels{display:flex;flex-wrap:wrap;gap:4px;padding:0 13px 10px}
.nc-tag{font-family:var(--mono);font-size:9.5px;padding:1px 6px;border:1px solid var(--rule);background:var(--paper-2);color:var(--ink-2);display:inline-flex;align-items:center;gap:4px}
.nc-tag .d{width:6px;height:6px;border-radius:50%}
.nc-bar{display:flex;gap:1px;padding:5px 7px;border-top:1px solid var(--rule-soft);opacity:0;transition:opacity 100ms}
.note-card:hover .nc-bar{opacity:1}
.nc-bar button{width:26px;height:26px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center}
.nc-bar button:hover{border-color:var(--rule);color:var(--ink);background:var(--paper)}
.nc-bar button svg{width:13px;height:13px}
.nc-bar .sp{flex:1}
.nc-bar button.danger:hover{color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 60%)}
.empty-note{display:none}
/* modal field rows */
.fld{padding:11px 18px;border-bottom:1px solid var(--rule-soft)}
.fld>label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input,.fld textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld textarea{resize:none;min-height:90px;line-height:1.75}
.fld input:focus,.fld textarea:focus{border-color:var(--ink);background:var(--paper)}
.ck-edit{display:flex;align-items:center;gap:9px;padding:5px 0;font-size:12.5px}
.ck-edit .box{width:15px;height:15px;border:1.5px solid var(--rule-strong);flex:0 0 auto}
.ck-edit input{border:none;background:transparent;flex:1;outline:none;font-size:12.5px;font-family:var(--sans)}
.ck-add{display:flex;gap:6px;align-items:center;padding:5px 0;font-size:11.5px;color:var(--ink-3);cursor:pointer}
.lp-row{display:flex;align-items:center;gap:10px;padding:8px 18px;border-bottom:1px solid var(--rule-soft);cursor:pointer}
.lp-row:hover{background:var(--paper-2)}
.lp-row .ld{width:11px;height:11px;border-radius:50%;flex:0 0 auto}
.lp-row .ln{flex:1;font-size:13px}
.lp-row .lp-x{opacity:0;color:var(--ink-3);display:grid;place-items:center}
.lp-row:hover .lp-x{opacity:1}
.lp-row.on{background:var(--accent-soft)}
',
'main'=>'<main class="main">
  <header class="page-h">
    <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>یادداشت‌ها</span></div>
    <div class="h1row"><h1>یادداشت‌ها</h1><span class="sub"><b>۱۲</b> یادداشت · کاملاً خصوصی — فقط شما می‌بینید</span></div>
  </header>
  <div class="notes-wrap">

    <!-- compose -->
    <div class="add-note">
      <div class="an-top">
        <input placeholder="عنوان یادداشت جدید…" />
        '.ic('flag',15).'
      </div>
      <textarea placeholder="یک یادداشت بنویسید…"></textarea>
      <div class="an-foot">
        <button class="an-tool" title="افزودن چک‌لیست">'.ic('check',15).'</button>
        <button class="an-tool" title="افزودن عکس">'.ic('image',15).'</button>
        <button class="an-tool" title="برچسب" data-open="dr-labels">'.ic('tag',15).'</button>
        <div class="an-swatches">
          <span class="sw on" style="background:var(--paper)"></span>
          <span class="sw" style="background:oklch(0.96 0.055 95)"></span>
          <span class="sw" style="background:oklch(0.95 0.045 150)"></span>
          <span class="sw" style="background:oklch(0.95 0.035 240)"></span>
          <span class="sw" style="background:oklch(0.95 0.04 10)"></span>
          <span class="sw" style="background:oklch(0.95 0.035 300)"></span>
        </div>
        <span style="flex:1"></span>
        <button class="btn primary">'.ic('plus',12).'ایجاد یادداشت</button>
      </div>
    </div>

    <!-- yellow filter bar -->
    <div class="notes-filter" data-select>
      <button class="fbar-btn on">'.ic('notes',13).'همهٔ یادداشت‌ها</button>
      <button class="fbar-btn">'.ic('archive',13).'آرشیو</button>
      <button class="fbar-btn">'.ic('trash',13).'حذف‌شده‌ها</button>
      <span class="fbar-div"></span>
      <span class="lbl-chip"><span class="ld" style="background:oklch(0.55 0.12 30)"></span>کارها<span class="lpencil">'.ic('edit',11).'</span></span>
      <span class="lbl-chip"><span class="ld" style="background:oklch(0.60 0.12 250)"></span>ایده‌ها<span class="lpencil">'.ic('edit',11).'</span></span>
      <span class="lbl-chip"><span class="ld" style="background:oklch(0.58 0.10 150)"></span>خرید<span class="lpencil">'.ic('edit',11).'</span></span>
      <span class="lbl-chip"><span class="ld" style="background:oklch(0.55 0.10 300)"></span>شخصی<span class="lpencil">'.ic('edit',11).'</span></span>
      <button class="fbar-new" data-open="dr-labels">'.ic('plus',11).'ایجاد برچسب جدید</button>
    </div>

    <!-- note grid -->
    <div class="notes-grid">

      <div class="note-card c-yellow" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">ایده‌های صفحهٔ فرود ملت</div>
          <div class="nc-text">هیرو با ویدیوی کوتاه؛ بخش اعتماد با لوگوی کارفرماها؛ CTA چسبان در موبایل.</div>
          <div class="nc-check">
            <div class="nc-ci done"><span class="box"></span><span>بررسی نمونه‌های رقبا</span></div>
            <div class="nc-ci"><span class="box"></span><span>اسکچ سه واریانت هیرو</span></div>
            <div class="nc-ci"><span class="box"></span><span>ارائه به سارا</span></div>
          </div>
        </div>
        <div class="nc-labels"><span class="nc-tag"><span class="d" style="background:oklch(0.60 0.12 250)"></span>ایده‌ها</span></div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">شمارهٔ تماس چاپخانه</div>
          <div class="nc-text mono">آقای رحیمی — ۰۲۱-۸۸۴۵۲۲۱۰
داخلی ۱۱۴ · سفارش‌ها</div>
        </div>
        <div class="nc-labels"><span class="nc-tag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>کارها</span></div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card c-green" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">خرید لوازم دفتر</div>
          <div class="nc-check">
            <div class="nc-ci done"><span class="box"></span><span>کاغذ A4 — ۵ بسته</span></div>
            <div class="nc-ci done"><span class="box"></span><span>ماژیک وایت‌برد</span></div>
            <div class="nc-ci"><span class="box"></span><span>پوشهٔ کلاسور</span></div>
            <div class="nc-ci"><span class="box"></span><span>قهوه و شکر آشپزخانه</span></div>
            <div class="nc-ci"><span class="box"></span><span>دستمال‌کاغذی</span></div>
          </div>
        </div>
        <div class="nc-labels"><span class="nc-tag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>خرید</span></div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card c-blue" data-open="dr-editnote">
        <div class="nc-img"></div>
        <div class="nc-body">
          <div class="nc-title">مرجع رنگ پروژهٔ ملت</div>
          <div class="nc-text">پالت اصلی از موکاپ سارا گرفته شد. کد دقیق در فایل figma هست.</div>
        </div>
        <div class="nc-labels"><span class="nc-tag"><span class="d" style="background:oklch(0.60 0.12 250)"></span>ایده‌ها</span></div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card c-pink" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">جمع‌بندی جلسهٔ دوشنبه</div>
          <div class="nc-text">روی تحویل فاز طراحی تا ۲۸ توافق شد. علی پیگیر API انتقال داده. باید با کارفرما دربارهٔ بودجهٔ Q۳ هماهنگ شویم.</div>
        </div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card c-purple" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">کتاب‌های پیشنهادی</div>
          <div class="nc-check">
            <div class="nc-ci"><span class="box"></span><span>Refactoring UI</span></div>
            <div class="nc-ci"><span class="box"></span><span>Shape Up — Basecamp</span></div>
            <div class="nc-ci done"><span class="box"></span><span>Atomic Habits</span></div>
          </div>
        </div>
        <div class="nc-labels"><span class="nc-tag"><span class="d" style="background:oklch(0.55 0.10 300)"></span>شخصی</span></div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">اعتبارنامهٔ موقت سرور staging</div>
          <div class="nc-text mono">host: stg.mizito.local
user: deploy — تا ۳۰ خرداد</div>
        </div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

      <div class="note-card c-yellow" data-open="dr-editnote">
        <div class="nc-body">
          <div class="nc-title">پیگیری فاکتور ایرانسل</div>
          <div class="nc-text">فاکتور فروردین هنوز تأیید نشده — یادآوری به واحد مالی تا پنج‌شنبه.</div>
        </div>
        <div class="nc-labels"><span class="nc-tag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>کارها</span></div>
        <div class="nc-bar">
          <button title="تغییر رنگ">'.ic('palette',13).'</button>
          <button title="برچسب" data-open="dr-labels">'.ic('tag',13).'</button>
          <button title="ویرایش" data-open="dr-editnote">'.ic('edit',13).'</button>
          <button title="کپی محتوا">'.ic('copy',13).'</button>
          <span class="sp"></span>
          <button title="آرشیو">'.ic('archive',13).'</button>
          <button title="حذف" class="danger">'.ic('trash',13).'</button>
        </div>
      </div>

    </div>
  </div>
</main>',
'drawers'=>'
<div class="overlay" id="dr-editnote"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">ویرایش یادداشت</span><h3 style="flex:1"></h3>
    <button class="ov-x" title="کپی محتوا">'.ic('copy',14).'</button>
    <button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>عنوان</label><input value="ایده‌های صفحهٔ فرود ملت"></div>
    <div class="fld"><label>متن یادداشت</label><textarea>هیرو با ویدیوی کوتاه؛ بخش اعتماد با لوگوی کارفرماها؛ CTA چسبان در موبایل.</textarea></div>
    <div class="fld"><label>چک‌لیست</label>
      <div class="ck-edit"><span class="box" style="background:var(--ok);border-color:var(--ok)"></span><input value="بررسی نمونه‌های رقبا"></div>
      <div class="ck-edit"><span class="box"></span><input value="اسکچ سه واریانت هیرو"></div>
      <div class="ck-edit"><span class="box"></span><input value="ارائه به سارا"></div>
      <div class="ck-add">'.ic('plus',12).' افزودن آیتم چک‌لیست</div>
    </div>
    <div class="fld"><label>رنگ</label><div class="an-swatches">
      <span class="sw" style="background:var(--paper)"></span>
      <span class="sw on" style="background:oklch(0.96 0.055 95)"></span>
      <span class="sw" style="background:oklch(0.95 0.045 150)"></span>
      <span class="sw" style="background:oklch(0.95 0.035 240)"></span>
      <span class="sw" style="background:oklch(0.95 0.04 10)"></span>
      <span class="sw" style="background:oklch(0.95 0.035 300)"></span></div></div>
    <div class="fld" style="border-bottom:none"><label>برچسب</label>
      <button class="btn" data-open="dr-labels">'.ic('tag',12).'مدیریت برچسب‌ها</button></div>
  </div>
  <div class="ov-foot">
    <button class="btn" data-close>انصراف</button>
    <button class="btn primary" data-close>به‌روزرسانی</button>
  </div>
</div></div>

<div class="overlay" id="dr-labels"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>برچسب‌ها</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="lp-row on"><span class="ld" style="background:oklch(0.55 0.12 30)"></span><span class="ln">کارها</span><span class="lp-x">'.ic('edit',13).'</span></div>
    <div class="lp-row on"><span class="ld" style="background:oklch(0.60 0.12 250)"></span><span class="ln">ایده‌ها</span><span class="lp-x">'.ic('edit',13).'</span></div>
    <div class="lp-row"><span class="ld" style="background:oklch(0.58 0.10 150)"></span><span class="ln">خرید</span><span class="lp-x">'.ic('edit',13).'</span></div>
    <div class="lp-row"><span class="ld" style="background:oklch(0.55 0.10 300)"></span><span class="ln">شخصی</span><span class="lp-x">'.ic('edit',13).'</span></div>
    <div class="fld" style="border-bottom:none;border-top:1px solid var(--rule);background:var(--paper-2)">
      <label>ایجاد برچسب جدید</label>
      <input placeholder="عنوان برچسب…">
      <div class="an-swatches" style="margin-top:8px;margin-inline-start:0">
        <span class="sw on" style="background:oklch(0.55 0.12 30)"></span>
        <span class="sw" style="background:oklch(0.60 0.12 250)"></span>
        <span class="sw" style="background:oklch(0.58 0.10 150)"></span>
        <span class="sw" style="background:oklch(0.78 0.13 95)"></span>
        <span class="sw" style="background:oklch(0.55 0.10 300)"></span>
        <span class="sw" style="background:oklch(0.55 0.07 230)"></span>
      </div>
    </div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>بستن</button><button class="btn primary" data-close>'.ic('plus',12).'ایجاد برچسب</button></div>
</div></div>
',
];
