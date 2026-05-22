@extends('print.layout')
@section('title', 'صورتجلسه — ' . $meeting->title)
@section('subtitle', $meeting->project?->title ?? '')

@section('content')
<table>
  <tr><th style="width:120px">نوع</th><td>{{ $meeting->type === 'advanced' ? 'پیشرفته' : 'ساده' }}</td></tr>
  <tr><th>وضعیت</th><td>{{ $meeting->state }}</td></tr>
  <tr><th>تاریخ برگزاری</th><td>{{ $meeting->held_at?->format('Y/m/d H:i') ?? '—' }}</td></tr>
  <tr><th>پروژه</th><td>{{ $meeting->project?->title ?? '—' }}</td></tr>
</table>

@if($meeting->agendaItems->isNotEmpty())
  <h2>دستورِ جلسه</h2>
  <ol>
    @foreach($meeting->agendaItems as $a)
      <li><b>{{ $a->title }}</b>{{ $a->description ? ' — ' . $a->description : '' }}</li>
    @endforeach
  </ol>
@endif

@if($meeting->body)
  <h2>شرحِ جلسه</h2>
  <div>{!! $meeting->body !!}</div>
@endif

@if($meeting->resolutions->isNotEmpty())
  <h2>مصوبات</h2>
  <ol>
    @foreach($meeting->resolutions as $r)
      <li>{{ $r->body }}</li>
    @endforeach
  </ol>
@endif

@if($meeting->participants->isNotEmpty())
  <h2>اعضا</h2>
  <table>
    <thead><tr><th>نام</th><th>نقش</th><th>حضور</th><th>امضا</th></tr></thead>
    <tbody>
      @foreach($meeting->participants as $p)
        <tr>
          <td>{{ trim(($p->user->first_name ?? '') . ' ' . ($p->user->last_name ?? '')) }}</td>
          <td>{{ $p->role }}</td>
          <td>{{ $p->attendance ?? '—' }}</td>
          <td>{{ $p->signed_at ? '✓' : '—' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endif

@if(($meeting->reports ?? collect())->isNotEmpty())
  <h2>گزارش‌ها</h2>
  @foreach($meeting->reports as $r)
    <h3>{{ trim(($r->author->first_name ?? '') . ' ' . ($r->author->last_name ?? '')) }} · {{ $r->created_at?->format('Y/m/d H:i') }}</h3>
    <div style="padding: 4px 8px; background: #fafafa;">{{ $r->body }}</div>
  @endforeach
@endif
@endsection
