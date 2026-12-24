<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('plan')->default('free')->after('password');
            $table->boolean('is_admin')->default(false)->after('plan');
            $table->timestamp('subscription_ends_at')->nullable()->after('is_admin');
            $table->timestamp('subscription_renews_at')->nullable()->after('subscription_ends_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['plan', 'is_admin', 'subscription_ends_at', 'subscription_renews_at']);
        });
    }
};
