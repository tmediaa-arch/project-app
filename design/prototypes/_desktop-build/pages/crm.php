<?php
$P['crm'] = [
'title'=>'پروندهٔ مشتریان','label'=>'J.01 CRM / Customer files','active'=>'crm','search'=>'جستجو در پرونده‌های مشتری…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow:hidden;background:var(--bg);min-width:0;display:grid;grid-template-rows:auto auto 1fr}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 0}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h .h1row{display:flex;align-items:flex-end;gap:14px;padding-bottom:12px}
.page-h h1{margin:0;font-size:23px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:11px;color:var(--ink-3)}
.page-h .sub b{color:var(--ink-2)}
.page-h .ph-acts{display:flex;gap:6px;margin-inline-start:auto}
.modtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);padding:0 24px}
.modtab{padding:11px 15px;font-size:13px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;display:flex;align-items:center;gap:7px}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.modtab .adv{font-family:var(--mono);font-size:8.5px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 4px}
.cbody{overflow-y:auto;padding:0}
.toolbar2{display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:12px 24px;background:var(--paper);border-bottom:1px solid var(--rule)}
.tb-search{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper-2);padding:5px 10px;width:280px}
.tb-search input{border:none;background:transparent;outline:none;font-size:12.5px;flex:1;font-family:var(--sans)}
.lchip{display:inline-flex;align-items:center;gap:6px;padding:4px 9px;border:1px solid var(--rule);background:var(--paper);font-size:12px;cursor:pointer}
.lchip .d{width:8px;height:8px;border-radius:50%}
.lchip.on{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.grid-cust{padding:18px 24px;display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:14px}
.ccard{border:1px solid var(--rule);background:var(--paper);text-decoration:none;color:inherit;display:block}
.ccard:hover{border-color:var(--ink-3)}
.cc-top{display:flex;gap:11px;padding:14px 14px 10px}
.cc-av{width:46px;height:46px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;font-weight:600;font-size:15px;flex:0 0 auto}
.cc-nm{font-size:15px;font-weight:600}
.cc-brand{font-family:var(--mono);font-size:10.5px;color:var(--ink-3);margin-top:3px}
.cc-labels{display:flex;gap:5px;flex-wrap:wrap;padding:0 14px 10px}
.ctag{font-family:var(--mono);font-size:9.5px;padding:1px 7px;border:1px solid var(--rule);display:inline-flex;align-items:center;gap:4px}
.ctag .d{width:6px;height:6px;border-radius:50%}
.cc-foot{display:flex;align-items:center;justify-content:space-between;padding:9px 14px;border-top:1px solid var(--rule-soft);background:var(--paper-2);font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.cc-foot .ppl{display:flex}
.cc-foot .ppl .av{width:22px;height:22px;border-radius:50%;border:1.5px solid var(--paper);display:grid;place-items:center;font-size:8.5px;font-weight:600;margin-inline-start:-6px}
.cc-foot .ppl .av:first-child{margin:0}
.cc-foot .cstat{display:flex;gap:11px}
/* monitoring */
.mon-wrap{padding:20px 24px 50px;max-width:1000px}
.mon-banner{border:1px solid var(--ink);background:var(--paper);padding:16px 20px;display:flex;align-items:center;gap:20px;margin-bottom:16px}
.mon-banner .mb-k{font-family:var(--mono);font-size:11px;color:var(--ink-3);text-transform:uppercase}
.mon-banner .mb-v{font-family:var(--mono);font-size:30px;font-weight:600;margin-top:6px}
.mon-banner .mb-v small{font-size:13px;color:var(--ink-3)}
.mon-stats{display:grid;grid-template-columns:repeat(4,1fr);border:1px solid var(--rule);background:var(--paper);margin-bottom:16px}
.mon-stats .ms{padding:13px 15px;border-inline-start:1px solid var(--rule)}
.mon-stats .ms:first-child{border-inline-start:none}
.mon-stats .ms .k{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase}
.mon-stats .ms .v{font-family:var(--mono);font-size:19px;font-weight:600;margin-top:6px}
.mon-stats .ms.ok .v{color:oklch(0.45 0.10 150)}.mon-stats .ms.warn .v{color:var(--warn)}
.dtable{border:1px solid var(--rule);background:var(--paper)}
.dtable .dth{display:grid;padding:9px 14px;border-bottom:1px solid var(--rule);background:var(--paper-2);font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.04em}
.dtable .dtr{display:grid;padding:11px 14px;border-bottom:1px solid var(--rule-soft);font-size:12.5px;align-items:center;cursor:pointer}
.dtable .dtr:last-child{border-bottom:none}
.dtable .dtr:hover{background:var(--paper-2)}
.opp-cols{grid-template-columns:1fr 130px 70px 120px 120px}
.fin-cols{grid-template-columns:1fr 130px 90px 90px 110px}
.prob{display:inline-flex;align-items:center;gap:6px;font-family:var(--mono);font-size:11px}
.prob .pbar{width:42px;height:5px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.prob .pbar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.amt{font-family:var(--mono);font-weight:500}
.amt.in{color:oklch(0.45 0.10 150)}.amt.out{color:var(--warn)}
.kpill{font-family:var(--mono);font-size:9.5px;padding:1px 7px;border:1px solid var(--rule);background:var(--paper-2);display:inline-flex;gap:5px;align-items:center}
.kpill .d{width:6px;height:6px}
.label-grid{padding:18px 24px;display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}
.label-card{border:1px solid var(--rule);background:var(--paper);padding:13px 15px;cursor:pointer}
.label-card:hover{border-color:var(--ink-3)}
.label-card .lc-top{display:flex;align-items:center;gap:9px}
.label-card .lc-d{width:14px;height:14px;border-radius:50%}
.label-card .lc-nm{font-size:14px;font-weight:600;flex:1}
.label-card .lc-cnt{font-family:var(--mono);font-size:11px;color:var(--ink-3);margin-top:8px}
/* modal form */
.fld{padding:11px 18px;border-bottom:1px solid var(--rule-soft)}
.fld>label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input,.fld textarea,.fld select{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld textarea{resize:none;min-height:62px;line-height:1.7}
.fld2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.fld3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
.collapse-h{display:flex;align-items:center;gap:8px;padding:10px 18px;background:var(--paper-2);border-bottom:1px solid var(--rule-soft);cursor:pointer;font-size:12.5px;font-weight:500;color:var(--ink-2)}
.rep-row{display:grid;grid-template-columns:1fr 1fr auto;gap:8px;padding:9px 18px;border-bottom:1px solid var(--rule-soft)}
.rep-row input{border:1px solid var(--rule);background:var(--paper-2);padding:6px 9px;font-size:12px;outline:none;font-family:var(--sans)}
.seg2{display:inline-flex;border:1px solid var(--rule)}
.seg2 button{padding:6px 14px;font-family:var(--sans);font-size:12.5px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-2);cursor:pointer}
.seg2 button:first-child{border-inline-start:none}
.seg2 button.on{background:var(--ink);color:var(--paper)}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>پروندهٔ مشتریان</span></div>
  <div class="h1row">
    <h1>پروندهٔ مشتریان</h1>
    <span class="sub"><b>۲۴</b> پرونده · <b>۹</b> فرصت فروش فعال</span>
    <div class="ph-acts">
      <button class="btn-icon" title="فیلتر و خروجی" data-open="dr-crmfilter">'.ic('filter',13).'</button>
      <button class="btn-icon" title="منو" data-open="dr-crmenu">'.ic('more',13).'</button>
      <button class="btn primary" data-open="dr-newcustomer">'.ic('plus',12).'ثبت اطلاعات مشتری جدید</button>
    </div>
  </div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="all">'.ic('crm',14).'همهٔ پرونده‌ها</div>
  <div class="modtab" data-tab="labels">'.ic('tag',14).'فیلتر بر اساس برچسب</div>
  <div class="modtab" data-tab="sales">'.ic('chart',14).'مانیتورینگ فروش<span class="adv">پ</span></div>
  <div class="modtab" data-tab="finance">'.ic('money',14).'مانیتورینگ مالی<span class="adv">پ</span></div>
</nav>
<div class="cbody" data-tabscope>

  <div data-panel="all" class="on">
    <div class="toolbar2">
      <div class="tb-search">'.ic('search',13).'<input placeholder="جستجوی نام مشتری یا شرکت…"></div>
      <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">برچسب:</span>
      <span class="lchip on">همه</span>
      <span class="lchip"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span>
      <span class="lchip"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span>
      <span class="lchip"><span class="d" style="background:oklch(0.78 0.13 95)"></span>پیگیری فروش</span>
      <span class="lchip"><span class="d" style="background:oklch(0.55 0.10 300)"></span>سرد</span>
    </div>
    <div class="grid-cust">
      <a class="ccard" href="crm-customer.html">
        <div class="cc-top"><span class="cc-av">ب.م</span><div><div class="cc-nm">بانک ملت</div><div class="cc-brand">شرکت سهامی · CUS-۱۰۲</div></div></div>
        <div class="cc-labels"><span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div>
        <div class="cc-foot"><div class="ppl"><span class="av" style="background:var(--accent);color:#fff">ن.ک</span><span class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div><div class="cstat"><span>'.ic('money',11).' ۳ سند</span><span>'.ic('chart',11).' ۲ فرصت</span></div></div>
      </a>
      <a class="ccard" href="crm-customer.html">
        <div class="cc-top"><span class="cc-av" style="background:oklch(0.94 0.04 30);color:oklch(0.40 0.12 30)">ا.س</span><div><div class="cc-nm">ایرانسل</div><div class="cc-brand">اپراتور تلفن همراه · CUS-۰۸۸</div></div></div>
        <div class="cc-labels"><span class="ctag"><span class="d" style="background:oklch(0.78 0.13 95)"></span>پیگیری فروش</span></div>
        <div class="cc-foot"><div class="ppl"><span class="av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span></div><div class="cstat"><span>'.ic('money',11).' ۱ سند</span><span>'.ic('chart',11).' ۳ فرصت</span></div></div>
      </a>
      <a class="ccard" href="crm-customer.html">
        <div class="cc-top"><span class="cc-av" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">پ.ب</span><div><div class="cc-nm">بانک پاسارگاد</div><div class="cc-brand">شرکت سهامی · CUS-۰۷۱</div></div></div>
        <div class="cc-labels"><span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span></div>
        <div class="cc-foot"><div class="ppl"><span class="av" style="background:var(--accent);color:#fff">ن.ک</span><span class="av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div><div class="cstat"><span>'.ic('money',11).' ۵ سند</span><span>'.ic('chart',11).' ۱ فرصت</span></div></div>
      </a>
      <a class="ccard" href="crm-customer.html">
        <div class="cc-top"><span class="cc-av" style="background:oklch(0.94 0.04 95);color:oklch(0.40 0.10 95)">د.ک</span><div><div class="cc-nm">دیجی‌کالا</div><div class="cc-brand">فروشگاه اینترنتی · CUS-۱۱۹</div></div></div>
        <div class="cc-labels"><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span><span class="ctag"><span class="d" style="background:oklch(0.78 0.13 95)"></span>پیگیری فروش</span></div>
        <div class="cc-foot"><div class="ppl"><span class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div><div class="cstat"><span>'.ic('money',11).' ۲ سند</span><span>'.ic('chart',11).' ۲ فرصت</span></div></div>
      </a>
      <a class="ccard" href="crm-customer.html">
        <div class="cc-top"><span class="cc-av" style="background:oklch(0.93 0.04 280);color:oklch(0.38 0.10 280)">پ.ف</span><div><div class="cc-nm">پاکارفود</div><div class="cc-brand">صنایع غذایی · CUS-۱۲۴</div></div></div>
        <div class="cc-labels"><span class="ctag"><span class="d" style="background:oklch(0.55 0.10 300)"></span>سرد</span></div>
        <div class="cc-foot"><div class="ppl"><span class="av" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span></div><div class="cstat"><span>'.ic('money',11).' ۰ سند</span><span>'.ic('chart',11).' ۱ فرصت</span></div></div>
      </a>
      <a class="ccard" href="crm-customer.html">
        <div class="cc-top"><span class="cc-av" style="background:var(--paper-sunk);color:var(--ink-3)">ک.پ</span><div><div class="cc-nm">کانون پرورش فکری</div><div class="cc-brand">سازمان فرهنگی · CUS-۰۵۵</div></div></div>
        <div class="cc-labels"><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div>
        <div class="cc-foot"><div class="ppl"><span class="av" style="background:var(--accent);color:#fff">ن.ک</span></div><div class="cstat"><span>'.ic('money',11).' ۴ سند</span><span>'.ic('chart',11).' ۰ فرصت</span></div></div>
      </a>
    </div>
  </div>

  <div data-panel="labels">
    <div class="label-grid">
      <div class="label-card"><div class="lc-top"><span class="lc-d" style="background:oklch(0.55 0.12 30)"></span><span class="lc-nm">مشتری کلیدی</span>'.ic('edit',13).'</div><div class="lc-cnt">۷ پرونده</div></div>
      <div class="label-card"><div class="lc-top"><span class="lc-d" style="background:oklch(0.58 0.10 150)"></span><span class="lc-nm">قرارداد فعال</span>'.ic('edit',13).'</div><div class="lc-cnt">۱۱ پرونده</div></div>
      <div class="label-card"><div class="lc-top"><span class="lc-d" style="background:oklch(0.78 0.13 95)"></span><span class="lc-nm">پیگیری فروش</span>'.ic('edit',13).'</div><div class="lc-cnt">۶ پرونده</div></div>
      <div class="label-card"><div class="lc-top"><span class="lc-d" style="background:oklch(0.55 0.10 300)"></span><span class="lc-nm">سرد</span>'.ic('edit',13).'</div><div class="lc-cnt">۴ پرونده</div></div>
      <div class="label-card" style="border-style:dashed;color:var(--ink-3)" data-open="dr-crmfilter"><div class="lc-top">'.ic('plus',14).'<span class="lc-nm" style="font-weight:500">برچسب جدید</span></div><div class="lc-cnt">ساخت برچسب پرونده</div></div>
    </div>
  </div>

  <div data-panel="sales">
    <div class="mon-wrap">
      <div class="mon-banner">
        <div><div class="mb-k">مجموع درآمد احتمالی ماه‌های آینده</div><div class="mb-v">۸۴۰٬۰۰۰٬۰۰۰ <small>تومان</small></div></div>
        <div style="margin-inline-start:auto;display:flex;gap:8px">
          <button class="btn">'.ic('filter',12).'فیلتر بر اساس برچسب</button>
          <button class="btn">'.ic('chart',12).'دسته‌بندی احتمال</button>
        </div>
      </div>
      <div class="dtable">
        <div class="dth opp-cols"><span>عنوان فرصت</span><span>مشتری</span><span>احتمال</span><span>ارزش اسمی</span><span>ارزش وزنی</span></div>
        <div class="dtr opp-cols"><span><b style="font-weight:600">قرارداد فاز ۲ بازطراحی پورتال</b></span><span style="color:var(--ink-3)">بانک ملت</span><span><span class="prob"><span class="pbar"><i style="width:75%"></i></span>۷۵٪</span></span><span class="amt">۴۰۰٬۰۰۰٬۰۰۰</span><span class="amt in">۳۰۰٬۰۰۰٬۰۰۰</span></div>
        <div class="dtr opp-cols"><span><b style="font-weight:600">کمپین تبلیغاتی تابستان</b></span><span style="color:var(--ink-3)">ایرانسل</span><span><span class="prob"><span class="pbar"><i style="width:50%"></i></span>۵۰٪</span></span><span class="amt">۳۲۰٬۰۰۰٬۰۰۰</span><span class="amt in">۱۶۰٬۰۰۰٬۰۰۰</span></div>
        <div class="dtr opp-cols"><span><b style="font-weight:600">تمدید پشتیبانی سالانه</b></span><span style="color:var(--ink-3)">بانک پاسارگاد</span><span><span class="prob"><span class="pbar"><i style="width:90%"></i></span>۹۰٪</span></span><span class="amt">۱۸۰٬۰۰۰٬۰۰۰</span><span class="amt in">۱۶۲٬۰۰۰٬۰۰۰</span></div>
        <div class="dtr opp-cols"><span><b style="font-weight:600">طراحی هویت بصری فاز جدید</b></span><span style="color:var(--ink-3)">دیجی‌کالا</span><span><span class="prob"><span class="pbar"><i style="width:30%"></i></span>۳۰٪</span></span><span class="amt">۹۰٬۰۰۰٬۰۰۰</span><span class="amt in">۲۷٬۰۰۰٬۰۰۰</span></div>
      </div>
    </div>
  </div>

  <div data-panel="finance">
    <div class="mon-wrap">
      <div class="mon-banner">
        <div><div class="mb-k">مبلغ کل اسناد ثبت‌شده</div><div class="mb-v">۱٬۲۴۰٬۰۰۰٬۰۰۰ <small>تومان</small></div></div>
        <button class="btn" style="margin-inline-start:auto">'.ic('filter',12).'فیلتر اسناد مالی</button>
      </div>
      <div class="mon-stats">
        <div class="ms ok"><div class="k">دریافتی قطعی</div><div class="v">۶۸۰٬۰۰۰٬۰۰۰</div></div>
        <div class="ms warn"><div class="k">پرداختی قطعی</div><div class="v">۱۹۰٬۰۰۰٬۰۰۰</div></div>
        <div class="ms"><div class="k">دریافتی احتمالی</div><div class="v">۲۸۰٬۰۰۰٬۰۰۰</div></div>
        <div class="ms"><div class="k">پرداختی احتمالی</div><div class="v">۹۰٬۰۰۰٬۰۰۰</div></div>
      </div>
      <div class="dtable">
        <div class="dth fin-cols"><span>شرح سند</span><span>مشتری</span><span>نوع</span><span>ابزار</span><span>مبلغ</span></div>
        <div class="dtr fin-cols"><span><b style="font-weight:600">پیش‌پرداخت قرارداد فاز ۱</b></span><span style="color:var(--ink-3)">بانک ملت</span><span><span class="kpill"><span class="d" style="background:var(--ok)"></span>دریافتی</span></span><span style="font-family:var(--mono);font-size:11px;color:var(--ink-3)">نقد</span><span class="amt in">۲۴۰٬۰۰۰٬۰۰۰</span></div>
        <div class="dtr fin-cols"><span><b style="font-weight:600">چک تسویهٔ مرحلهٔ دوم</b></span><span style="color:var(--ink-3)">بانک پاسارگاد</span><span><span class="kpill"><span class="d" style="background:var(--ok)"></span>دریافتی</span></span><span style="font-family:var(--mono);font-size:11px;color:var(--ink-3)">چک · احتمالی</span><span class="amt in">۱۸۰٬۰۰۰٬۰۰۰</span></div>
        <div class="dtr fin-cols"><span><b style="font-weight:600">هزینهٔ خرید لایسنس</b></span><span style="color:var(--ink-3)">—</span><span><span class="kpill"><span class="d" style="background:var(--warn)"></span>پرداختی</span></span><span style="font-family:var(--mono);font-size:11px;color:var(--ink-3)">نقد</span><span class="amt out">۴۵٬۰۰۰٬۰۰۰</span></div>
        <div class="dtr fin-cols"><span><b style="font-weight:600">صورت‌حساب خدمات ماهانه</b></span><span style="color:var(--ink-3)">کانون پرورش فکری</span><span><span class="kpill"><span class="d" style="background:var(--ok)"></span>دریافتی</span></span><span style="font-family:var(--mono);font-size:11px;color:var(--ink-3)">نقد</span><span class="amt in">۶۰٬۰۰۰٬۰۰۰</span></div>
      </div>
    </div>
  </div>

</div>',
'drawers'=>'
<div class="overlay" id="dr-newcustomer"><div class="ov-scrim" data-close></div><div class="ov-card wide">
  <div class="ov-h"><h3>ثبت اطلاعات مشتری جدید</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>عکس پرونده</label><button class="btn">'.ic('image',12).'انتخاب تصویر</button></div>
    <div class="fld fld2"><div><label>نام مشتری</label><input placeholder="نام و نام خانوادگی یا شهرت…"></div><div><label>نام تجاری</label><input placeholder="نام شرکت یا برند…"></div></div>
    <div class="fld fld2"><div><label>شماره تماس</label><input placeholder="۰۲۱-…"></div><div><label>عنوان شماره</label><input placeholder="مثلاً: دفتر مرکزی"></div></div>
    <div class="fld"><label>آدرس</label><input placeholder="آدرس مشتری…"></div>
    <div class="fld"><label>اعضای پرونده — مهم: بدون عضو، پرونده دیده نمی‌شود</label><div style="display:flex;gap:6px;flex-wrap:wrap">
      <span class="ctag" style="background:var(--paper-2)">نیما کاظمی ×</span><span class="ctag" style="border-style:dashed;cursor:pointer">'.ic('plus',10).' افزودن عضو</span></div></div>
    <div class="fld"><label>توضیحات پرونده</label><textarea placeholder="سوابق یا اطلاعات تکمیلی…"></textarea></div>
    <div class="collapse-h" data-toggle>'.ic('caret',13).'اطلاعات بیشتر (وب‌سایت، ایمیل، کد پستی، فکس، کد اقتصادی)</div>
    <div class="fld fld3"><div><label>وب‌سایت</label><input></div><div><label>ایمیل</label><input></div><div><label>کد پستی</label><input></div></div>
    <div class="fld fld2"><div><label>فکس</label><input></div><div><label>کد اقتصادی</label><input></div></div>
    <div class="collapse-h" data-toggle>'.ic('caret',13).'اطلاعات نمایندگان</div>
    <div class="rep-row"><input placeholder="نام نماینده"><input placeholder="سِمَت"><button class="btn-icon" title="افزودن">'.ic('plus',13).'</button></div>
    <div class="rep-row" style="border-bottom:none"><input placeholder="ایمیل / شماره همراه"><input placeholder="شماره تماس"><span></span></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ایجاد پرونده</button></div>
</div></div>

<div class="overlay" id="dr-opportunity"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">نسخهٔ پیشرفته</span><h3 style="flex:1">ثبت فرصت فروش</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>عنوان فرصت فروش</label><input placeholder="نام فرصت برای شناسایی…"></div>
    <div class="fld fld2"><div><label>ارزش اسمی (تومان)</label><input placeholder="۰"></div><div><label>درصد احتمال موفقیت</label><input value="۶۰٪"></div></div>
    <div class="fld fld2"><div><label>مسئول پیگیری</label><input placeholder="انتخاب فرد…"></div><div><label>برچسب فرصت فروش</label><input placeholder="برچسب…"></div></div>
    <div class="fld" style="border-bottom:none"><label>توضیحات</label><textarea placeholder="یادداشت…"></textarea>
      <div style="margin-top:8px;font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">ارزش وزنی = ارزش اسمی × درصد احتمال</div></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت فرصت</button></div>
</div></div>

<div class="overlay" id="dr-findoc"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">نسخهٔ پیشرفته</span><h3 style="flex:1">ثبت سند مالی</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld fld2"><div><label>مبلغ سند (تومان)</label><input placeholder="۰"></div><div><label>تاریخ سند</label><input placeholder="۲۶ اردیبهشت ۱۴۰۴"></div></div>
    <div class="fld"><label>نوع سند</label><div class="seg2" data-select><button class="seg-btn on">دریافتی</button><button class="seg-btn">پرداختی</button></div></div>
    <div class="fld"><label>ابزار</label><div class="seg2" data-select><button class="seg-btn on">نقد</button><button class="seg-btn">چک</button><button class="seg-btn">احتمالی</button><button class="seg-btn">ابطال پرداخت</button></div></div>
    <div class="fld"><label>شرح سند</label><textarea placeholder="توضیح سند…"></textarea></div>
    <div class="fld" style="border-bottom:none"><label>برچسب سند مالی</label><input placeholder="برچسب…"></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت سند</button></div>
</div></div>

<div class="overlay" id="dr-crmfilter"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:420px">
  <div class="ov-h"><h3>فیلتر پیشرفتهٔ پرونده‌ها</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="fld"><label>جستجوی متن</label><input placeholder="نام مشتری یا شرکت…"></div>
    <div class="fld"><label>دارای برچسب (منطق AND)</label><div style="display:flex;gap:6px;flex-wrap:wrap">
      <span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div></div>
    <div class="fld" style="border-bottom:none"><label>فاقد برچسب</label><div style="display:flex;gap:6px;flex-wrap:wrap">
      <span class="ctag"><span class="d" style="background:oklch(0.55 0.10 300)"></span>سرد</span></div>
      <div style="margin-top:9px;font-family:var(--mono);font-size:10.5px;color:var(--ink-3)">۱۴ پرونده مطابق فیلتر</div></div>
  </div>
  <div class="ov-foot"><button class="btn">'.ic('doc',12).'خروجی جدولی</button><span style="flex:1"></span><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>فیلتر کنید</button></div>
</div></div>

<div class="overlay" id="dr-crmenu"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:320px">
  <div class="ov-h"><h3>گزینه‌ها</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="collapse-h" style="background:transparent" data-close>'.ic('list',14).' انتقال اطلاعات (Import) مشتریان از اکسل</div>
    <div class="collapse-h" style="background:transparent" data-close>'.ic('doc',14).' خروجی Excel از فهرست</div>
    <div class="collapse-h" style="background:transparent;border-bottom:none" data-close>'.ic('tag',14).' مدیریت برچسب‌های پرونده</div>
  </div>
</div></div>
',
];
