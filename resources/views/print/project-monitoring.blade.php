@extends('print.layout')
@section('title', 'مانیتورینگ پروژه — ' . $project->title)

@section('content')
<table>
  <tr><th style="width:160px">عنوان</th><td>{{ $project->title }}</td></tr>
  <tr><th>نوع</th><td>{{ $project->type === 'advanced' ? 'پیشرفته' : 'ساده' }}</td></tr>
  <tr><th>وضعیت</th><td>{{ $project->status }}</td></tr>
  <tr><th>درصد پیشرفت</th><td>{{ (int) $project->progress_percent }}٪</td></tr>
  <tr><th>تعداد وظایف</th><td>{{ $stats['total'] }} (تکمیل: {{ $stats['completed'] }}، تأخیر: {{ $stats['late'] }})</td></tr>
  <tr><th>تعداد اعضا</th><td>{{ $project->project_members_count ?? $project->members->count() }}</td></tr>
</table>

@if($tasks->isNotEmpty())
  <h2>وظایف ({{ $tasks->count() }})</h2>
  <table>
    <thead><tr><th>عنوان</th><th>وضعیت</th><th>پیشرفت</th><th>سررسید</th><th>انجام‌دهندگان</th></tr></thead>
    <tbody>
      @foreach($tasks as $t)
        @php $isLate = $t->due_at && $t->due_at < now() && $t->state !== 'completed'; @endphp
        <tr>
          <td>{{ $t->title }}</td>
          <td><span class="pill {{ $t->state === 'completed' ? 'ok' : ($isLate ? 'late' : '') }}">{{ $t->state }}</span></td>
          <td>{{ (int) $t->progress_percent }}٪</td>
          <td>{{ $t->due_at?->format('Y/m/d') ?? '—' }}</td>
          <td>{{ $t->assignees->map(fn($a) => trim($a->first_name . ' ' . $a->last_name))->implode('، ') ?: '—' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endif
@endsection
