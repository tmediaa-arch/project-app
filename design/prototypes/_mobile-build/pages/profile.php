<?php
$P['profile'] = [
'title'=>'تنظیمات پروفایل','label'=>'L.02 Profile settings','active'=>'settings',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:20px;font-weight:600;letter-spacing:-.01em}
.modtabs{display:flex;gap:0;overflow-x:auto;margin-top:10px}
.modtab{padding:9px 13px;font-size:12px;color:var(--ink-2);border-bottom:2px solid transparent;white-space:nowrap;flex:0 0 auto}
.modtab.on{color:var(--ink);font-weight:600;border-bottom-color:var(--ink)}
.ptop{display:flex;gap:10px;padding:12px 14px 0}
.ptile{flex:1;border:1px solid var(--rule);background:var(--paper);padding:11px;display:flex;align-items:center;gap:9px}
.ptile .pti{width:32px;height:32px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-2);flex:0 0 auto}
.ptile b{font-size:12px;font-weight:600;display:block}
.ptile span{font-family:var(--mono);font-size:8.5px;color:var(--ink-3)}
.ptile.danger b{color:var(--warn)}.ptile.danger .pti{color:var(--warn)}
.scard{margin:12px 14px;border:1px solid var(--rule);background:var(--paper)}
.scard h3{font-size:12.5px;font-weight:600;padding:10px 12px;border-bottom:1px solid var(--rule-soft)}
.scard .sci{padding:12px}
.fld{margin-bottom:13px}.fld:last-child{margin-bottom:0}
.fld label{display:block;font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);margin-bottom:6px}
.fld input{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px 10px;font-size:13px;outline:none;font-family:var(--sans)}
.fld .hint{font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:5px}
.fld2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.avset{display:flex;align-items:center;gap:12px}
.avset .ab{width:52px;height:52px;border-radius:50%;background:var(--accent);color:#fff;display:grid;place-items:center;font-size:17px;font-weight:600;flex:0 0 auto}
.rowedit{display:flex;gap:7px}
.rowedit input{flex:1}
.tgl{width:42px;height:24px;background:var(--rule-strong);border-radius:12px;position:relative;flex:0 0 auto}
.tgl::after{content:"";position:absolute;width:18px;height:18px;background:#fff;border-radius:50%;top:3px;inset-inline-end:3px}
.tgl.on{background:var(--ok)}
.tgl.on::after{inset-inline-end:auto;inset-inline-start:3px}
.setrow{display:flex;align-items:center;gap:11px;padding:11px 12px;border-bottom:1px solid var(--rule-soft);font-size:12.5px}
.setrow:last-child{border-bottom:none}
.setrow .sx{flex:1}
.setrow .sx b{font-weight:500}
.setrow .sx span{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);display:block;margin-top:2px}
.sessrow{display:flex;align-items:center;gap:10px;padding:11px 12px;border-bottom:1px solid var(--rule-soft);font-size:12px}
.sessrow .si{width:32px;height:32px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3);flex:0 0 auto}
.sessrow .sx{flex:1}
.sessrow .sm{font-family:var(--mono);font-size:8.5px;color:var(--ink-3)}
.sessrow .cur{font-family:var(--mono);font-size:8px;background:var(--ok-soft);color:oklch(0.42 0.10 150);padding:1px 6px}
.bg-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px}
.bg-opt{aspect-ratio:16/10;border:1px solid var(--rule)}
.bg-opt.on{outline:2px solid var(--ink);outline-offset:1px}
.estatus{font-family:var(--mono);font-size:9px;padding:2px 8px;background:var(--warn-soft);color:var(--warn);display:inline-flex;align-items:center;gap:5px}
.estatus .d{width:6px;height:6px;background:var(--warn)}
',
'screen'=>'
<div class="page-h">
  <h1>تنظیمات پروفایل</h1>
  <div class="modtabs" data-tabset>
    <div class="modtab on" data-tab="general">عمومی</div>
    <div class="modtab" data-tab="security">امنیت</div>
    <div class="modtab" data-tab="email">نوتیفیکیشن ایمیل</div>
  </div>
</div>
<div data-tabscope>

  <div data-panel="general" class="on">
    <div class="ptop">
      <div class="ptile"><span class="pti">'.ic('bell',15).'</span><div><b>توقف نوتیفیکیشن</b><span>مرورگر — یک ساعت</span></div></div>
      <div class="ptile danger"><span class="pti">'.ic('logout',15).'</span><div><b>خروج از حساب</b><span>پایان نشست</span></div></div>
    </div>
    <div class="scard"><h3>تصویر و هویت</h3><div class="sci">
      <div class="fld"><label>تصویر پروفایل</label>
        <div class="avset"><span class="ab">ن.ک</span><div style="display:flex;gap:6px"><button class="btn sm">'.ic('attach',11).'تغییر</button><button class="btn sm">حذف</button></div></div></div>
      <div class="fld fld2"><div><label>نام</label><input value="نیما"></div><div><label>نام خانوادگی</label><input value="کاظمی"></div></div>
      <div class="fld fld2"><div><label>تاریخ تولد</label><input value="۱۴ مهر ۱۳۷۰"></div><div><label>پیام وضعیت</label><input value="در حال طراحی — تمرکز"></div></div>
      <div class="fld" style="margin-bottom:0"><div class="hint">نام فقط توسط خود کاربر قابل تغییر است. در روز تولد، ظاهر داشبورد تغییر می‌کند و همکاران مطلع می‌شوند.</div></div>
    </div></div>
    <div class="scard"><h3>اعتبارنامه</h3><div class="sci">
      <div class="fld"><label>کلمهٔ عبور</label><button class="btn block" data-open="dr-password">'.ic('settings',12).'تنظیم رمز جدید</button></div>
      <div class="fld" style="margin-bottom:0"><label>شمارهٔ موبایل</label>
        <div class="rowedit"><input value="۰۹۱۲۱۱۱۲۲۳۳" readonly><button class="btn" data-open="dr-changephone">'.ic('edit',12).'ویرایش</button></div>
        <div class="hint">شمارهٔ جدید نباید حساب موجود داشته باشد.</div></div>
    </div></div>
    <div class="scard"><h3>پس‌زمینهٔ میزکار</h3><div class="sci">
      <div class="bg-grid">
        <div class="bg-opt on" style="background:linear-gradient(135deg,oklch(0.86 0.05 240),oklch(0.80 0.06 260))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.88 0.05 150),oklch(0.82 0.06 170))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.90 0.05 95),oklch(0.84 0.06 70))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.88 0.05 20),oklch(0.82 0.06 350))"></div>
        <div class="bg-opt" style="background:linear-gradient(135deg,oklch(0.87 0.05 300),oklch(0.81 0.06 320))"></div>
        <div class="bg-opt" style="background:var(--paper-sunk);display:grid;place-items:center;font-family:var(--mono);font-size:9px;color:var(--ink-3)">رندوم</div>
      </div></div></div>
    <div class="epad"></div>
  </div>

  <div data-panel="security">
    <div class="scard"><h3>ورود دومرحله‌ای</h3>
      <div class="setrow"><div class="sx"><b>احراز هویت دومرحله‌ای (2FA)</b><span>کد پیامکی هنگام هر ورود</span></div><span class="tgl" data-toggle></span></div>
    </div>
    <div class="scard"><h3>نشست‌های فعال</h3>
      <div class="sessrow"><span class="si">'.ic('monitor',14).'</span><div class="sx"><div style="font-weight:600">Chrome — ویندوز</div><div class="sm">تهران · هم‌اکنون</div></div><span class="cur">این نشست</span></div>
      <div class="sessrow"><span class="si">'.ic('chat',14).'</span><div class="sx"><div style="font-weight:600">اپ موبایل — Android</div><div class="sm">تهران · ۲ ساعت پیش</div></div><button class="btn sm">خروج</button></div>
      <div class="sessrow"><span class="si">'.ic('monitor',14).'</span><div class="sx"><div style="font-weight:600">Safari — macOS</div><div class="sm">اصفهان · دیروز</div></div><button class="btn sm">خروج</button></div>
      <div class="sci" style="border-top:1px solid var(--rule-soft)"><button class="btn block">'.ic('logout',12).'خروج از همهٔ نشست‌های دیگر</button></div>
    </div>
    <div class="epad"></div>
  </div>

  <div data-panel="email">
    <div class="scard"><h3>نوتیفیکیشن با ایمیل</h3><div class="sci">
      <div style="font-size:12px;color:var(--ink-2);line-height:1.8;margin-bottom:13px">برای دریافت نوتیفیکیشن‌های مهم از طریق ایمیل — به‌ویژه برای کاربران iOS.</div>
      <div class="fld" style="margin-bottom:0"><label>نشانی ایمیل</label>
        <div class="rowedit"><input value="nima@tajrish.co"><button class="btn">تأیید</button></div>
        <div style="margin-top:8px"><span class="estatus"><span class="d"></span>در انتظار تأیید — لینک به ایمیل ارسال شد</span></div></div>
    </div></div>
    <div class="epad"></div>
  </div>

</div>
',
'drawers'=>'
<div class="drawer" id="dr-password"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>تغییر کلمهٔ عبور</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:1px solid var(--rule-soft)"><label>رمز فعلی</label><input type="password"></div>
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:1px solid var(--rule-soft)"><label>رمز جدید</label><input type="password"></div>
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:none"><label>تکرار رمز جدید</label><input type="password"></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ذخیرهٔ رمز</button></div>
</div></div>

<div class="drawer" id="dr-changephone"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>تغییر شمارهٔ موبایل</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:1px solid var(--rule-soft)"><label>شمارهٔ جدید</label><input placeholder="۰۹…">
      <div class="hint" style="font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:5px">کد تأیید به شمارهٔ جدید پیامک می‌شود</div></div>
    <div class="fld" style="padding:11px 14px;margin:0;border-bottom:none"><label>کد تأیید</label><input placeholder="------"></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>تغییر شماره</button></div>
</div></div>
',
];
