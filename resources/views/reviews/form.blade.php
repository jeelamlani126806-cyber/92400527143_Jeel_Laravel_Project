@extends('layouts.app')
@php $admin = auth()->user()->isAdmin(); @endphp
@section('title', $review ? 'Edit review' : 'Add review') @section('heading', $review ? 'Edit review' : 'Add review')
@section('content')
<form class="panel glass formbox" method="POST" novalidate
      action="{{ $review ? route('reviews.update', $review->id) : route('reviews.store') }}">
 @csrf @if ($review) @method('PUT') @endif
 <div class="fld"><label>Product name</label><input name="product_name" maxlength="20" value="{{ old('product_name', $review->product_name ?? '') }}">
  @error('product_name')<div class="err">{{ $message }}</div>@enderror</div>
 <div class="fld"><label>Reviewer name</label><input name="reviewer_name" maxlength="20" value="{{ old('reviewer_name', $review->reviewer_name ?? auth()->user()->username) }}" {{ $admin ? '' : 'readonly' }}>
  @error('reviewer_name')<div class="err">{{ $message }}</div>@enderror</div>
 <div class="fld"><label>Rating (1–5)</label>
  <div class="rate">@for ($i = 5; $i >= 1; $i--)
   <input type="radio" name="rating" id="s{{ $i }}" value="{{ $i }}" @checked(old('rating', $review->rating ?? 0) == $i)><label for="s{{ $i }}">★</label>@endfor</div>
  @error('rating')<div class="err">{{ $message }}</div>@enderror</div>
 <div class="fld"><label>Review comments</label><textarea name="review_comments" rows="4">{{ old('review_comments', $review->review_comments ?? '') }}</textarea>
  @error('review_comments')<div class="err">{{ $message }}</div>@enderror</div>
 @if ($admin)
 <div class="fld"><label>Approval status</label><select name="approval_status">
  @foreach (['Pending','Approved','Rejected'] as $s)<option @selected(old('approval_status', $review->approval_status ?? 'Pending') === $s)>{{ $s }}</option>@endforeach</select></div>
 @endif
 <div class="act" style="margin-top:14px"><a class="btn sec" href="{{ route('reviews.index') }}">Cancel</a><button class="btn">{{ $review ? 'Save changes' : 'Submit review' }}</button></div>
</form>
@endsection
