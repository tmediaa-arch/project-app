@extends('print.layout')
@section('title', 'پروندهٔ مشتری — ' . $file->customer_name)

@section('content')
<table>
  <tr><th style="width:140px">نامِ مشتری</th><td>{{ $file->customer_name }}</td></tr>
  <tr><th>نامِ تجاری</th><td>{{ $file->business_name ?? '—' }}</td></tr>
  <tr><th>شناسهٔ ملی / اقتصادی</th><td>{{ $file->national_id ?? '—' }} / {{ $file->economic_code ?? '—' }}</td></tr>
  <tr><th>آدرس</th><td>{{ $file->address ?? '—' }}</td></tr>
  <tr><th>کد پستی</th><td>{{ $file->postal_code ?? '—' }}</td></tr>
  <tr><th>ایمیل / وب‌سایت</th><td>{{ $file->email ?? '—' }} / {{ $file->website ?? '—' }}</td></tr>
  <tr><th>فکس</th><td>{{ $file->fax ?? '—' }}</td></tr>
  <tr><th>برچسب‌ها</th><td>{{ $file->labels->pluck('name')->implode('، ') ?: '—' }}</td></tr>
</table>

@if($file->phoneNumbers->isNotEmpty())
  <h2>شماره‌های تماس</h2>
  <table>
    <thead><tr><th>شماره</th><th>توضیح</th></tr></thead>
    <tbody>
      @foreach($file->phoneNumbers as $p)
        <tr><td>{{ $p->number }}</td><td>{{ $p->label ?? '—' }}</td></tr>
      @endforeach
    </tbody>
  </table>
@endif

@if($file->representatives->isNotEmpty())
  <h2>نمایندگان</h2>
  <table>
    <thead><tr><th>نام</th><th>سِمت</th><th>تلفن</th></tr></thead>
    <tbody>
      @foreach($file->representatives as $r)
        <tr><td>{{ $r->name }}</td><td>{{ $r->role ?? '—' }}</td><td>{{ $r->phone ?? '—' }}</td></tr>
      @endforeach
    </tbody>
  </table>
@endif

@if($file->description)
  <h2>توضیحات</h2>
  <div>{{ $file->description }}</div>
@endif
@endsection
