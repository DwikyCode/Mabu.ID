<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('google_authenticator_secret')->nullable()->after('campus_verified_at');
            $table->timestamp('google_authenticator_verified_at')->nullable()->after('google_authenticator_secret');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_authenticator_secret',
                'google_authenticator_verified_at',
            ]);
        });
    }
};
