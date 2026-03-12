<?php
$P['projects'] = [
'title'=>'پروژه‌ها','label'=>'E.01 Projects List','active'=>'projects',
'css'=>'
.page-h{padding:12px 14px 0;background:var(--paper);border-bottom:1px solid var(--rule)}
.page-h h1{font-size:21px;font-weight:600;margin:7px 0 0;letter-spacing:-.01em}
.page-h .sub{font-size:11px;color:var(--ink-3);margin-top:5px}
.page-h .sub b{color:var(--ink-2);font-weight:600}
.page-h .pacts{display:flex;gap:7px;padding:11px 0 11px;overflow-x:auto}
.stats.scroll{display:flex;overflow-x:auto}
.stats.scroll .st{flex:0 0 auto;min-width:118px}
.stats .st .ic-blk{float:inline-end;width:30px;height:30px;border:1px solid var(--rule);display:grid;place-items:center;color:var(--ink-3);margin-top:-2px}
.fchips{display:flex;gap:6px;padding:9px 12px;background:var(--paper-2);border-bottom:1px solid var(--rule);overflow-x:auto;align-items:center}
.fchips .fl{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);flex:0 0 auto}
.fchips .fc{display:inline-flex;gap:5px;align-items:center;padding:3px 8px;border:1px solid var(--rule-strong);background:var(--paper);font-size:11px;flex:0 0 auto}
.fchips .fc .x{font-family:var(--mono);color:var(--ink-3)}
.fchips .clr{font-family:var(--mono);font-size:10px;color:var(--accent-ink);margin-inline-start:auto;flex:0 0 auto}
.pcard{background:var(--paper);border:1px solid var(--rule);margin:12px 14px}
.pcard.late{border-color:color-mix(in oklch,var(--warn),transparent 55%)}
.pcard.done{background:var(--paper-2)}
.pcard .tagbar{height:4px;background:var(--accent)}
.pc-head{display:flex;align-items:flex-start;gap:8px;padding:11px 12px 8px}
.pc-head .pcn{font-size:14px;font-weight:600;flex:1;line-height:1.35}
.pc-head .pcm{font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px}
.pc-new{font-family:var(--mono);font-size:9px;background:var(--accent-soft);color:var(--accent-ink);padding:2px 6px;flex:0 0 auto}
.pc-status{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:0 12px 8px}
.pc-status .pct{font-family:var(--mono);font-size:13px;font-weight:500}
.pc-status .pct span{font-size:9px;color:var(--ink-3)}
.pc-bar{margin:0 12px 9px}
.pc-chart{padding:0 12px 9px}
.pc-chart .cbar{display:flex;height:14px;border:1px solid var(--rule)}
.pc-chart .cbar span{display:block}
.pc-chart .cbar .s-done{background:var(--ok)}.pc-chart .cbar .s-prog{background:var(--accent)}
.pc-chart .cbar .s-wait{background:var(--info)}.pc-chart .cbar .s-late{background:var(--warn)}
.pc-chart .cbar .s-pend{background:var(--paper-sunk)}
.pc-chart .clabels{display:flex;gap:10px;margin-top:6px;font-family:var(--mono);font-size:8.5px;color:var(--ink-3);flex-wrap:wrap}
.pc-chart .clabels i{width:6px;height:6px;display:inline-block;margin-inline-end:3px;vertical-align:0}
.pc-foot{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:9px 12px;border-top:1px solid var(--rule-soft);background:var(--paper-2)}
.pc-foot .due{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.pc-foot .due.urgent{color:var(--warn)}
.new-tile{border:1px dashed var(--rule-strong);margin:12px 14px;padding:20px 14px;text-align:center;color:var(--ink-3)}
.new-tile b{display:block;font-size:13px;color:var(--ink);font-weight:600;margin:7px 0 3px}
.new-tile span{font-size:10.5px}
.ctx-sec{padding:11px 14px;border-bottom:1px solid var(--rule-soft)}
.ctx-sec h5{font-family:var(--mono);font-size:9.5px;text-transform:uppercase;letter-spacing:.05em;color:var(--ink-3);margin-bottom:9px;display:flex;justify-content:space-between}
.ctx-row{display:flex;align-items:center;gap:9px;padding:6px 0;font-size:12.5px}
.ctx-row .ck{width:15px;height:15px;border:1.5px solid var(--rule-strong);background:var(--paper);flex:0 0 auto;position:relative}
.ctx-row .ck.on{background:var(--ink);border-color:var(--ink)}
.ctx-row .ck.on::after{content:"";position:absolute;inset-inline-start:4px;top:0;width:4px;height:8px;border:solid var(--paper);border-width:0 1.5px 1.5px 0;transform:rotate(45deg)}
.ctx-row .cl{flex:1}
.ctx-row .cc{font-family:var(--mono);font-size:10px;color:var(--ink-3)}
.range-row{display:flex;gap:7px;align-items:center}
.range-row .di{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:6px 8px;font-family:var(--mono);font-size:10.5px;text-align:center}
',
'screen'=>'
<div class="page-h">
  <div class="crumb"><span>میزکار</span><span class="sep">/</span><span>پروژه‌ها</span></div>
  <h1>پروژه‌ها</h1>
  <div class="sub"><b>۷</b> پروژهٔ فعال · <b>۲</b> آرشیو · <b>۱۸۲</b> وظیفهٔ باز در کل میزکار</div>
  <div class="pacts">
    <button class="btn" data-open="dr-import">'.ic('letters',12).'Import از ترلو</button>
    <button class="btn primary" data-open="dr-newproject">'.ic('plus',12).'پروژهٔ جدید</button>
  </div>
</div>

<div class="stats scroll">
  <div class="st accent"><div class="ic-blk">'.ic('projects',14).'</div><div class="k">پروژه‌های فعال</div><div class="v">۷</div><div class="dl">از ۹</div></div>
  <div class="st"><div class="ic-blk">'.ic('clock',14).'</div><div class="k">جاری</div><div class="v">۴</div><div class="dl">روی روال</div></div>
  <div class="st warn"><div class="ic-blk">'.ic('tri',14).'</div><div class="k">تأخیر / ریسک</div><div class="v">۲</div><div class="dl">نیازمند توجه</div></div>
  <div class="st"><div class="ic-blk">'.ic('clock',14).'</div><div class="k">منتظر تأیید</div><div class="v">۱</div><div class="dl">نزد کارفرما</div></div>
  <div class="st ok"><div class="ic-blk">'.ic('check',14).'</div><div class="k">تکمیل · ۳۰ روز</div><div class="v">۳</div><div class="dl">تحویل‌شده</div></div>
</div>

<div class="toolbar" data-select style="background:var(--paper-2)">
  <span class="seg"><button class="on">پروژه‌های من ۴</button><button>کل میزکار ۹</button><button>دارای تأخیر ۲</button><button>آرشیو ۱۸</button></span>
</div>
<div class="toolbar">
  <div class="tsearch">'.ic('search',12).'<input placeholder="جستجو در پروژه‌ها، کارفرما، عضو…"></div>
  <button class="chip" data-open="dr-sort">'.ic('sort',11).' مرتب‌سازی: <b>سررسید نزدیک‌تر</b>'.ic('caret',11).'</button>
  <button class="chip" data-open="dr-filter">'.ic('filter',11).' فیلتر <b>· ۳</b></button>
  <span class="seg" data-select><button class="on">'.ic('grid',12).'</button><button>'.ic('rows',12).'</button></span>
</div>
<div class="fchips">
  <span class="fl">فیلترها:</span>
  <span class="fc">جاری<span class="x">×</span></span>
  <span class="fc">عضو: من<span class="x">×</span></span>
  <span class="fc">سررسید: تا ۳۰ خرداد<span class="x">×</span></span>
  <span class="fc" style="border-style:dashed;color:var(--ink-3)" data-open="dr-filter">'.ic('plus',10).' افزودن فیلتر</span>
  <span class="clr">پاک‌کردن همه</span>
</div>

<a class="pcard" href="kanban.html">
  <div class="tagbar" style="background:oklch(0.55 0.10 240)"></div>
  <div class="pc-head"><div><div class="pcn">بازطراحی سایت ملت</div><div class="pcm">MELLAT-۲۴ · بانک ملت</div></div><span class="pc-new">۷ نو</span></div>
  <div class="pc-status"><span class="pill prog"><span class="d"></span>درحال انجام</span><span class="pct">۶۸٪ <span>تکمیل</span></span></div>
  <div class="bar pc-bar"><i style="width:68%"></i><span class="today-mark" style="inset-inline-start:72%"></span></div>
  <div class="pc-chart"><div class="cbar"><span class="s-done" style="width:55%"></span><span class="s-prog" style="width:20%"></span><span class="s-wait" style="width:8%"></span><span class="s-pend" style="width:17%"></span></div>
    <div class="clabels"><span><i style="background:var(--ok)"></i>۱۰ تکمیل</span><span><i style="background:var(--accent)"></i>۴ جاری</span><span><i style="background:var(--info)"></i>۱ منتظر</span><span><i style="background:var(--paper-sunk)"></i>۳ بازنشده</span></div></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:var(--accent);color:#fff;border-color:var(--paper)">ن.ک</span><span class="av r s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:var(--paper)">م.ا</span><span class="av r s24" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200);border-color:var(--paper)">ر.ی</span><span class="av r s24" style="border-color:var(--paper)">+۲</span></div><span class="due">۱۴ خرداد · ۱۸ روز</span></div>
</a>

<div class="pcard late" data-href="kanban.html">
  <div class="tagbar" style="background:oklch(0.62 0.13 28)"></div>
  <div class="pc-head"><div><div class="pcn">اپ بانکی پاسارگاد</div><div class="pcm">PASAR-۱۸ · بانک پاسارگاد · پیشرفته</div></div><span class="pc-new">۳ نو</span></div>
  <div class="pc-status"><span class="pill late"><span class="d"></span>۲ وظیفهٔ معوق</span><span class="pct" style="color:var(--warn)">۵۱٪ <span>تکمیل</span></span></div>
  <div class="bar pc-bar"><i class="warn" style="width:51%"></i><span class="today-mark" style="inset-inline-start:62%"></span></div>
  <div class="pc-chart"><div class="cbar"><span class="s-done" style="width:45%"></span><span class="s-prog" style="width:14%"></span><span class="s-late" style="width:14%"></span><span class="s-pend" style="width:27%"></span></div>
    <div class="clabels"><span><i style="background:var(--ok)"></i>۶ تکمیل</span><span><i style="background:var(--accent)"></i>۳ جاری</span><span><i style="background:var(--warn)"></i>۲ تأخیر</span><span><i style="background:var(--paper-sunk)"></i>۳ بازنشده</span></div></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30);border-color:var(--paper)">ع.ر</span><span class="av r s24" style="background:var(--accent);color:#fff;border-color:var(--paper)">ن.ک</span></div><span class="due urgent">۸ خرداد · ۱۲ روز</span></div>
</div>

<div class="pcard" data-href="kanban.html">
  <div class="tagbar" style="background:oklch(0.60 0.10 130)"></div>
  <div class="pc-head"><div><div class="pcn">کمپین تابستان ایرانسل</div><div class="pcm">ICELL-SUMMER · ایرانسل</div></div></div>
  <div class="pc-status"><span class="pill prog"><span class="d"></span>درحال انجام</span><span class="pct">۳۴٪ <span>تکمیل</span></span></div>
  <div class="bar pc-bar"><i style="width:34%"></i><span class="today-mark" style="inset-inline-start:28%"></span></div>
  <div class="pc-chart"><div class="cbar"><span class="s-done" style="width:30%"></span><span class="s-prog" style="width:26%"></span><span class="s-pend" style="width:44%"></span></div>
    <div class="clabels"><span><i style="background:var(--ok)"></i>۷ تکمیل</span><span><i style="background:var(--accent)"></i>۶ جاری</span><span><i style="background:var(--paper-sunk)"></i>۹ بازنشده</span></div></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130);border-color:var(--paper)">ن.م</span><span class="av r s24" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280);border-color:var(--paper)">س.ف</span><span class="av r s24" style="border-color:var(--paper)">+۳</span></div><span class="due">۲۲ خرداد · ۲۶ روز</span></div>
</div>

<div class="pcard" data-href="kanban.html">
  <div class="tagbar" style="background:oklch(0.55 0.07 230)"></div>
  <div class="pc-head"><div><div class="pcn">گزارش سالانه نوین</div><div class="pcm">NOVIN-AR۲۴ · بانک خاورمیانه</div></div><span class="pc-new">۲ نو</span></div>
  <div class="pc-status"><span class="pill wait"><span class="d"></span>منتظر تأیید کارفرما</span><span class="pct">۸۹٪ <span>تکمیل</span></span></div>
  <div class="bar pc-bar"><i class="info" style="width:89%"></i><span class="today-mark" style="inset-inline-start:78%"></span></div>
  <div class="pc-chart"><div class="cbar"><span class="s-done" style="width:80%"></span><span class="s-wait" style="width:11%"></span><span class="s-pend" style="width:9%"></span></div>
    <div class="clabels"><span><i style="background:var(--ok)"></i>۲۰ تکمیل</span><span><i style="background:var(--info)"></i>۲ منتظر</span><span><i style="background:var(--paper-sunk)"></i>۲ بازنشده</span></div></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30);border-color:var(--paper)">ع.ر</span><span class="av r s24" style="background:var(--accent);color:#fff;border-color:var(--paper)">ن.ک</span></div><span class="due">۳۰ خرداد · ۳۴ روز</span></div>
</div>

<div class="pcard" data-href="kanban.html">
  <div class="tagbar" style="background:oklch(0.55 0.12 30)"></div>
  <div class="pc-head"><div><div class="pcn">هویت بصری دیجی‌کالا — فاز ۲</div><div class="pcm">DKBRAND-۰۲ · دیجی‌کالا</div></div></div>
  <div class="pc-status"><span class="pill prog"><span class="d"></span>تازه آغاز شده</span><span class="pct">۲۲٪ <span>تکمیل</span></span></div>
  <div class="bar pc-bar"><i style="width:22%"></i><span class="today-mark" style="inset-inline-start:18%"></span></div>
  <div class="pc-chart"><div class="cbar"><span class="s-done" style="width:18%"></span><span class="s-prog" style="width:24%"></span><span class="s-pend" style="width:58%"></span></div>
    <div class="clabels"><span><i style="background:var(--ok)"></i>۳ تکمیل</span><span><i style="background:var(--accent)"></i>۴ جاری</span><span><i style="background:var(--paper-sunk)"></i>۱۰ بازنشده</span></div></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280);border-color:var(--paper)">س.ف</span></div><span class="due">۵ تیر · ۴۹ روز</span></div>
</div>

<div class="pcard" data-href="kanban.html">
  <div class="tagbar" style="background:oklch(0.55 0.07 230)"></div>
  <div class="pc-head"><div><div class="pcn">اپ مدیریت سفارش پاکارفود</div><div class="pcm">PAKAR-OPS · پاکارفود</div></div><span class="pc-new" style="background:var(--info);color:#fff">شروع</span></div>
  <div class="pc-status"><span class="pill"><span class="d" style="background:var(--info)"></span>کشف و تعریف</span><span class="pct">۱۲٪ <span>تکمیل</span></span></div>
  <div class="bar pc-bar"><i style="width:12%"></i><span class="today-mark" style="inset-inline-start:9%"></span></div>
  <div class="pc-chart"><div class="cbar"><span class="s-done" style="width:9%"></span><span class="s-prog" style="width:18%"></span><span class="s-pend" style="width:73%"></span></div>
    <div class="clabels"><span><i style="background:var(--ok)"></i>۱ تکمیل</span><span><i style="background:var(--accent)"></i>۲ جاری</span><span><i style="background:var(--paper-sunk)"></i>۹ بازنشده</span></div></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200);border-color:var(--paper)">ر.ی</span><span class="av r s24" style="border-color:var(--paper)">+۴</span></div><span class="due">۱۲ تیر · ۵۶ روز</span></div>
</div>

<div class="pcard done" data-href="kanban.html">
  <div class="tagbar" style="background:oklch(0.58 0.10 150)"></div>
  <div class="pc-head"><div><div class="pcn">وب‌سایت کانون پرورش فکری</div><div class="pcm">KANUN-WEB · کانون پرورش</div></div></div>
  <div class="pc-status"><span class="pill done"><span class="d"></span>تکمیل · ۲ روز پیش</span><span class="pct">۱۰۰٪</span></div>
  <div class="bar pc-bar"><i class="ok" style="width:100%"></i></div>
  <div class="pc-foot"><div class="stack"><span class="av r s24" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:var(--paper)">م.ا</span><span class="av r s24" style="background:var(--accent);color:#fff;border-color:var(--paper)">ن.ک</span></div><span class="due">تحویل شد ۲۴ اردیبهشت</span></div>
</div>

<div class="new-tile" data-open="dr-newproject">'.ic('plus',20).'<b>پروژهٔ جدید</b><span>از صفر، از یک الگو، یا با ورود از ترلو/اکسل</span></div>
<div class="epad"></div>
',
'drawers'=>'
<div class="drawer" id="dr-filter"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>فیلتر پروژه‌ها</h3><button class="btn sm">بازنشانی</button></div>
  <div class="dbody">
    <div class="ctx-sec"><h5>وضعیت<span>۵</span></h5>
      <div class="ctx-row"><span class="ck on"></span><span class="dot prog"></span><span class="cl">درحال انجام</span><span class="cc">۴</span></div>
      <div class="ctx-row"><span class="ck on"></span><span class="dot warn"></span><span class="cl">دارای تأخیر</span><span class="cc">۲</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="dot info"></span><span class="cl">منتظر تأیید</span><span class="cc">۱</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="dot ok"></span><span class="cl">تکمیل‌شده</span><span class="cc">۳</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="dot idle"></span><span class="cl">آرشیو</span><span class="cc">۱۸</span></div>
    </div>
    <div class="ctx-sec"><h5>عضو<span>۵ از ۹</span></h5>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">من (نیما کاظمی)</span><span class="cc">۴</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">مریم احمدی</span><span class="cc">۵</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">علی رحمانی</span><span class="cc">۴</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">سارا فروزان</span><span class="cc">۳</span></div>
      <div class="ctx-row"><span class="cl" style="color:var(--accent-ink);font-family:var(--mono);font-size:11px">+ ۵ عضو دیگر</span></div>
    </div>
    <div class="ctx-sec"><h5>کارفرما<span>۹</span></h5>
      <div class="ctx-row"><span class="ck"></span><span class="cl">بانک ملت</span><span class="cc">۱</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">بانک پاسارگاد</span><span class="cc">۱</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">ایرانسل</span><span class="cc">۲</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">دیجی‌کالا</span><span class="cc">۱</span></div>
      <div class="ctx-row"><span class="cl" style="color:var(--accent-ink);font-family:var(--mono);font-size:11px">+ ۵ مورد دیگر</span></div>
    </div>
    <div class="ctx-sec"><h5>بازهٔ سررسید</h5>
      <div class="range-row"><span class="di">۲۶ اردی ۱۴۰۴</span>'.ic('back',12).'<span class="di">۳۰ خرداد ۱۴۰۴</span></div>
    </div>
    <div class="ctx-sec"><h5>برچسب پلن</h5>
      <div class="ctx-row"><span class="ck"></span><span class="cl">پایه</span><span class="cc">۲</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">تجاری</span><span class="cc">۴</span></div>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">پیشرفته</span><span class="cc">۳</span></div>
    </div>
    <div class="ctx-sec" style="border-bottom:none"><h5>گزینه‌ها</h5>
      <div class="ctx-row"><span class="ck on"></span><span class="cl">فقط پروژه‌های پین‌شده</span></div>
      <div class="ctx-row"><span class="ck"></span><span class="cl">نمایش آرشیوها</span></div>
    </div>
    <div style="padding:12px 14px"><button class="btn primary block" data-close>اعمال فیلتر</button></div>
  </div>
</div></div>
<div class="drawer" id="dr-newproject"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>پروژهٔ جدید</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="fld"><label>نام پروژه</label><input placeholder="مثلاً: بازطراحی سایت ملت"></div>
    <div class="fld"><label>کارفرما</label><input placeholder="نام کارفرما…"></div>
    <div class="fld"><label>شناسهٔ پروژه</label><input placeholder="MELLAT-۲۴"></div>
    <div class="fld"><label>رنگ پروژه</label><div class="swrow"><span class="sw-btn on" style="background:oklch(0.55 0.10 240)"></span><span class="sw-btn" style="background:oklch(0.58 0.10 150)"></span><span class="sw-btn" style="background:oklch(0.62 0.13 28)"></span><span class="sw-btn" style="background:oklch(0.60 0.10 130)"></span><span class="sw-btn" style="background:oklch(0.55 0.07 230)"></span></div></div>
    <div class="fld"><label>پلن</label><span class="seg" data-select><button>پایه</button><button>تجاری</button><button class="on">پیشرفته</button></span></div>
    <div class="fld" style="border-bottom:none"><label>شیوهٔ ساخت</label><div class="swrow"><span class="chip on" data-toggle>از صفر</span><span class="chip" data-toggle>از الگو</span><span class="chip" data-open="dr-import">ورود از ترلو/اکسل</span></div></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ساخت پروژه</button></div>
</div></div>
<div class="drawer" id="dr-import"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>ورود داده از منبع خارجی</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody" data-select>
    <div class="opt-row on"><span class="ock"></span>'.ic('board',15).'<span class="ox"><b style="font-weight:500">ترلو</b> — برد و کارت‌ها</span></div>
    <div class="opt-row"><span class="ock"></span>'.ic('excel',15).'<span class="ox"><b style="font-weight:500">اکسل / CSV</b> — فایل ستونی</span></div>
    <div class="opt-row"><span class="ock"></span>'.ic('tasks',15).'<span class="ox"><b style="font-weight:500">آسانا</b> — پروژه و وظایف</span></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>ادامهٔ ورود</button></div>
</div></div>
',
];
