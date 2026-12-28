<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('usaha')) {
            Schema::table('usaha', function (Blueprint $table) {
                if (! Schema::hasColumn('usaha', 'province_code')) {
                    $table->string('province_code', 10)->nullable()->after('alamat');
                    $table->string('province_name', 100)->nullable()->after('province_code');
                    $table->string('regency_code', 10)->nullable()->after('province_name');
                    $table->string('regency_name', 100)->nullable()->after('regency_code');
                    $table->index(['province_code', 'regency_code']);
                }
            });
        }

        if (Schema::hasTable('job_postings')) {
            Schema::table('job_postings', function (Blueprint $table) {
                if (! Schema::hasColumn('job_postings', 'province_code')) {
                    $table->string('province_code', 10)->nullable()->after('location');
                    $table->string('province_name', 100)->nullable()->after('province_code');
                    $table->string('regency_code', 10)->nullable()->after('province_name');
                    $table->string('regency_name', 100)->nullable()->after('regency_code');
                    $table->index(['province_code', 'regency_code']);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('job_postings') && Schema::hasColumn('job_postings', 'province_code')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->dropIndex(['province_code', 'regency_code']);
                $table->dropColumn(['province_code', 'province_name', 'regency_code', 'regency_name']);
            });
        }

        if (Schema::hasTable('usaha') && Schema::hasColumn('usaha', 'province_code')) {
            Schema::table('usaha', function (Blueprint $table) {
                $table->dropIndex(['province_code', 'regency_code']);
                $table->dropColumn(['province_code', 'province_name', 'regency_code', 'regency_name']);
            });
        }
    }
};
