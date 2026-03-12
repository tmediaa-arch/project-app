<?php
$P['secretariat'] = [
'title'=>'دبیرخانه','label'=>'H.04 Secretariat / Registry','active'=>'letters',
'back'=>'letters.html','topTitle'=>'دبیرخانه','topSub'=>'ثبت و گردش مکاتبات',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:21px;font-weight:600;margin:7px 0 0;letter-spacing:-.01em;display:flex;gap:8px;align-items:center}
.page-h h1 .flag{font-family:var(--mono);font-size:9px;background:var(--accent-soft);color:var(--accent-ink);padding:2px 6px;font-weight:400}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:5px}
.page-h .sub b{color:var(--ink-2);font-weight:600}
.page-h .pacts{display:flex;gap:7px;padding:11px 0;overflow-x:auto}
.stats.scroll{display:flex;overflow-x:auto}
.stats.scroll .st{flex:0 0 auto;min-width:120px}
.numbook-btn{display:flex;align-items:center;gap:9px;padding:11px 14px;background:var(--ink);color:var(--paper);width:100%}
.numbook-btn .nx{flex:1;text-align:start}
.numbook-btn .nx b{font-size:12.5px;font-weight:600;display:block}
.numbook-btn .nx span{font-family:var(--mono);font-size:9.5px;color:oklch(0.72 0.01 270)}
.numbook-btn .nn{font-family:var(--mono);font-size:16px;font-weight:500}
.reg{padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper);position:relative}
.reg:active{background:var(--paper-2)}
.reg.urgent{background:linear-gradient(90deg,var(--warn-soft),transparent 60%)}
.reg.pending{border-inline-start:3px solid var(--warn);background:oklch(0.97 0.02 60)}
.reg .rh{display:flex;gap:6px;align-items:center;font-family:var(--mono);font-size:9px}
.reg .rn{font-weight:500;background:var(--paper-2);border:1px solid var(--rule);padding:1px 6px;color:var(--ink-2)}
.reg .rn .pre{color:var(--ink-4)}
.reg .kind{display:inline-flex;align-items:center;gap:4px;padding:1px 6px;font-size:9px}
.reg .kind .kd{width:6px;height:6px}
.reg .kind.in{background:oklch(0.93 0.04 240);color:oklch(0.30 0.10 240)}
.reg .kind.in .kd{background:oklch(0.45 0.12 240)}
.reg .kind.out{background:oklch(0.94 0.04 95);color:oklch(0.36 0.10 95)}
.reg .kind.out .kd{background:oklch(0.55 0.13 95)}
.reg .kind.internal{background:oklch(0.93 0.04 280);color:oklch(0.30 0.10 280)}
.reg .kind.internal .kd{background:oklch(0.45 0.12 280)}
.reg .rdate{margin-inline-start:auto;color:var(--ink-4)}
.reg .rsub{font-size:13px;font-weight:600;margin-top:6px;line-height:1.45;display:flex;gap:6px;align-items:baseline}
.reg.pending .rsub{font-weight:400}
.reg .rparties{display:flex;flex-wrap:wrap;gap:4px 12px;margin-top:7px;font-size:10.5px;color:var(--ink-3)}
.reg .rparties .pp{display:flex;align-items:center;gap:5px}
.reg .rfoot{display:flex;gap:7px;margin-top:8px;align-items:center}
.reg .rfoot .ra{margin-inline-start:auto;display:flex;gap:3px}
.reg .rfoot .ra button{width:26px;height:26px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.serial-card{background:var(--ink);color:var(--paper);padding:14px;margin:13px 14px}
.serial-card .sl2{font-family:var(--mono);font-size:9px;text-transform:uppercase;color:oklch(0.72 0.01 270)}
.serial-card .sn{font-family:var(--mono);font-size:30px;font-weight:500;margin:6px 0 4px}
.serial-card .ss{font-family:var(--mono);font-size:9px;color:oklch(0.68 0.01 270)}
.serial-card .sbtn{width:100%;background:var(--paper);color:var(--ink);padding:9px;font-size:12px;font-weight:500;margin-top:11px}
.note{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);line-height:1.7;padding:0 14px 11px}
.ctx-sec{padding:11px 14px;border-bottom:1px solid var(--rule-soft)}
.ctx-sec h5{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);margin-bottom:9px}
.ctx-row{display:flex;align-items:center;gap:9px;padding:6px 0;font-size:12.5px}
.ctx-row .ck{width:15px;height:15px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.ctx-row .ck.on{background:var(--ink);border-color:var(--ink)}
.ctx-row .ck.on::after{content:"";position:absolute;inset-inline-start:4px;top:0;width:4px;height:8px;border:solid var(--paper);border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.ctx-row .cl{flex:1}
.ctx-row .cc{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.range-row{display:flex;gap:7px;align-items:center}
.range-row .di{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:6px 8px;font-family:var(--mono);font-size:10.5px;text-align:center}
.audit{display:grid;grid-template-columns:20px 1fr;gap:9px;padding:7px 0;font-size:11px;color:var(--ink-2);line-height:1.6}
.audit .i{color:var(--ink-3);margin-top:2px}
.audit b{font-weight:600}
.audit .t{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
',
'screen'=>'
<div class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><a href="letters.html">نامه‌ها</a><span class="sep">/</span><span>دبیرخانه</span></div>
  <h1>دبیرخانه <span class="flag">پلن پیشرفته</span></h1>
  <div class="sub">ثبت و شماره‌گذاری مکاتبات رسمی · سال جاری <b>۱۴۰۴</b> · مرحلهٔ ثبت <b>سری ۲</b></div>
  <div class="pacts">
    <button class="btn" data-toggle>'.ic('excel',12).'خروجی Excel</button>
    <button class="btn" data-toggle>'.ic('print',12).'چاپ دفتر</button>
    <button class="btn primary" data-open="dr-register">'.ic('plus',12).'ثبت نامهٔ جدید</button>
  </div>
</div>
<div class="stats scroll">
  <div class="st accent"><div class="k">شمارهٔ بعدی</div><div class="v" style="font-size:17px">۱۴۰۴/۲۳۲</div><div class="dl">آماده برای رزرو</div></div>
  <div class="st"><div class="k">ثبت ماه جاری</div><div class="v">۴۸</div><div class="dl">▲ ۱۲ نسبت به پارسال</div></div>
  <div class="st"><div class="k">وارده</div><div class="v">۲۸</div><div class="dl">۲۲ ثبت · ۶ منتظر</div></div>
  <div class="st ok"><div class="k">صادره</div><div class="v">۲۰</div><div class="dl">۲۰ ارسال‌شده</div></div>
  <div class="st warn"><div class="k">منتظر ثبت</div><div class="v">۶</div><div class="dl">طولانی‌ترین · ۳ روز</div></div>
</div>
<button class="numbook-btn" data-open="dr-numbook">'.ic('doc',16).'<span class="nx"><b>دفتر شماره‌گذاری</b><span>آخرین ثبت: ۱۴۰۴/۲۳۱</span></span><span class="nn">۱۴۰۴/۲۳۲</span>'.ic('back',13).'</button>
<div class="toolbar" data-select style="background:var(--paper-2)">
  <span class="seg"><button class="on">همه ۴۸</button><button>وارده ۲۸</button><button>صادره ۲۰</button><button>منتظر ثبت ۶</button><button>آرشیو ۱۴۲</button></span>
</div>
<div class="toolbar">
  <div class="tsearch">'.ic('search',12).'<input placeholder="جستجو با شمارهٔ ثبت…"><span class="kbd">/</span></div>
  <button class="chip" data-open="dr-daterange">'.ic('calendar',11).'بازه · <b>این ماه</b></button>
  <button class="chip" data-open="dr-filters">'.ic('target',11).'نوع</button>
  <button class="chip" data-open="dr-filters">'.ic('filter',11).'فیلتر</button>
  <button class="chip" data-open="dr-sort">'.ic('sort',11).'مرتب: <b>شمارهٔ ثبت ↓</b></button>
</div>

<div class="sl">آخرین ثبت‌ها · ۲۶ اردیبهشت</div>
<a class="reg urgent" href="letters.html">
  <div class="rh"><span class="rn"><span class="pre">۱۴۰۴/</span>۲۳۱</span><span class="kind in"><span class="kd"></span>وارده</span><span class="rdate">۲۶ ارد · ۱۰:۲۰</span></div>
  <div class="rsub">'.ic('pin',10).'درخواست بازبینی فوری بودجهٔ فصلی Q۳</div>
  <div class="rparties"><span class="pp">فرستنده: <span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ع</span>مهندس عابدی</span><span class="pp">گیرنده: نیما کاظمی + ۳</span></div>
  <div class="rfoot"><span class="tag urgent">فوری</span><span class="pill late"><span class="d"></span>منتظر ثبت</span><span>'.ic('attach',10).'<span class="mono" style="font-size:9px">۲</span></span>
    <span class="ra"><button>'.ic('eye',12).'</button><button>'.ic('print',12).'</button><button>'.ic('more',12).'</button></span></div>
</a>
<a class="reg" href="letters.html">
  <div class="rh"><span class="rn"><span class="pre">۱۴۰۴/</span>۲۳۰</span><span class="kind out"><span class="kd"></span>صادره</span><span class="rdate">۲۶ ارد · ۹:۱۵</span></div>
  <div class="rsub">ابلاغ تشکیل کمیتهٔ نظارت بر کیفیت پروژه‌های جاری</div>
  <div class="rparties"><span class="pp">گیرنده: سرپرستان پروژه + ۸</span></div>
  <div class="rfoot"><span class="pill prog"><span class="d"></span>ارسال‌شده</span><span class="mono" style="font-size:9px;color:var(--ink-4)">— بدون پیوست</span>
    <span class="ra"><button>'.ic('eye',12).'</button><button>'.ic('print',12).'</button><button>'.ic('more',12).'</button></span></div>
</a>
<a class="reg" href="letters.html">
  <div class="rh"><span class="rn"><span class="pre">۱۴۰۴/</span>۲۲۹</span><span class="kind in"><span class="kd"></span>وارده</span><span class="rdate">۲۵ ارد · ۱۶:۴۰</span></div>
  <div class="rsub">گزارش بررسی API انتقال داده — پروژهٔ پاسارگاد</div>
  <div class="rparties"><span class="pp">فرستنده: رضا یاوری</span><span class="pp">گیرنده: نیما کاظمی</span></div>
  <div class="rfoot"><span class="pill done"><span class="d"></span>ثبت‌شده</span><span>'.ic('attach',10).'<span class="mono" style="font-size:9px">۱</span></span>
    <span class="ra"><button>'.ic('eye',12).'</button><button>'.ic('print',12).'</button><button>'.ic('more',12).'</button></span></div>
</a>
<a class="reg" href="letters.html">
  <div class="rh"><span class="rn"><span class="pre">۱۴۰۴/</span>۲۲۸</span><span class="kind internal"><span class="kd"></span>داخلی</span><span class="rdate">۲۵ ارد · ۱۱:۰۲</span></div>
  <div class="rsub">صورت‌جلسهٔ نشست هماهنگی کمیتهٔ کیفیت</div>
  <div class="rparties"><span class="pp">فرستنده: دبیرخانه</span><span class="pp">گیرنده: اعضای کمیته</span></div>
  <div class="rfoot"><span class="pill done"><span class="d"></span>ثبت‌شده</span><span>'.ic('attach',10).'<span class="mono" style="font-size:9px">۳</span></span>
    <span class="ra"><button>'.ic('eye',12).'</button><button>'.ic('print',12).'</button><button>'.ic('more',12).'</button></span></div>
</a>
<div class="reg pending">
  <div class="rh"><span class="rn" style="color:var(--warn)">پیش‌نویس</span><span class="kind out"><span class="kd"></span>صادره</span><span class="rdate">دیروز · ۱۴:۲۰</span></div>
  <div class="rsub">دستورالعمل ادامهٔ همکاری فاز ۲ — منتظر امضا</div>
  <div class="rparties"><span class="pp">گیرنده: بانک پاسارگاد</span></div>
  <div class="rfoot"><span class="pill late"><span class="d"></span>منتظر ثبت رسمی</span>
    <span class="ra"><button class="btn primary sm" style="height:26px" data-open="dr-register">'.ic('plus',11).'ثبت رسمی</button><button>'.ic('edit',12).'</button><button>'.ic('more',12).'</button></span></div>
</div>
<a class="reg" href="letters.html">
  <div class="rh"><span class="rn"><span class="pre">۱۴۰۴/</span>۲۲۵</span><span class="kind in"><span class="kd"></span>وارده</span><span class="rdate">۲۴ ارد · ۹:۳۰</span></div>
  <div class="rsub">درخواست بازبینی بودجهٔ فصلی Q۳ تا پایان هفته</div>
  <div class="rparties"><span class="pp">فرستنده: واحد مالی</span><span class="pp">گیرنده: مدیریت</span></div>
  <div class="rfoot"><span class="pill done"><span class="d"></span>ثبت‌شده</span><span class="mono" style="font-size:9px;color:var(--ink-4)">— بدون پیوست</span>
    <span class="ra"><button>'.ic('eye',12).'</button><button>'.ic('print',12).'</button><button>'.ic('more',12).'</button></span></div>
</a>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-numbook"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>دفتر شماره‌گذاری</h3></div>
  <div class="dbody">
    <div class="serial-card">
      <div class="sl2">شمارهٔ بعدی</div>
      <div class="sn">۱۴۰۴/۲۳۲</div>
      <div class="ss">آخرین ثبت: ۱۴۰۴/۲۳۱ · ۲۵ اردی</div>
      <button class="sbtn">رزرو شمارهٔ بعدی</button>
    </div>
    <div class="note">سری ثبت در سال ۱۴۰۴ از ۱ آغاز می‌شود. شماره‌ها یکتا و غیرقابل ویرایش‌اند.</div>
    <div class="ctx-sec"><h5>بازهٔ تاریخ</h5>
      <div class="range-row"><span class="di">۱ اردی ۱۴۰۴</span>'.ic('back',12).'<span class="di">۲۶ اردی ۱۴۰۴</span></div></div>
    <div class="ctx-sec"><h5>نوع</h5>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">وارده</span><span class="cc">۲۸</span></div>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">صادره</span><span class="cc">۲۰</span></div>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">داخلی</span><span class="cc">۱۴</span></div></div>
    <div class="ctx-sec"><h5>وضعیت</h5>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">ثبت‌شده</span><span class="cc">۴۲</span></div>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">ارسال‌شده</span><span class="cc">۲۰</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">منتظر ثبت</span><span class="cc">۶</span></div></div>
    <div class="ctx-sec" style="border-bottom:none"><h5>سابقهٔ ممیزی · امروز</h5>
      <div class="audit"><span class="i">'.ic('plus',13).'</span><div><b>دبیرخانه</b> شمارهٔ ۱۴۰۴/۲۳۱ را برای صادره صادر کرد. <span class="t">— ۱۳:۲۲</span></div></div>
      <div class="audit"><span class="i">'.ic('eye',13).'</span><div><b>نیما</b> نامهٔ ۲۲۹ را باز کرد و خواند. <span class="t">— ۹:۳۸</span></div></div>
      <div class="audit"><span class="i">'.ic('print',13).'</span><div><b>مریم</b> چاپ نامهٔ ۲۲۰ را درخواست کرد. <span class="t">— ۸:۲۰</span></div></div>
      <div class="audit"><span class="i">'.ic('edit',13).'</span><div><b>دبیرخانه</b> پیش‌نویس صادره برای بانک پاسارگاد ساخت. <span class="t">— دیروز ۱۴:۲۰</span></div></div>
    </div>
  </div>
</div></div>
<div class="drawer" id="dr-register"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ثبت نامهٔ جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>شمارهٔ ثبت (خودکار)</label><input value="۱۴۰۴/۲۳۲" readonly></div>
    <div class="fld"><label>نوع</label><span class="seg" data-select><button class="on">وارده</button><button>صادره</button><button>داخلی</button></span></div>
    <div class="fld"><label>فرستنده</label><input placeholder="نام فرستنده…"></div>
    <div class="fld"><label>گیرنده</label><input placeholder="نام گیرنده…"></div>
    <div class="fld"><label>موضوع</label><input placeholder="موضوع نامه…"></div>
    <div class="fld"><label>سطح</label><span class="seg" data-select><button class="on">عادی</button><button>فوری</button><button>محرمانه</button></span></div>
    <div class="fld" style="border-bottom:none"><label>پیوست</label><div class="swrow"><span class="chip add" data-toggle>'.ic('attach',11).' افزودن سند</span></div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت رسمی</button></div>
</div></div>
',
];
