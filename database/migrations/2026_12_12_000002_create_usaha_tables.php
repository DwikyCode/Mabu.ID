<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('usaha')) {
            Schema::create('usaha', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->string('nama_usaha', 100);
                $table->string('jenis_usaha', 30);
                $table->string('alamat', 150);
                $table->text('deskripsi')->nullable();
                $table->string('logo_path')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('profil_usaha')) {
            Schema::create('profil_usaha', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->json('bidang_usaha')->nullable();
                $table->string('instagram_url', 255)->nullable();
                $table->string('website_url', 255)->nullable();
                $table->json('custom_urls')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_usaha');
        Schema::dropIfExists('usaha');
    }
};
