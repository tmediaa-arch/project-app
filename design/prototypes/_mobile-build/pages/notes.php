<?php
$P['notes'] = [
'title'=>'یادداشت‌ها','label'=>'I.01 Notes / Board','active'=>'notes',
'css'=>'
.page-h{padding:12px 14px 12px;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:21px;font-weight:600;margin:7px 0 0;letter-spacing:-.01em}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:5px}
.page-h .sub b{color:var(--ink-2);font-weight:600}
.nt-add{display:flex;align-items:center;gap:9px;margin:12px 14px 0;padding:12px 13px;background:var(--paper);
  border:1px solid var(--rule);box-shadow:0 2px 8px -6px rgba(0,0,0,.15);color:var(--ink-3);font-size:13px}
.nt-filter{display:flex;gap:6px;overflow-x:auto;padding:10px 14px;margin-top:12px;
  background:oklch(0.96 0.055 95);border-block:1px solid oklch(0.86 0.06 95)}
.nt-fb{flex:0 0 auto;display:inline-flex;align-items:center;gap:5px;min-height:34px;padding:7px 11px;border:1px solid transparent;
  background:transparent;font-size:12px;color:oklch(0.42 0.06 95)}
.nt-fb .i{width:12px;height:12px}
.nt-fb.on{background:oklch(0.30 0.05 95);color:oklch(0.97 0.03 95)}
.nt-fdiv{width:1px;height:18px;background:oklch(0.84 0.06 95);flex:0 0 auto;align-self:center}
.nt-lc{flex:0 0 auto;display:inline-flex;align-items:center;gap:6px;min-height:34px;padding:7px 11px;border:1px solid oklch(0.84 0.06 95);
  background:oklch(0.97 0.04 95);font-size:11.5px;color:oklch(0.40 0.05 95)}
.nt-lc .ld{width:8px;height:8px;border-radius:50%}
.nt-lc.on{background:oklch(0.30 0.05 95);color:#fff;border-color:transparent}
.nt-grid{column-count:2;column-gap:8px;padding:12px}
.nt-card{break-inside:avoid;margin-bottom:8px;border:1px solid var(--rule);background:var(--paper);position:relative}
.nt-card:active{border-color:var(--ink-3)}
.nt-card.c-yellow{background:oklch(0.96 0.055 95);border-color:oklch(0.88 0.055 95)}
.nt-card.c-green{background:oklch(0.95 0.045 150);border-color:oklch(0.87 0.045 150)}
.nt-card.c-blue{background:oklch(0.95 0.035 240);border-color:oklch(0.87 0.04 240)}
.nt-card.c-pink{background:oklch(0.95 0.04 10);border-color:oklch(0.88 0.045 10)}
.nt-card.c-purple{background:oklch(0.95 0.035 300);border-color:oklch(0.88 0.04 300)}
.nt-img{height:78px;border-bottom:1px solid var(--rule);background:linear-gradient(135deg,oklch(0.84 0.07 240),oklch(0.78 0.06 200))}
.nt-menu{position:absolute;top:4px;inset-inline-start:4px;width:32px;height:32px;display:grid;place-items:center;
  color:var(--ink-3);background:color-mix(in oklch,var(--paper),transparent 25%)}
.nt-b{padding:10px 10px 8px}
.nt-t{font-size:12.5px;font-weight:600;line-height:1.5}
.nt-x{font-size:11px;color:var(--ink-2);line-height:1.7;margin-top:4px;white-space:pre-line}
.nt-x.mono{font-family:var(--mono);font-size:10px}
.nt-ck{margin-top:7px;display:flex;flex-direction:column;gap:4px}
.nt-ci{display:flex;align-items:center;gap:7px;font-size:11px}
.nt-ci .b{width:12px;height:12px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.nt-ci.done .b{background:var(--ok);border-color:var(--ok)}
.nt-ci.done .b::after{content:"";position:absolute;inset-inline-start:3px;top:0;width:3.5px;height:6.5px;border:solid #fff;border-width:0 1.4px 1.4px 0;transform:rotate(45deg)}
.nt-ci.done span{color:var(--ink-3);text-decoration:line-through}
.nt-tags{display:flex;flex-wrap:wrap;gap:4px;padding:0 10px 9px}
.nt-tag{font-family:var(--mono);font-size:8.5px;padding:1px 5px;border:1px solid var(--rule);background:var(--paper-2);
  color:var(--ink-2);display:inline-flex;align-items:center;gap:3px}
.nt-tag .d{width:5px;height:5px;border-radius:50%}
.ckedit{display:flex;align-items:center;gap:8px;padding:5px 0;font-size:12px}
.ckedit .b{width:14px;height:14px;border:1.5px solid var(--rule-strong);flex:0 0 auto}
.ckedit .b.done{background:var(--ok);border-color:var(--ok)}
.ckedit input{border:none;background:transparent;flex:1;outline:none;font-size:12px;font-family:var(--sans)}
.lblrow{display:flex;align-items:center;gap:10px;padding:10px 14px;border-bottom:1px solid var(--rule-soft)}
.lblrow .ld{width:11px;height:11px;border-radius:50%;flex:0 0 auto}
.lblrow .ln{flex:1;font-size:13px}
.lblrow.on{background:var(--accent-soft)}
',
'screen'=>'
<div class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>یادداشت‌ها</span></div>
  <h1>یادداشت‌ها</h1>
  <div class="sub"><b>۱۲</b> یادداشت · کاملاً خصوصی — فقط شما می‌بینید</div>
</div>

<div class="nt-add" data-open="dr-newnote">'.ic('plus',15).'<span>یک یادداشت بنویسید…</span></div>

<div class="nt-filter" data-select>
  <button class="nt-fb on">'.ic('notes',12).'همه</button>
  <button class="nt-fb">'.ic('archive',12).'آرشیو</button>
  <button class="nt-fb">'.ic('trash',12).'حذف‌شده</button>
  <span class="nt-fdiv"></span>
  <span class="nt-lc"><span class="ld" style="background:oklch(0.55 0.12 30)"></span>کارها</span>
  <span class="nt-lc"><span class="ld" style="background:oklch(0.60 0.12 250)"></span>ایده‌ها</span>
  <span class="nt-lc"><span class="ld" style="background:oklch(0.58 0.10 150)"></span>خرید</span>
  <span class="nt-lc"><span class="ld" style="background:oklch(0.55 0.10 300)"></span>شخصی</span>
  <button class="nt-lc" data-open="dr-notelabels" style="border-style:dashed">'.ic('plus',11).' برچسب</button>
</div>

<div class="nt-grid">

  <div class="nt-card c-yellow" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">ایده‌های صفحهٔ فرود ملت</div>
      <div class="nt-x">هیرو با ویدیوی کوتاه؛ بخش اعتماد با لوگوی کارفرماها؛ CTA چسبان در موبایل.</div>
      <div class="nt-ck">
        <div class="nt-ci done"><span class="b"></span><span>بررسی نمونه‌های رقبا</span></div>
        <div class="nt-ci"><span class="b"></span><span>اسکچ سه واریانت هیرو</span></div>
        <div class="nt-ci"><span class="b"></span><span>ارائه به سارا</span></div>
      </div>
    </div>
    <div class="nt-tags"><span class="nt-tag"><span class="d" style="background:oklch(0.60 0.12 250)"></span>ایده‌ها</span></div>
  </div>

  <div class="nt-card" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">شمارهٔ تماس چاپخانه</div>
      <div class="nt-x mono">آقای رحیمی
۰۲۱-۸۸۴۵۲۲۱۰ — داخلی ۱۱۴</div>
    </div>
    <div class="nt-tags"><span class="nt-tag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>کارها</span></div>
  </div>

  <div class="nt-card c-green" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">خرید لوازم دفتر</div>
      <div class="nt-ck">
        <div class="nt-ci done"><span class="b"></span><span>کاغذ A4 — ۵ بسته</span></div>
        <div class="nt-ci done"><span class="b"></span><span>ماژیک وایت‌برد</span></div>
        <div class="nt-ci"><span class="b"></span><span>پوشهٔ کلاسور</span></div>
        <div class="nt-ci"><span class="b"></span><span>قهوه و شکر</span></div>
        <div class="nt-ci"><span class="b"></span><span>دستمال‌کاغذی</span></div>
      </div>
    </div>
    <div class="nt-tags"><span class="nt-tag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>خرید</span></div>
  </div>

  <div class="nt-card c-blue" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-img"></div>
    <div class="nt-b">
      <div class="nt-t">مرجع رنگ پروژهٔ ملت</div>
      <div class="nt-x">پالت اصلی از موکاپ سارا گرفته شد. کد دقیق در فایل figma هست.</div>
    </div>
    <div class="nt-tags"><span class="nt-tag"><span class="d" style="background:oklch(0.60 0.12 250)"></span>ایده‌ها</span></div>
  </div>

  <div class="nt-card c-pink" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">جمع‌بندی جلسهٔ دوشنبه</div>
      <div class="nt-x">روی تحویل فاز طراحی تا ۲۸ توافق شد. علی پیگیر API. باید با کارفرما دربارهٔ بودجهٔ Q۳ هماهنگ شویم.</div>
    </div>
  </div>

  <div class="nt-card c-purple" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">کتاب‌های پیشنهادی</div>
      <div class="nt-ck">
        <div class="nt-ci"><span class="b"></span><span>Refactoring UI</span></div>
        <div class="nt-ci"><span class="b"></span><span>Shape Up</span></div>
        <div class="nt-ci done"><span class="b"></span><span>Atomic Habits</span></div>
      </div>
    </div>
    <div class="nt-tags"><span class="nt-tag"><span class="d" style="background:oklch(0.55 0.10 300)"></span>شخصی</span></div>
  </div>

  <div class="nt-card" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">اعتبارنامهٔ سرور staging</div>
      <div class="nt-x mono">host: stg.mizito.local
user: deploy — تا ۳۰ خرداد</div>
    </div>
  </div>

  <div class="nt-card c-yellow" data-open="dr-editnote">
    <button class="nt-menu" data-open="dr-notemenu">'.ic('more',13).'</button>
    <div class="nt-b">
      <div class="nt-t">پیگیری فاکتور ایرانسل</div>
      <div class="nt-x">فاکتور فروردین هنوز تأیید نشده — یادآوری به واحد مالی تا پنج‌شنبه.</div>
    </div>
    <div class="nt-tags"><span class="nt-tag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>کارها</span></div>
  </div>

</div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-newnote"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>یادداشت جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>عنوان</label><input placeholder="عنوان یادداشت…"></div>
    <div class="fld"><label>متن یادداشت</label><textarea placeholder="یک یادداشت بنویسید…"></textarea></div>
    <div class="fld"><label>افزودن</label><div class="swrow">
      <span class="chip" data-toggle>'.ic('check',11).' چک‌لیست</span>
      <span class="chip" data-toggle>'.ic('attach',11).' عکس</span>
      <span class="chip" data-open="dr-notelabels">'.ic('target',11).' برچسب</span></div></div>
    <div class="fld" style="border-bottom:none"><label>رنگ</label><div class="swrow">
      <span class="sw-btn on" style="background:var(--paper)"></span>
      <span class="sw-btn" style="background:oklch(0.96 0.055 95)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.045 150)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.035 240)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.04 10)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.035 300)"></span></div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>'.ic('plus',12).'ایجاد یادداشت</button></div>
</div></div>

<div class="drawer" id="dr-editnote"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><span class="dh-pre">ویرایش یادداشت</span><div class="tb-sp"></div>
    <button class="dclose" title="کپی محتوا">'.ic('copy',13).'</button><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>عنوان</label><input value="ایده‌های صفحهٔ فرود ملت"></div>
    <div class="fld"><label>متن یادداشت</label><textarea>هیرو با ویدیوی کوتاه؛ بخش اعتماد با لوگوی کارفرماها؛ CTA چسبان در موبایل.</textarea></div>
    <div class="fld"><label>چک‌لیست</label>
      <div class="ckedit"><span class="b done"></span><input value="بررسی نمونه‌های رقبا"></div>
      <div class="ckedit"><span class="b"></span><input value="اسکچ سه واریانت هیرو"></div>
      <div class="ckedit"><span class="b"></span><input value="ارائه به سارا"></div>
      <div class="addsub">'.ic('plus',12).' افزودن آیتم</div></div>
    <div class="fld"><label>رنگ</label><div class="swrow">
      <span class="sw-btn" style="background:var(--paper)"></span>
      <span class="sw-btn on" style="background:oklch(0.96 0.055 95)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.045 150)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.035 240)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.04 10)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.035 300)"></span></div></div>
    <div class="fld" style="border-bottom:none"><label>برچسب</label>
      <button class="btn block sm" data-open="dr-notelabels">'.ic('target',11).' مدیریت برچسب‌ها</button></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>به‌روزرسانی</button></div>
</div></div>

<div class="drawer" id="dr-notelabels"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>برچسب‌ها</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="lblrow on" data-toggle><span class="ld" style="background:oklch(0.55 0.12 30)"></span><span class="ln">کارها</span>'.ic('edit',13).'</div>
    <div class="lblrow on" data-toggle><span class="ld" style="background:oklch(0.60 0.12 250)"></span><span class="ln">ایده‌ها</span>'.ic('edit',13).'</div>
    <div class="lblrow" data-toggle><span class="ld" style="background:oklch(0.58 0.10 150)"></span><span class="ln">خرید</span>'.ic('edit',13).'</div>
    <div class="lblrow" data-toggle><span class="ld" style="background:oklch(0.55 0.10 300)"></span><span class="ln">شخصی</span>'.ic('edit',13).'</div>
    <div class="fld" style="border-bottom:none;background:var(--paper-2)"><label>ایجاد برچسب جدید</label>
      <input placeholder="عنوان برچسب…">
      <div class="swrow" style="margin-top:8px">
        <span class="sw-btn on" style="background:oklch(0.55 0.12 30)"></span>
        <span class="sw-btn" style="background:oklch(0.60 0.12 250)"></span>
        <span class="sw-btn" style="background:oklch(0.58 0.10 150)"></span>
        <span class="sw-btn" style="background:oklch(0.78 0.13 95)"></span>
        <span class="sw-btn" style="background:oklch(0.55 0.10 300)"></span>
        <span class="sw-btn" style="background:oklch(0.55 0.07 230)"></span></div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>بستن</button><button class="btn primary" data-close>'.ic('plus',12).'ایجاد برچسب</button></div>
</div></div>

<div class="drawer" id="dr-notemenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>گزینه‌های یادداشت</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld" style="border-bottom:1px solid var(--rule)"><label>تغییر رنگ</label><div class="swrow">
      <span class="sw-btn" style="background:var(--paper)"></span>
      <span class="sw-btn on" style="background:oklch(0.96 0.055 95)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.045 150)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.035 240)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.04 10)"></span>
      <span class="sw-btn" style="background:oklch(0.95 0.035 300)"></span></div></div>
    <a class="arow" data-open="dr-notelabels"><span class="i">'.ic('target',17).'</span><div class="ax"><b>گذاشتن برچسب</b></div></a>
    <a class="arow" data-open="dr-editnote"><span class="i">'.ic('edit',17).'</span><div class="ax"><b>ویرایش یادداشت</b></div></a>
    <a class="arow"><span class="i">'.ic('copy',17).'</span><div class="ax"><b>کپی محتوا</b></div></a>
    <a class="arow"><span class="i">'.ic('archive',17).'</span><div class="ax"><b>آرشیو یادداشت</b></div></a>
    <a class="arow danger"><span class="i">'.ic('trash',17).'</span><div class="ax"><b>حذف یادداشت</b></div></a>
  </div>
</div></div>
',
];
