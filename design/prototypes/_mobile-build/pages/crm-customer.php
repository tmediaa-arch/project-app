<?php
$P['crm-customer'] = [
'title'=>'پروندهٔ مشتری','label'=>'J.02 CRM / Customer detail','active'=>'crm',
'back'=>'crm.html','topTitle'=>'بانک ملت','topSub'=>'پروندهٔ مشتری · CUS-۱۰۲',
'topActions'=>'<button class="tb-btn" data-open="dr-gfilter">'.ic('filter',18).'</button><button class="tb-btn" data-open="dr-groupset">'.ic('settings',18).'</button>',
'css'=>'
.screen{overflow:hidden;display:flex;flex-direction:column}
.cc-tabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);flex:0 0 auto}
.cc-tab{flex:1;text-align:center;padding:11px;font-size:12.5px;color:var(--ink-2);border-bottom:2px solid transparent}
.cc-tab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.cc-scope{flex:1;overflow:hidden;min-height:0}
.cc-scope [data-panel]{height:100%}
.cc-scope [data-panel].on{display:block}
.cc-scope [data-panel="chat"].on{display:flex;flex-direction:column}
.ipanel{overflow-y:auto;height:100%}
.ci-head{padding:16px 14px 13px;border-bottom:1px solid var(--rule);text-align:center;position:relative}
.ci-head .edit{position:absolute;top:11px;inset-inline-start:11px;width:36px;height:36px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3)}
.ci-av{width:56px;height:56px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;font-size:19px;font-weight:600;margin:0 auto 8px}
.ci-nm{font-size:15px;font-weight:600}
.ci-brand{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:3px}
.ci-sec{padding:12px 14px;border-bottom:1px solid var(--rule-soft)}
.ci-sec h4{font-family:var(--mono);font-size:9.5px;letter-spacing:.05em;text-transform:uppercase;color:var(--ink-3);margin-bottom:9px;display:flex;justify-content:space-between}
.ci-sec h4 .add{color:var(--accent-ink)}
.ci-labels{display:flex;gap:5px;flex-wrap:wrap}
.ctag{font-family:var(--mono);font-size:9px;padding:2px 7px;border:1px solid var(--rule);display:inline-flex;align-items:center;gap:4px}
.ctag .d{width:6px;height:6px;border-radius:50%}
.ci-mbr{display:flex;align-items:center;gap:8px;padding:6px 0;font-size:12px}
.ci-mbr .rl{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-inline-start:auto}
.ci-btns{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:9px}
.rec{border:1px solid var(--rule);background:var(--paper);padding:9px 10px;margin-bottom:7px}
.rec .rt{font-size:12px;font-weight:600;display:flex;justify-content:space-between;gap:8px}
.rec .ramt{font-family:var(--mono);font-size:11px}
.rec .rm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:5px;display:flex;gap:7px;align-items:center}
.rec .rpb{width:34px;height:4px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;display:inline-block}
.rec .rpb i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.ci-frow{display:flex;gap:8px;padding:5px 0;font-size:12px}
.ci-frow .fk{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);min-width:58px}
.cg-body{flex:1;overflow-y:auto;padding:16px 14px;display:flex;flex-direction:column;gap:9px;background:var(--bg)}
.date-sep{text-align:center;font-family:var(--mono);font-size:9px;color:var(--ink-3);text-transform:uppercase;margin:4px 0}
.msg{display:grid;grid-template-columns:28px 1fr;gap:8px;max-width:86%}
.msg.mine{align-self:flex-end;grid-template-columns:1fr 28px}
.msg.mine .av{order:2}.msg.mine .mb{order:1}
.msg .av{align-self:flex-end}
.msg .author{font-size:10.5px;font-weight:500;margin-bottom:3px}
.msg.mine .author{text-align:end}
.msg .bubble{background:var(--paper);border:1px solid var(--rule);padding:8px 11px;font-size:12.5px;line-height:1.65}
.msg.mine .bubble{background:var(--accent-soft);border-color:transparent}
.msg .mt{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);margin-top:3px}
.msg.mine .mt{text-align:end}
.evt{border:1px solid var(--rule);background:var(--paper);max-width:88%}
.evt.mine{align-self:flex-end}
.evt .eh{display:flex;align-items:center;gap:7px;padding:7px 10px;border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:9px;text-transform:uppercase;letter-spacing:.04em;color:var(--ink-3)}
.evt.call .eh{background:oklch(0.95 0.035 240)}
.evt.task .eh{background:var(--accent-soft);color:var(--accent-ink)}
.evt.meet .eh{background:oklch(0.95 0.04 150)}
.evt .eb{padding:9px 10px}
.evt .et{font-size:12.5px;font-weight:600;line-height:1.5}
.evt .em{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:5px;display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.evt .edir{font-family:var(--mono);font-size:8px;padding:1px 5px;border:1px solid var(--rule);margin-inline-start:auto}
.composer{border-top:1px solid var(--rule);background:var(--paper);padding:8px 10px;flex:0 0 auto}
.comp-tools{display:flex;gap:1px;margin-bottom:6px}
.comp-tools button{width:32px;height:32px;display:grid;place-items:center;color:var(--ink-2)}
.comp-row{display:flex;gap:6px;align-items:flex-end}
.comp-row textarea{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:8px 10px;font-size:12.5px;outline:none;resize:none;min-height:34px;font-family:var(--sans)}
.comp-send{width:36px;height:36px;background:var(--ink);color:var(--paper);display:grid;place-items:center;flex:0 0 auto}
.gset-row{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.sw-t{width:36px;height:20px;background:var(--ok);border-radius:10px;position:relative;margin-inline-start:auto}
.sw-t::after{content:"";position:absolute;width:14px;height:14px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
',
'screen'=>'
<div class="cc-tabs" data-tabset>
  <div class="cc-tab on" data-tab="info">اطلاعات مشتری</div>
  <div class="cc-tab" data-tab="chat">گروه گفتگو</div>
</div>
<div class="cc-scope" data-tabscope>

  <div data-panel="info" class="on"><div class="ipanel">
    <div class="ci-head">
      <button class="edit" data-open="dr-editcustomer">'.ic('edit',14).'</button>
      <div class="ci-av">ب.م</div>
      <div class="ci-nm">بانک ملت</div>
      <div class="ci-brand">شرکت سهامی · CUS-۱۰۲</div>
    </div>
    <div class="ci-sec"><h4>برچسب پرونده<span class="add" data-open="dr-editcustomer">+ افزودن</span></h4>
      <div class="ci-labels"><span class="ctag"><span class="d" style="background:oklch(0.55 0.12 30)"></span>مشتری کلیدی</span><span class="ctag"><span class="d" style="background:oklch(0.58 0.10 150)"></span>قرارداد فعال</span></div></div>
    <div class="ci-sec"><h4>اعضای پرونده<span style="color:var(--ink-4)">۳ نفر</span></h4>
      <div class="ci-mbr"><span class="av r s26" style="background:var(--accent);color:#fff">ن.ک</span>نیما کاظمی<span class="rl">ایجادکننده</span></div>
      <div class="ci-mbr"><span class="av r s26" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>مریم احمدی<span class="rl">مدیر</span></div>
      <div class="ci-mbr"><span class="av r s26" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>علی رحمانی<span class="rl">عضو</span></div></div>
    <div class="ci-sec"><h4>فرصت‌های فروش<span style="color:var(--ink-4)">۲ مورد · پ</span></h4>
      <div class="ci-btns"><button class="btn sm" data-open="dr-opportunity">'.ic('flag',11).'فرصت فروش</button><button class="btn sm" data-open="dr-findoc">'.ic('clock',11).'سند مالی</button></div>
      <div class="rec"><div class="rt"><span>قرارداد فاز ۲ بازطراحی پورتال</span><span class="ramt">۴۰۰م</span></div>
        <div class="rm"><span class="rpb"><i style="width:75%"></i></span><span>۷۵٪</span><span>·</span><span>وزنی ۳۰۰م</span></div></div>
      <div class="rec"><div class="rt"><span>افزونهٔ ماژول گزارش‌گیری</span><span class="ramt">۱۲۰م</span></div>
        <div class="rm"><span class="rpb"><i style="width:40%"></i></span><span>۴۰٪</span><span>·</span><span>وزنی ۴۸م</span></div></div></div>
    <div class="ci-sec"><h4>اسناد مالی<span style="color:var(--ink-4)">۳ مورد · پ</span></h4>
      <div class="rec"><div class="rt"><span>پیش‌پرداخت قرارداد فاز ۱</span><span class="ramt" style="color:oklch(0.45 0.10 150)">+۲۴۰م</span></div>
        <div class="rm"><span>دریافتی · نقد · ۱۰ اردیبهشت</span></div></div>
      <div class="rec"><div class="rt"><span>چک تسویهٔ مرحلهٔ دوم</span><span class="ramt" style="color:oklch(0.45 0.10 150)">+۱۸۰م</span></div>
        <div class="rm"><span>دریافتی · چک (احتمالی) · ۳۰ خرداد</span></div></div></div>
    <div class="ci-sec" style="border-bottom:none"><h4>اطلاعات تماس</h4>
      <div class="ci-frow"><span class="fk">تلفن</span><span>۰۲۱-۸۸۲۲۱۱۴۰ — دفتر مرکزی</span></div>
      <div class="ci-frow"><span class="fk">آدرس</span><span>تهران، خیابان ولیعصر، برج ملت</span></div>
      <div class="ci-frow"><span class="fk">وب‌سایت</span><span>bankmellat.ir</span></div>
      <div class="ci-frow"><span class="fk">کد اقتصادی</span><span>۴۱۱۳۸۸۲۲۰۱</span></div></div>
    <div class="epad"></div>
  </div></div>

  <div data-panel="chat">
    <div class="cg-body">
      <div class="date-sep">۲۴ اردیبهشت ۱۴۰۴</div>
      <div class="msg"><span class="av r s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
        <div class="mb"><div class="author" style="color:oklch(0.36 0.10 60)">مریم احمدی</div>
          <div class="bubble">با کارفرما تماس گرفتم؛ روی شروع فاز ۲ توافق اولیه شد.</div><div class="mt">۱۰:۱۲</div></div></div>
      <div class="evt call"><div class="eh">'.ic('phone',11).'گزارش تماس<span class="edir">ورودی</span></div>
        <div class="eb"><div class="et">تماس با آقای عابدی — هماهنگی شروع فاز ۲</div>
          <div class="em">'.ic('clock',10).'<span>۰۹:۵۰ · ۱۲ دقیقه</span><span>·</span><span>ثبت: مریم احمدی</span></div></div></div>
      <div class="evt task"><div class="eh">'.ic('tasks',11).'وظیفهٔ پیگیری</div>
        <div class="eb"><div class="et">آماده‌سازی پیش‌نویس قرارداد فاز ۲</div>
          <div class="em"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span><span>نیما کاظمی</span><span>·</span><span>سررسید ۲۸ اردیبهشت</span></div></div></div>
      <div class="msg mine"><span class="av r s28 g">ن.ک</span>
        <div class="mb"><div class="author">شما</div>
          <div class="bubble">عالیه. صورتجلسهٔ نشست را هم ثبت می‌کنم تا مصوبات مستند بماند.</div><div class="mt">۱۰:۳۰</div></div></div>
      <div class="evt meet mine"><div class="eh">'.ic('meetings',11).'صورتجلسه</div>
        <div class="eb"><div class="et">نشست هماهنگی شروع فاز ۲ — بانک ملت</div>
          <div class="em">'.ic('check',10).'<span>۳ مصوبه</span><span>·</span><span>۲۴ اردیبهشت · اتاق جلسه ۱</span></div></div></div>
    </div>
    <footer class="composer">
      <div class="comp-tools">
        <button title="ایموجی">'.ic('emoji',16).'</button>
        <button title="گزارش تماس" data-open="dr-callreport">'.ic('phone',16).'</button>
        <button title="وظیفه" data-open="dr-newtask2">'.ic('tasks',16).'</button>
        <button title="صورتجلسه" data-open="dr-crmmeeting">'.ic('meetings',16).'</button>
        <button title="فایل">'.ic('attach',16).'</button>
      </div>
      <div class="comp-row"><textarea rows="1" placeholder="پیام در گروه پرونده…"></textarea><button class="comp-send">'.ic('send',16).'</button></div>
    </footer>
  </div>

</div>
',
'drawers'=>'
<div class="drawer" id="dr-editcustomer"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ویرایش اطلاعات مشتری</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>نام مشتری</label><input value="بانک ملت"></div>
    <div class="fld"><label>نام تجاری</label><input value="بانک ملت"></div>
    <div class="fld"><label>شماره تماس</label><input value="۰۲۱-۸۸۲۲۱۱۴۰"></div>
    <div class="fld"><label>آدرس</label><input value="تهران، خیابان ولیعصر، برج ملت"></div>
    <div class="fld"><label>اعضای پرونده — تنها محل تغییر اعضا</label><div class="swrow">
      <span class="pill">نیما کاظمی ×</span><span class="pill">مریم احمدی ×</span><span class="pill">علی رحمانی ×</span><span class="chip add" data-open="dr-members">'.ic('plus',11).' عضو</span></div></div>
    <div class="fld"><label>توضیحات</label><textarea>کارفرمای راهبردی — پروژهٔ بازطراحی پورتال.</textarea></div>
    <div class="fld" style="border-bottom:none"><label>سابقهٔ تغییرات</label>
      <div class="actlog"><div><b>نیما کاظمی</b> برچسب «قرارداد فعال» را افزود · <span class="t">۲۰ اردی</span></div>
      <div><b>مریم احمدی</b> شمارهٔ تماس را به‌روز کرد · <span class="t">۱۲ اردی</span></div></div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ذخیرهٔ تغییرات</button></div>
</div></div>

<div class="drawer" id="dr-callreport"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ثبت گزارش تماس</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>نوع تماس</label><span class="seg" data-select><button class="on">ورودی</button><button>خروجی</button></span></div>
    <div class="fld"><label>تاریخ و ساعت</label><input value="۲۴ اردیبهشت ۱۴۰۴ — ۰۹:۵۰"></div>
    <div class="fld" style="border-bottom:none"><label>گزارش</label><textarea placeholder="شرح تماس…"></textarea></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ارسال گزارش</button></div>
</div></div>

<div class="drawer" id="dr-crmmeeting"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ثبت صورتجلسه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>تاریخ و ساعت</label><input placeholder="…"></div>
    <div class="fld"><label>مکان</label><input placeholder="محل جلسه…"></div>
    <div class="fld"><label>موضوع</label><input placeholder="موضوع جلسه…"></div>
    <div class="fld"><label>مشروح جلسه</label><textarea></textarea></div>
    <div class="fld" style="border-bottom:none"><label>مصوبات</label><button class="btn block sm">'.ic('plus',11).' افزودن مصوبه</button></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ایجاد صورتجلسه</button></div>
</div></div>

<div class="drawer" id="dr-newtask2"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>وظیفهٔ پیگیری</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>عنوان وظیفه</label><input placeholder="عنوان…"></div>
    <div class="fld"><label>مسئول</label><a data-open="dr-members"><input value="انتخاب فرد…" readonly style="cursor:pointer"></a></div>
    <div class="fld" style="border-bottom:none"><label>سررسید</label><a data-open="dr-daterange"><input value="انتخاب تاریخ…" readonly style="cursor:pointer"></a></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ایجاد وظیفه</button></div>
</div></div>

<div class="drawer" id="dr-opportunity"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><span class="dh-pre">نسخهٔ پیشرفته</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>عنوان فرصت فروش</label><input placeholder="نام فرصت…"></div>
    <div class="fld"><label>ارزش اسمی (تومان)</label><input placeholder="۰"></div>
    <div class="fld"><label>درصد احتمال موفقیت</label><input value="۶۰٪"></div>
    <div class="fld" style="border-bottom:none"><label>مسئول پیگیری</label><a data-open="dr-members"><input value="انتخاب فرد…" readonly style="cursor:pointer"></a></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت فرصت</button></div>
</div></div>

<div class="drawer" id="dr-findoc"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><span class="dh-pre">نسخهٔ پیشرفته</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>مبلغ سند (تومان)</label><input placeholder="۰"></div>
    <div class="fld"><label>تاریخ سند</label><input placeholder="…"></div>
    <div class="fld"><label>نوع سند</label><span class="seg" data-select><button class="on">دریافتی</button><button>پرداختی</button></span></div>
    <div class="fld"><label>ابزار</label><span class="seg" data-select><button class="on">نقد</button><button>چک</button><button>احتمالی</button></span></div>
    <div class="fld" style="border-bottom:none"><label>شرح سند</label><textarea></textarea></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ثبت سند</button></div>
</div></div>

<div class="drawer" id="dr-gfilter"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>فیلتر پیام‌های گروه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div class="fld" style="border-bottom:none"><label>نمایش</label><div class="swrow">
    <span class="chip on" data-toggle>همه</span><span class="chip" data-toggle>گزارش تماس</span><span class="chip" data-toggle>وظایف</span>
    <span class="chip" data-toggle>صورتجلسه</span><span class="chip" data-toggle>تصاویر</span><span class="chip" data-toggle>فایل‌ها</span></div></div></div>
  <div class="dfoot"><button class="btn primary" data-close>اعمال</button></div>
</div></div>

<div class="drawer" id="dr-groupset"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>تنظیمات گروه پرونده</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>نام گروه</label><input value="گروه پروندهٔ بانک ملت"></div>
    <div class="gset-row">'.ic('bell',15).'<span>اعلان تغییرات پرونده</span><span class="sw-t"></span></div>
    <div class="gset-row">'.ic('pin',15).'<span>پین کردن پرونده</span><span class="mono" style="margin-inline-start:auto;font-size:9px;color:var(--ink-3)">۲ از ۳</span></div>
    <a class="arow"><span class="i">'.ic('invite',17).'</span><div class="ax"><b>افزودن عضو جدید</b></div></a>
    <a class="arow danger"><span class="i">'.ic('archive',17).'</span><div class="ax"><b>حذف گروه (آرشیو پرونده)</b></div></a>
  </div>
</div></div>
',
];
