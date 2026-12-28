<?php

namespace App\Console\Commands;

use App\Services\DocumentArchiveService;
use Illuminate\Console\Command;

class PruneExpiredUserDocuments extends Command
{
    protected $signature = 'documents:prune-expired';

    protected $description = 'Hapus otomatis arsip surat pekerja yang sudah berusia 1 tahun atau lebih';

    public function handle(DocumentArchiveService $archiveService): int
    {
        $deletedCount = $archiveService->purgeAllExpired();

        $this->info("Berhasil menghapus {$deletedCount} arsip surat yang sudah berusia 1 tahun atau lebih.");

        return self::SUCCESS;
    }
}
