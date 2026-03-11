/* Mizito — Gantt chart (amCharts 5), styled with the Mizito design system.
   Shared by design/prototypes/desktop/gantt.html and .../mobile/gantt.html.
   Renders into #ganttdiv. Falls back to a notice if the CDN is unavailable. */
(function () {
  var MOUNT = 'ganttdiv';

  if (typeof am5 === 'undefined' || typeof am5xy === 'undefined') {
    var el = document.getElementById(MOUNT);
    if (el) el.innerHTML = '<div class="gantt-fallback">نمایش نمودار گانت به کتابخانهٔ amCharts نیاز دارد؛ '
      + 'برای بارگذاری آن اتصال اینترنت لازم است.</div>';
    return;
  }

  am5.ready(function () {
    var root = am5.Root.new(MOUNT);

    /* ----- theme tuned to the Mizito tokens ----- */
    var theme = am5.Theme.new(root);
    theme.rule('Label').setAll({
      fontFamily: 'Vazirmatn, system-ui, sans-serif',
      fontSize: 11, fill: am5.color(0x5a554c)
    });
    theme.rule('Grid').setAll({ stroke: am5.color(0xe6e3dd), strokeOpacity: 1 });
    theme.rule('AxisLabel').setAll({ fill: am5.color(0x847d72) });
    root.setThemes([am5themes_Animated.new(root), theme]);

    var chart = root.container.children.push(am5xy.XYChart.new(root, {
      panX: true, panY: false, wheelX: 'panX', wheelY: 'zoomX', pinchZoomX: true,
      paddingLeft: 2, paddingRight: 8, paddingTop: 26, paddingBottom: 2
    }));

    /* status palette — [track tint, solid bar] */
    var PAL = {
      done:    [0xdcebe1, 0x4b9469],
      prog:    [0xe7e6ec, 0x3c3950],
      late:    [0xf1ddd4, 0xc76342],
      pending: [0xece9e3, 0xd8d4cb],
      ms:      [0x282520, 0x282520]
    };
    var FA = { done: 'تکمیل', prog: 'درجریان', late: 'تأخیر', pending: 'بازنشده', ms: 'مایل‌استون' };
    var TODAY = 57; // ۲۶ اردیبهشت — project day

    /* [name, startDay, endDay, status, percent, phaseIndex] */
    var raw = [
      ['تحلیل رقبا و benchmarking', 1, 10, 'done', 100, 0],
      ['مصاحبه با کاربران هدف', 8, 14, 'done', 100, 0],
      ['تعریف KPI و ساختار اطلاعات', 12, 18, 'done', 100, 0],
      ['مایل‌استون: تدوین سند کشف', 18, 18, 'ms', 0, 0],
      ['wireframe صفحهٔ خانه', 19, 28, 'done', 100, 1],
      ['wireframe جریان کارت‌خرید', 26, 36, 'done', 100, 1],
      ['هویت بصری و موکاپ‌های اولیه', 30, 52, 'prog', 90, 1],
      ['ارائهٔ نسخهٔ نهایی هویت بصری', 50, 58, 'prog', 60, 1],
      ['بازنگری wireframe پاسارگاد', 44, 58, 'late', 25, 1],
      ['مایل‌استون: تحویل طراحی نهایی', 58, 58, 'ms', 0, 1],
      ['Setup repo و CI/CD', 50, 58, 'done', 100, 2],
      ['پیاده‌سازی component library', 56, 70, 'prog', 40, 2],
      ['پیاده‌سازی صفحات استاتیک', 66, 78, 'pending', 0, 2],
      ['اتصال backend و form integration', 74, 85, 'pending', 0, 2],
      ['مایل‌استون: feature complete', 85, 85, 'ms', 0, 2],
      ['تست regression و coverage', 84, 88, 'pending', 0, 3],
      ['تست دسترس‌پذیری AA', 86, 90, 'pending', 0, 3],
      ['اصلاحات نهایی و bugfix', 88, 91, 'pending', 0, 3],
      ['مایل‌استون: تحویل به کارفرما', 92, 92, 'ms', 0, 3]
    ];

    var data = raw.map(function (t) {
      var name = t[0], s = t[1], e = t[2], st = t[3], pct = t[4];
      var isMs = st === 'ms';
      var bs = isMs ? s - 0.8 : s;
      var be = isMs ? s + 0.8 : e;
      var pal = PAL[st];
      return {
        category: name, start: bs, end: be,
        progEnd: bs + (be - bs) * (pct / 100),
        track: { fill: am5.color(pal[0]), stroke: am5.color(pal[1]) },
        bar: { fill: am5.color(pal[1]), stroke: am5.color(pal[1]) },
        info: name + '\n' + FA[st] + (isMs ? '  ·  روز ' + s
          : '  ·  روز ' + s + '–' + e + (pct ? '  ·  ' + pct + '٪' : ''))
      };
    });

    /* ----- Y axis: tasks ----- */
    var yRenderer = am5xy.AxisRendererY.new(root, { inversed: true, minGridDistance: 12 });
    yRenderer.grid.template.setAll({ strokeOpacity: 0.35 });
    yRenderer.labels.template.setAll({
      fontSize: 10.5, maxWidth: 150, oversizedBehavior: 'truncate', paddingRight: 8
    });
    var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
      categoryField: 'category', renderer: yRenderer
    }));
    yAxis.data.setAll(data);

    /* phase bands */
    [[0, 3], [4, 9], [10, 14], [15, 18]].forEach(function (p, idx) {
      var di = yAxis.makeDataItem({ category: raw[p[0]][0], endCategory: raw[p[1]][0] });
      yAxis.createAxisRange(di);
      di.get('axisFill').setAll({
        visible: true, fill: am5.color(0x3c3950), fillOpacity: idx % 2 ? 0.06 : 0.02
      });
    });

    /* ----- X axis: project days (Jalali month bands, no Gregorian dates) ----- */
    var xRenderer = am5xy.AxisRendererX.new(root, { strokeOpacity: 0, minGridDistance: 60, opposite: true });
    xRenderer.labels.template.set('forceHidden', true);
    xRenderer.grid.template.setAll({ strokeOpacity: 0.3 });
    var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
      min: 0, max: 92, strictMinMax: true, renderer: xRenderer
    }));

    function band(from, to, label) {
      var di = xAxis.makeDataItem({ value: from, endValue: to });
      xAxis.createAxisRange(di);
      di.get('axisFill').setAll({ visible: true, fill: am5.color(0xf1efe9), fillOpacity: 0.5 });
      di.get('grid').setAll({ strokeOpacity: 0.5, stroke: am5.color(0xd9d6cf) });
      di.get('label').setAll({
        text: label, location: 0.5, fontFamily: 'JetBrains Mono, monospace',
        fontSize: 10, fill: am5.color(0x847d72), dy: -4
      });
    }
    band(0, 31, 'فروردین');
    band(31, 62, 'اردیبهشت');
    band(62, 92, 'خرداد');

    /* today guide line */
    var td = xAxis.makeDataItem({ value: TODAY });
    xAxis.createAxisRange(td);
    td.get('grid').setAll({
      strokeOpacity: 1, stroke: am5.color(0xc9a83a), strokeWidth: 1.5, strokeDasharray: [4, 3]
    });
    td.get('label').setAll({
      text: 'امروز · ۲۶ اردیبهشت', location: 0, fontFamily: 'JetBrains Mono, monospace',
      fontSize: 9, fill: am5.color(0x9c7d1e), dy: -4
    });

    /* ----- series: track (full bar) + progress (filled portion) ----- */
    function styleColumns(tpl) {
      tpl.setAll({
        height: am5.percent(58),
        cornerRadiusTL: 0, cornerRadiusTR: 0, cornerRadiusBL: 0, cornerRadiusBR: 0,
        tooltipText: '{info}'
      });
    }
    function mkTooltip() {
      var tt = am5.Tooltip.new(root, { getFillFromSprite: false });
      tt.get('background').setAll({ fill: am5.color(0x282520), fillOpacity: 0.96 });
      tt.label.setAll({ fill: am5.color(0xf8f7f3), fontSize: 11 });
      return tt;
    }

    var track = chart.series.push(am5xy.ColumnSeries.new(root, {
      xAxis: xAxis, yAxis: yAxis, clustered: false,
      openValueXField: 'start', valueXField: 'end', categoryYField: 'category'
    }));
    track.columns.template.setAll({ templateField: 'track', strokeOpacity: 1, strokeWidth: 1 });
    styleColumns(track.columns.template);
    track.set('tooltip', mkTooltip());
    track.data.setAll(data);

    var prog = chart.series.push(am5xy.ColumnSeries.new(root, {
      xAxis: xAxis, yAxis: yAxis, clustered: false,
      openValueXField: 'start', valueXField: 'progEnd', categoryYField: 'category'
    }));
    prog.columns.template.setAll({ templateField: 'bar', strokeOpacity: 0 });
    styleColumns(prog.columns.template);
    prog.set('tooltip', mkTooltip());
    prog.data.setAll(data);

    chart.set('cursor', am5xy.XYCursor.new(root, { behavior: 'none', xAxis: xAxis }));
    chart.appear(800, 80);

    /* ----- toolbar wiring (data-gz / data-gz-today on the page) ----- */
    function zoom(a, b) { xAxis.zoomToValues(Math.max(0, a), Math.min(92, b)); }
    var zBtns = document.querySelectorAll('[data-gz]');
    zBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        zBtns.forEach(function (x) { x.classList.remove('on'); });
        btn.classList.add('on');
        var v = btn.getAttribute('data-gz');
        if (v === 'day') zoom(TODAY - 12, TODAY + 12);
        else if (v === 'week') zoom(TODAY - 30, TODAY + 30);
        else zoom(0, 92);
      });
    });
    document.querySelectorAll('[data-gz-today]').forEach(function (b) {
      b.addEventListener('click', function () { zoom(TODAY - 24, TODAY + 24); });
    });
  });
})();
