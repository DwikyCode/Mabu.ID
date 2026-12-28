<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_documents', function (Blueprint $table) {
            $table->foreignId('recipient_employer_id')
                ->nullable()
                ->after('recipient')
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('sent_at')->nullable()->after('document_date');

            $table->index(['recipient_employer_id', 'sent_at'], 'user_documents_employer_sent_idx');
        });
    }

    public function down(): void
    {
        Schema::table('user_documents', function (Blueprint $table) {
            $table->dropIndex('user_documents_employer_sent_idx');
            $table->dropConstrainedForeignId('recipient_employer_id');
            $table->dropColumn('sent_at');
        });
    }
};
