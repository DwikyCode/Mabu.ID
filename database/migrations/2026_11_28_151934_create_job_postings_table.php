<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            // Perusahaan (user dengan role perusahaan) yang memasang lowongan
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title', 150);
            $table->string('company_name', 150)->nullable();   // kosong = pakai nama akun perusahaan
            $table->text('description');

            // Nilai di bawah ini sama dengan value di panel filter
            $table->string('category', 40);        // f-b | admin-operasional | kasir-retail | tutor-edukasi | desain-media
            $table->string('contract_type', 20);   // part-time | harian | magang
            $table->string('time_slot', 20);       // sore | akhir-pekan | pagi | fleksibel

            $table->unsignedInteger('wage');       // rupiah
            $table->string('wage_unit', 40)->nullable();   // contoh: "/ shift (5 jam)"
            $table->string('location', 150)->nullable();
            $table->boolean('is_remote')->default(false);
            $table->string('cover_image')->nullable();

            $table->string('status', 20)->default('draft'); // draft | published | closed
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};