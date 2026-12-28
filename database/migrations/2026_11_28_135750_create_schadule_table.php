<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('schedules')) {
            Schema::create('schedules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('category', 20);        // kuliah | kerja | reminder
                $table->string('title', 150);
                $table->string('day', 10);             // Senin ... Minggu
                $table->string('location', 150)->nullable();
                $table->time('start_time');
                $table->time('end_time');
                $table->unsignedTinyInteger('sks')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'day']);
            });

            return;
        }

        // Tabel sudah ada (dari pengerjaan sebelumnya): tambahkan hanya kolom yang kurang.
        Schema::table('schedules', function (Blueprint $table) {
            if (!Schema::hasColumn('schedules', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('schedules', 'category')) {
                $table->string('category', 20)->default('kuliah');
            }
            if (!Schema::hasColumn('schedules', 'title')) {
                $table->string('title', 150)->nullable();
            }
            if (!Schema::hasColumn('schedules', 'day')) {
                $table->string('day', 10)->default('Senin');
            }
            if (!Schema::hasColumn('schedules', 'location')) {
                $table->string('location', 150)->nullable();
            }
            if (!Schema::hasColumn('schedules', 'start_time')) {
                $table->time('start_time')->nullable();
            }
            if (!Schema::hasColumn('schedules', 'end_time')) {
                $table->time('end_time')->nullable();
            }
            if (!Schema::hasColumn('schedules', 'sks')) {
                $table->unsignedTinyInteger('sks')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};