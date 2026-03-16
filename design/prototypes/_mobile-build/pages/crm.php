<?php
$P['crm'] = [
'title'=>'پروندهٔ مشتریان','label'=>'J.01 CRM / Customer files','active'=>'crm',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h .h1r{display:flex;align-items:center;justify-content:space-between}
.page-h h1{font-size:20px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:4px}
.page-h .sub b{color:var(--ink-2)}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:10px}
.modtab{padding:9px 12px;font-size:12px;color:var(--ink-2);border-bottom:2px solid transparent;white-space:nowrap;display:flex;align-items:center;gap:5px;flex:0 0 auto}
.modtab .i{width:13px;height:13px}
.modtab .adv{font-family:var(--mono);font-size:8px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 3px}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.lchips{display:flex;gap:6px;overflow-x:auto;padding:10px 14px;background:var(--paper-2);border-bottom:1px solid var(--rule)}
.lchip{flex:0 0 auto;display:inline-flex;align-items:center;gap:5px;min-height:32px;padding:6px 11px;border:1px solid var(--rule);background:var(--paper);font-size:11.5px}
.lchip .d{width:7px;height:7px;border-radius:50%}
.lchip.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.ccard{display:block;border-bottom:1px solid var(--rule-soft);background:var(--paper);padding:12px 14px}
.ccard:active{background:var(--paper-2)}
.cc-top{display:flex;gap:11px;align-items:center}
.cc-av{width:42px;height:42px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;font-weight:600;font-size:14px;flex:0 0 auto}
.cc-nm{font-size:14px;font-weight:600}
.cc-brand{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:2px}
.cc-mid{display:flex;gap:5px;flex-wrap:wrap;margin-top:9px}
.ctag{font-family:var(--mono);font-size:9px;padding:1px 6px;border:1px solid var(--rule);background:var(--paper-2);display:inline-flex;align-items:center;gap:4px}
.ctag .d{width:6px;height:6px;border-radius:50%}
.cc-foot{display:flex;align-items:center;gap:12px;margin-top:9px;font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.cc-foot .stack{display:flex}
.cc-foot .stack .av{margin-inline-start:-6px}.cc-foot .stack .av:first-child{margin:0}
.label-card{display:flex;align-items:center;gap:10px;padding:13px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper)}
.label-card .lcd{width:13px;height:13px;border-radius:50%;flex:0 0 auto}
.label-card .lcn{flex:1;font-size:13.5px;font-weight:600}
.label-card .lcc{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.mbanner{margin:12px 14px;border:1px solid var(--ink);background:var(--paper);padding:13px 14px}
.mbanner .mk{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase}
.mbanner .mv{font-family:var(--mono);font-size:24px;font-weight:600;margin-top:6px}
.mbanner .mv small{font-size:11px;color:var(--ink-3)}
.opp{padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper)}
.opp .ot{font-size:13px;font-weight:600}
.opp .om{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:3px}
.opp .orow{display:flex;align-items:center;gap:10px;margin-top:8px}
.opp .pbar{flex:1;height:6px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.opp .pbar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.opp .ov{font-family:var(--mono);font-size:11px;font-weight:500}
.opp .ov.in{color:oklch(0.45 0.10 150)}
.fstats{display:grid;grid-template-columns:1fr 1fr;background:var(--paper);border-bottom:1px solid var(--rule);margin-top:12px}
.fstats .fs{padding:11px 13px;border-inline-start:1px solid var(--rule);border-top:1px solid var(--rule)}
.fstats .fs:nth-child(-n+2){border-top:none}
.fstats .fs:nth-child(odd){border-inline-start:none}
.fstats .fs .k{font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase}
.fstats .fs .v{font-family:var(--mono);font-size:16px;font-weight:600;margin-top:5px}
.fstats .fs.ok .v{color:oklch(0.45 0.10 150)}.fstats .fs.warn .v{color:var(--warn)}
.frow2{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper)}
.frow2 .fx{flex:1;min-width:0}
.frow2 .ft{font-size:12.5px;font-weight:600}
.frow2 .fm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px}
.frow2 .famt{font-family:var(--mono);font-size:11px;font-weight:500}
.frow2 .famt.in{color:oklch(0.45 0.10 150)}.frow2 .famt.out{color:var(--warn)}
',
'screen'=>'
<div class="page-h">
  <div class="h1r"><h1>پروندهٔ مشتریان</h1><button class="btn primary sm" data-open="dr-newcustomer">'.ic('plus',12).'مشتری</button></div>
  <div class="sub"><b>۲۴</b> پرونده · <b>۹</b> فرصت فروش فعال</div>
  <div class="modtabs" data-tabset>
    <div class="modtab on" data-tab="all">'.ic('crm',13).'همه</div>
    <div class="modtab" data-tab="labels">'.ic('target',13).'برچسب‌ها</div>
    <div class="modtab" data-tab="sales">'.ic('flag',13).'فروش<span class="adv">پ</span></div>
    <div class="modtab" data-tab="finance">'.ic('clock',13).'مالی<span class="adv">پ</span></div>
  </div>
</div>
<div data-tabscope>

  <div data-panel="all" class="on">
    <div class="lchips" data-select>
      <span class="lchip on">همه</span>
      <span class="lchip"><span class="d" style="background:oklch(0.55 0.12 30)"></span>کلیدی</span>
      <span class="lchip"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span>
      <span class="lchip"><span class="d" style="background:oklch(0.78 0.13 95)"></span>پیگیری فروش</span>
      <span class="lchip"><span class="d" style="background:oklch(0.55 0.10 300)"></span>سرد</span>
    </div>
    <div class="ccard" data-href="crm-customer.html">
      <div class="cc-top"><span class="cc-av">ب.م</span><div><div class="cc-nm">بانک ملت</div><div class="cc-brand">شرکت سهامی · CUS-۱۰۲</div></div></div>
      <div class="cc-mid"><span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div>
      <div class="cc-foot"><div class="stack"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div><span>'.ic('clock',10).' ۳ سند</span><span>'.ic('flag',10).' ۲ فرصت</span></div>
    </div>
    <div class="ccard" data-href="crm-customer.html">
      <div class="cc-top"><span class="cc-av" style="background:oklch(0.94 0.04 30);color:oklch(0.40 0.12 30)">ا.س</span><div><div class="cc-nm">ایرانسل</div><div class="cc-brand">اپراتور تلفن همراه · CUS-۰۸۸</div></div></div>
      <div class="cc-mid"><span class="ctag"><span class="d" style="background:oklch(0.78 0.13 95)"></span>پیگیری فروش</span></div>
      <div class="cc-foot"><div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span></div><span>'.ic('clock',10).' ۱ سند</span><span>'.ic('flag',10).' ۳ فرصت</span></div>
    </div>
    <div class="ccard" data-href="crm-customer.html">
      <div class="cc-top"><span class="cc-av" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">پ.ب</span><div><div class="cc-nm">بانک پاسارگاد</div><div class="cc-brand">شرکت سهامی · CUS-۰۷۱</div></div></div>
      <div class="cc-mid"><span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span></div>
      <div class="cc-foot"><div class="stack"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span><span class="av r s20" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div><span>'.ic('clock',10).' ۵ سند</span><span>'.ic('flag',10).' ۱ فرصت</span></div>
    </div>
    <div class="ccard" data-href="crm-customer.html">
      <div class="cc-top"><span class="cc-av" style="background:oklch(0.94 0.04 95);color:oklch(0.40 0.10 95)">د.ک</span><div><div class="cc-nm">دیجی‌کالا</div><div class="cc-brand">فروشگاه اینترنتی · CUS-۱۱۹</div></div></div>
      <div class="cc-mid"><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span><span class="ctag"><span class="d" style="background:oklch(0.78 0.13 95)"></span>پیگیری فروش</span></div>
      <div class="cc-foot"><div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div><span>'.ic('clock',10).' ۲ سند</span><span>'.ic('flag',10).' ۲ فرصت</span></div>
    </div>
    <div class="ccard" data-href="crm-customer.html">
      <div class="cc-top"><span class="cc-av" style="background:var(--paper-sunk);color:var(--ink-3)">ک.پ</span><div><div class="cc-nm">کانون پرورش فکری</div><div class="cc-brand">سازمان فرهنگی · CUS-۰۵۵</div></div></div>
      <div class="cc-mid"><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div>
      <div class="cc-foot"><div class="stack"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span></div><span>'.ic('clock',10).' ۴ سند</span><span>'.ic('flag',10).' ۰ فرصت</span></div>
    </div>
    <div class="epad"></div>
  </div>

  <div data-panel="labels">
    <div class="label-card"><span class="lcd" style="background:oklch(0.55 0.12 30)"></span><span class="lcn">مشتری کلیدی</span><span class="lcc">۷ پرونده</span>'.ic('edit',14).'</div>
    <div class="label-card"><span class="lcd" style="background:oklch(0.58 0.10 150)"></span><span class="lcn">قرارداد فعال</span><span class="lcc">۱۱ پرونده</span>'.ic('edit',14).'</div>
    <div class="label-card"><span class="lcd" style="background:oklch(0.78 0.13 95)"></span><span class="lcn">پیگیری فروش</span><span class="lcc">۶ پرونده</span>'.ic('edit',14).'</div>
    <div class="label-card"><span class="lcd" style="background:oklch(0.55 0.10 300)"></span><span class="lcn">سرد</span><span class="lcc">۴ پرونده</span>'.ic('edit',14).'</div>
    <div class="label-card" data-open="dr-crmfilter" style="color:var(--ink-3)">'.ic('plus',14).'<span class="lcn" style="font-weight:500;color:var(--ink-3)">برچسب جدید</span></div>
    <div class="epad"></div>
  </div>

  <div data-panel="sales">
    <div class="mbanner mbanner"><div class="mk">مجموع درآمد احتمالی ماه‌های آینده</div><div class="mv">۸۴۰٬۰۰۰٬۰۰۰ <small>تومان</small></div></div>
    <div class="sl">فرصت‌های فروش<span class="c" data-open="dr-filters">فیلتر</span></div>
    <div class="opp"><div class="ot">قرارداد فاز ۲ بازطراحی پورتال</div><div class="om">بانک ملت · مسئول: نیما کاظمی</div>
      <div class="orow"><span class="ov">۷۵٪</span><span class="pbar"><i style="width:75%"></i></span><span class="ov in">وزنی ۳۰۰م</span></div></div>
    <div class="opp"><div class="ot">کمپین تبلیغاتی تابستان</div><div class="om">ایرانسل · مسئول: سارا فروزان</div>
      <div class="orow"><span class="ov">۵۰٪</span><span class="pbar"><i style="width:50%"></i></span><span class="ov in">وزنی ۱۶۰م</span></div></div>
    <div class="opp"><div class="ot">تمدید پشتیبانی سالانه</div><div class="om">بانک پاسارگاد · مسئول: علی رحمانی</div>
      <div class="orow"><span class="ov">۹۰٪</span><span class="pbar"><i style="width:90%"></i></span><span class="ov in">وزنی ۱۶۲م</span></div></div>
    <div class="opp"><div class="ot">طراحی هویت بصری فاز جدید</div><div class="om">دیجی‌کالا · مسئول: مریم احمدی</div>
      <div class="orow"><span class="ov">۳۰٪</span><span class="pbar"><i style="width:30%"></i></span><span class="ov in">وزنی ۲۷م</span></div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="finance">
    <div class="mbanner mbanner"><div class="mk">مبلغ کل اسناد ثبت‌شده</div><div class="mv">۱٬۲۴۰٬۰۰۰٬۰۰۰ <small>تومان</small></div></div>
    <div class="fstats">
      <div class="fs ok"><div class="k">دریافتی قطعی</div><div class="v">۶۸۰م</div></div>
      <div class="fs warn"><div class="k">پرداختی قطعی</div><div class="v">۱۹۰م</div></div>
      <div class="fs"><div class="k">دریافتی احتمالی</div><div class="v">۲۸۰م</div></div>
      <div class="fs"><div class="k">پرداختی احتمالی</div><div class="v">۹۰م</div></div>
    </div>
    <div class="sl">اسناد مالی<span class="c" data-open="dr-filters">فیلتر</span></div>
    <div class="frow2"><div class="fx"><div class="ft">پیش‌پرداخت قرارداد فاز ۱</div><div class="fm">بانک ملت · دریافتی · نقد · ۱۰ اردیبهشت</div></div><span class="famt in">+۲۴۰م</span></div>
    <div class="frow2"><div class="fx"><div class="ft">چک تسویهٔ مرحلهٔ دوم</div><div class="fm">بانک پاسارگاد · دریافتی · چک احتمالی</div></div><span class="famt in">+۱۸۰م</span></div>
    <div class="frow2"><div class="fx"><div class="ft">هزینهٔ خرید لایسنس</div><div class="fm">— · پرداختی · نقد</div></div><span class="famt out">−۴۵م</span></div>
    <div class="frow2"><div class="fx"><div class="ft">صورت‌حساب خدمات ماهانه</div><div class="fm">کانون پرورش · دریافتی · نقد</div></div><span class="famt in">+۶۰م</span></div>
    <div class="epad"></div>
  </div>

</div>
',
'drawers'=>'
<div class="drawer" id="dr-newcustomer"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ثبت مشتری جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>عکس پرونده</label><button class="btn block sm">'.ic('attach',11).' انتخاب تصویر</button></div>
    <div class="fld"><label>نام مشتری</label><input placeholder="نام یا شهرت…"></div>
    <div class="fld"><label>نام تجاری</label><input placeholder="نام شرکت یا برند…"></div>
    <div class="fld"><label>شماره تماس</label><input placeholder="۰۲۱-…"></div>
    <div class="fld"><label>آدرس</label><input placeholder="آدرس مشتری…"></div>
    <div class="fld"><label>اعضای پرونده — بدون عضو، پرونده دیده نمی‌شود</label><div class="swrow"><span class="pill">نیما کاظمی ×</span><span class="chip add" data-open="dr-members">'.ic('plus',11).' عضو</span></div></div>
    <div class="fld"><label>توضیحات</label><textarea placeholder="سوابق مشتری…"></textarea></div>
    <div class="fld"><label>اطلاعات بیشتر</label><div class="swrow"><span class="chip" data-toggle>وب‌سایت</span><span class="chip" data-toggle>ایمیل</span><span class="chip" data-toggle>کد اقتصادی</span></div></div>
    <div class="fld" style="border-bottom:none"><label>نمایندگان</label><button class="btn block sm">'.ic('plus',11).' افزودن نماینده</button></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ایجاد پرونده</button></div>
</div></div>

<div class="drawer" id="dr-opportunity"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><span class="dh-pre">نسخهٔ پیشرفته</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>عنوان فرصت فروش</label><input placeholder="نام فرصت…"></div>
    <div class="fld"><label>ارزش اسمی (تومان)</label><input placeholder="۰"></div>
    <div class="fld"><label>درصد احتمال موفقیت</label><input value="۶۰٪"></div>
    <div class="fld"><label>مسئول پیگیری</label><a data-open="dr-members"><input value="انتخاب فرد…" readonly style="cursor:pointer"></a></div>
    <div class="fld" style="border-bottom:none"><label>توضیحات</label><textarea></textarea>
      <div style="margin-top:7px;font-family:var(--mono);font-size:9.5px;color:var(--ink-3)">ارزش وزنی = ارزش اسمی × درصد احتمال</div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت فرصت</button></div>
</div></div>

<div class="drawer" id="dr-findoc"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><span class="dh-pre">نسخهٔ پیشرفته</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>مبلغ سند (تومان)</label><input placeholder="۰"></div>
    <div class="fld"><label>تاریخ سند</label><input placeholder="۲۶ اردیبهشت ۱۴۰۴"></div>
    <div class="fld"><label>نوع سند</label><span class="seg" data-select><button class="on">دریافتی</button><button>پرداختی</button></span></div>
    <div class="fld"><label>ابزار</label><span class="seg" data-select><button class="on">نقد</button><button>چک</button><button>احتمالی</button></span></div>
    <div class="fld" style="border-bottom:none"><label>شرح سند</label><textarea></textarea></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت سند</button></div>
</div></div>

<div class="drawer" id="dr-crmfilter"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>فیلتر و برچسب‌ها</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>جستجوی متن</label><input placeholder="نام مشتری یا شرکت…"></div>
    <div class="fld"><label>دارای برچسب (منطق AND)</label><div class="swrow">
      <span class="chip on" data-toggle>مشتری کلیدی</span><span class="chip" data-toggle>قرارداد فعال</span><span class="chip" data-toggle>پیگیری فروش</span></div></div>
    <div class="fld" style="border-bottom:none"><label>فاقد برچسب</label><div class="swrow"><span class="chip" data-toggle>سرد</span></div>
      <div style="margin-top:8px;font-family:var(--mono);font-size:9.5px;color:var(--ink-3)">۱۴ پرونده مطابق فیلتر</div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>خروجی جدولی</button><button class="btn primary" data-close>فیلتر کنید</button></div>
</div></div>

<div class="drawer" id="dr-crmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>گزینه‌ها</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('letters',17).'</span><div class="ax"><b>انتقال اطلاعات (Import) مشتریان از اکسل</b></div></a>
    <a class="arow"><span class="i">'.ic('excel',17).'</span><div class="ax"><b>خروجی Excel از فهرست</b></div></a>
    <a class="arow"><span class="i">'.ic('target',17).'</span><div class="ax"><b>مدیریت برچسب‌های پرونده</b></div></a>
  </div>
</div></div>
',
];
