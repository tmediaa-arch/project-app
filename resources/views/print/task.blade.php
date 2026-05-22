@extends('print.layout')
@section('title', 'وظیفه #' . $task->id . ' — ' . $task->title)
@section('subtitle', ($task->project?->title ?? '—'))

@section('content')
<table>
  <tr><th style="width:120px">وضعیت</th><td>{{ $task->state }}</td></tr>
  <tr><th>درصد پیشرفت</th><td>{{ (int) $task->progress_percent }}٪</td></tr>
  <tr><th>وزن</th><td>{{ $task->weight ?? '—' }}</td></tr>
  <tr><th>سررسید</th><td>{{ $task->due_at?->format('Y/m/d') ?? '—' }}</td></tr>
  <tr><th>زمانِ ایجاد</th><td>{{ $task->created_at?->format('Y/m/d H:i') }}</td></tr>
  <tr><th>زمانِ تکمیل</th><td>{{ $task->completed_at?->format('Y/m/d H:i') ?? '—' }}</td></tr>
  @if($task->due_at && $task->state !== 'completed' && $task->due_at < now())
    <tr><th>مدتِ تأخیر</th><td>{{ (int) abs($task->due_at->diffInDays(now())) }} روز</td></tr>
  @endif
  <tr><th>پروژه</th><td>{{ $task->project?->title ?? '—' }}</td></tr>
  <tr><th>پروندهٔ مشتری</th><td>{{ $task->customerFile?->customer_name ?? '—' }}</td></tr>
  <tr><th>انجام‌دهندگان</th><td>{{ $task->assignees->map(fn($a) => trim($a->first_name . ' ' . $a->last_name))->implode('، ') ?: '—' }}</td></tr>
  <tr><th>ایجادکننده</th><td>{{ $task->creator ? trim($task->creator->first_name . ' ' . $task->creator->last_name) : '—' }}</td></tr>
</table>

@if($task->description)
  <h2>توضیحات</h2>
  <div>{!! $task->description !!}</div>
@endif

@if($task->checklistItems->isNotEmpty())
  <h2>چک‌لیست ({{ $task->checklistItems->where('is_done', true)->count() }} از {{ $task->checklistItems->count() }})</h2>
  <table>
    <thead><tr><th style="width:24px">✓</th><th>عنوان</th><th style="width:120px">تکمیل</th></tr></thead>
    <tbody>
      @foreach($task->checklistItems as $item)
        <tr>
          <td>{{ $item->is_done ? '☑' : '☐' }}</td>
          <td>{{ $item->text }}</td>
          <td>{{ $item->completed_at?->format('Y/m/d') ?? '—' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endif

@if(($task->reports ?? collect())->isNotEmpty())
  <h2>گزارش‌ها ({{ $task->reports->count() }})</h2>
  @foreach($task->reports as $r)
    <h3>{{ trim(($r->author->first_name ?? '') . ' ' . ($r->author->last_name ?? '')) ?: 'کاربر' }} · {{ $r->created_at?->format('Y/m/d H:i') }}</h3>
    <div style="padding: 4px 8px; background: #fafafa;">{{ $r->body }}</div>
  @endforeach
@endif
@endsection
