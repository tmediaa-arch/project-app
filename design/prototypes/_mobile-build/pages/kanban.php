<?php
$P['kanban'] = [
'title'=>'بُرد کانبان','label'=>'E.04 Project / Kanban Board','active'=>'projects',
'back'=>'projects.html','topTitle'=>'بُرد کانبان','topSub'=>'بازطراحی سایت ملت',
'css'=>'
.screen{overflow:hidden;display:flex;flex-direction:column}
.ppl-filter{display:flex;align-items:center;flex:0 0 auto}
.ppl-filter .av{width:24px;height:24px;font-size:9px;margin-inline-start:-6px;border-width:1.5px;border-color:var(--paper)}
.ppl-filter .av:first-child{margin-inline-start:0}
.ppl-filter .av.muted{opacity:.35}
.ppl-filter .av.on{outline:1.5px solid var(--ink);outline-offset:1px;z-index:1}
.board{flex:1;display:flex;gap:10px;overflow-x:auto;padding:12px 14px;background:var(--bg);scroll-snap-type:x mandatory;min-height:0}
.kcol{flex:0 0 87%;max-width:340px;scroll-snap-align:center;display:flex;flex-direction:column;
  background:var(--paper-sunk);border:1px solid var(--rule);min-height:0}
.kcol[data-k=done]{background:var(--ok-soft);border-color:color-mix(in oklch,var(--ok),transparent 70%)}
.kcol-h{display:grid;grid-template-columns:auto 1fr auto auto;gap:7px;align-items:center;padding:9px 10px 7px;border-bottom:1px solid var(--rule-soft)}
.kcol-h .kd{width:9px;height:9px;background:var(--rule-strong)}
.kcol-h[data-k] .kd{background:var(--rule-strong)}
.kcol-h h3{font-size:12.5px;font-weight:600}
.kcol-h .kc{font-family:var(--mono);font-size:10px;color:var(--ink-3);background:var(--paper);border:1px solid var(--rule);padding:1px 6px}
.kcol-h .ka{width:30px;height:30px;display:grid;place-items:center;color:var(--ink-3)}
.kbacklog .kd{background:var(--ink-4)}.kprogress .kd{background:var(--accent)}
.kreview .kd{background:var(--today)}.kapproval .kd{background:var(--info)}.kdone .kd{background:var(--ok)}
.kwip{display:grid;grid-template-columns:1fr auto;gap:9px;align-items:center;padding:6px 10px 7px}
.kwip .gauge{height:4px;background:var(--paper);border:1px solid var(--rule);position:relative}
.kwip .gauge i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.kwip .gauge.warn i{background:var(--warn)}.kwip .gauge.ok i{background:var(--ok)}
.kwip .lim{font-family:var(--mono);font-size:9px;color:var(--ink-3);white-space:nowrap}
.kwip .lim.over{color:var(--warn)}
.kcards{flex:1;overflow-y:auto;padding:8px;display:flex;flex-direction:column;gap:8px;min-height:0}
.kcard{background:var(--paper);border:1px solid var(--rule);position:relative}
.kcard.selected{border-color:var(--ink);box-shadow:0 0 0 1px var(--ink)}
.kcard.late{border-color:color-mix(in oklch,var(--warn),transparent 60%)}
.kcard .prib{height:3px;background:var(--rule)}
.kcard.p-high .prib{background:var(--warn)}.kcard.p-mid .prib{background:var(--today)}.kcard.p-low .prib{background:var(--accent)}
.kcard.done .prib{background:var(--ok)}
.kcard .kid{position:absolute;top:6px;inset-inline-end:8px;font-family:var(--mono);font-size:9px;color:var(--ink-4)}
.kcard .kimg{height:64px;border-bottom:1px solid var(--rule);position:relative;
  background:linear-gradient(135deg,oklch(0.85 0.07 240),oklch(0.78 0.06 220))}
.kcard .kimg.c2{background:linear-gradient(135deg,oklch(0.86 0.07 30),oklch(0.78 0.08 60))}
.kcard .kimg.c3{background:linear-gradient(135deg,oklch(0.84 0.06 160),oklch(0.76 0.07 130))}
.kcard .kimg.c4{background:linear-gradient(135deg,oklch(0.87 0.05 280),oklch(0.78 0.07 310))}
.kcard .kimg .il{position:absolute;inset-block-end:5px;inset-inline-end:5px;font-family:var(--mono);font-size:8.5px;
  background:var(--paper);padding:1px 5px;border:1px solid var(--rule);color:var(--ink-2)}
.kcard .kbody{padding:9px 10px 8px}
.kcard .klabels{display:flex;gap:4px;flex-wrap:wrap;margin-bottom:6px}
.kcard .ktitle{font-size:12px;font-weight:500;line-height:1.5}
.kcard.done .ktitle{color:var(--ink-3)}
.kcard .kchk{margin-top:8px}
.kcard .kchk .cb{height:3px;background:var(--paper-sunk);position:relative;margin-bottom:4px}
.kcard .kchk .cb i{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent)}
.kcard .kchk .cl{font-family:var(--mono);font-size:9px;color:var(--ink-3);display:flex;gap:6px;justify-content:space-between}
.kcard .kfoot{padding:7px 10px;border-top:1px solid var(--rule-soft);display:flex;align-items:center;justify-content:space-between;gap:8px}
.kcard .kfoot .km{display:flex;gap:8px;align-items:center;font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.kcard .kfoot .km .i{width:11px;height:11px}
.kcard .kfoot .km .due.urg{color:var(--warn);font-weight:500}
.kcard .cmark{position:absolute;top:6px;inset-inline-start:8px;width:15px;height:15px;background:var(--ok);display:grid;place-items:center;border-radius:50%}
.kcard .cmark::after{content:"";width:4px;height:7px;border:solid #fff;border-width:0 1.5px 1.5px 0;transform:rotate(45deg);margin-top:-1px}
.add-card{margin-top:2px;border:1px dashed var(--rule);background:transparent;color:var(--ink-3);padding:10px;
  font-size:11px;display:flex;gap:5px;align-items:center;justify-content:center}
',
'screen'=>'
<div class="proj-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><a href="projects.html">پروژه‌ها</a><span class="sep">/</span><span>بازطراحی سایت ملت</span></div>
  <div class="ptitle">
    <span class="tag-bar" style="background:oklch(0.55 0.10 240)"></span>
    <h1>بازطراحی سایت ملت</h1>
    <div class="pacts">
      <button class="bicon sm" data-toggle>'.ic('pin',13).'</button>
      <button class="bicon sm" data-open="dr-projmenu">'.ic('more',13).'</button>
    </div>
  </div>
  <div class="pmeta"><span>MELLAT-۲۴</span><span>·</span><span><b>بانک ملت</b></span><span>·</span><span>سررسید <b>۱۴ خرداد</b></span><span>·</span><span><b>۶۸٪</b> تکمیل</span></div>
  <div class="pbar-row">
    <div class="stack"><span class="av r" style="background:var(--accent);color:#fff">ن.ک</span><span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><span class="av r" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span class="av r">+۲</span></div>
    <span class="tb-sp" style="flex:1"></span>
    <button class="btn primary sm" data-open="dr-newtask">'.ic('plus',12).'وظیفهٔ جدید</button>
  </div>
</div>
<div class="proj-tabs" data-select>
  <div class="ptab">'.ic('chat',13).'گروه<span class="cnt">۴</span><span class="nd"></span></div>
  <div class="ptab">'.ic('tasks',13).'وظایف<span class="cnt">۴۲</span></div>
  <div class="ptab on">'.ic('board',13).'بُرد</div>
  <a class="ptab" href="calendar.html">'.ic('calendar',13).'تقویم</a>
  <a class="ptab" href="gantt.html">'.ic('gantt',13).'گانت<span class="adv">پ</span></a>
  <div class="ptab">'.ic('settings',13).'تنظیمات</div>
</div>
<div class="toolbar">
  <div class="tsearch">'.ic('search',12).'<input placeholder="جستجوی کارت…"></div>
  <span class="tdiv"></span>
  <div class="ppl-filter" data-open="dr-members">
    <span class="av r on" style="background:var(--accent);color:#fff">ن.ک</span>
    <span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
    <span class="av r" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span>
    <span class="av r" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span>
    <span class="av r muted" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span>
    <span class="av r muted" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span>
  </div>
  <span class="tdiv"></span>
  <button class="chip" data-open="dr-labels">'.ic('target',11).'برچسب · <b>همه</b></button>
  <button class="chip" data-open="dr-daterange">'.ic('calendar',11).'بازه · <b>این اسپرینت</b></button>
  <button class="chip" data-open="dr-groupby">'.ic('sort',11).'گروه‌بندی: <b>وضعیت</b></button>
  <span class="tdiv"></span>
  <button class="chip on" data-toggle>'.ic('rows',11).'کارت <b>غنی</b></button>
  <button class="chip" data-toggle>'.ic('grid',11).'</button>
</div>

<div class="board">
  <div class="kcol kbacklog" data-k="backlog">
    <div class="kcol-h"><span class="kd"></span><h3>بازنشده</h3><span class="kc">۵</span><div style="display:flex"><button class="ka" data-open="dr-newtask">'.ic('plus',12).'</button><button class="ka" data-open="dr-colmenu">'.ic('more',12).'</button></div></div>
    <div class="kwip"><div class="gauge"><i style="width:33%"></i></div><span class="lim">۵ از سقف ۱۵</span></div>
    <div class="kcards">
      <div class="kcard p-mid" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۸۲</span>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span><span class="tag qa">QA</span></div>
          <div class="ktitle">تعریف checklist دسترس‌پذیری برای WCAG AA — همهٔ صفحات</div></div>
        <div class="kfoot"><div class="km"><span class="due">'.ic('calendar',11).' ۸ خرداد</span><span>'.ic('chat',11).' ۲</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div></div></div>
      <div class="kcard p-low" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۸۳</span>
        <div class="kbody"><div class="klabels"><span class="tag copy">کپی</span></div>
          <div class="ktitle">بازنویسی متن صفحهٔ «دربارهٔ ما»</div></div>
        <div class="kfoot"><div class="km"><span class="due">'.ic('calendar',11).' ۱۲ خرداد</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span></div></div></div>
      <div class="kcard p-mid" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۸۴</span>
        <div class="kbody"><div class="klabels"><span class="tag dev">دولاپ</span></div>
          <div class="ktitle">پیاده‌سازی fallback fonts فارسی برای مرورگرهای قدیمی</div></div>
        <div class="kfoot"><div class="km"><span class="due">'.ic('calendar',11).' ۱۰ خرداد</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div></div></div>
      <button class="add-card" data-open="dr-newtask">'.ic('plus',11).' افزودن کارت</button>
    </div>
  </div>

  <div class="kcol kprogress" data-k="progress">
    <div class="kcol-h"><span class="kd"></span><h3>درحال انجام</h3><span class="kc">۴</span><div style="display:flex"><button class="ka" data-open="dr-newtask">'.ic('plus',12).'</button><button class="ka" data-open="dr-colmenu">'.ic('more',12).'</button></div></div>
    <div class="kwip"><div class="gauge warn"><i style="width:80%"></i></div><span class="lim over">۴ از سقف ۵</span></div>
    <div class="kcards">
      <div class="kcard p-high selected" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۵۸</span>
        <div class="kimg"><span class="il">hero-section-v2.png · ۱۳۸۰×۸۶۰</span></div>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span><span class="tag brand">برند</span><span class="tag urgent">فوری</span></div>
          <div class="ktitle">ارائهٔ نسخهٔ نهایی هویت بصری به تیم بازاریابی ملت</div>
          <div class="kchk"><div class="cb"><i style="width:60%"></i></div><div class="cl"><span>۳ از ۵ چک‌لیست</span><span>۴ پیوست</span></div></div></div>
        <div class="kfoot"><div class="km"><span class="due urg">'.ic('calendar',11).' امروز ۱۴:۰۰</span><span>'.ic('chat',11).' ۷</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span></div></div></div>
      <div class="kcard p-high late" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۴۱</span>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span><span class="tag urgent">۵ روز تأخیر</span></div>
          <div class="ktitle">بازنگری wireframe جریان onboarding اپ پاسارگاد</div>
          <div class="kchk"><div class="cb"><i style="width:25%;background:var(--warn)"></i></div><div class="cl"><span>۲ از ۸ چک‌لیست</span></div></div></div>
        <div class="kfoot"><div class="km"><span class="due urg">▲ ۲۱ اردی</span><span>'.ic('chat',11).' ۱۲</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r s20" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span></div></div></div>
      <div class="kcard p-mid" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۶۲</span>
        <div class="kimg c2"><span class="il">poster-summer-mockup.png</span></div>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span><span class="tag brand">برند</span></div>
          <div class="ktitle">ریویوی لایه‌بندی فیگمای کمپین تابستان</div></div>
        <div class="kfoot"><div class="km"><span class="due">امروز ۱۶:۳۰</span><span>'.ic('chat',11).' ۳</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130)">ن.م</span><span class="av r s20">+۲</span></div></div></div>
      <button class="add-card" data-open="dr-newtask">'.ic('plus',11).' افزودن کارت</button>
    </div>
  </div>

  <div class="kcol kreview" data-k="review">
    <div class="kcol-h"><span class="kd"></span><h3>منتظر بازبینی</h3><span class="kc">۳</span><div style="display:flex"><button class="ka" data-open="dr-newtask">'.ic('plus',12).'</button><button class="ka" data-open="dr-colmenu">'.ic('more',12).'</button></div></div>
    <div class="kwip"><div class="gauge"><i style="width:60%"></i></div><span class="lim">۳ از سقف ۵</span></div>
    <div class="kcards">
      <div class="kcard p-mid" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۵۱</span>
        <div class="kimg c4"><span class="il">final-spec_header_v2.pdf</span></div>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span></div>
          <div class="ktitle">spec هدر صفحهٔ اصلی — نسخهٔ ۲ آمادهٔ ریویو</div>
          <div class="kchk"><div class="cb"><i style="width:100%"></i></div><div class="cl"><span>۶ از ۶ چک‌لیست</span><span>منتظر تأیید</span></div></div></div>
        <div class="kfoot"><div class="km"><span class="due">دیروز ارسال</span><span>'.ic('chat',11).' ۵</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span></div></div></div>
      <div class="kcard p-mid" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۵۴</span>
        <div class="kbody"><div class="klabels"><span class="tag dev">دولاپ</span><span class="tag qa">QA</span></div>
          <div class="ktitle">PR #۸۸۲ · refactor جزء جستجوی سراسری</div>
          <div class="kchk"><div class="cb"><i style="width:100%"></i></div><div class="cl"><span>۲ تست عبور</span><span>منتظر review</span></div></div></div>
        <div class="kfoot"><div class="km"><span class="due">۲ روز پیش</span><span>'.ic('chat',11).' ۸</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span></div></div></div>
      <button class="add-card" data-open="dr-newtask">'.ic('plus',11).' افزودن کارت</button>
    </div>
  </div>

  <div class="kcol kapproval" data-k="approval">
    <div class="kcol-h"><span class="kd"></span><h3>تأیید کارفرما</h3><span class="kc">۲</span><div style="display:flex"><button class="ka" data-open="dr-newtask">'.ic('plus',12).'</button><button class="ka" data-open="dr-colmenu">'.ic('more',12).'</button></div></div>
    <div class="kwip"><div class="gauge"><i style="width:40%"></i></div><span class="lim">۲ از سقف ۵</span></div>
    <div class="kcards">
      <div class="kcard p-mid" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۳۲</span>
        <div class="kimg c3"><span class="il">brand-identity-final.pdf</span></div>
        <div class="kbody"><div class="klabels"><span class="tag brand">برند</span></div>
          <div class="ktitle">هویت بصری نسخهٔ نهایی — ارسال به کارفرما</div></div>
        <div class="kfoot"><div class="km"><span class="due">ارسال ۲۲ اردی</span><span style="color:var(--info)">۵ روز نزد کارفرما</span></div>
          <div class="stack"><span class="av r s20" style="background:var(--accent);color:#fff">ن.ک</span></div></div></div>
      <div class="kcard p-low" data-open="dr-detail"><div class="prib"></div><span class="kid">#۲۰۱۸</span>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span></div>
          <div class="ktitle">صفحهٔ login و فرایند احراز هویت — تأیید UX</div></div>
        <div class="kfoot"><div class="km"><span class="due">ارسال ۱۸ اردی</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div></div></div>
      <button class="add-card" data-open="dr-newtask">'.ic('plus',11).' افزودن کارت</button>
    </div>
  </div>

  <div class="kcol kdone" data-k="done">
    <div class="kcol-h"><span class="kd"></span><h3>تکمیل</h3><span class="kc">۲۸</span><div style="display:flex"><button class="ka">'.ic('archive',12).'</button><button class="ka" data-open="dr-colmenu">'.ic('more',12).'</button></div></div>
    <div class="kwip"><div class="gauge ok"><i style="width:100%"></i></div><span class="lim">۲۸ تکمیل · ۹ این هفته</span></div>
    <div class="kcards">
      <div class="kcard done p-low" data-open="dr-detail"><div class="prib"></div><span class="cmark"></span><span class="kid">#۲۰۲۹</span>
        <div class="kbody"><div class="klabels"><span class="tag dz">طراحی</span></div>
          <div class="ktitle">آپلود نسخهٔ ۲.۳ موکاپ‌ها در بُرد پروژه</div></div>
        <div class="kfoot"><div class="km"><span class="due">دیروز ۹:۲۰</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span></div></div></div>
      <div class="kcard done p-low" data-open="dr-detail"><div class="prib"></div><span class="cmark"></span><span class="kid">#۲۰۲۲</span>
        <div class="kbody"><div class="klabels"><span class="tag dev">دولاپ</span></div>
          <div class="ktitle">راه‌اندازی repo و کنترل دسترسی تیم</div></div>
        <div class="kfoot"><div class="km"><span class="due">۲۲ اردی</span></div>
          <div class="stack"><span class="av r s20" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30)">ع.ر</span></div></div></div>
      <div style="text-align:center;padding:8px;font-family:var(--mono);font-size:10px;color:var(--ink-3)">+ ۲۵ کارت قدیمی‌تر</div>
    </div>
  </div>
</div>
',
'drawers'=>'
<div class="drawer" id="dr-detail"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>جزئیات وظیفه</h3></div>
  <div class="dbody">
    <div style="padding:13px 14px;border-bottom:1px solid var(--rule)">
      <div style="font-family:var(--mono);font-size:9.5px;color:var(--ink-3);text-transform:uppercase;display:flex;gap:7px;margin-bottom:5px">
        <span style="background:var(--paper-sunk);padding:1px 5px">#۲۰۵۸</span><span>· وظیفه ·</span><span style="color:var(--warn)">فوری</span></div>
      <div style="font-size:15px;font-weight:600;line-height:1.4">ارائهٔ نسخهٔ نهایی هویت بصری به تیم بازاریابی ملت</div>
    </div>
    <div class="frow"><span class="fk">وضعیت</span><span class="fv"><span class="pill prog"><span class="d"></span>درحال انجام</span></span></div>
    <div class="frow"><span class="fk">مسئول</span><span class="fv"><span class="av r s22" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span> سارا فروزان</span></div>
    <div class="frow"><span class="fk">همکاران</span><span class="fv"><span class="av r s22" style="background:var(--accent);color:#fff">ن.ک</span> نیما کاظمی</span></div>
    <div class="frow"><span class="fk">سررسید</span><span class="fv"><span class="pill late">امروز · ۱۴:۰۰</span></span></div>
    <div class="frow"><span class="fk">وزن</span><span class="fv"><span class="pill">★★★ · ۸</span></span></div>
    <div class="frow"><span class="fk">برچسب</span><span class="fv"><span class="tag dz">طراحی</span><span class="tag brand">برند</span></span></div>
    <div class="frow"><span class="fk">پیوست</span><span class="fv mono" style="font-size:10.5px;color:var(--ink-2)">۴ فایل · hero-section-v2.png + ۳</span></div>
    <div class="dsec"><h5>توضیحات</h5><p>آخرین نسخهٔ هویت بصری برای کارفرما باید تا پایان امروز در قالب presentation و spec sheet آماده شود. نسخهٔ مصوب باید شامل سه واریانت لوگو، palette کامل، نمونه‌های تایپ و grid system باشد.</p></div>
    <div class="dsec"><h5>چک‌لیست<span style="color:var(--ink-2)">۳ از ۵ · ۶۰٪</span></h5>
      <div class="dchk done"><span class="b"></span><span class="cl">presentation کلیات نسخهٔ ۲</span><span class="who">مریم · ۸:۱۲</span></div>
      <div class="dchk done"><span class="b"></span><span class="cl">spec sheet برای تایپ و سایزها</span><span class="who">سارا · دیروز</span></div>
      <div class="dchk done"><span class="b"></span><span class="cl">پالت رنگی نهایی با کد HEX و OKLCH</span><span class="who">نیما · دیروز</span></div>
      <div class="dchk"><span class="b"></span><span class="cl">نمونه‌های لوگو روی پس‌زمینهٔ تیره</span><span class="who"></span></div>
      <div class="dchk"><span class="b"></span><span class="cl">grid system و spacing scale</span><span class="who"></span></div>
      <div class="addsub">'.ic('plus',12).' افزودن مورد</div></div>
    <div class="dsec"><h5>گفتگو<span style="color:var(--ink-3)">۷ پیام</span></h5>
      <div class="cmt"><span class="av r s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
        <div class="cb"><div class="r1"><b>مریم احمدی</b><span class="w">دیروز ۱۸:۴۲</span></div><div class="tx">تیم، فایل final-spec هدر را به‌روز کردم. شامل سه واریانت لوگو + گزینه‌های تایپ.</div></div></div>
      <div class="cmt"><span class="av r s24 g">ن.ک</span>
        <div class="cb"><div class="r1"><b>نیما کاظمی</b><span class="w">۹:۴۲</span></div><div class="tx">تأیید — ۹۶px نهایی. لینک Figma نسخهٔ موبایل را پین کردم.</div></div></div>
      <div class="dinput"><input placeholder="پاسخ یا منشن همکار با @…"><button>ارسال</button></div></div>
    <div class="dsec" style="border-bottom:none"><h5>سابقهٔ فعالیت</h5>
      <div class="actlog"><div><b>نیما</b> سررسید را به امروز ۱۴:۰۰ تغییر داد · <span class="t">۹:۴۲</span></div>
      <div><b>مریم</b> چک‌لیست را پر کرد · <span class="t">دیروز</span></div>
      <div><b>سارا</b> برچسب «فوری» را افزود · <span class="t">دیروز</span></div>
      <div><b>سارا</b> این وظیفه را به «درحال انجام» منتقل کرد · <span class="t">۲۳ اردی</span></div></div></div>
  </div>
</div></div>

<div class="drawer" id="dr-colmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>گزینه‌های ستون</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('plus',17).'</span><div class="ax"><b>افزودن کارت</b></div></a>
    <a class="arow"><span class="i">'.ic('edit',17).'</span><div class="ax"><b>تغییر نام ستون</b></div></a>
    <a class="arow"><span class="i">'.ic('target',17).'</span><div class="ax"><b>تنظیم سقف WIP</b></div></a>
    <a class="arow"><span class="i">'.ic('archive',17).'</span><div class="ax"><b>آرشیو همهٔ کارت‌ها</b></div></a>
  </div>
</div></div>

<div class="drawer" id="dr-projmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>گزینه‌های پروژه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('pin',17).'</span><div class="ax"><b>پین پروژه</b></div></a>
    <a class="arow"><span class="i">'.ic('settings',17).'</span><div class="ax"><b>تنظیمات پروژه</b></div></a>
    <a class="arow"><span class="i">'.ic('invite',17).'</span><div class="ax"><b>مدیریت اعضا</b></div></a>
    <a class="arow"><span class="i">'.ic('copy',17).'</span><div class="ax"><b>کپی از روی الگو</b></div></a>
    <a class="arow"><span class="i">'.ic('archive',17).'</span><div class="ax"><b>آرشیو پروژه</b></div></a>
  </div>
</div></div>
',
];
