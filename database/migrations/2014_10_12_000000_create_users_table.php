<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();                                  // UserID
            $t->string('username', 10)->unique();      // UserName
            $t->string('email', 15)->unique();         // Email
            $t->string('password');                    // hashed (needs 60+ chars, VARCHAR(20) is too small)
            $t->string('role', 20)->default('User');   // Admin / User
            $t->rememberToken();
            $t->timestamps();                          // created_at = CreatedAt
        });
        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
    }
    public function down(): void { Schema::dropIfExists('sessions'); Schema::dropIfExists('users'); }
};
