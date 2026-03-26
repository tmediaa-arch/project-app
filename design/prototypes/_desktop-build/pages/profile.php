<?php
$P['profile'] = [
'title'=>'تنظیمات پروفایل','label'=>'L.02 Profile settings','active'=>'settings','search'=>'جستجو در تنظیمات…',
'cols'=>'220px 1fr',
'css'=>'
.main{overflow:hidden;background:var(--bg);min-width:0;display:grid;grid-template-rows:auto auto 1fr}
.page-h{background:var(--paper);border-bottom:1px solid var(--rule);padding:13px 24px 11px}
.page-h .crumb{font-family:var(--mono);font-size:10px;color:var(--ink-3);text-transform:uppercase;letter-spacing:.05em;display:flex;gap:7px;margin-bottom:7px}
.page-h .crumb .sep{color:var(--ink-4)}
.page-h h1{margin:0;font-size:23px;font-weight:600;letter-spacing:-.01em}
.modtabs{display:flex;background:var(--paper);border-bottom:1px solid var(--rule);padding:0 24px}
.modtab{padding:11px 14px;font-size:12.5px;color:var(--ink-2);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px}
.modtab:hover{color:var(--ink)}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.cbody{overflow-y:auto}
.swrap{max-width:680px;margin:0 auto;padding:22px 24px 60px}
.prof-top{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:18px}
.ptile{flex:1;min-width:180px;border:1px solid var(--rule);background:var(--paper);padding:13px 15px;display:flex;align-items:center;gap:11px}
.ptile .pt-ic{width:34px;height:34px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-2);flex:0 0 auto}
.ptile .pt-t b{font-size:12.5px;font-weight:600;display:block}
.ptile .pt-t span{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.scard{border:1px solid var(--rule);background:var(--paper);margin-bottom:16px}
.scard h3{margin:0;font-size:13px;font-weight:600;padding:12px 16px;border-bottom:1px solid var(--rule-soft)}
.scard .sc-in{padding:15px 16px}
.fld{margin-bottom:14px}
.fld:last-child{margin-bottom:0}
.fld label{display:block;font-family:var(--mono);font-size:10px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:7px}
.fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 11px;font-family:var(--sans);font-size:13px;outline:none;color:var(--ink)}
.fld .hint{font-family:var(--mono);font-size:9.5px;color:var(--ink-4);margin-top:6px}
.fld2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.avset{display:flex;align-items:center;gap:14px}
.avset .a-big{width:58px;height:58px;border-radius:50%;background:var(--accent);color:var(--paper);display:grid;place-items:center;font-size:19px;font-weight:600}
.row-edit{display:flex;gap:8px}
.row-edit input{flex:1}
.tgl{width:40px;height:23px;background:var(--rule-strong);border-radius:12px;position:relative;cursor:pointer;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:17px;height:17px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}
.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.set-row{display:flex;align-items:center;gap:12px;padding:12px 16px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.set-row:last-child{border-bottom:none}
.set-row .sx{flex:1}
.set-row .sx b{font-weight:500}
.set-row .sx span{font-family:var(--mono);font-size:9px;color:var(--ink-3);display:block;margin-top:2px}
.sess-row{display:grid;grid-template-columns:30px 1fr auto;gap:11px;align-items:center;padding:11px 16px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.sess-row:last-child{border-bottom:none}
.sess-row .si{width:30px;height:30px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.sess-row .sm{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.sess-row .cur{font-family:var(--mono);font-size:9px;background:var(--ok-soft);color:oklch(0.42 0.10 150);padding:1px 6px}
.bg-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:8px}
.bg-opt{aspect-ratio:16/10;border:1px solid var(--rule);cursor:pointer}
.bg-opt.on{outline:2px solid var(--ink);outline-offset:1px}
.estatus{font-family:var(--mono);font-size:9.5px;padding:2px 8px;display:inline-flex;align-items:center;gap:5px}
.estatus .d{width:6px;height:6px}
.estatus.pend{background:var(--warn-soft);color:var(--warn)}.estatus.pend .d{background:var(--warn)}
',
'main'=>'
<header class="page-h">
  <div class="crumb"><span>پروفایل</span><span class="sep">/</span><span>تنظیمات</span></div>
  <h1>تنظیمات پروفایل</h1>
</header>
<nav class="modtabs" data-tabset>
  <div class="modtab on" data-tab="general">عمومی</div>
  <div class="modtab" data-tab="security">امنیت</div>
  <div class="modtab" data-tab="email">نوتیفیکیشن با ایمیل</div>
</nav>
<div class="cbody" data-tabscope>

  <div data-panel="general" class="on"><div class="swrap">
    <div class="prof-top">
      <div class="ptile"><span class="pt-ic">'.ic('bell',16).'</span><div class="pt-t"><b>توقف نوتیفیکیشن</b><span>مرورگر — یک ساعت</span></div></div>
      <a class="ptile danger" style="text-decoration:none;color:inherit"><span class="pt-ic">'.ic('logout',16).'</span><div class="pt-t"><b>خروج از حساب</b><span>پایان نشست فعلی</span></div></a>
    </div>
    <div class="scard"><h3>تصویر و هویت</h3><div class="sc-in">
      <div class="fld"><label>تصویر پروفایل</label>
        <div class="avset"><span class="a-big">ن.ک</span>
          <div style="display:flex;gap:7px"><button class="btn">'.ic('image',12).'تغییر عکس</button><button class="btn">حذف</button></div></div></div>
      <div class="fld fld2"><div><label>نام</label><input value="نیما"></div><div><label>نام خانوادگی</label><input value="کاظمی"></div></div>
      <div class="fld fld2"><div><label>تاریخ تولد</label><input value="۱۴ مهر ۱۳۷۰"></div><div><label>پیام وضعیت</label><input value="در حال طراحی — تمرکز" placeholder="پیام کوتاه وضعیت…"></div></div>
      <div class="fld" style="margin-bottom:0"><div class="hint" style="margin:0">نام فقط توسط خود کاربر قابل تغییر است. در روز تولد، ظاهر داشبورد تغییر می‌کند و همکاران مطلع می‌شوند.</div></div>
    </div></div>
    <div class="scard"><h3>اعتبارنامه</h3><div class="sc-in">
      <div class="fld"><label>تغییر کلمهٔ عبور</label><button class="btn" data-open="dr-password">'.ic('settings',12).'تنظیم رمز جدید</button></div>
      <div class="fld" style="margin-bottom:0"><label>شمارهٔ موبایل</label>
        <div class="row-edit"><input value="۰۹۱۲۱۱۱۲۲۳۳" readonly><button class="btn" data-open="dr-changephone">'.ic('edit',12).'ویرایش</button></div>
        <div class="hint">شمارهٔ جدید نباید از پیش حسابی در میزیتو داشته باشد.</div></div>
    </div></div>
    <div class="scard"><h3>پس‌زمینهٔ میزکار</h3><div class="sc-in">
      <div class="bg-grid">
        <div class="bg-opt on" style="background:linear-gradient(135deg,oklch(0.86 0.05 240),oklch(0.80 0.06 260))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.88 0.05 150),oklch(0.82 0.06 170))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.90 0.05 95),oklch(0.84 0.06 70))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.88 0.05 20),oklch(0.82 0.06 350))"></div>
        <div class="bg-opt" style="background:var(--paper-sunk);display:grid;place-items:center;font-family:var(--mono);font-size:9px;color:var(--ink-3)">رندوم</div>
      </div></div></div>
  </div></div>

  <div data-panel="security"><div class="swrap">
    <div class="scard"><h3>ورود دومرحله‌ای</h3>
      <div class="set-row"><div class="sx"><b>احراز هویت دومرحله‌ای (2FA)</b><span>پس از رمز، کد پیامکی هنگام هر ورود</span></div><span class="tgl" data-toggle></span></div>
    </div>
    <div class="scard"><h3>نشست‌های فعال</h3>
      <div class="sess-row"><span class="si">'.ic('monitor',14).'</span><div><div style="font-weight:600">Chrome — ویندوز</div><div class="sm">تهران · هم‌اکنون فعال</div></div><span class="cur">این نشست</span></div>
      <div class="sess-row"><span class="si">'.ic('chat',14).'</span><div><div style="font-weight:600">اپ موبایل — Android</div><div class="sm">تهران · ۲ ساعت پیش</div></div><button class="btn sm">خروج</button></div>
      <div class="sess-row"><span class="si">'.ic('monitor',14).'</span><div><div style="font-weight:600">Safari — macOS</div><div class="sm">اصفهان · دیروز</div></div><button class="btn sm">خروج</button></div>
      <div class="sc-in" style="border-top:1px solid var(--rule-soft)"><button class="btn">'.ic('logout',12).'خروج از همهٔ نشست‌های دیگر</button></div>
    </div>
  </div></div>

  <div data-panel="email"><div class="swrap">
    <div class="scard"><h3>نوتیفیکیشن با ایمیل</h3><div class="sc-in">
      <div style="font-size:12px;color:var(--ink-2);line-height:1.8;margin-bottom:14px">برای دریافت نوتیفیکیشن‌های مهم از طریق ایمیل — به‌ویژه برای کاربران iOS که اعلان مرورگر محدود است.</div>
      <div class="fld"><label>نشانی ایمیل</label>
        <div class="row-edit"><input value="nima@tajrish.co"><button class="btn">تأیید ایمیل</button></div>
        <div style="margin-top:8px"><span class="estatus pend"><span class="d"></span>در انتظار تأیید — لینک تأیید به ایمیل ارسال شد</span></div></div>
    </div></div>
  </div></div>

</div>',
'drawers'=>'
<div class="overlay" id="dr-password"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>تغییر کلمهٔ عبور</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div class="sc-in">
    <div class="fld"><label>رمز فعلی</label><input type="password"></div>
    <div class="fld"><label>رمز جدید</label><input type="password"></div>
    <div class="fld" style="margin-bottom:0"><label>تکرار رمز جدید</label><input type="password"></div>
  </div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ذخیرهٔ رمز</button></div>
</div></div>

<div class="overlay" id="dr-changephone"><div class="ov-scrim" data-close></div><div class="ov-card" style="width:380px">
  <div class="ov-h"><h3>تغییر شمارهٔ موبایل</h3><button class="ov-x" data-close>'.ic('close',14).'</button></div>
  <div class="ov-body"><div class="sc-in">
    <div class="fld"><label>شمارهٔ موبایل جدید</label><input placeholder="۰۹…"><div class="hint">کد تأیید به شمارهٔ جدید پیامک می‌شود</div></div>
    <div class="fld" style="margin-bottom:0"><label>کد تأیید</label><input placeholder="------"></div>
  </div></div>
  <div class="ov-foot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>تغییر شماره</button></div>
</div></div>
',
];
