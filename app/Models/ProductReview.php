<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductReview extends Model
{
    protected $fillable = ['user_id', 'product_name', 'reviewer_name', 'rating',
                           'review_comments', 'review_date', 'approval_status'];
    protected $casts = ['review_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
