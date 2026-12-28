<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (! Schema::hasColumn('schedules', 'job_application_id')) {
                $table->foreignId('job_application_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('job_applications')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('schedules', 'work_contract_id')) {
                $table->foreignId('work_contract_id')
                    ->nullable()
                    ->after('job_application_id')
                    ->constrained('work_contracts')
                    ->cascadeOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            if (Schema::hasColumn('schedules', 'work_contract_id')) {
                $table->dropConstrainedForeignId('work_contract_id');
            }

            if (Schema::hasColumn('schedules', 'job_application_id')) {
                $table->dropConstrainedForeignId('job_application_id');
            }
        });
    }
};
