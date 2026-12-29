<?php
namespace Database\Seeders;

use App\Models\ProductReview;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['username' => 'admin', 'email' => 'admin@mail.com', 'password' => 'admin123', 'role' => 'Admin']);
        $u = User::create(['username' => 'riya', 'email' => 'riya@mail.com', 'password' => 'riya123', 'role' => 'User']);
        foreach ([['Nova Earbuds', 5, 'Crisp sound, battery lasts all week.', 'Approved'],
                  ['AeroBlend Mixer', 3, 'Powerful but loud in the morning.', 'Pending'],
                  ['Trail Pro Shoes', 1, 'Sole came off after two weeks.', 'Rejected']] as [$p, $r, $c, $s]) {
            ProductReview::create(['user_id' => $u->id, 'product_name' => $p, 'reviewer_name' => 'riya', 'rating' => $r,
                'review_comments' => $c, 'review_date' => now()->toDateString(), 'approval_status' => $s]);
        }
    }
}
