<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengalaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('job_type', 20);
            $table->string('position', 100);
            $table->string('company', 150);
            $table->date('start_date');
            $table->date('end_date')->nullable();    
            $table->boolean('is_current')->default(false);
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('pengalaman');
    }
};