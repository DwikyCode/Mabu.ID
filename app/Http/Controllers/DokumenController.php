<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserDocument;
use App\Models\WorkContract;
use App\Services\DocumentArchiveService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokumenController extends Controller
{
    public function __construct(
        private readonly DocumentArchiveService $archiveService,
    ) {}

    public function index(Request $request): View
    {
        $documents = $this->archiveService->historyForUser(
            $request->user(),
            $request->query('q'),
            $request->query('category'),
        );

        $contracts = WorkContract::query()
            ->where('worker_id', $request->user()->id)
            ->latest('issued_at')
            ->latest('id')
            ->get();

        return view('mabu.dokumen', [
            'documents'       => $documents,
            'contracts'       => $contracts,
            'categories'      => UserDocument::CATEGORIES,
            'targetEmployers' => $this->archiveService->targetEmployers(),
            'retentionYears'  => UserDocument::RETENTION_YEARS,
        ]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $documents = $this->archiveService->historyForUser(
            $request->user(),
            $request->query('q'),
            $request->query('category'),
        );

        return response()->json([
            'retention_years' => UserDocument::RETENTION_YEARS,
            'total'           => $documents->count(),
            'data'            => $documents->map(fn (UserDocument $doc) => [
                'id'                    => $doc->id,
                'title'                 => $doc->title,
                'category'              => $doc->category,
                'category_label'        => $doc->categoryLabel(),
                'recipient'             => $doc->recipientDisplayName(),
                'recipient_employer_id' => $doc->recipient_employer_id,
                'is_sent'               => $doc->isSent(),
                'sent_at'               => $doc->sent_at?->toIso8601String(),
                'content'               => $doc->content,
                'document_date'         => $doc->document_date?->toDateString(),
                'created_at'            => $doc->created_at?->toIso8601String(),
                'expires_at'            => $doc->expiresAt()->toIso8601String(),
                'remaining_days'        => $doc->remainingDays(),
            ])->values(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'                 => ['required', 'string', 'max:150'],
            'category'              => ['required', Rule::in(array_keys(UserDocument::CATEGORIES))],
            'recipient'             => ['nullable', 'string', 'max:150'],
            'recipient_employer_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_EMPLOYER),
            ],
            'send_now'              => ['nullable', 'boolean'],
            'document_date'         => ['nullable', 'date'],
            'content'               => ['required', 'string', 'max:10000'],
        ]);

        $document = $this->archiveService->archive($request->user(), $validated);

        $message = $document->isSent()
            ? "Surat berhasil disimpan ke histori dokumen saya dan langsung dikirim ke {$document->recipientDisplayName()}."
            : 'Surat berhasil disimpan ke histori dokumen saya (tersimpan selama 1 tahun).';

        return redirect()
            ->route('mabu.dokumen')
            ->with('success', $message);
    }

    public function send(Request $request, UserDocument $userDocument): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'recipient_employer_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', User::ROLE_EMPLOYER),
            ],
        ]);

        $employer = User::query()
            ->where('role', User::ROLE_EMPLOYER)
            ->findOrFail($validated['recipient_employer_id']);

        $document = $this->archiveService->sendToEmployer($request->user(), $userDocument, $employer);

        $message = "Surat \"{$document->title}\" berhasil dikirim ke {$document->recipientDisplayName()}.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'data'    => [
                    'id'                    => $document->id,
                    'recipient_employer_id' => $document->recipient_employer_id,
                    'recipient'             => $document->recipientDisplayName(),
                    'sent_at'               => $document->sent_at?->toIso8601String(),
                ],
            ]);
        }

        return redirect()
            ->route('mabu.dokumen')
            ->with('success', $message);
    }

    public function destroy(Request $request, UserDocument $userDocument): RedirectResponse
    {
        $this->archiveService->delete($request->user(), $userDocument);

        return redirect()
            ->route('mabu.dokumen')
            ->with('success', 'Surat berhasil dihapus dari arsip.');
    }
}
