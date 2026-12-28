<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('campus_sso_provider', 50)->nullable()->after('role');
            $table->string('campus_sso_id', 191)->nullable()->unique()->after('campus_sso_provider');
            $table->string('campus_name', 150)->nullable()->after('campus_sso_id');
            $table->string('student_nim', 50)->nullable()->after('campus_name');
            $table->timestamp('campus_verified_at')->nullable()->after('student_nim');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['campus_sso_id']);
            $table->dropColumn([
                'campus_sso_provider',
                'campus_sso_id',
                'campus_name',
                'student_nim',
                'campus_verified_at',
            ]);
        });
    }
};
