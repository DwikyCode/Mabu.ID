<?php

namespace App\Http\Controllers;

use App\Models\UserDocument;
use App\Models\WorkContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokumenController extends Controller
{
    public function index(Request $request): View
    {
        $documents = $request->user()
            ->documents()
            ->latest('document_date')
            ->latest('id')
            ->get();

        $contracts = WorkContract::query()
            ->where('worker_id', $request->user()->id)
            ->latest('issued_at')
            ->latest('id')
            ->get();

        return view('mabu.dokumen', [
            'documents'  => $documents,
            'contracts'  => $contracts,
            'categories' => UserDocument::CATEGORIES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'category'      => ['required', Rule::in(array_keys(UserDocument::CATEGORIES))],
            'recipient'     => ['nullable', 'string', 'max:150'],
            'document_date' => ['nullable', 'date'],
            'content'       => ['required', 'string', 'max:10000'],
        ]);

        $request->user()->documents()->create([
            'title'         => $validated['title'],
            'category'      => $validated['category'],
            'recipient'     => $validated['recipient'] ?? null,
            'document_date' => $validated['document_date'] ?? now()->toDateString(),
            'content'       => $validated['content'],
        ]);

        return redirect()
            ->route('mabu.dokumen')
            ->with('success', 'Surat berhasil disimpan ke arsip dokumen.');
    }

    public function destroy(Request $request, UserDocument $userDocument): RedirectResponse
    {
        abort_unless($userDocument->user_id === $request->user()->id, 403);

        $userDocument->delete();

        return redirect()
            ->route('mabu.dokumen')
            ->with('success', 'Surat berhasil dihapus dari arsip.');
    }
}
