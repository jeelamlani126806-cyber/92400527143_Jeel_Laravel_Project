@extends('layouts.app')
@section('title','Review details') @section('heading','Review details')
@section('content')
<div class="panel glass formbox">
 @foreach ([['Product', $review->product_name], ['Reviewer', $review->reviewer_name], ['Date', $review->review_date->format('d M Y')], ['Comments', $review->review_comments]] as [$k, $v])
  <div class="kv"><span>{{ $k }}</span><div>{{ $v }}</div></div>@endforeach
 <div class="kv"><span>Rating</span><div class="st">{{ str_repeat('★', $review->rating) }}<span style="opacity:.25">{{ str_repeat('★', 5 - $review->rating) }}</span></div></div>
 <div class="kv"><span>Status</span><div><span class="badge {{ $review->approval_status }}">{{ $review->approval_status }}</span></div></div>
 <div class="act" style="margin-top:16px"><a class="btn sec" href="{{ route('reviews.index') }}">Back</a><a class="btn" href="{{ route('reviews.edit', $review->id) }}">Edit</a></div>
</div>
@endsection
