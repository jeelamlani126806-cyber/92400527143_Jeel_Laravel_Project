<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_reviews', function (Blueprint $t) {
            $t->id();                                                   // ReviewID
            $t->foreignId('user_id')->constrained()->cascadeOnDelete(); // UserID
            $t->string('product_name', 20);
            $t->string('reviewer_name', 20);
            $t->unsignedTinyInteger('rating');                          // 1-5
            $t->text('review_comments');
            $t->date('review_date');
            $t->string('approval_status', 10)->default('Pending');      // Pending / Approved / Rejected
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('product_reviews'); }
};
