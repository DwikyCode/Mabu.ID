<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_documents', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('document_date');
            $table->index(['user_id', 'expires_at'], 'user_documents_user_expires_idx');
            $table->index('expires_at', 'user_documents_expires_idx');
        });

        DB::table('user_documents')
            ->whereNull('expires_at')
            ->orderBy('id')
            ->chunkById(100, function ($documents): void {
                foreach ($documents as $document) {
                    $baseTime = $document->created_at
                        ? Carbon::parse($document->created_at)
                        : now();

                    DB::table('user_documents')
                        ->where('id', $document->id)
                        ->update([
                            'expires_at' => $baseTime->copy()->addYear(),
                        ]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('user_documents', function (Blueprint $table) {
            $table->dropIndex('user_documents_user_expires_idx');
            $table->dropIndex('user_documents_expires_idx');
            $table->dropColumn('expires_at');
        });
    }
};
