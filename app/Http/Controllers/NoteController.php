<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Client;
use App\Models\Deal;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $query = Note::with(['author', 'client', 'deal'])->latest();

        if ($search = $request->get('search')) {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('content', 'like', $term);
            });
        }

        if ($clientId = $request->get('client_id')) {
            $query->where('client_id', $clientId);
        }

        if ($dealId = $request->get('deal_id')) {
            $query->where('deal_id', $dealId);
        }

        $notes = $query->paginate(10)->withQueryString();

        return view('notes.index', [
            'notes' => $notes,
            'search' => $search ?? '',
            'clientId' => $clientId ?? '',
            'dealId' => $dealId ?? '',
            'clients' => Client::orderBy('first_name')->get(),
            'deals' => Deal::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Note::class);

        return view('notes.create', $this->formData());
    }

    public function store(NoteRequest $request): RedirectResponse
    {
        $this->authorize('create', Note::class);
        auth()->user()->notes()->create($request->validated());

        return redirect()->route('notes.index')->with('success', 'Note created successfully.');
    }

    public function show(Note $note): View
    {
        $this->authorize('view', $note);
        $note->load(['author', 'client', 'deal']);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note): View
    {
        $this->authorize('update', $note);

        return view('notes.edit', array_merge(['note' => $note], $this->formData()));
    }

    public function update(NoteRequest $request, Note $note): RedirectResponse
    {
        $this->authorize('update', $note);
        $note->update($request->validated());

        return redirect()->route('notes.index')->with('success', 'Note updated successfully.');
    }

    public function destroy(Note $note): RedirectResponse
    {
        $this->authorize('delete', $note);
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'Note deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'clients' => Client::orderBy('first_name')->get(),
            'deals' => Deal::orderBy('name')->get(),
        ];
    }
}
