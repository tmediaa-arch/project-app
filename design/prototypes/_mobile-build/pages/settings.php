<?php
$P['settings'] = [
'title'=>'تنظیمات میزکار','label'=>'L.01 Workspace settings','active'=>'settings',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:20px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:4px}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:10px}
.modtab{padding:9px 12px;font-size:12px;color:var(--ink-2);border-bottom:2px solid transparent;white-space:nowrap;flex:0 0 auto}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.scard{margin:12px 14px;border:1px solid var(--rule);background:var(--paper)}
.scard h3{font-size:12.5px;font-weight:600;padding:10px 12px;border-bottom:1px solid var(--rule-soft)}
.scard .sci{padding:12px}
.fld{margin-bottom:13px}.fld:last-child{margin-bottom:0}
.fld label{display:block;font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);margin-bottom:6px}
.fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px;font-size:13px;outline:none;font-family:var(--sans)}
.fld .hint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:5px}
.plan-card{display:flex;align-items:center;gap:11px;border:1px solid var(--rule);background:var(--paper-2);padding:11px 12px}
.plan-card .pci{width:36px;height:36px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center;flex:0 0 auto}
.plan-card .pcn{font-size:13px;font-weight:600}
.plan-card .pcm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.plan-card .pct{margin-inline-start:auto;font-family:var(--mono);font-size:9px;background:var(--accent);color:#fff;padding:2px 7px}
.stbar{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;margin-top:7px}
.stbar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.stx{display:flex;justify-content:space-between;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:6px}
.danger-row{margin:12px 14px;display:flex;align-items:center;gap:10px;padding:12px;border:1px solid color-mix(in oklch,var(--warn),transparent 60%);background:var(--warn-soft)}
.danger-row .dx{flex:1}
.danger-row .dx b{font-size:12px;color:var(--warn)}
.danger-row .dx span{font-family:var(--mono);font-size:9px;color:var(--ink-3);display:block;margin-top:2px}
.mrow{display:flex;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper);align-items:center}
.mrow .mx{flex:1;min-width:0}
.mrow .mn{font-size:13px;font-weight:600}
.mrow .mm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.mrow .mtags{display:flex;gap:5px;margin-top:6px;flex-wrap:wrap}
.rseg{display:inline-flex;border:1px solid var(--rule)}
.rseg button{padding:5px 10px;font-size:10.5px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-3)}
.rseg button:first-child{border-inline-start:none}
.rseg button.on{background:var(--ink);color:var(--paper)}
.poschip{font-family:var(--mono);font-size:8.5px;border:1px dashed var(--rule-strong);padding:2px 7px;color:var(--ink-3)}
.poschip.set{border-style:solid;background:var(--paper-2);color:var(--ink-2)}
.cap{display:flex;align-items:center;gap:10px;padding:10px 14px;background:var(--paper-2);border-bottom:1px solid var(--rule);font-size:11.5px}
.cap .ct{flex:1;height:7px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative}
.cap .ct i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--ok)}
.pend{display:flex;align-items:center;gap:8px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper);font-size:12px}
.pend .pst{font-family:var(--mono);font-size:8.5px;background:var(--today);color:oklch(0.30 0.06 92);padding:1px 6px}
.rmrow{display:flex;align-items:center;gap:10px;padding:11px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper);font-size:12.5px}
.rmrow .rx{flex:1}
.rmrow .rm2{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.plan-opt{margin:12px 14px;border:1px solid var(--rule);background:var(--paper);padding:13px}
.plan-opt.cur{border-color:var(--ink);border-width:2px}
.plan-opt .pon{font-size:14px;font-weight:600}
.plan-opt .pop{font-family:var(--mono);font-size:18px;font-weight:600;margin:7px 0}
.plan-opt .pop small{font-size:10px;color:var(--ink-3)}
.plan-opt ul{margin:9px 0;padding-inline-start:16px;font-size:11.5px;color:var(--ink-2);line-height:1.9}
.perm{display:flex;align-items:center;gap:11px;padding:12px 14px;border-bottom:1px solid var(--rule-soft);background:var(--paper);font-size:12.5px}
.perm:last-child{border-bottom:none}
.perm .px{flex:1}
.perm .px b{font-weight:500}
.perm .px span{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);display:block;margin-top:2px}
.tgl{width:42px;height:24px;background:var(--rule-strong);border-radius:12px;position:relative;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:18px;height:18px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}
.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.mpick{font-family:var(--mono);font-size:9.5px;border:1px solid var(--rule);background:var(--paper-2);padding:5px 9px;color:var(--ink-2);white-space:nowrap}
.owner-tag{font-family:var(--mono);font-size:8px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 5px}
.scoperow{display:flex;align-items:center;gap:9px;padding:9px 0;font-size:12.5px}
.scoperow .ck{width:18px;height:18px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative;flex:0 0 auto}
.scoperow.on .ck{background:var(--ink);border-color:var(--ink)}
.scoperow.on .ck::after{content:"";position:absolute;inset-inline-start:5px;top:1px;width:4.5px;height:9px;border:solid var(--paper);border-width:0 1.6px 1.6px 0;transform:rotate(45deg)}
',
'screen'=>'
<div class="page-h">
  <h1>تنظیمات میزکار</h1>
  <div class="sub">آژانس تجریش · فقط مالک و مدیران</div>
  <div class="modtabs" data-tabset>
    <div class="modtab on" data-tab="general">عمومی</div>
    <div class="modtab" data-tab="members">اعضا</div>
    <div class="modtab" data-tab="invite">دعوت</div>
    <div class="modtab" data-tab="removed">حذف‌شده‌ها</div>
    <div class="modtab" data-tab="billing">مالی</div>
    <div class="modtab" data-tab="permissions">مجوزها</div>
  </div>
</div>
<div data-tabscope>

  <div data-panel="general" class="on">
    <div class="scard"><h3>اطلاعات کلی</h3><div class="sci">
      <div class="fld"><label>نام تیم / شرکت (میزکار)</label><input value="آژانس تجریش"></div>
      <div class="fld"><label>طرح فعلی</label>
        <div class="plan-card"><span class="pci">'.ic('star',16).'</span><div><div class="pcn">طرح پیشرفته — سالانه</div><div class="pcm">۲۸۷ روز باقی‌مانده</div></div><span class="pct">فعال</span></div></div>
      <div class="fld" style="margin-bottom:0"><label>فضای ذخیره‌سازی</label>
        <div class="stbar"><i style="width:42%"></i></div><div class="stx"><span>۲۱ گیگابایت مصرف</span><span>از ۵۰ گیگابایت</span></div></div>
    </div></div>
    <div class="scard"><h3>انتقال مالکیت</h3><div class="sci">
      <button class="btn block" data-open="dr-transfer">'.ic('users',12).' انتخاب کاربر برای انتقال مالکیت</button>
      <div class="hint" style="margin-top:7px;font-family:var(--mono);font-size:9px;color:var(--ink-4)">مالک جدید باید از پیش مدیر باشد.</div></div></div>
    <div class="danger-row">'.ic('archive',15).'<div class="dx"><b>حذف میزکار</b><span>فقط برای میزکارهای رایگان مجاز است</span></div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="members">
    <div class="cap"><span>ظرفیت:</span><span class="ct"><i style="width:60%"></i></span><span class="mono" style="font-size:10px"><b>۹</b> از <b>۱۵</b></span></div>
    <div class="mrow"><span class="av r s40" style="background:var(--accent);color:#fff">ن.ک</span>
      <div class="mx"><div class="mn">نیما کاظمی</div><div class="mm">مالک · ۰۹۱۲۱۱۱۲۲۳۳</div>
        <div class="mtags"><span class="poschip set">مدیر محصول</span><span class="rseg"><button>عضو</button><button class="on">مدیر</button></span></div></div></div>
    <div class="mrow"><span class="av r s40" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
      <div class="mx"><div class="mn">مریم احمدی</div><div class="mm">۰۹۱۲۳۳۳۴۴۵۵</div>
        <div class="mtags"><span class="poschip set">سرپرست پروژه</span><span class="rseg"><button>عضو</button><button class="on">مدیر</button></span></div></div>
      <button class="bicon sm" data-open="dr-removemember">'.ic('trash',13).'</button></div>
    <div class="mrow"><span class="av r s40" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
      <div class="mx"><div class="mn">علی رحمانی</div><div class="mm">۰۹۳۵۴۴۴۵۵۶۶</div>
        <div class="mtags"><span class="poschip set">توسعهٔ بک‌اند</span><span class="rseg"><button class="on">عضو</button><button>مدیر</button></span></div></div>
      <button class="bicon sm" data-open="dr-removemember">'.ic('trash',13).'</button></div>
    <div class="mrow"><span class="av r s40" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
      <div class="mx"><div class="mn">سارا فروزان</div><div class="mm">۰۹۱۹۶۶۶۷۷۸۸</div>
        <div class="mtags"><span class="poschip">+ سمت</span><span class="rseg"><button class="on">عضو</button><button>مدیر</button></span></div></div>
      <button class="bicon sm" data-open="dr-removemember">'.ic('trash',13).'</button></div>
    <div class="epad"></div>
  </div>

  <div data-panel="invite">
    <div class="scard"><h3>دعوت کاربر جدید</h3><div class="sci">
      <button class="btn primary block" data-open="dr-invite">'.ic('invite',12).' دعوت کاربر عادی</button>
      <button class="btn block" data-open="dr-invite" style="margin-top:8px">'.ic('invite',12).' دعوت کاربر مهمان <span class="owner-tag" style="margin-inline-start:4px">پیشرفته</span></button>
    </div></div>
    <div class="sl">کاربران در حال دعوت<span class="c">۲ معلق</span></div>
    <div class="pend"><b style="font-weight:600;flex:1">۰۹۱۲۴۴۴۵۵۶۶</b><span class="pst">در انتظار</span><button class="btn sm">ارسال مجدد</button><button class="bicon sm">'.ic('close',12).'</button></div>
    <div class="pend"><b style="font-weight:600;flex:1">۰۹۳۵۷۷۷۸۸۹۹</b><span class="pst">در انتظار</span><button class="btn sm">ارسال مجدد</button><button class="bicon sm">'.ic('close',12).'</button></div>
    <div class="epad"></div>
  </div>

  <div data-panel="removed">
    <div class="sl">اعضای حذف‌شده · مستندات حفظ شده</div>
    <div class="rmrow"><div class="rx"><b style="font-weight:600">حسین مرادی</b><div class="rm2">۰۹۱۲۵۵۵۶۶۷۷</div></div><button class="btn sm">'.ic('back',11).' بازگشت</button></div>
    <div class="rmrow"><div class="rx"><b style="font-weight:600">زهرا کریمی</b><div class="rm2">۰۹۱۹۸۸۸۹۹۰۰</div></div><button class="btn sm">'.ic('back',11).' بازگشت</button></div>
    <div class="epad"></div>
  </div>

  <div data-panel="billing">
    <div class="scard"><h3>طرح فعلی</h3><div class="sci">
      <div class="plan-card"><span class="pci">'.ic('star',16).'</span><div><div class="pcn">طرح پیشرفته — سالانه</div><div class="pcm">تا ۱۲ اسفند ۱۴۰۴</div></div><span class="pct">فعال</span></div></div></div>
    <div class="sl">طرح‌های قابل ارتقا</div>
    <div class="plan-opt cur"><div class="pon">پایه</div><div class="pop">۰ <small>تومان</small></div>
      <ul><li>۵ کاربر · ۵ گیگابایت</li><li>ماژول‌های اصلی</li></ul></div>
    <div class="plan-opt"><div class="pon">پیشرفته</div><div class="pop">۲٬۴۰۰٬۰۰۰ <small>تومان / سال</small></div>
      <ul><li>۱۵ کاربر · ۵۰ گیگابایت</li><li>گانت، دبیرخانه، CRM پیشرفته، مانیتورینگ</li></ul>
      <button class="btn primary block" data-open="dr-invoice">ارتقا به این طرح</button></div>
    <div class="epad"></div>
  </div>

  <div data-panel="permissions">
    <div class="sl">دسترسی‌های ماژول</div>
    <div class="perm"><div class="px"><b>امکانات پیشرفتهٔ گفتگو</b><span>نظرسنجی، کانال، پیام صوتی</span></div><span class="tgl on" data-toggle></span></div>
    <div class="perm"><div class="px"><b>منوی پروندهٔ مشتریان</b></div><span class="mpick" data-open="dr-permpick">۶ عضو</span></div>
    <div class="perm"><div class="px"><b>مانیتورینگ</b><span>افزودن منوی مانیتورینگ</span></div><span class="mpick" data-open="dr-permpick">۳ عضو</span></div>
    <div class="perm"><div class="px"><b>مشاهدهٔ کارتابل همکاران</b></div><span class="mpick" data-open="dr-permpick">مدیران</span></div>
    <div class="perm"><div class="px"><b>دبیرخانه</b><span>ثبت شمارهٔ نامه</span></div><span class="mpick" data-open="dr-permpick">۲ عضو</span></div>
    <div class="sl">فروش و مالی <span class="c">نسخهٔ پیشرفته</span></div>
    <div class="perm"><div class="px"><b>ایجاد پروندهٔ مشتری</b></div><span class="mpick" data-open="dr-permpick">۴ عضو</span></div>
    <div class="perm"><div class="px"><b>ثبت فرصت فروش</b></div><span class="mpick" data-open="dr-permpick">۳ عضو</span></div>
    <div class="perm"><div class="px"><b>ثبت سند مالی</b></div><span class="mpick" data-open="dr-permpick">۲ عضو</span></div>
    <div class="perm"><div class="px"><b>مانیتورینگ فرصت‌های فروش</b></div><span class="tgl on" data-toggle></span></div>
    <div class="perm"><div class="px"><b>مانیتورینگ اسناد مالی</b></div><span class="tgl" data-toggle></span></div>
    <div class="sl">کاربر مهمان</div>
    <div class="perm"><div class="px"><b>فعال‌سازی کاربر مهمان</b></div><span class="tgl on" data-toggle></span></div>
    <div class="sl">کنترل‌های مالک <span class="c">مخصوص مالک</span></div>
    <a class="arow"><span class="i">'.ic('crm',17).'</span><div class="ax"><b>اصلاح دسترسی پرونده مشتریان</b></div>'.ic('back',13).'</a>
    <a class="arow"><span class="i">'.ic('projects',17).'</span><div class="ax"><b>اصلاح دسترسی به پروژه‌ها</b></div>'.ic('back',13).'</a>
    <a class="arow" data-open="dr-userswap"><span class="i">'.ic('reassign',17).'</span><div class="ax"><b>جابجایی کاربر</b><span>جایگزینی کاربر در حوزه‌های انتخابی</span></div>'.ic('back',13).'</a>
    <div class="epad"></div>
  </div>

</div>
',
'drawers'=>'
<div class="drawer" id="dr-transfer"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>انتقال مالکیت میزکار</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div style="padding:13px 14px;font-size:12px;color:var(--ink-2);line-height:1.8">مالک جدید باید از پیش <b>مدیر</b> باشد. پس از انتقال، شما به سطح مدیر تغییر می‌کنید.</div>
    <a class="arow"><span class="av r s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div class="ax"><b>مریم احمدی</b><span>مدیر · سرپرست پروژه</span></div></a>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>انتقال مالکیت</button></div>
</div></div>

<div class="drawer" id="dr-invite"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>دعوت عضو جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:1px solid var(--rule-soft)"><label>نوع کاربر</label>
      <span class="seg" data-select><button class="on">کاربر عادی</button><button>کاربر مهمان</button></span></div>
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:none"><label>شمارهٔ موبایل</label><input placeholder="۰۹…">
      <div class="hint" style="font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px">لینک دعوت با پیامک ارسال می‌شود</div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ارسال دعوت</button></div>
</div></div>

<div class="drawer" id="dr-removemember"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>حذف عضو</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody"><div style="padding:15px 14px;font-size:12.5px;color:var(--ink-2);line-height:1.8">دسترسی این عضو حذف می‌شود اما <b>همهٔ مشارکت‌ها و مستندات او باقی می‌ماند</b>. می‌توانید بعداً او را بازگردانید.</div></div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn" data-close style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">حذف عضو</button></div>
</div></div>

<div class="drawer" id="dr-invoice"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><span class="dh-pre">مرحلهٔ ۱ از ۲ — فاکتور</span><div class="tb-sp"></div><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="plan-card" style="margin:12px 14px"><span class="pci">'.ic('star',16).'</span><div><div class="pcn">ارتقا به طرح پیشرفته</div><div class="pcm">با کسر اعتبار باقی‌مانده</div></div><span style="margin-inline-start:auto;font-family:var(--mono);font-size:14px;font-weight:600">۲٬۱۸۰٬۰۰۰</span></div>
    <div class="fld" style="padding:0 14px;margin:0"><label>روش پرداخت</label></div>
    <div data-select>
      <a class="opt-row on"><span class="ock"></span>'.ic('money',15).'<span class="ox"><b style="font-weight:500">پرداخت آنلاین</b> — فعال‌سازی فوری</span></a>
      <a class="opt-row"><span class="ock"></span>'.ic('attach',15).'<span class="ox"><b style="font-weight:500">کارت‌به‌کارت</b> — آپلود فیش، تأیید تیم مالی</span></a>
    </div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ادامهٔ پرداخت</button></div>
</div></div>

<div class="drawer" id="dr-permpick"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>انتخاب اعضا</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="ctx-row on" data-toggle style="padding:11px 14px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span><span class="cl">نیما کاظمی</span></div>
    <div class="ctx-row on" data-toggle style="padding:11px 14px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span><span class="cl">مریم احمدی</span></div>
    <div class="ctx-row" data-toggle style="padding:11px 14px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span><span class="cl">علی رحمانی</span></div>
    <div class="ctx-row on" data-toggle style="padding:11px 14px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span><span class="cl">سارا فروزان</span></div>
    <div class="ctx-row" data-toggle style="padding:11px 14px"><span class="ck"></span><span class="cl">رضا یاوری</span></div>
  </div>
  <div class="dfoot"><button class="btn primary" data-close>اعمال</button></div>
</div></div>

<div class="drawer" id="dr-userswap"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>جابجایی کاربر</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:1px solid var(--rule-soft)"><label>کاربر مبدأ</label><a data-open="dr-permpick"><input value="انتخاب کاربر…" readonly style="cursor:pointer"></a></div>
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:1px solid var(--rule-soft)"><label>کاربر مقصد</label><a data-open="dr-permpick"><input value="انتخاب کاربر…" readonly style="cursor:pointer"></a></div>
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:none"><label>حوزه‌های جابجایی</label>
      <div class="scoperow on" data-toggle><span class="ck"></span>وظایف و پروژه‌ها</div>
      <div class="scoperow on" data-toggle><span class="ck"></span>گروه‌های گفتگو</div>
      <div class="scoperow" data-toggle><span class="ck"></span>پرونده‌های مشتری</div>
      <div class="hint" style="font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px">دسترسی فقط‌مشاهدهٔ گانت و فقط‌مانیتورینگ منتقل نمی‌شوند.</div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>انجام جابجایی</button></div>
</div></div>
',
];
