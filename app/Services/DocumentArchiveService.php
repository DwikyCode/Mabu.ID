<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserDocument;
use App\Notifications\WorkerDocumentSentNotification;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Validation\ValidationException;

/**
 * Mengelola alur arsip surat (Histori Dokumen Saya) pekerja:
 * - Menyimpan surat baru ke arsip dengan masa simpan 1 tahun.
 * - Mengirim surat langsung ke perusahaan target (employer).
 * - Mengambil histori surat aktif milik pekerja dan surat masuk milik perusahaan.
 * - Menghapus otomatis surat yang sudah berusia >= 1 tahun.
 */
class DocumentArchiveService
{
    /**
     * Daftar perusahaan (employer) yang dapat dipilih sebagai tujuan pengiriman surat.
     *
     * @return SupportCollection<int, array{id: int, name: string, address: string|null}>
     */
    public function targetEmployers(): SupportCollection
    {
        return User::query()
            ->where('role', User::ROLE_EMPLOYER)
            ->with('usaha')
            ->orderBy('name')
            ->get()
            ->map(fn (User $employer) => [
                'id'      => $employer->id,
                'name'    => $employer->usaha?->nama_usaha ?: $employer->name,
                'address' => $employer->usaha?->alamat,
            ])
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    /**
     * Simpan surat baru milik pekerja ke arsip histori dokumen.
     * Jika perusahaan tujuan ditentukan dan send_now aktif (default true saat perusahaan dipilih),
     * surat akan langsung dikirim ke perusahaan target tersebut.
     *
     * @param  array{
     *     title: string,
     *     category: string,
     *     recipient?: string|null,
     *     recipient_employer_id?: int|string|null,
     *     send_now?: bool|int|string|null,
     *     document_date?: string|null,
     *     content: string
     * }  $data
     */
    public function archive(User $user, array $data): UserDocument
    {
        $now = now();
        $targetEmployer = $this->resolveTargetEmployer(
            $data['recipient_employer_id'] ?? null,
            $data['recipient'] ?? null,
        );

        $recipientName = filled($data['recipient'] ?? null)
            ? trim((string) $data['recipient'])
            : ($targetEmployer ? ($targetEmployer->usaha?->nama_usaha ?: $targetEmployer->name) : null);

        $document = $user->documents()->create([
            'title'                 => trim($data['title']),
            'category'              => $data['category'],
            'recipient'             => $recipientName,
            'recipient_employer_id' => $targetEmployer?->id,
            'document_date'         => filled($data['document_date'] ?? null) ? $data['document_date'] : $now->toDateString(),
            'content'               => $data['content'],
            'expires_at'            => $now->copy()->addYears(UserDocument::RETENTION_YEARS),
        ]);

        $shouldSend = $targetEmployer !== null
            && (! array_key_exists('send_now', $data) || filter_var($data['send_now'], FILTER_VALIDATE_BOOLEAN));

        if ($shouldSend) {
            return $this->sendToEmployer($user, $document, $targetEmployer);
        }

        return $document->load('recipientEmployer.usaha');
    }

    /**
     * Kirim surat milik pekerja langsung ke perusahaan target (employer).
     */
    public function sendToEmployer(User $sender, UserDocument $document, User $employer): UserDocument
    {
        abort_unless($document->user_id === $sender->id, 403);

        if (! $employer->isEmployer()) {
            throw ValidationException::withMessages([
                'recipient_employer_id' => 'Perusahaan tujuan tidak valid.',
            ]);
        }

        if ($document->isExpired()) {
            $document->delete();

            throw ValidationException::withMessages([
                'document' => 'Surat sudah berusia 1 tahun atau lebih sehingga telah dihapus otomatis dan tidak dapat dikirim.',
            ]);
        }

        $employer->loadMissing('usaha');
        $companyName = $employer->usaha?->nama_usaha ?: $employer->name;

        $document->forceFill([
            'recipient_employer_id' => $employer->id,
            'recipient'             => filled($document->recipient) ? $document->recipient : $companyName,
            'sent_at'               => now(),
        ])->save();

        $document->load(['user', 'recipientEmployer.usaha']);

        $employer->notify(new WorkerDocumentSentNotification($document));

        return $document;
    }

    /**
     * Ambil daftar histori surat aktif milik pekerja.
     * Surat yang sudah berusia >= 1 tahun akan dibersihkan otomatis terlebih dahulu.
     *
     * @return Collection<int, UserDocument>
     */
    public function historyForUser(
        User $user,
        ?string $search = null,
        ?string $category = null,
        ?CarbonInterface $referenceTime = null,
    ): Collection {
        $this->purgeExpiredForUser($user, $referenceTime);

        $keyword = trim((string) $search);
        $selectedCategory = trim((string) $category);

        return $user->documents()
            ->with('recipientEmployer.usaha')
            ->active($referenceTime)
            ->when(
                $selectedCategory !== '' && array_key_exists($selectedCategory, UserDocument::CATEGORIES),
                fn (Builder $query) => $query->where('category', $selectedCategory)
            )
            ->when($keyword !== '', function (Builder $query) use ($keyword): void {
                $like = '%' . $keyword . '%';
                $query->where(function (Builder $q) use ($like): void {
                    $q->where('title', 'like', $like)
                        ->orWhere('recipient', 'like', $like)
                        ->orWhere('content', 'like', $like);
                });
            })
            ->latest('document_date')
            ->latest('created_at')
            ->latest('id')
            ->get();
    }

    /**
     * Ambil daftar surat masuk aktif (belum kedaluwarsa 1 tahun) untuk perusahaan tertentu.
     *
     * @return Collection<int, UserDocument>
     */
    public function incomingForEmployer(User $employer, ?CarbonInterface $referenceTime = null): Collection
    {
        $this->purgeAllExpired($referenceTime);

        return $employer->receivedDocuments()
            ->with('user')
            ->whereNotNull('sent_at')
            ->active($referenceTime)
            ->latest('sent_at')
            ->latest('id')
            ->get();
    }

    /**
     * Hapus semua surat milik pekerja tertentu yang sudah berusia >= 1 tahun.
     */
    public function purgeExpiredForUser(User $user, ?CarbonInterface $referenceTime = null): int
    {
        return $user->documents()
            ->expired($referenceTime)
            ->delete();
    }

    /**
     * Hapus semua surat milik seluruh pekerja yang sudah berusia >= 1 tahun.
     */
    public function purgeAllExpired(?CarbonInterface $referenceTime = null): int
    {
        return UserDocument::query()
            ->expired($referenceTime)
            ->delete();
    }

    /**
     * Hapus surat tertentu secara manual oleh pemiliknya.
     */
    public function delete(User $user, UserDocument $document): void
    {
        abort_unless($document->user_id === $user->id, 403);

        $document->delete();
    }

    /**
     * Cari perusahaan tujuan berdasarkan ID atau kecocokan nama usaha/akun perusahaan.
     */
    private function resolveTargetEmployer(int|string|null $employerId, ?string $recipientName): ?User
    {
        if (filled($employerId)) {
            return User::query()
                ->where('role', User::ROLE_EMPLOYER)
                ->with('usaha')
                ->find((int) $employerId);
        }

        $trimmedName = trim((string) $recipientName);
        if ($trimmedName === '') {
            return null;
        }

        $lowerName = mb_strtolower($trimmedName);

        return User::query()
            ->where('role', User::ROLE_EMPLOYER)
            ->with('usaha')
            ->where(function (Builder $query) use ($lowerName): void {
                $query->whereRaw('LOWER(name) = ?', [$lowerName])
                    ->orWhereHas('usaha', fn (Builder $u) => $u->whereRaw('LOWER(nama_usaha) = ?', [$lowerName]));
            })
            ->first();
    }
}
