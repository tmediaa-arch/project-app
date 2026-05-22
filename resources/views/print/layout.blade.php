<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <title>@yield('title', 'پرینت')</title>
  <style>
    @page { margin: 18mm 14mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; direction: rtl; }
    h1 { font-size: 18px; margin: 0 0 4px; }
    h2 { font-size: 14px; margin: 14px 0 6px; border-bottom: 1px solid #e2e2e2; padding-bottom: 3px; }
    h3 { font-size: 12px; margin: 10px 0 4px; color: #555; }
    table { width: 100%; border-collapse: collapse; margin: 6px 0; }
    th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: right; font-size: 10.5px; vertical-align: top; }
    th { background: #f6f6f6; font-weight: 600; }
    .meta { color: #777; font-size: 10px; margin-bottom: 10px; }
    .pill { display: inline-block; padding: 1px 7px; background: #eef; color: #335; border-radius: 3px; font-size: 10px; }
    .pill.late { background: #fee; color: #a33; }
    .pill.ok { background: #efe; color: #383; }
    .footer { margin-top: 18px; font-size: 9.5px; color: #999; border-top: 1px solid #eee; padding-top: 6px; }
  </style>
</head>
<body>
  <header>
    <h1>@yield('title')</h1>
    <div class="meta">
      تاریخ چاپ: {{ now()->format('Y/m/d H:i') }}
      @hasSection('subtitle') · @yield('subtitle') @endif
    </div>
  </header>

  @yield('content')

  <div class="footer">
    مدیریتِ پروژه تدبیر — گزارشِ خودکار
  </div>
</body>
</html>
