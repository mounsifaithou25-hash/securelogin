<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 10)->default('user');
            $t->boolean('is_active')->default(true);
            $t->timestamp('last_login_at')->nullable();
        });
        Schema::create('login_attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('email');
            $t->string('ip_address', 45);
            $t->string('status', 10)->index();
            $t->timestamps();
        });
        Schema::create('lockouts', function (Blueprint $t) {
            $t->id();
            $t->string('email');
            $t->string('ip_address', 45);
            $t->timestamp('locked_until')->index();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('lockouts');
        Schema::dropIfExists('login_attempts');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'is_active', 'last_login_at']));
    }
};
