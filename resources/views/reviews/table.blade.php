@php $admin = auth()->user()->isAdmin(); @endphp
@if ($reviews->isEmpty())
 <div class="empty">No reviews found.</div>
@else
<div class="tw"><table>
 <thead><tr><th>Product</th><th>Reviewer</th><th>Rating</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
 <tbody>@foreach ($reviews as $r)
 <tr><td><b>{{ $r->product_name }}</b></td><td>{{ $r->reviewer_name }}</td>
  <td class="st">{{ str_repeat('★', $r->rating) }}<span style="opacity:.25">{{ str_repeat('★', 5 - $r->rating) }}</span></td>
  <td>{{ $r->review_date->format('d M Y') }}</td><td><span class="badge {{ $r->approval_status }}">{{ $r->approval_status }}</span></td>
  <td><div class="act">
   <a class="btn sm sec" href="{{ route('reviews.show', $r->id) }}">View</a>
   <a class="btn sm sec" href="{{ route('reviews.edit', $r->id) }}">Edit</a>
   @if ($admin)
    @if ($r->approval_status !== 'Approved')<form method="POST" action="{{ route('reviews.status', $r->id) }}">@csrf @method('PATCH')<input type="hidden" name="approval_status" value="Approved"><button class="btn sm ok">Approve</button></form>@endif
    @if ($r->approval_status !== 'Rejected')<form method="POST" action="{{ route('reviews.status', $r->id) }}">@csrf @method('PATCH')<input type="hidden" name="approval_status" value="Rejected"><button class="btn sm no">Reject</button></form>@endif
   @endif
   <form method="POST" action="{{ route('reviews.destroy', $r->id) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn sm sec">Delete</button></form>
  </div></td></tr>
 @endforeach</tbody></table></div>
@endif
