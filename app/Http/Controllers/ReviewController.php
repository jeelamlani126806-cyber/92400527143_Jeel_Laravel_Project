<?php
namespace App\Http\Controllers;

use App\Models\ProductReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Admin sees every review, a user sees only own reviews
    private function scope()
    {
        $q = ProductReview::query();
        return auth()->user()->isAdmin() ? $q : $q->where('user_id', auth()->id());
    }

    private function rules(): array
    {
        $rules = [
            'product_name'    => 'required|string|max:20',
            'reviewer_name'   => 'required|string|max:20',
            'rating'          => 'required|integer|between:1,5',
            'review_comments' => 'required|string',
        ];
        if (auth()->user()->isAdmin()) $rules['approval_status'] = 'required|in:Pending,Approved,Rejected';
        return $rules;
    }

    public function dashboard()
    {
        $stats = [
            'Total reviews' => ProductReview::count(),
            'Pending'       => ProductReview::where('approval_status', 'Pending')->count(),
            'Approved'      => ProductReview::where('approval_status', 'Approved')->count(),
            'Rejected'      => ProductReview::where('approval_status', 'Rejected')->count(),
            'Average rating'=> round(ProductReview::avg('rating'), 1) ?: '–',
        ];
        $spread  = ProductReview::selectRaw('rating, count(*) c')->groupBy('rating')->pluck('c', 'rating');
        $pending = ProductReview::where('approval_status', 'Pending')->latest()->get();
        return view('reviews.dashboard', compact('stats', 'spread', 'pending'));
    }

    public function index(Request $r)
    {
        $q = $this->scope()->latest('review_date')->latest('id');
        if ($r->filled('product')) $q->where('product_name', $r->product);
        if ($r->filled('rating'))  $q->where('rating', $r->rating);
        if ($r->filled('status'))  $q->where('approval_status', $r->status);
        $reviews  = $q->get();
        $products = $this->scope()->distinct()->orderBy('product_name')->pluck('product_name');
        return view('reviews.index', compact('reviews', 'products'));
    }

    public function create() { return view('reviews.form', ['review' => null]); }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());
        $data['user_id'] = auth()->id();
        $data['review_date'] = now()->toDateString();
        $data['approval_status'] = $data['approval_status'] ?? 'Pending';
        ProductReview::create($data);
        return redirect()->route('reviews.index')->with('ok', 'Review added.');
    }

    public function show($id) { return view('reviews.show', ['review' => $this->scope()->findOrFail($id)]); }

    public function edit($id) { return view('reviews.form', ['review' => $this->scope()->findOrFail($id)]); }

    public function update(Request $r, $id)
    {
        $review = $this->scope()->findOrFail($id);
        $data = $r->validate($this->rules());
        if (!auth()->user()->isAdmin()) $data['approval_status'] = 'Pending'; // edited by user -> re-approval
        $review->update($data);
        return redirect()->route('reviews.index')->with('ok', 'Review updated.');
    }

    public function destroy($id)
    {
        $this->scope()->findOrFail($id)->delete();
        return redirect()->route('reviews.index')->with('ok', 'Review deleted.');
    }

    public function status(Request $r, ProductReview $review)
    {
        $review->update($r->validate(['approval_status' => 'required|in:Approved,Rejected']));
        return back()->with('ok', 'Review ' . strtolower($review->approval_status) . '.');
    }
}
