<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->unique()->constrained('job_applications')->cascadeOnDelete();
            $table->foreignId('job_posting_id')->constrained('job_postings')->cascadeOnDelete();
            $table->foreignId('employer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('worker_id')->constrained('users')->cascadeOnDelete();

            $table->string('contract_number', 50)->unique();
            $table->string('company_name', 150);
            $table->string('company_address', 255)->nullable();

            $table->string('worker_name', 150);
            $table->string('worker_email', 150)->nullable();
            $table->string('worker_phone', 40)->nullable();
            $table->string('worker_address', 255)->nullable();

            $table->string('position_title', 150);
            $table->string('contract_type', 40);
            $table->string('schedule_summary', 255);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->unsignedInteger('wage_amount');
            $table->string('wage_unit', 50)->nullable();
            $table->text('additional_terms')->nullable();

            $table->string('status', 30)->default('issued');
            $table->timestamp('issued_at')->useCurrent();
            $table->timestamps();

            $table->index(['employer_id', 'issued_at']);
            $table->index(['worker_id', 'issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_contracts');
    }
};
