@extends('layouts.app')
@section('title','Reviews') @section('heading', auth()->user()->isAdmin() ? 'All product reviews' : 'My reviews')
@section('actions')<a class="btn" href="{{ route('reviews.create') }}">+ Add review</a>@endsection
@section('content')
<form class="fl" method="GET">
 <select name="product" onchange="this.form.submit()"><option value="">All products</option>
  @foreach ($products as $p)<option @selected(request('product') === $p)>{{ $p }}</option>@endforeach</select>
 <select name="rating" onchange="this.form.submit()"><option value="">All ratings</option>
  @foreach ([5,4,3,2,1] as $n)<option value="{{ $n }}" @selected(request('rating') == $n)>{{ $n }} ★</option>@endforeach</select>
 <select name="status" onchange="this.form.submit()"><option value="">All statuses</option>
  @foreach (['Pending','Approved','Rejected'] as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select>
 <a class="btn sec sm" style="align-self:center" href="{{ route('reviews.index') }}">Clear</a>
</form>
<div class="panel glass">@include('reviews.table')</div>
@endsection
