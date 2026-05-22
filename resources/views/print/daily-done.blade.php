@extends('print.layout')
@section('title', 'کارهای انجام‌شدهٔ روزانه')
@section('subtitle', $date->format('Y/m/d'))

@section('content')
<div class="meta">
  مجموع وظایف: <b>{{ $tasks->count() }}</b> ·
  مجموع وزن (ساعتِ کاری): <b>{{ $weight_sum ?? 0 }}</b>
</div>

@if($tasks->isEmpty())
  <p>وظیفه‌ای در این روز تکمیل نشده.</p>
@else
  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>عنوان</th>
        <th>پروژه</th>
        <th>پروندهٔ مشتری</th>
        <th>وزن</th>
        <th>زمانِ تکمیل</th>
      </tr>
    </thead>
    <tbody>
      @foreach($tasks as $i => $t)
        <tr>
          <td>{{ $i + 1 }}</td>
          <td>{{ $t->title }}</td>
          <td>{{ $t->project?->title ?? '—' }}</td>
          <td>{{ $t->customerFile?->customer_name ?? '—' }}</td>
          <td>{{ $t->weight ?? '—' }}</td>
          <td>{{ $t->completed_at?->format('H:i') ?? '—' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endif
@endsection
