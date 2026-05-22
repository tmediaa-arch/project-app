@extends('print.layout')
@section('title', 'نتایجِ نظرسنجی — ' . $poll->title)

@section('content')
<table>
  <tr><th style="width:140px">وضعیت</th><td>{{ $poll->state }}</td></tr>
  <tr><th>ایجادکننده</th><td>{{ $poll->creator_id }}</td></tr>
  @if($poll->description)
    <tr><th>توضیح</th><td>{{ $poll->description }}</td></tr>
  @endif
</table>

@foreach($poll->questions as $q)
  <h2>پرسش — {{ $q->text }}</h2>
  @php $total = $q->options->sum('votes_count'); @endphp
  <table>
    <thead><tr><th>گزینه</th><th style="width:60px">تعداد</th><th style="width:70px">درصد</th></tr></thead>
    <tbody>
      @foreach($q->options as $o)
        @php $pct = $total > 0 ? round(($o->votes_count / $total) * 100) : 0; @endphp
        <tr>
          <td>{{ $o->text }}@if(!empty($o->is_correct)) <span class="pill ok">پاسخ صحیح</span>@endif</td>
          <td>{{ $o->votes_count }}</td>
          <td>{{ $pct }}٪</td>
        </tr>
      @endforeach
    </tbody>
  </table>
@endforeach
@endsection
