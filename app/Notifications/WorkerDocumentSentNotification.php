<?php

namespace App\Notifications;

use App\Models\UserDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class WorkerDocumentSentNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly UserDocument $document,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->document->loadMissing('user');

        $senderName = $this->document->user?->name ?? 'Pekerja';
        $categoryLabel = $this->document->categoryLabel();
        $dateLabel = $this->document->document_date?->translatedFormat('d M Y')
            ?? $this->document->created_at?->translatedFormat('d M Y')
            ?? '-';

        return [
            'kategori'                => 'surat',
            'judul'                   => "Surat Masuk: {$this->document->title}",
            'pesan'                   => "{$senderName} mengirim {$categoryLabel} (tanggal {$dateLabel}):\n\n{$this->document->content}",
            'user_document_id'        => $this->document->id,
            'sender_id'               => $this->document->user_id,
            'sender_name'             => $senderName,
            'sender_email'            => $this->document->user?->email,
            'document_title'          => $this->document->title,
            'document_category'       => $this->document->category,
            'document_category_label' => $categoryLabel,
            'document_date'           => $this->document->document_date?->toDateString(),
            'document_content'        => $this->document->content,
            'sent_at'                 => $this->document->sent_at?->toIso8601String(),
        ];
    }
}
