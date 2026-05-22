@extends('print.layout')
@section('title', 'نامه — ' . $letter->subject)
@section('subtitle', $letter->registry?->registry_number ? 'شمارهٔ ثبت: ' . $letter->registry->registry_number : '')

@section('content')
<table>
  <tr><th style="width:120px">نوع</th><td>{{ ['original' => 'اصلی', 'reply' => 'پاسخ', 'forward' => 'ارجاع'][$letter->kind] ?? $letter->kind }}</td></tr>
  <tr><th>فرستنده</th><td>{{ trim(($letter->author->first_name ?? '') . ' ' . ($letter->author->last_name ?? '')) ?: '—' }}</td></tr>
  <tr><th>گیرندگان</th>
    <td>
      @foreach($letter->recipients->where('kind', 'to') as $r)
        {{ trim(($r->user->first_name ?? '') . ' ' . ($r->user->last_name ?? '')) }}@if(!$loop->last)، @endif
      @endforeach
    </td>
  </tr>
  @if($letter->recipients->where('kind', 'cc')->isNotEmpty())
    <tr><th>رونوشت</th>
      <td>
        @foreach($letter->recipients->where('kind', 'cc') as $r)
          {{ trim(($r->user->first_name ?? '') . ' ' . ($r->user->last_name ?? '')) }}@if(!$loop->last)، @endif
        @endforeach
      </td>
    </tr>
  @endif
  <tr><th>تاریخ</th><td>{{ $letter->created_at?->format('Y/m/d H:i') ?? '—' }}</td></tr>
  @if($letter->registry)
    <tr><th>شمارهٔ ثبت</th><td>{{ $letter->registry->registry_number }} (سری: {{ $letter->registry->series_id }})</td></tr>
  @endif
</table>

<h2>متنِ نامه</h2>
<div>{!! $letter->body !!}</div>

@if($letter->paraphs->isNotEmpty())
  <h2>پاراف‌ها</h2>
  @foreach($letter->paraphs as $p)
    <h3>{{ trim(($p->author->first_name ?? '') . ' ' . ($p->author->last_name ?? '')) }} · {{ $p->created_at?->format('Y/m/d H:i') }}</h3>
    <div style="padding: 4px 8px; background: #fafafa;">{{ $p->body }}</div>
  @endforeach
@endif
@endsection
