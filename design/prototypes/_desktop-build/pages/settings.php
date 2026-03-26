<?php
$P['settings'] = [
'title'=>'تنظیمات میزکار','label'=>'L.01 Workspace settings','active'=>'settings','search'=>'جستجو در تنظیمات…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow:hidden;background:var(--bg);min-width:0;display:grid;grid-template-rows:auto auto 1fr}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 11px}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h h1{margin:0;font-size:23px;font-weight:600;letter-spacing:-.01em}
.page-h .sub{font-family:var(--mono);font-size:11px;color:var(--ink-3);margin-top:5px}
.modtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);padding:0 24px;overflow-x:auto}
.modtab{padding:11px 14px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.cbody{overflow-y:auto;padding:0}
.swrap{max-width:760px;margin:0 auto;padding:22px 24px 60px}
.scard{border:1px solid var(--rule);background:var(--paper);margin-bottom:16px}
.scard h3{margin:0;font-size:13px;font-weight:600;padding:12px 16px;border-bottom:1px solid var(--rule-soft)}
.scard .sc-in{padding:15px 16px}
.fld{margin-bottom:14px}
.fld:last-child{margin-bottom:0}
.fld label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld input:focus{border-color:var(--ink);background:var(--paper)}
.fld .hint{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-top:6px}
.plan-card{display:flex;align-items:center;gap:14px;border:1px solid var(--rule);background:var(--paper-2);padding:13px 15px}
.plan-card .pc-ic{width:40px;height:40px;background:var(--accent-soft);color:var(--accent-ink);display:grid;place-items:center}
.plan-card .pc-nm{font-size:14px;font-weight:600}
.plan-card .pc-m{font-family:var(--mono);font-size:10px;color:var(--ink-3);margin-top:3px}
.plan-card .pc-tag{margin-inline-start:auto;font-family:var(--mono);font-size:10px;background:var(--accent);color:var(--paper);padding:3px 9px}
.storage{margin-top:12px}
.storage .st-bar{height:8px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;margin-top:7px}
.storage .st-bar i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.storage .st-x{display:flex;justify-content:space-between;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:6px}
.danger-row{display:flex;align-items:center;gap:12px;padding:13px 16px;border:1px solid color-mix(in oklch,var(--warn),transparent 60%);background:var(--warn-soft)}
.danger-row .dx{flex:1}
.danger-row .dx b{font-size:12.5px;color:var(--warn)}
.danger-row .dx span{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);display:block;margin-top:2px}
.cap-bar{display:flex;align-items:center;gap:12px;padding:11px 16px;background:var(--paper-2);border-bottom:1px solid var(--rule);font-size:12px}
.cap-bar .cb-t{flex:1;height:7px;background:var(--paper-sunk);border:1px solid var(--rule);position:relative;max-width:200px}
.cap-bar .cb-t i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--ok)}
.mtable .mh,.mtable .mr{display:grid;grid-template-columns:38px 1fr 140px 130px 110px 30px;gap:12px;align-items:center}
.mtable .mh{padding:9px 16px;background:var(--paper-2);border-bottom:1px solid var(--rule);font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase}
.mtable .mr{padding:11px 16px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.mtable .mr:last-child{border-bottom:none}
.mtable .av{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;font-weight:600;font-size:12px}
.mtable .mn{font-weight:600}
.mtable .mp{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.role-seg{display:inline-flex;border:1px solid var(--rule)}
.role-seg button{padding:5px 11px;font-size:11.5px;background:var(--paper);border:none;border-inline-start:1px solid var(--rule);color:var(--ink-3);cursor:pointer}
.role-seg button:first-child{border-inline-start:none}
.role-seg button.on{background:var(--ink);color:var(--paper)}
.pos-chip{font-family:var(--mono);font-size:9.5px;border:1px dashed var(--rule-strong);padding:3px 8px;color:var(--ink-3);cursor:pointer}
.pos-chip.set{border-style:solid;background:var(--paper-2);color:var(--ink-2)}
.mrm{width:28px;height:28px;border:1px solid transparent;background:transparent;cursor:pointer;color:var(--ink-3);display:grid;place-items:center}
.mrm:hover{color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 60%)}
.inv-row{display:grid;grid-template-columns:1fr auto;gap:12px;align-items:center;padding:12px 16px;border:1px solid var(--rule);background:var(--paper);margin-bottom:10px}
.inv-row .iv-t{font-size:13px;font-weight:600}
.inv-row .iv-m{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:3px}
.pend-row{display:grid;grid-template-columns:1fr auto auto;gap:8px;align-items:center;padding:10px 16px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.pend-row .pr-st{font-family:var(--mono);font-size:9px;background:var(--today);color:oklch(0.30 0.06 92);padding:1px 6px}
.rm-row{display:grid;grid-template-columns:1fr auto;gap:12px;align-items:center;padding:11px 16px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.rm-row:last-child{border-bottom:none}
.plan-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.plan-opt{border:1px solid var(--rule);background:var(--paper);padding:15px}
.plan-opt.cur{border-color:var(--ink);border-width:2px}
.plan-opt .po-nm{font-size:15px;font-weight:600}
.plan-opt .po-pr{font-family:var(--mono);font-size:20px;font-weight:600;margin:8px 0}
.plan-opt .po-pr small{font-size:11px;color:var(--ink-3)}
.plan-opt ul{margin:10px 0;padding-inline-start:16px;font-size:12px;color:var(--ink-2);line-height:1.95}
.pay-opt{display:flex;align-items:center;gap:11px;padding:12px 14px;border:1px solid var(--rule);margin-bottom:8px;cursor:pointer}
.pay-opt.on{border-color:var(--ink);background:var(--paper-2)}
.pay-opt .po-r{width:17px;height:17px;border-radius:50%;border:1.5px solid var(--rule-strong);flex:0 0 auto;position:relative}
.pay-opt.on .po-r{border-color:var(--accent)}
.pay-opt.on .po-r::after{content:"";position:absolute;inset:3.5px;border-radius:50%;background:var(--accent)}
.perm-row{display:flex;align-items:center;gap:12px;padding:11px 16px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.perm-row:last-child{border-bottom:none}
.perm-row .px{flex:1}
.perm-row .px b{font-weight:500}
.perm-row .px span{font-family:var(--mono);font-size:9px;color:var(--ink-3);display:block;margin-top:2px}
.perm-row .owner-only{font-family:var(--mono);font-size:8.5px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 5px}
.tgl{width:40px;height:23px;background:var(--rule-strong);border-radius:12px;position:relative;cursor:pointer;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:17px;height:17px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px;transition:inset-inline 120ms}
.tgl.on{background:var(--ok)}
.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.member-pick{font-family:var(--mono);font-size:10px;border:1px solid var(--rule);padding:4px 9px;color:var(--ink-2);cursor:pointer;background:var(--paper-2);white-space:nowrap}
.swap-grid{display:grid;grid-template-columns:1fr 28px 1fr;gap:10px;align-items:center;margin-bottom:12px}
.scope-row{display:flex;align-items:center;gap:9px;padding:7px 0;font-size:12.5px}
.scope-row .ck{width:16px;height:16px;border:1.5px solid var(--rule-strong);background:var(--paper);position:relative}
.scope-row.on .ck{background:var(--ink);border-color:var(--ink)}
.scope-row.on .ck::after{content:"";position:absolute;inset-inline-start:4.5px;top:1px;width:4px;height:8px;border:solid var(--paper);border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.dom-row{display:flex;border:1px solid var(--rule);background:var(--paper-2)}
.dom-row input{flex:1;border:none;background:transparent;padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.dom-suffix{display:flex;align-items:center;padding:0 11px;font-family:var(--mono);font-size:12px;color:var(--ink-3);background:var(--paper-sunk);border-inline-start:1px solid var(--rule)}
.dom-status{display:flex;align-items:center;gap:7px;font-family:var(--mono);font-size:10px;padding:8px 11px;background:var(--paper-2);border:1px solid var(--rule);margin-top:10px;color:var(--ink-2)}
.dom-status.ok{background:var(--ok-soft);border-color:transparent;color:oklch(0.42 0.10 150)}
.dom-status.warn{background:var(--warn-soft);border-color:transparent;color:var(--warn)}
.dom-intro{font-size:12px;color:var(--ink-2);line-height:1.8;margin-bottom:13px}
.dns-box{border:1px solid var(--rule);margin-top:12px}
.dns-box h5{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);padding:9px 12px;border-bottom:1px solid var(--rule-soft);background:var(--paper-2)}
.dns-rec{display:grid;grid-template-columns:58px 110px 1fr;gap:10px;padding:9px 12px;border-bottom:1px solid var(--rule-soft);font-family:var(--mono);font-size:10.5px;align-items:center}
.dns-rec:last-child{border-bottom:none}
.dns-rec .rt{background:var(--ink);color:var(--paper);text-align:center;padding:2px 0}
.dns-rec .rk{color:var(--ink-3)}
.dns-rec .rv{color:var(--ink);word-break:break-all}
.wl-up{display:flex;align-items:center;gap:12px}
.wl-ph{width:52px;height:52px;border:1px solid var(--rule);background:var(--paper-2);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.wl-ph.fav{width:36px;height:36px}
.wl-sw{display:flex;gap:9px;flex-wrap:wrap}
.wl-sw .swb{width:30px;height:30px;border:1px solid var(--rule);cursor:pointer}
.wl-sw .swb.on{outline:2px solid var(--ink);outline-offset:2px}
.wl-bg{height:104px;border:1px solid var(--rule);position:relative;display:grid;place-items:center}
.wl-bg .wl-bgb{position:absolute;inset-block-end:8px;inset-inline-end:8px}
.plan-note{display:flex;gap:8px;padding:10px 12px;background:var(--accent-soft);border:1px solid color-mix(in oklch,var(--accent),transparent 72%);font-size:11.5px;color:var(--accent-ink);line-height:1.7;margin-bottom:16px}
.plan-note svg{flex:0 0 auto;margin-top:2px}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>تنظیمات</span></div>
  <h1>تنظیمات میزکار</h1>
  <div class="sub">آژانس تجریش · فقط مالک و مدیران دسترسی دارند</div>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="general">عمومی</div>
  <div class="modtab" data-tab="domain">دامنه</div>
  <div class="modtab" data-tab="whitelabel">سفیدبرچسب</div>
  <div class="modtab" data-tab="members">اعضا</div>
  <div class="modtab" data-tab="invite">دعوت عضو جدید</div>
  <div class="modtab" data-tab="removed">اعضای حذف‌شده</div>
  <div class="modtab" data-tab="billing">مالی</div>
  <div class="modtab" data-tab="permissions">مجوزها</div>
</nav>
<div class="cbody" data-tabscope>

  <div data-panel="general" class="on"><div class="swrap">
    <div class="scard"><h3>اطلاعات کلی</h3><div class="sc-in">
      <div class="fld"><label>نام تیم / شرکت (میزکار)</label><input value="آژانس تجریش"></div>
      <div class="plan-card"><span class="pc-ic">'.ic('star',18).'</span>
        <div><div class="pc-nm">طرح پیشرفته — سالانه</div><div class="pc-m">۲۸۷ روز باقی‌مانده · تمدید خودکار</div></div>
        <span class="pc-tag">فعال</span></div>
      <div class="storage"><label style="font-family:var(--mono);font-size:10px;text-transform:uppercase;color:var(--ink-3)">فضای ذخیره‌سازی</label>
        <div class="st-bar"><i style="width:42%"></i></div>
        <div class="st-x"><span>۲۱ گیگابایت مصرف‌شده</span><span>از ۵۰ گیگابایت</span></div></div>
    </div></div>
    <div class="scard"><h3>انتقال مالکیت میزکار</h3><div class="sc-in">
      <div class="fld"><label>مالک جدید — باید از پیش مدیر باشد</label>
        <button class="btn" data-open="dr-transfer">'.ic('users',12).'انتخاب کاربر برای انتقال مالکیت</button></div>
    </div></div>
    <div class="danger-row">'.ic('archive',16).'
      <div class="dx"><b>حذف میزکار</b><span>فقط برای میزکارهای رایگان مجاز است — طرح پیشرفتهٔ فعلی غیرفعالش می‌کند</span></div>
      <button class="btn" disabled style="opacity:.5">حذف میزکار</button></div>
  </div></div>

  <div data-panel="domain"><div class="swrap">
    <div class="scard"><h3>زیردامنهٔ پلتفرم</h3><div class="sc-in">
      <div class="fld"><label>نشانی میزکار</label>
        <div class="dom-row"><input value="tajrish"><span class="dom-suffix">.mizito.ir</span></div>
        <div class="hint">میزکار شما از این نشانی در دسترس است؛ تغییر نشانی پیوندهای قبلی را غیرفعال می‌کند.</div></div>
      <div class="dom-status ok">'.ic('check',12).'فعال و امن — گواهی HTTPS صادر شده</div>
    </div></div>
    <div class="scard"><h3>دامنهٔ سفارشی <span class="owner-only">نسخهٔ پیشرفته</span></h3><div class="sc-in">
      <div class="dom-intro">دامنهٔ متعلق به سازمان خود را به میزکار وصل کنید. پس از ثبت دامنه، رکوردهای DNS زیر را در پنل مدیریت دامنه تنظیم کنید تا مالکیت تأیید و گواهی امن صادر شود.</div>
      <div class="fld"><label>دامنهٔ سفارشی</label>
        <div class="row-edit"><input value="office.tajrish.co"><button class="btn">'.ic('check',12).'ثبت دامنه</button></div></div>
      <div class="dom-status warn">'.ic('clock',12).'در انتظار تأیید DNS — رکوردها هنوز شناسایی نشده‌اند</div>
      <div class="dns-box">
        <h5>رکوردهای DNS موردنیاز</h5>
        <div class="dns-rec"><span class="rt">CNAME</span><span class="rk">office</span><span class="rv">cname.mizito.ir</span></div>
        <div class="dns-rec"><span class="rt">TXT</span><span class="rk">_mizito</span><span class="rv">verify=ws-1042-7f3a9c</span></div>
      </div>
      <div class="dom-status">'.ic('shield',12).'گواهی SSL — پس از تأیید DNS به‌صورت خودکار صادر می‌شود</div>
      <div style="margin-top:12px"><button class="btn">'.ic('restore',12).'بررسی مجدد DNS</button></div>
    </div></div>
  </div></div>

  <div data-panel="whitelabel"><div class="swrap">
    <div class="plan-note">'.ic('palette',13).'<span>عمق سفارشی‌سازی سفیدبرچسب وابسته به سطح پلن است؛ حذف نشان «قدرت‌گرفته از» تنها در پلن پیشرفته در دسترس است.</span></div>
    <div class="scard"><h3>هویت برند</h3><div class="sc-in">
      <div class="fld"><label>نام نمایشی اپلیکیشن</label><input value="میزکار تجریش"></div>
      <div class="fld"><label>لوگوی اپلیکیشن</label>
        <div class="wl-up"><span class="wl-ph">'.ic('image',18).'</span>
          <button class="btn">'.ic('image',12).'بارگذاری لوگو</button><button class="btn">حذف</button></div>
        <div class="hint">PNG یا SVG با پس‌زمینهٔ شفاف — حداکثر ۱ مگابایت.</div></div>
      <div class="fld" style="margin-bottom:0"><label>favicon</label>
        <div class="wl-up"><span class="wl-ph fav">'.ic('image',14).'</span>
          <button class="btn">'.ic('image',12).'بارگذاری favicon</button></div></div>
    </div></div>
    <div class="scard"><h3>رنگ و ظاهر</h3><div class="sc-in">
      <div class="fld"><label>رنگ اصلی برند</label>
        <div class="wl-sw">
          <span class="swb on" style="background:oklch(0.50 0.08 245)"></span>
          <span class="swb" style="background:oklch(0.45 0.10 165)"></span>
          <span class="swb" style="background:oklch(0.48 0.12 30)"></span>
          <span class="swb" style="background:oklch(0.30 0.04 270)"></span>
          <span class="swb" style="background:oklch(0.55 0.14 60)"></span>
          <span class="swb" style="background:var(--paper);display:grid;place-items:center;color:var(--ink-3)">'.ic('palette',13).'</span></div></div>
      <div class="fld" style="margin-bottom:0"><label>تصویر پس‌زمینهٔ صفحهٔ ورود</label>
        <div class="wl-bg" style="background:linear-gradient(135deg,oklch(0.86 0.05 240),oklch(0.80 0.06 260))">
          <button class="btn wl-bgb">'.ic('image',12).'تغییر تصویر</button></div></div>
    </div></div>
    <div class="scard"><h3>ایمیل و نشان</h3>
      <div class="sc-in"><div class="fld" style="margin-bottom:0"><label>نام فرستندهٔ ایمیل‌های خروجی</label>
        <input value="آژانس تجریش"><div class="hint">ایمیل‌های اعلان با این نام برای کاربران ارسال می‌شوند.</div></div></div>
      <div class="perm-row"><div class="px"><b>حذف نشان «قدرت‌گرفته از میزیتو»</b><span class="owner-only" style="display:inline-block;margin-top:3px">نسخهٔ پیشرفته</span></div><span class="tgl on" data-toggle></span></div>
    </div>
  </div></div>

  <div data-panel="members">
    <div class="cap-bar"><span>ظرفیت پلن:</span><span class="cb-t"><i style="width:60%"></i></span>
      <span style="font-family:var(--mono);font-size:10.5px;color:var(--ink-2)"><b>۹</b> کاربر فعال از <b>۱۵</b></span>
      <div style="margin-inline-start:auto;display:flex;align-items:center;gap:7px;border:1px solid var(--rule);background:var(--paper);padding:5px 9px">
        '.ic('search',12).'<input style="border:none;background:transparent;outline:none;font-size:11.5px;font-family:var(--sans);width:150px" placeholder="جستجوی عضو بر اساس سمت…"></div></div>
    <div class="mtable">
      <div class="mh"><span></span><span>عضو</span><span>سمت سازمانی</span><span>سطح دسترسی</span><span>موبایل</span><span></span></div>
      <div class="mr"><span class="av" style="background:var(--accent);color:#fff">ن.ک</span>
        <div><div class="mn">نیما کاظمی</div><div class="mp">مالک میزکار</div></div>
        <span><span class="pos-chip set">مدیر محصول</span></span>
        <span class="role-seg"><button>عضو</button><button class="on">مدیر</button></span>
        <span class="mp">۰۹۱۲۱۱۱۲۲۳۳</span><span></span></div>
      <div class="mr"><span class="av" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
        <div><div class="mn">مریم احمدی</div><div class="mp">عضو از فروردین ۱۴۰۳</div></div>
        <span><span class="pos-chip set">سرپرست پروژه</span></span>
        <span class="role-seg"><button>عضو</button><button class="on">مدیر</button></span>
        <span class="mp">۰۹۱۲۳۳۳۴۴۵۵</span><span><button class="mrm" data-open="dr-removemember">'.ic('trash',13).'</button></span></div>
      <div class="mr"><span class="av" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
        <div><div class="mn">علی رحمانی</div><div class="mp">عضو از خرداد ۱۴۰۳</div></div>
        <span><span class="pos-chip set">توسعهٔ بک‌اند</span></span>
        <span class="role-seg"><button class="on">عضو</button><button>مدیر</button></span>
        <span class="mp">۰۹۳۵۴۴۴۵۵۶۶</span><span><button class="mrm" data-open="dr-removemember">'.ic('trash',13).'</button></span></div>
      <div class="mr"><span class="av" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
        <div><div class="mn">سارا فروزان</div><div class="mp">عضو از مرداد ۱۴۰۳</div></div>
        <span><span class="pos-chip">+ افزودن سمت</span></span>
        <span class="role-seg"><button class="on">عضو</button><button>مدیر</button></span>
        <span class="mp">۰۹۱۹۶۶۶۷۷۸۸</span><span><button class="mrm" data-open="dr-removemember">'.ic('trash',13).'</button></span></div>
      <div class="mr"><span class="av" style="background:var(--paper-sunk);color:var(--ink-3)">ر.ی</span>
        <div><div class="mn">رضا یاوری</div><div class="mp">کاربر مهمان</div></div>
        <span><span class="pos-chip">+ افزودن سمت</span></span>
        <span class="role-seg"><button class="on">مهمان</button></span>
        <span class="mp">۰۹۳۷۸۸۸۹۹۰۰</span><span><button class="mrm" data-open="dr-removemember">'.ic('trash',13).'</button></span></div>
    </div>
  </div>

  <div data-panel="invite"><div class="swrap">
    <div class="inv-row"><div><div class="iv-t">دعوت کاربر عادی</div><div class="iv-m">عضوی که با شمارهٔ موبایل به میزکار افزوده می‌شود</div></div>
      <button class="btn primary" data-open="dr-invite">'.ic('invite',12).'دعوت با موبایل</button></div>
    <div class="inv-row"><div><div class="iv-t">دعوت کاربر مهمان <span class="perm-row" style="display:inline;padding:0"><span class="owner-only">نسخهٔ پیشرفته</span></span></div><div class="iv-m">دسترسی بسیار محدود — مثلاً نمی‌تواند گروه گفتگو بسازد</div></div>
      <button class="btn" data-open="dr-invite">'.ic('invite',12).'دعوت مهمان</button></div>
    <div class="scard" style="margin-top:6px"><h3>کاربران در حال دعوت <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3);font-weight:400">۲ دعوت معلق</span></h3>
      <div class="pend-row"><div><b style="font-weight:600">۰۹۱۲۴۴۴۵۵۶۶</b> <span class="pr-st">در انتظار تأیید</span></div>
        <button class="btn sm">ارسال مجدد</button><button class="btn sm">لغو درخواست</button></div>
      <div class="pend-row" style="border-bottom:none"><div><b style="font-weight:600">۰۹۳۵۷۷۷۸۸۹۹</b> <span class="pr-st">در انتظار تأیید</span></div>
        <button class="btn sm">ارسال مجدد</button><button class="btn sm">لغو درخواست</button></div></div>
  </div></div>

  <div data-panel="removed"><div class="swrap">
    <div class="scard"><h3>اعضای حذف‌شده <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3);font-weight:400">مستندات آنان حفظ شده است</span></h3>
      <div class="rm-row"><div><b style="font-weight:600">حسین مرادی</b> <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">— ۰۹۱۲۵۵۵۶۶۷۷</span></div>
        <button class="btn sm">'.ic('restore',11).'بازگشت مجدد</button></div>
      <div class="rm-row"><div><b style="font-weight:600">زهرا کریمی</b> <span style="font-family:var(--mono);font-size:10px;color:var(--ink-3)">— ۰۹۱۹۸۸۸۹۹۰۰</span></div>
        <button class="btn sm">'.ic('restore',11).'بازگشت مجدد</button></div>
    </div>
  </div></div>

  <div data-panel="billing"><div class="swrap">
    <div class="scard"><h3>طرح فعلی</h3><div class="sc-in">
      <div class="plan-card"><span class="pc-ic">'.ic('star',18).'</span>
        <div><div class="pc-nm">طرح پیشرفته — سالانه</div><div class="pc-m">۲۸۷ روز باقی‌مانده · تا ۱۲ اسفند ۱۴۰۴</div></div>
        <span class="pc-tag">فعال</span></div></div></div>
    <div class="scard"><h3>طرح‌های قابل ارتقا</h3><div class="sc-in">
      <div class="plan-grid">
        <div class="plan-opt cur"><div class="po-nm">پایه</div><div class="po-pr">۰ <small>تومان</small></div>
          <ul><li>۵ کاربر · ۵ گیگابایت</li><li>ماژول‌های اصلی</li></ul>
          <button class="btn" disabled style="width:100%;justify-content:center;opacity:.5">طرح فعلی شما نیست</button></div>
        <div class="plan-opt"><div class="po-nm">پیشرفته</div><div class="po-pr">۲٬۴۰۰٬۰۰۰ <small>تومان / سال</small></div>
          <ul><li>۱۵ کاربر · ۵۰ گیگابایت</li><li>گانت، دبیرخانه، CRM پیشرفته، مانیتورینگ</li></ul>
          <button class="btn primary" style="width:100%;justify-content:center" data-open="dr-invoice">ارتقا به این طرح</button></div>
      </div></div></div>
  </div></div>

  <div data-panel="permissions"><div class="swrap">
    <div class="scard"><h3>دسترسی‌های ماژول</h3>
      <div class="perm-row"><div class="px"><b>امکانات پیشرفتهٔ گفتگو</b><span>نظرسنجی، کانال، پیام صوتی</span></div><span class="tgl on" data-toggle></span></div>
      <div class="perm-row"><div class="px"><b>منوی پروندهٔ مشتریان</b><span>دسترسی به ماژول CRM</span></div><span class="member-pick" data-open="dr-permpick">۶ عضو</span></div>
      <div class="perm-row"><div class="px"><b>مانیتورینگ</b><span>افزودن منوی مانیتورینگ برای کاربران منتخب</span></div><span class="member-pick" data-open="dr-permpick">۳ عضو</span></div>
      <div class="perm-row"><div class="px"><b>مشاهدهٔ کارتابل وظایف همکاران</b></div><span class="member-pick" data-open="dr-permpick">مدیران</span></div>
      <div class="perm-row" style="border-bottom:none"><div class="px"><b>دبیرخانه</b><span>ثبت شمارهٔ نامهٔ وارده/صادره</span></div><span class="member-pick" data-open="dr-permpick">۲ عضو</span></div>
    </div>
    <div class="scard"><h3>مجوزهای فروش و مالی <span style="font-family:var(--mono);font-size:9px;color:var(--accent-ink);font-weight:400">نسخهٔ پیشرفته</span></h3>
      <div class="perm-row"><div class="px"><b>ایجاد پروندهٔ مشتری جدید</b></div><span class="member-pick" data-open="dr-permpick">۴ عضو</span></div>
      <div class="perm-row"><div class="px"><b>ثبت فرصت فروش</b></div><span class="member-pick" data-open="dr-permpick">۳ عضو</span></div>
      <div class="perm-row"><div class="px"><b>ثبت سند مالی</b></div><span class="member-pick" data-open="dr-permpick">۲ عضو</span></div>
      <div class="perm-row"><div class="px"><b>مانیتورینگ فرصت‌های فروش</b></div><span class="tgl on" data-toggle></span></div>
      <div class="perm-row" style="border-bottom:none"><div class="px"><b>مانیتورینگ اسناد مالی</b></div><span class="tgl" data-toggle></span></div>
    </div>
    <div class="scard"><h3>کاربر مهمان</h3>
      <div class="perm-row"><div class="px"><b>فعال‌سازی قابلیت کاربر مهمان</b></div><span class="tgl on" data-toggle></span></div>
      <div class="perm-row" style="border-bottom:none"><div class="px"><b>اعضایی که مهمان‌ها به آنان دسترسی دارند</b></div><span class="member-pick" data-open="dr-permpick">۵ عضو</span></div>
    </div>
    <div class="scard"><h3>کنترل‌های مالک <span class="owner-only">مخصوص مالک</span></h3>
      <div class="perm-row"><div class="px"><b>اصلاح دسترسی پروندهٔ مشتریان</b></div><button class="btn sm">باز کردن</button></div>
      <div class="perm-row" style="border-bottom:none"><div class="px"><b>اصلاح دسترسی به پروژه‌ها</b></div><button class="btn sm">باز کردن</button></div>
    </div>
    <div class="scard"><h3>جابجایی کاربر <span class="owner-only">مخصوص مالک</span></h3><div class="sc-in">
      <div style="font-size:12px;color:var(--ink-2);line-height:1.7;margin-bottom:12px">جایگزینی یک کاربر با کاربر دیگر در حوزه‌های انتخابی — برای فرایند خروج/تحویل کار.</div>
      <div class="swap-grid">
        <button class="member-pick" data-open="dr-permpick" style="text-align:center;padding:9px">کاربر مبدأ</button>
        '.ic('back',16).'
        <button class="member-pick" data-open="dr-permpick" style="text-align:center;padding:9px">کاربر مقصد</button></div>
      <div class="scope-row on" data-toggle><span class="ck"></span>وظایف و پروژه‌ها</div>
      <div class="scope-row on" data-toggle><span class="ck"></span>گروه‌های گفتگو</div>
      <div class="scope-row" data-toggle><span class="ck"></span>پرونده‌های مشتری</div>
      <div style="font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:8px">دسترسی فقط‌مشاهدهٔ گانت و فقط‌مانیتورینگ پروژه منتقل نمی‌شوند.</div>
      <button class="btn primary" style="margin-top:12px">انجام جابجایی</button></div></div>
  </div></div>

</div>',
'drawers'=>'
<div class="overlay" id="dr-transfer"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>انتقال مالکیت میزکار</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div style="padding:13px 18px;font-size:12px;color:var(--ink-2);line-height:1.8">مالک جدید باید از پیش <b>مدیر</b> میزکار باشد. پس از انتقال، شما به سطح مدیر تغییر می‌کنید.</div>
    <div class="perm-row" data-close><div class="px"><b>مریم احمدی</b><span>مدیر · سرپرست پروژه</span></div>'.ic('caret',14).'</div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>انتقال مالکیت</button></div>
</div></div>

<div class="overlay" id="dr-invite"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>دعوت عضو جدید</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="sc-in"><div class="fld"><label>نوع کاربر</label>
      <div class="role-seg" data-select><button class="seg-btn on">کاربر عادی</button><button class="seg-btn">کاربر مهمان</button></div></div>
    <div class="fld" style="margin-bottom:0"><label>شمارهٔ موبایل</label><input placeholder="۰۹…"><div class="hint">لینک دعوت با پیامک ارسال می‌شود</div></div></div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ارسال دعوت</button></div>
</div></div>

<div class="overlay" id="dr-removemember"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:360px">
  <div class="ov-h"><h3>حذف عضو از میزکار</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div style="padding:16px 18px;font-size:12.5px;color:var(--ink-2);line-height:1.8">
    دسترسی این عضو حذف می‌شود اما <b>همهٔ مشارکت‌ها و مستندات او در میزکار باقی می‌ماند</b>. می‌توانید بعداً او را بازگردانید.</div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn" data-close style="color:var(--warn);border-color:color-mix(in oklch,var(--warn),transparent 55%)">حذف عضو</button></div>
</div></div>

<div class="overlay" id="dr-invoice"><div class="ov-scrim" data-close></div><div class="ov-card">
  <div class="ov-h"><span class="ov-pre">مرحلهٔ ۱ از ۲ — صدور فاکتور</span><h3 style="flex:1">فاکتور ارتقا</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="sc-in">
      <div class="plan-card" style="margin-bottom:14px"><span class="pc-ic">'.ic('star',18).'</span>
        <div><div class="pc-nm">ارتقا به طرح پیشرفته</div><div class="pc-m">با کسر اعتبار باقی‌ماندهٔ طرح فعلی</div></div>
        <span style="font-family:var(--mono);font-size:16px;font-weight:600">۲٬۱۸۰٬۰۰۰</span></div>
      <div class="fld"><label>روش پرداخت</label>
        <div class="pay-opt on"><span class="po-r"></span><div><div style="font-size:12.5px;font-weight:500">پرداخت آنلاین</div><div style="font-family:var(--mono);font-size:9.5px;color:var(--ink-3)">فعال‌سازی فوری پس از پرداخت</div></div></div>
        <div class="pay-opt"><span class="po-r"></span><div><div style="font-size:12.5px;font-weight:500">کارت‌به‌کارت</div><div style="font-family:var(--mono);font-size:9.5px;color:var(--ink-3)">آپلود فیش — تأیید توسط تیم مالی</div></div></div></div>
    </div>
  </div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ادامهٔ پرداخت</button></div>
</div></div>

<div class="overlay" id="dr-permpick"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:360px">
  <div class="ov-h"><h3>انتخاب اعضا</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body">
    <div class="scope-row on" data-toggle style="padding:10px 18px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span>نیما کاظمی</div>
    <div class="scope-row on" data-toggle style="padding:10px 18px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span>مریم احمدی</div>
    <div class="scope-row" data-toggle style="padding:10px 18px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span>علی رحمانی</div>
    <div class="scope-row on" data-toggle style="padding:10px 18px;border-bottom:1px solid var(--rule-soft)"><span class="ck"></span>سارا فروزان</div>
    <div class="scope-row" data-toggle style="padding:10px 18px"><span class="ck"></span>رضا یاوری</div>
  </div>
  <div class="ov-foot"><button class="btn primary" data-close>اعمال</button></div>
</div></div>
',
];
