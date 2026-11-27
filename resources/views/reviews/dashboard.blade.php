@extends('layouts.app')
@section('title','Dashboard') @section('heading','Dashboard')
@section('content')
<div class="stats">@foreach ($stats as $label => $v)<div class="stat glass"><b>{{ $v }}</b><span>{{ $label }}</span></div>@endforeach</div>
<div class="panel glass"><h3 style="margin-bottom:14px">Rating spread</h3><div class="bars">
 @foreach ([5,4,3,2,1] as $n) @php $c = $spread[$n] ?? 0; $t = max($stats['Total reviews'],1); @endphp
 <div class="bar"><span>{{ $n }} ★</span><div><i style="width:{{ $c / $t * 100 }}%"></i></div><span>{{ $c }}</span></div>
 @endforeach</div></div>
<div class="panel glass"><h3 style="margin-bottom:10px">Waiting for approval</h3>
 @include('reviews.table', ['reviews' => $pending])</div>
@endsection
