<?php
$P['chat-conversation'] = [
'title'=>'نمای گفتگو','label'=>'D.02 Chat / Conversation view','active'=>'chat',
'back'=>'chat.html','topTitle'=>'گروه پروژهٔ بازطراحی سایت ملت','topSub'=>'۶ عضو · ۴ آنلاین · مریم در حال نوشتن…',
'topActions'=>'<button class="tb-btn" data-open="dr-cvdetails">'.ic('users',18).'</button><button class="tb-btn" data-open="dr-cvmenu">'.ic('more',18).'</button>',
'css'=>'
.screen{overflow:hidden;display:flex;flex-direction:column}
.cv-bar{display:flex;gap:7px;padding:8px 12px;border-bottom:1px solid var(--rule);background:var(--paper);overflow-x:auto;flex:0 0 auto}
.cv-body{flex:1;overflow-y:auto;padding:16px 14px 12px;display:flex;flex-direction:column;gap:4px;background:var(--bg)}
.date-sep{text-align:center;margin:12px 0 8px;position:relative;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);letter-spacing:.05em;text-transform:uppercase}
.date-sep::before,.date-sep::after{content:"";position:absolute;top:50%;width:calc(50% - 70px);height:1px;background:var(--rule)}
.date-sep::before{inset-inline-start:0}.date-sep::after{inset-inline-end:0}
.sys-msg{align-self:center;text-align:center;font-family:var(--mono);font-size:9.5px;color:var(--ink-3);padding:6px 12px;margin:6px auto;background:var(--paper-2);border:1px solid var(--rule-soft)}
.msg{display:grid;grid-template-columns:30px 1fr;gap:8px;max-width:84%;align-self:flex-start;padding:3px 0}
.msg.mine{align-self:flex-end;grid-template-columns:1fr 30px}
.msg.mine .ac{order:2}.msg.mine .bc{order:1}
.msg .ac{display:flex;align-items:flex-end}
.msg .ac .av{width:30px;height:30px;font-size:10.5px}
.msg .bc{min-width:0}
.msg .author{font-size:11px;font-weight:600;margin-bottom:3px;padding-inline-start:2px}
.msg.mine .author{text-align:end;padding-inline:0 2px}
.bubble{background:var(--paper);border:1px solid var(--rule);padding:9px 12px;font-size:13px;line-height:1.7}
.msg.mine .bubble{background:var(--accent-soft);border-color:transparent}
.bubble .quote{border-inline-start:2px solid var(--accent);padding:4px 8px;margin-bottom:7px;background:var(--paper-2);font-size:11.5px}
.bubble .quote .qa{font-weight:500;color:var(--accent-ink);font-size:10.5px;margin-bottom:2px}
.bubble .quote .qt{color:var(--ink-2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.bubble .ment{color:var(--accent-ink);background:rgba(0,0,0,.05);padding:0 4px;font-weight:500}
.msg .meta{display:flex;gap:6px;align-items:center;font-family:var(--mono);font-size:9px;color:var(--ink-3);margin-top:3px;padding-inline-start:2px}
.msg.mine .meta{justify-content:flex-end}
.msg .meta .edited{font-style:italic}
.msg .meta .ck{width:11px;height:11px;color:var(--ink-4)}
.msg .meta .ck.read{color:var(--accent)}
.file-att{display:grid;grid-template-columns:34px 1fr auto;gap:9px;align-items:center;padding:8px;background:var(--paper);border:1px solid var(--rule);margin-top:6px}
.msg.mine .file-att{background:rgba(255,255,255,.55)}
.file-att .fic{width:34px;height:42px;background:var(--paper-sunk);display:grid;place-items:center;font-family:var(--mono);font-size:8.5px;color:var(--ink-2);border:1px solid var(--rule)}
.file-att .fnm{font-size:12px;font-weight:500;word-break:break-all}
.file-att .fsz{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:2px}
.file-att .fdl{width:28px;height:28px;border:1px solid var(--rule);background:var(--paper);display:grid;place-items:center;color:var(--ink-2)}
.img-att{margin-top:2px;border:1px solid var(--rule);height:150px;position:relative;
  background:linear-gradient(135deg,oklch(0.88 0.04 240),oklch(0.78 0.06 260) 50%,oklch(0.82 0.05 200))}
.img-att .ilbl{position:absolute;inset:auto 8px 8px 8px;font-family:var(--mono);font-size:9px;color:var(--ink-3);background:var(--paper);padding:3px 6px;border:1px solid var(--rule)}
.poll{border:1px solid var(--rule);background:var(--paper);padding:10px;margin-top:2px}
.poll .ph{font-weight:600;font-size:12.5px}
.poll .pm{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin:3px 0 9px;display:flex;gap:9px;flex-wrap:wrap}
.poll-opt{position:relative;padding:7px 9px;border:1px solid var(--rule);margin-bottom:6px;font-size:12px;display:flex;justify-content:space-between;align-items:center;overflow:hidden;background:var(--paper)}
.poll-opt .pf{position:absolute;inset-block:0;inset-inline-start:0;background:var(--accent-soft);z-index:0}
.poll-opt .pl,.poll-opt .pp{position:relative;z-index:1}
.poll-opt.lead{border-color:var(--accent)}
.poll-opt .pp{font-family:var(--mono);font-size:10.5px;color:var(--ink-2)}
.voice-att{display:grid;grid-template-columns:30px 1fr auto;gap:10px;align-items:center;padding:3px 0}
.voice-att .vp{width:30px;height:30px;background:var(--accent);color:#fff;display:grid;place-items:center;border-radius:50%}
.voice-att .wave{display:flex;align-items:center;gap:2px;height:22px}
.voice-att .wave span{width:2px;background:var(--accent)}
.voice-att .wave span.dim{background:var(--ink-4)}
.voice-att .vd{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.typing-row{display:flex;align-items:center;gap:8px;padding:5px 2px;font-size:11.5px;color:var(--ink-3)}
.typing-row .tdots{display:inline-flex;gap:3px}
.typing-row .tdots span{width:4px;height:4px;border-radius:50%;background:var(--ink-3)}
.composer{border-top:1px solid var(--rule);background:var(--paper);padding:8px 10px 9px;flex:0 0 auto}
.compose-row{display:flex;gap:5px;align-items:flex-end}
.compose-tools{display:flex;gap:1px}
.compose-tools button{width:32px;height:32px;display:grid;place-items:center;color:var(--ink-2)}
.compose-input{flex:1;border:1px solid var(--rule);background:var(--paper-2);padding:8px 11px;font-size:13px;
  resize:none;outline:none;min-height:34px;max-height:90px;line-height:1.5;font-family:var(--sans)}
.compose-send{width:36px;height:36px;background:var(--ink);color:var(--paper);display:grid;place-items:center;flex:0 0 auto}
.compose-hints{display:flex;gap:10px;font-family:var(--mono);font-size:9px;color:var(--ink-4);margin-top:6px;flex-wrap:wrap}
.compose-hints .k{border:1px solid var(--rule);padding:0 3px;margin-inline-end:3px}
.det-cover{text-align:center;padding:18px 16px 14px;border-bottom:1px solid var(--rule)}
.det-cover .av{margin:0 auto 9px}
.det-cover .dn{font-weight:600;font-size:14.5px}
.det-cover .di{font-family:var(--mono);font-size:9.5px;color:var(--ink-3);margin-top:3px}
.det-cover .da{display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:4px;margin-top:12px}
.det-cover .da button{padding:7px 4px;border:1px solid var(--rule);background:var(--paper-2);
  font-family:var(--mono);font-size:8.5px;color:var(--ink-2);display:grid;gap:5px;place-items:center;text-transform:uppercase}
.member{display:grid;grid-template-columns:30px 1fr auto;gap:10px;padding:7px 0;align-items:center}
.member .mn{font-size:12.5px;font-weight:500}
.member .mr{font-family:var(--mono);font-size:9.5px;color:var(--ink-3)}
.member .you{background:var(--accent-soft);color:var(--accent-ink);font-family:var(--mono);font-size:8.5px;padding:1px 5px}
.pinmsg{border-inline-start:2px solid var(--accent);padding:6px 8px;margin-bottom:7px;font-size:11px;background:var(--paper-2)}
.pinmsg .pw{font-weight:500;color:var(--accent-ink)}
.pinmsg .px{color:var(--ink-2);margin-top:2px}
.shared{display:grid;grid-template-columns:1fr 1fr 1fr;gap:5px}
.shared .tile{aspect-ratio:1;border:1px solid var(--rule);background:linear-gradient(135deg,oklch(0.88 0.04 240),oklch(0.82 0.06 200))}
.shared .tile.f{background:var(--paper-2);display:grid;place-items:center;font-family:var(--mono);font-size:8.5px;color:var(--ink-2);text-align:center;padding:6px}
.shared .tile.f b{font-size:12px;color:var(--ink);display:block;margin-bottom:3px}
.linktask{display:grid;grid-template-columns:15px 1fr auto;gap:9px;padding:7px 0;align-items:center}
',
'screen'=>'
<div class="cv-bar">
  <button class="btn primary sm" data-open="dr-meeting">'.ic('video',12).'شروع جلسه</button>
  <button class="bicon sm" data-open="dr-search">'.ic('search',14).'</button>
  <button class="bicon sm" data-open="dr-filters">'.ic('filter',14).'</button>
  <button class="bicon sm" data-open="dr-jump">'.ic('jump',14).'</button>
  <button class="btn sm" data-open="dr-cvdetails">'.ic('users',12).'جزئیات گفتگو</button>
</div>

<div class="cv-body" id="cvb">
  <div class="date-sep">دیروز · ۲۵ اردیبهشت</div>

  <div class="msg">
    <div class="ac"><span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:transparent">م.ا</span></div>
    <div class="bc">
      <div class="author" style="color:oklch(0.36 0.10 60)">مریم احمدی</div>
      <div class="bubble" data-open="dr-msgmenu">تیم، فایل final-spec هدر صفحهٔ اصلی را به‌روز کردم. شامل سه واریانت لوگو + گزینه‌های تایپ هست.</div>
      <div class="bubble" data-open="dr-msgmenu" style="padding:6px">
        <div class="file-att"><span class="fic">PDF</span><div><div class="fnm">final-spec_header_v2.pdf</div><div class="fsz">۲.۴ MB · ۱۸ صفحه</div></div><span class="fdl">'.ic('download',14).'</span></div>
      </div>
      <div class="meta"><span>۱۸:۴۲</span></div>
    </div>
  </div>

  <div class="msg mine">
    <div class="ac"><span class="av r g">ن.ک</span></div>
    <div class="bc">
      <div class="author">شما</div>
      <div class="bubble" data-open="dr-msgmenu">
        <div class="quote"><div class="qa">مریم احمدی</div><div class="qt">…فایل final-spec هدر صفحهٔ اصلی را به‌روز کردم…</div></div>
        ممنون. الان نگاه می‌کنم؛ صبح اول‌وقت بازخورد می‌دم.
      </div>
      <div class="meta"><span>۱۸:۵۵</span><span class="edited">ویرایش‌شده</span><svg class="ck read i" width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 8.5l3 3 7-8M9 11l2-2"/></svg></div>
    </div>
  </div>

  <div class="sys-msg">مریم احمدی · نگار میرزایی را به گروه افزود</div>
  <div class="date-sep">امروز · ۲۶ اردیبهشت</div>

  <div class="msg">
    <div class="ac"><span class="av r" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30);border-color:transparent">ع.ر</span></div>
    <div class="bc">
      <div class="author" style="color:oklch(0.38 0.10 30)">علی رحمانی</div>
      <div class="bubble" data-open="dr-msgmenu">صبح‌بخیر همگی 👋 اسپک هدر را خواندم؛ برای حالت موبایل آیا نسخهٔ <span class="ment">@نیما کاظمی</span> از prototype آپدیت می‌شود؟</div>
      <div class="meta"><span>۸:۵۴</span></div>
    </div>
  </div>

  <div class="msg">
    <div class="ac"><span class="av r" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280);border-color:transparent">س.ف</span></div>
    <div class="bc">
      <div class="author" style="color:oklch(0.38 0.10 280)">سارا فروزان</div>
      <div class="bubble" data-open="dr-msgmenu" style="padding:6px">
        <div class="img-att"><span class="ilbl">screenshot · hero-section-v2.png · ۱۳۸۰×۸۶۰</span></div>
        <div style="padding:5px 6px 0">نسخهٔ ۲ هدر را روی صفحهٔ خانه قرار دادم. لایه‌بندی نظر شما رو می‌خواد قبل از تحویل.</div>
      </div>
      <div class="meta"><span>۹:۱۰</span></div>
    </div>
  </div>

  <div class="msg">
    <div class="ac"><span class="av r" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280);border-color:transparent">س.ف</span></div>
    <div class="bc">
      <div class="bubble" data-open="dr-msgmenu" style="padding:6px">
        <div class="poll">
          <div class="ph">برای ارتفاع هدر اصلی، کدام را انتخاب می‌کنید؟</div>
          <div class="pm"><span>۵ از ۶ رأی</span><span>یک انتخاب</span><span>بسته در ۲۰:۰۰</span></div>
          <div class="poll-opt lead"><span class="pf" style="width:60%"></span><span class="pl">۹۶px — جادار، خوانا</span><span class="pp">۳ · ۶۰٪</span></div>
          <div class="poll-opt"><span class="pf" style="width:20%"></span><span class="pl">۱۲۰px — سینمایی</span><span class="pp">۱ · ۲۰٪</span></div>
          <div class="poll-opt"><span class="pf" style="width:20%"></span><span class="pl">۷۲px — فشرده</span><span class="pp">۱ · ۲۰٪</span></div>
        </div>
      </div>
      <div class="meta"><span>۹:۱۲</span></div>
    </div>
  </div>

  <div class="msg">
    <div class="ac"><span class="av r" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:transparent">م.ا</span></div>
    <div class="bc">
      <div class="author" style="color:oklch(0.36 0.10 60)">مریم احمدی</div>
      <div class="bubble" data-open="dr-msgmenu"><span class="ment">@نیما کاظمی</span> لطفاً تأیید کن سایز هدر ۹۶px باشه که spec رو نهایی کنم 🙏</div>
      <div class="meta"><span>۹:۳۸</span></div>
    </div>
  </div>

  <div class="msg mine">
    <div class="ac"><span class="av r g">ن.ک</span></div>
    <div class="bc">
      <div class="author">شما</div>
      <div class="bubble" data-open="dr-msgmenu">تأیید — ۹۶px نهایی.<br><span class="ment">@علی رحمانی</span> نسخهٔ موبایلِ prototype آپدیت می‌شه؛ تا ساعت ۱۲ روی Figma هست.</div>
      <div class="meta"><span>۹:۴۲</span><svg class="ck read i" width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 8.5l3 3 7-8M9 11l2-2"/></svg></div>
    </div>
  </div>

  <div class="msg mine">
    <div class="ac"><span class="av r g">ن.ک</span></div>
    <div class="bc">
      <div class="bubble" data-open="dr-msgmenu">
        <div class="voice-att"><span class="vp">'.ic('send',12).'</span>
          <div class="wave"><span style="height:6px"></span><span style="height:11px"></span><span style="height:15px"></span><span style="height:9px"></span><span style="height:17px"></span><span style="height:12px"></span><span style="height:19px"></span><span style="height:13px"></span><span class="dim" style="height:10px"></span><span class="dim" style="height:16px"></span><span class="dim" style="height:8px"></span><span class="dim" style="height:14px"></span><span class="dim" style="height:11px"></span><span class="dim" style="height:7px"></span></div>
          <span class="vd">۰:۲۲ / ۰:۴۸</span></div>
      </div>
      <div class="meta"><span>۹:۴۳</span><svg class="ck i" width="11" height="11" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 8.5l3 3 7-8"/></svg></div>
    </div>
  </div>

  <div class="typing-row">
    <span class="av r s22" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:transparent">م.ا</span>
    <span>مریم در حال نوشتن</span><span class="tdots"><span></span><span></span><span></span></span>
  </div>
</div>

<footer class="composer">
  <div class="compose-row">
    <div class="compose-tools">
      <button title="ضمیمه">'.ic('attach',16).'</button>
      <button title="ایموجی">'.ic('emoji',16).'</button>
      <button title="منشن">'.ic('at',16).'</button>
      <button title="نظرسنجی">'.ic('poll',16).'</button>
    </div>
    <textarea class="compose-input" rows="1" placeholder="پیام خود را بنویسید…"></textarea>
    <button class="compose-send">'.ic('send',16).'</button>
  </div>
  <div class="compose-hints"><span><span class="k">@</span>منشن</span><span><span class="k">/</span>دستور</span><span><span class="k">⌘↵</span>ارسال</span><span style="margin-inline-start:auto">پیام پس از دیده‌شدن قابل حذف نیست</span></div>
</footer>
',
'drawers'=>'
<div class="drawer" id="dr-cvdetails"><div class="dscrim" data-close></div><div class="dpanel side">
  <div class="dhead"><button class="dclose" data-close>'.ic('close',13).'</button><h3>جزئیات گفتگو</h3></div>
  <div class="dbody">
    <div class="det-cover">
      <span class="av s48 g">مل</span>
      <div class="dn">گروه پروژهٔ بازطراحی سایت ملت</div>
      <div class="di">MELLAT-۲۴ · ساخته‌شده ۱ اردیبهشت ۱۴۰۴</div>
      <div class="da">
        <button>'.ic('mute',14).'بی‌صدا</button>
        <button>'.ic('search',14).'جست‌جو</button>
        <button>'.ic('pin',14).'پین</button>
        <button>'.ic('settings',14).'تنظیمات</button>
      </div>
    </div>
    <div class="dsec">
      <h5>اعضا<span style="font-family:var(--mono);color:var(--ink-4)">۶ نفر · ۴ آنلاین</span></h5>
      <div class="member"><span class="av r s28 g">ن.ک<span class="pres"></span></span><div><div class="mn">نیما کاظمی</div><div class="mr">Senior Product Designer</div></div><span class="you">شما · مدیر</span></div>
      <div class="member"><span class="av r s28" style="background:oklch(0.92 0.04 60);color:oklch(0.36 0.10 60);border-color:transparent">م.ا<span class="pres"></span></span><div><div class="mn">مریم احمدی</div><div class="mr">Project Lead</div></div><span></span></div>
      <div class="member"><span class="av r s28" style="background:oklch(0.93 0.03 30);color:oklch(0.38 0.10 30);border-color:transparent">ع.ر<span class="pres"></span></span><div><div class="mn">علی رحمانی</div><div class="mr">Backend Engineer</div></div><span></span></div>
      <div class="member"><span class="av r s28" style="background:oklch(0.92 0.04 280);color:oklch(0.38 0.10 280);border-color:transparent">س.ف<span class="pres"></span></span><div><div class="mn">سارا فروزان</div><div class="mr">Brand Lead</div></div><span></span></div>
      <div class="member"><span class="av r s28" style="background:oklch(0.93 0.03 200);color:oklch(0.38 0.10 200);border-color:transparent">ر.ی<span class="pres away"></span></span><div><div class="mn">رضا یاوری</div><div class="mr">Frontend Engineer</div></div><span></span></div>
      <div class="member"><span class="av r s28" style="background:oklch(0.92 0.04 130);color:oklch(0.36 0.10 130);border-color:transparent">ن.م</span><div><div class="mn">نگار میرزایی</div><div class="mr">Motion Designer</div></div><span></span></div>
      <button class="btn block sm" style="margin-top:8px">'.ic('invite',12).'افزودن عضو</button>
    </div>
    <div class="dsec">
      <h5>پیام‌های پین‌شده<span style="font-family:var(--mono);color:var(--ink-4)">۲ از ۳</span></h5>
      <div class="pinmsg"><div class="pw">نیما کاظمی · ۹:۴۲</div><div class="px">لینک Figma نسخهٔ موبایل — تا ساعت ۱۲ آپدیت می‌شود.</div></div>
      <div class="pinmsg"><div class="pw">مریم احمدی · ۲۲ اردیبهشت</div><div class="px">جلسهٔ هفتگی هر شنبه ساعت ۱۰. مصوبهٔ هفتهٔ قبل را بخوانید.</div></div>
    </div>
    <div class="dsec">
      <h5>تصاویر و فایل‌ها<span style="color:var(--accent-ink)">مشاهدهٔ همه</span></h5>
      <div class="shared">
        <div class="tile"></div>
        <div class="tile" style="background:linear-gradient(135deg,oklch(0.85 0.06 60),oklch(0.78 0.08 30))"></div>
        <div class="tile" style="background:linear-gradient(135deg,oklch(0.86 0.05 150),oklch(0.78 0.07 180))"></div>
        <div class="tile f"><b>PDF</b>final-spec_v2</div>
        <div class="tile" style="background:linear-gradient(135deg,oklch(0.88 0.04 280),oklch(0.80 0.06 320))"></div>
        <div class="tile f"><b>FIG</b>mellat-proto</div>
      </div>
    </div>
    <div class="dsec" style="border-bottom:none">
      <h5>وظایفِ متصل<span style="font-family:var(--mono);color:var(--ink-4)">۳</span></h5>
      <div class="linktask"><span class="cbox" style="width:14px;height:14px"></span><div><div style="font-size:12px;font-weight:500">تأیید نهایی spec هدر — ارسال به فرانت</div><div class="mr" style="font-family:var(--mono);font-size:9px;color:var(--ink-3)">امروز · TASK-۲۰۵۸</div></div><span class="pill">جاری</span></div>
      <div class="linktask"><span class="cbox done" style="width:14px;height:14px"></span><div><div style="font-size:12px;font-weight:500;color:var(--ink-3);text-decoration:line-through">آپلود نسخهٔ ۲.۳ موکاپ‌ها</div><div class="mr" style="font-family:var(--mono);font-size:9px;color:var(--ink-3)">دیروز · TASK-۲۰۲۹</div></div><span></span></div>
      <div class="linktask"><span class="cbox" style="width:14px;height:14px"></span><div><div style="font-size:12px;font-weight:500">تحویل assetهای نهایی برند</div><div class="mr" style="font-family:var(--mono);font-size:9px;color:var(--ink-3)">۲۹ اردیبهشت · TASK-۲۰۶۷</div></div><span></span></div>
    </div>
  </div>
</div></div>

<div class="drawer" id="dr-cvmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><h3>گزینه‌های گفتگو</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow" data-open="dr-cvdetails"><span class="i">'.ic('users',17).'</span><div class="ax"><b>جزئیات و اعضا</b></div></a>
    <a class="arow"><span class="i">'.ic('search',17).'</span><div class="ax"><b>جستجو در گفتگو</b></div></a>
    <a class="arow"><span class="i">'.ic('filter',17).'</span><div class="ax"><b>فیلتر پیام‌ها</b></div></a>
    <a class="arow" data-open="dr-jump"><span class="i">'.ic('jump',17).'</span><div class="ax"><b>پرش به تاریخ</b></div></a>
    <a class="arow"><span class="i">'.ic('mute',17).'</span><div class="ax"><b>بی‌صدا کردن گفتگو</b></div></a>
    <a class="arow"><span class="i">'.ic('pin',17).'</span><div class="ax"><b>پین گفتگو در فهرست</b></div></a>
    <a class="arow danger"><span class="i">'.ic('logout',17).'</span><div class="ax"><b>خروج از گروه</b></div></a>
  </div>
</div></div>

<div class="drawer" id="dr-jump"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><h3>پرش به تاریخ</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <a class="arow"><span class="i">'.ic('calendar',17).'</span><div class="ax"><b>امروز · ۲۶ اردیبهشت</b></div></a>
    <a class="arow"><span class="i">'.ic('calendar',17).'</span><div class="ax"><b>دیروز · ۲۵ اردیبهشت</b></div></a>
    <a class="arow"><span class="i">'.ic('calendar',17).'</span><div class="ax"><b>ابتدای گفتگو · ۱ اردیبهشت</b></div></a>
  </div>
</div></div>

<div class="drawer" id="dr-msgmenu"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div>
  <div class="dhead"><h3>گزینه‌های پیام</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody">
    <div class="toolbar wrap" style="border-bottom:1px solid var(--rule)">
      <span class="chip">👍</span><span class="chip">❤️</span><span class="chip">✅</span><span class="chip">🎉</span><span class="chip">👀</span><span class="chip add">'.ic('plus',11).'</span>
    </div>
    <a class="arow"><span class="i">'.ic('reply',17).'</span><div class="ax"><b>پاسخ</b></div></a>
    <a class="arow"><span class="i">'.ic('tasks',17).'</span><div class="ax"><b>تبدیل به وظیفه</b></div></a>
    <a class="arow"><span class="i">'.ic('copy',17).'</span><div class="ax"><b>کپی متن</b></div></a>
    <a class="arow"><span class="i">'.ic('pin',17).'</span><div class="ax"><b>پین پیام</b></div></a>
    <a class="arow"><span class="i">'.ic('more',17).'</span><div class="ax"><b>جزئیات پیام</b></div></a>
  </div>
</div></div>
<div class="drawer" id="dr-meeting"><div class="dscrim" data-close></div><div class="dpanel sheet">
  <div class="dgrab"></div><div class="dhead"><h3>شروع جلسه</h3><button class="dclose" data-close>'.ic('close',13).'</button></div>
  <div class="dbody" data-select>
    <div class="opt-row on"><span class="ock"></span>'.ic('video',15).'<span class="ox"><b style="font-weight:500">جلسهٔ تصویری</b> — با دوربین</span></div>
    <div class="opt-row"><span class="ock"></span>'.ic('mic',15).'<span class="ox"><b style="font-weight:500">تماس صوتی</b> — فقط صدا</span></div>
    <div class="opt-row"><span class="ock"></span>'.ic('board',15).'<span class="ox"><b style="font-weight:500">اشتراک صفحه</b> — نمایش صفحه</span></div>
  </div>
  <div class="dfoot"><button class="btn" data-close>انصراف</button><button class="btn primary" data-close>شروع جلسه</button></div>
</div></div>
',
];
