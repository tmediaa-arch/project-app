<?php
$P['letters'] = [
'title'=>'نامه‌ها','label'=>'H.03 Letters / Letter view','active'=>'letters',
'css'=>'
.inbox-h{padding:11px 14px 10px;background:var(--paper);border-bottom:1px solid var(--rule-soft)}
.inbox-h .ih{display:flex;justify-content:space-between;align-items:center;margin-bottom:9px}
.inbox-h .ih h2{font-size:16px;font-weight:600}
.inbox-h .isearch{display:flex;align-items:center;gap:8px;border:1px solid var(--rule);background:var(--paper-2);padding:6px 10px}
.inbox-h .isearch input{flex:1;border:none;background:transparent;outline:none;font-size:12px;min-width:0}
.lrow2{padding:10px 14px;border-bottom:1px solid var(--rule-soft);position:relative;background:var(--paper)}
.lrow2:active{background:var(--paper-2)}
.lrow2.unread{background:linear-gradient(90deg,var(--accent-soft) 0 3px,var(--paper) 3px)}
.lrow2.on{background:var(--paper-sunk)}
.lrow2.on::before{content:"";position:absolute;inset-inline-end:0;top:0;bottom:0;width:2px;background:var(--accent)}
.lrow2 .r1{display:flex;gap:6px;font-family:var(--mono);font-size:9px;color:var(--ink-4);align-items:center}
.lrow2 .r1 .urg{color:var(--warn);font-weight:500}
.lrow2 .r1 .when{margin-inline-start:auto}
.lrow2 .from{font-size:11px;color:var(--ink-3);margin-top:3px}
.lrow2 .sub{font-size:13px;font-weight:600;margin-top:2px;line-height:1.45}
.lrow2.read .sub{font-weight:400;color:var(--ink-2)}
.lrow2 .r3{display:flex;gap:5px;margin-top:7px;align-items:center;font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.lrow2 .pin{position:absolute;top:9px;inset-inline-start:12px;color:var(--ink-3);font-size:10px}
/* reading drawer */
.lv-toolbar{display:flex;gap:6px;padding:9px 12px;border-bottom:1px solid var(--rule);background:var(--paper);overflow-x:auto}
.lv-pages{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);padding:7px 14px;border-bottom:1px solid var(--rule-soft);display:flex;align-items:center;gap:8px}
.lv-pages .pg{display:flex;gap:4px;margin-inline-start:auto}
.lv-pages .pg button{width:24px;height:24px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3)}
.lv-paper{padding:14px;background:var(--paper)}
.letterhead{display:flex;justify-content:space-between;gap:12px;border-bottom:2px solid var(--ink);padding-bottom:11px}
.letterhead .org{display:flex;gap:9px;align-items:flex-start}
.letterhead .seal{width:42px;height:42px;background:var(--ink);color:var(--paper);display:grid;place-items:center;font-size:17px;font-weight:600;flex:0 0 auto}
.letterhead .on b{font-size:13px;font-weight:600;display:block}
.letterhead .on span{font-family:var(--mono);font-size:8.5px;color:var(--ink-3)}
.letterhead .reg{text-align:end;flex:0 0 auto}
.letterhead .reg .rl{font-family:var(--mono);font-size:8px;color:var(--ink-3);text-transform:uppercase}
.letterhead .reg .rn{font-family:var(--mono);font-size:15px;font-weight:500;margin-top:2px}
.letterhead .reg .ra{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);margin-top:2px}
.lv-meta{display:grid;grid-template-columns:54px 1fr;gap:6px 9px;padding:11px 0;border-bottom:1px solid var(--rule-soft);font-size:11.5px}
.lv-meta .mk{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);text-transform:uppercase;padding-top:2px}
.lv-meta .mv{display:flex;gap:5px;flex-wrap:wrap;align-items:center}
.lv-subject{padding:11px 0;border-bottom:1px solid var(--rule-soft)}
.lv-subject .sp{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);text-transform:uppercase}
.lv-subject .st{font-size:16px;font-weight:600;margin-top:4px;line-height:1.4}
.lv-body{padding:13px 0;font-size:13px;line-height:2;color:var(--ink-2)}
.lv-body ol{margin:9px 0;padding-inline-start:18px}
.lv-body ol li{margin-bottom:6px}
.lv-body .sig{margin-top:14px;display:flex;flex-direction:column;align-items:flex-end}
.lv-body .sig .sm{width:84px;height:42px;border-bottom:1.5px solid var(--ink);display:grid;place-items:center;
  font-size:14px;font-weight:600;color:var(--accent-ink)}
.lv-body .sig .si{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:5px;text-align:end}
.lv-att{background:var(--paper-2);border:1px solid var(--rule);padding:10px;margin-top:10px}
.lv-att h5{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;color:var(--ink-3);margin-bottom:8px}
.att-tile{display:grid;grid-template-columns:34px 1fr auto;gap:9px;align-items:center;padding:7px 0;border-top:1px solid var(--rule-soft)}
.att-tile:first-of-type{border-top:none}
.att-tile .fic{width:34px;height:42px;background:var(--paper-sunk);display:grid;place-items:center;font-family:var(--mono);font-size:8px;color:var(--ink-2);border:1px solid var(--rule)}
.att-tile .anm{font-size:12px;font-weight:500}
.att-tile .asz{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:2px}
.receipt{display:grid;grid-template-columns:26px 1fr auto;gap:9px;align-items:center;padding:7px 0;border-top:1px solid var(--rule-soft)}
.receipt .rn2{font-size:12px;font-weight:500}
.receipt .rr{font-family:var(--mono);font-size:9px;color:var(--ink-3)}
.receipt .rw{font-family:var(--mono);font-size:9px}
.receipt .rw.read{color:oklch(0.45 0.10 150)}
.receipt .rw.unread{color:var(--ink-4);font-style:italic}
.paraf{border:1px solid var(--rule);margin-top:9px}
.paraf.deciding{border-color:color-mix(in oklch,var(--warn),transparent 55%)}
.paraf .ph2{display:flex;gap:9px;align-items:center;padding:9px 10px;border-bottom:1px solid var(--rule-soft)}
.paraf.deciding .ph2{background:var(--warn-soft)}
.paraf .ph2 .pw b{font-size:12px;font-weight:600;display:block}
.paraf .ph2 .pw span{font-family:var(--mono);font-size:8.5px;color:var(--ink-3)}
.paraf .ph2 .pt{font-family:var(--mono);font-size:8.5px;color:var(--ink-3);margin-inline-start:auto}
.paraf .pbody{padding:9px 10px;font-size:12px;line-height:1.7;color:var(--ink-2)}
.paraf .pbody .quote{border-inline-start:2px solid var(--accent);padding:3px 8px;background:var(--paper-2);margin-bottom:6px;font-size:11px}
.paraf .pfoot{display:flex;gap:9px;align-items:center;padding:8px 10px;border-top:1px solid var(--rule-soft);font-family:var(--mono);font-size:9.5px}
.paraf .pfoot .a{color:var(--accent-ink)}
.paraf-compose{display:grid;grid-template-columns:30px 1fr;gap:9px;padding:11px 14px;border-top:1px solid var(--rule)}
.paraf-compose textarea{width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:8px;font-size:12px;
  resize:none;outline:none;min-height:54px;font-family:var(--sans)}
.paraf-compose .pca{display:flex;gap:7px;align-items:center;margin-top:7px;flex-wrap:wrap}
',
'screen'=>'
<div class="inbox-h">
  <div class="ih"><h2>نامه‌ها</h2><button class="btn primary sm" data-open="dr-compose">'.ic('plus',12).'نامهٔ جدید</button></div>
  <div class="isearch">'.ic('search',12).'<input placeholder="جستجو در صندوق دریافتی…"></div>
</div>
<div class="toolbar" data-select style="background:var(--paper-2)">
  <span class="chip on">'.ic('letters',11).'دریافتی <b>۳ نو</b></span>
  <span class="chip">ارسالی <b style="font-weight:500">۲۸</b></span>
  <span class="chip">پیش‌نویس <b style="font-weight:500">۲</b></span>
  <span class="chip">'.ic('star',11).'نشان‌شده <b style="font-weight:500">۴</b></span>
  <span class="chip">'.ic('archive',11).'آرشیو <b style="font-weight:500">۱۴۲</b></span>
  <a class="chip" href="secretariat.html">دبیرخانه <span class="adv" style="font-family:var(--mono);font-size:8.5px;background:var(--accent-soft);color:var(--accent-ink);padding:1px 4px">پ</span></a>
</div>

<div class="sl">دریافتی · ۳ نخوانده</div>
<div class="lrow2 unread on" data-open="dr-letter">
  <span class="pin">'.ic('pin',10).'</span>
  <div class="r1"><span class="num">۱۴۰۴/۲۲۹</span><span class="urg">فوری</span><span class="when">۲۵ ارد · ۱۶:۴۰</span></div>
  <div class="from">مهندس عابدی · مدیرعامل</div>
  <div class="sub">درخواست بازبینی بودجهٔ فصلی Q۳ تا پایان هفته</div>
  <div class="r3"><span class="tag in">وارده</span><span class="tag urgent">حقوقی</span><span>'.ic('attach',10).'۲</span></div>
</div>
<div class="lrow2 unread" data-open="dr-letter">
  <div class="r1"><span class="num">۱۴۰۴/۲۲۸</span><span class="when">۲۵ ارد · ۱۱:۰۲</span></div>
  <div class="from">دبیرخانه — دفتر مدیریت</div>
  <div class="sub">ابلاغ صورت‌جلسهٔ کمیتهٔ نظارت بر کیفیت</div>
  <div class="r3"><span class="tag in">وارده</span><span>'.ic('attach',10).'۱</span></div>
</div>
<div class="lrow2 unread" data-open="dr-letter">
  <div class="r1"><span class="num">۱۴۰۴/۲۲۵</span><span class="when">۲۴ ارد · ۹:۳۰</span></div>
  <div class="from">سارا فروزان · سرپرست برند</div>
  <div class="sub">تحویل assetهای نهایی هویت بصری پروژهٔ ملت</div>
  <div class="r3"><span class="tag in">وارده</span><span>'.ic('attach',10).'۵</span></div>
</div>
<div class="sl">پیش‌تر</div>
<div class="lrow2 read" data-open="dr-letter">
  <div class="r1"><span class="num">۱۴۰۴/۲۲۲</span><span class="when">۲۲ ارد</span></div>
  <div class="from">شما → ع. رحمانی</div>
  <div class="sub">پاسخ به استعلام دسترسی API انتقال داده</div>
  <div class="r3"><span class="tag out">صادره</span></div>
</div>
<div class="lrow2 read" data-open="dr-letter">
  <div class="r1"><span class="num">۱۴۰۴/۲۱۹</span><span class="when">۲۰ ارد</span></div>
  <div class="from">مریم احمدی · سرپرست پروژه</div>
  <div class="sub">جمع‌بندی مصوبات جلسهٔ هفتگی شمارهٔ ۸</div>
  <div class="r3"><span class="tag in">وارده</span><span>'.ic('attach',10).'۳</span></div>
</div>
<div class="lrow2 read" data-open="dr-letter">
  <div class="r1"><span class="num">۱۴۰۴/۲۱۴</span><span class="when">۱۸ ارد</span></div>
  <div class="from">شما → دبیرخانه</div>
  <div class="sub">درخواست ثبت قرارداد همکاری فاز ۲ پاسارگاد</div>
  <div class="r3"><span class="tag out">صادره</span><span>'.ic('attach',10).'۱</span></div>
</div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-letter"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>نمای نامه</h3></div>
  <div class="lv-toolbar">
    <button class="btn primary sm">'.ic('reply',12).'پاسخ</button>
    <button class="btn sm">'.ic('fwd',12).'ارجاع</button>
    <button class="btn sm">'.ic('tasks',12).'تبدیل به وظیفه</button>
    <span class="tdiv"></span>
    <button class="bicon sm">'.ic('star',13).'</button>
    <button class="bicon sm">'.ic('print',13).'</button>
    <button class="bicon sm">'.ic('archive',13).'</button>
  </div>
  <div class="lv-pages"><span>نامهٔ ۱ از ۲۲ در دریافتی</span><span class="pg"><button>'.ic('fwd',12).'</button><button>'.ic('back',12).'</button></span></div>
  <div class="dbody">
    <div class="lv-paper">
      <div class="letterhead">
        <div class="org"><span class="seal">م</span><div class="on"><b>آژانس تجریش</b><span>دفتر مدیریت · پنج‌شنبه ۲۵ اردیبهشت ۱۴۰۴</span></div></div>
        <div class="reg"><div class="rl">شمارهٔ ثبت</div><div class="rn">۱۴۰۴/۲۲۹</div><div class="ra">پیوست: ۲ سند</div></div>
      </div>
      <div class="lv-meta">
        <span class="mk">از</span><span class="mv"><span class="av r s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ع</span>مهندس عابدی · مدیرعامل</span>
        <span class="mk">تاریخ</span><span class="mv mono" style="font-size:10.5px">۲۵ اردیبهشت ۱۴۰۴ · ۱۶:۴۰</span>
        <span class="mk">به</span><span class="mv"><span class="pill">نیما کاظمی</span><span class="pill">مریم احمدی</span></span>
        <span class="mk">سطح</span><span class="mv"><span class="tag urgent">فوری</span><span class="mono" style="font-size:9px;color:var(--ink-3)">پاسخ تا ۲۸ اردی</span></span>
        <span class="mk">رونوشت</span><span class="mv"><span class="pill">رضا یاوری</span><span class="pill">سارا فروزان</span><span class="mono" style="font-size:9px;color:var(--ink-3)">+ ۲ نفر</span></span>
        <span class="mk">طبقه</span><span class="mv mono" style="font-size:10px;color:var(--ink-3)">داخلی · غیرمحرمانه</span>
      </div>
      <div class="lv-subject"><div class="sp">موضوع</div><div class="st">درخواست بازبینی بودجهٔ فصلی Q۳ تا پایان هفته</div></div>
      <div class="lv-body">
        <div>با سلام و احترام،</div>
        <div>با عنایت به نزدیک‌شدن به پایان فصل و لزوم جمع‌بندی هزینه‌های جاری، خواهشمند است نسبت به بازبینی و تأیید موارد زیر تا پایان هفتهٔ جاری اقدام فرمایید:</div>
        <ol>
          <li>به‌روزرسانی برآورد هزینهٔ پروژهٔ <b>MELLAT-۲۴</b> بر اساس تغییرات فاز طراحی.</li>
          <li>بررسی انحراف بودجهٔ پروژهٔ <b>PASAR-۱۸</b> و ارائهٔ دلایل.</li>
          <li>تأیید سقف هزینهٔ کمپین تابستان ایرانسل.</li>
          <li>ارسال گزارش نقدینگی به واحد مالی.</li>
        </ol>
        <div>با تشکر و احترام،</div>
        <div class="sig"><span class="sm">م.ع</span><span class="si">مهندس عابدی<br>مدیرعامل · ۲۵ اردیبهشت ۱۴۰۴</span></div>
      </div>
      <div class="lv-att">
        <h5>پیوست · ۲ فایل</h5>
        <div class="att-tile"><span class="fic">XLSX</span><div><div class="anm">budget-Q3-draft.xlsx</div><div class="asz">۴۸ KB</div></div><button class="bicon sm">'.ic('download',13).'</button></div>
        <div class="att-tile"><span class="fic">PDF</span><div><div class="anm">cashflow-report.pdf</div><div class="asz">۲۱۲ KB · ۸ صفحه</div></div><button class="bicon sm">'.ic('download',13).'</button></div>
      </div>
      <div class="lv-att" style="background:var(--paper)">
        <h5>سابقهٔ مشاهده · ۲ از ۴ گیرنده دیده‌اند</h5>
        <div class="receipt"><span class="av r s26 g">ن.ک</span><div><div class="rn2">نیما کاظمی</div><div class="rr">گیرندهٔ اصلی</div></div><span class="rw read">دیده ۲۶ ارد · ۹:۳۸</span></div>
        <div class="receipt"><span class="av r s26" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span><div><div class="rn2">مریم احمدی</div><div class="rr">گیرندهٔ اصلی</div></div><span class="rw read">دیده ۲۵ ارد</span></div>
        <div class="receipt"><span class="av r s26" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200)">ر.ی</span><div><div class="rn2">رضا یاوری</div><div class="rr">رونوشت</div></div><span class="rw unread">هنوز دیده نشده</span></div>
        <div class="receipt"><span class="av r s26" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280)">س.ف</span><div><div class="rn2">سارا فروزان</div><div class="rr">رونوشت</div></div><span class="rw unread">هنوز دیده نشده</span></div>
      </div>
    </div>
    <div style="padding:0 14px 4px;border-top:2px solid var(--ink);background:var(--paper-2)">
      <div class="sl" style="padding-inline:0">پاراف‌ها<span class="c">۲ پاراف · ۱ منتظر تصمیم</span></div>
      <div class="paraf" style="margin-bottom:9px">
        <div class="ph2"><span class="av r s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60)">م.ا</span>
          <div class="pw"><b>مریم احمدی</b><span>سرپرست پروژه</span></div><span class="pt">۲۶ ارد · ۸:۵۰</span></div>
        <div class="pbody">برآورد هزینهٔ MELLAT-۲۴ به‌روزرسانی شد و در شیت پیوست قرار گرفت. منتظر تأیید نهایی هستیم.</div>
        <div class="pfoot"><span class="pill done"><span class="d"></span>پاسخ ثبت شد</span><span class="a">پاسخ به پاراف</span><span class="a">پیوست</span></div>
      </div>
      <div class="paraf deciding" style="margin-bottom:11px">
        <div class="ph2"><span class="av r s28 g">ن.ک</span>
          <div class="pw"><b>نیما کاظمی</b><span>مدیر پروژه · شما</span></div><span class="pt">منتظر</span></div>
        <div class="pbody"><div class="quote">انحراف بودجهٔ PASAR-۱۸ به‌دلیل افزایش دامنهٔ فاز ۲ است.</div>تصمیم نهایی دربارهٔ سقف هزینه با مدیرعامل است.</div>
        <div class="pfoot"><span class="pill late"><span class="d"></span>منتظر تصمیم مدیرعامل</span><span class="a">پاسخ سریع</span><span class="a">تبدیل به وظیفه</span></div>
      </div>
    </div>
    <div class="paraf-compose">
      <span class="av r s28 g">ن.ک</span>
      <div><textarea placeholder="پاراف جدید — به این نامه پاسخ بدهید…"></textarea>
        <div class="pca">'.ic('attach',13).'<span class="mono" style="font-size:9.5px;color:var(--ink-3)">پیوست</span>'.ic('at',13).'<span class="mono" style="font-size:9.5px;color:var(--ink-3)">منشن</span>
        <span class="tb-sp" style="flex:1"></span><button class="btn sm">پیش‌نویس</button><button class="btn primary sm">ثبت پاراف</button></div></div>
    </div>
  </div>
</div></div>

<div class="drawer" id="dr-compose"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>نامهٔ جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="frow"><span class="fk">گیرنده</span><span class="fv"><span class="chip add">'.ic('plus',11).' افزودن</span></span></div>
    <div class="frow"><span class="fk">رونوشت</span><span class="fv"><span class="chip add">'.ic('plus',11).' افزودن</span></span></div>
    <div class="frow"><span class="fk">موضوع</span><span class="fv" style="color:var(--ink-4)">موضوع نامه…</span></div>
    <div class="frow"><span class="fk">سطح</span><span class="fv"><span class="seg"><button class="on">عادی</button><button>فوری</button><button>محرمانه</button></span></span></div>
    <div style="padding:11px 14px"><textarea style="width:100%;border:1px solid var(--rule);background:var(--paper-2);padding:9px;font-size:12.5px;min-height:120px;resize:none;outline:none;font-family:var(--sans)" placeholder="متن نامه…"></textarea></div>
    <div style="display:flex;gap:7px;padding:0 14px 12px"><button class="btn">'.ic('attach',12).'پیوست</button><span class="tb-sp" style="flex:1"></span><button class="btn">ذخیرهٔ پیش‌نویس</button><button class="btn primary">'.ic('send',12).'ارسال</button></div>
  </div>
</div></div>
',
];
