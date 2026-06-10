<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommunicationRequest;
use App\Models\Client;
use App\Models\Communication;
use App\Services\CommunicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommunicationController extends Controller
{
    public function __construct(private CommunicationService $communicationService) {}

    public function index(Request $request): View
    {
        $query = Communication::with(['client', 'author'])->latest();

        if ($direction = $request->get('direction')) {
            $query->where('direction', $direction);
        }

        if ($clientId = $request->get('client_id')) {
            $query->where('client_id', $clientId);
        }

        if ($search = $request->get('search')) {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('subject', 'like', $term)
                    ->orWhere('body', 'like', $term)
                    ->orWhere('from_email', 'like', $term)
                    ->orWhere('to_email', 'like', $term);
            });
        }

        $communications = $query->paginate(10)->withQueryString();
        $unreadCount = Communication::where('direction', 'received')->where('read', false)->count();

        return view('communications.index', [
            'communications' => $communications,
            'clients' => Client::orderBy('first_name')->get(),
            'search' => $search ?? '',
            'direction' => $direction ?? '',
            'clientId' => $clientId ?? '',
            'unreadCount' => $unreadCount,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Communication::class);

        return view('communications.create', [
            'clients' => Client::orderBy('first_name')->get(),
            'selectedClientId' => $request->get('client_id'),
        ]);
    }

    public function store(CommunicationRequest $request): RedirectResponse
    {
        $this->authorize('create', Communication::class);

        $client = Client::findOrFail($request->validated('client_id'));

        $this->communicationService->send(
            auth()->user(),
            $client,
            $request->validated('subject'),
            $request->validated('body'),
        );

        return redirect()->route('communications.index', ['direction' => 'sent'])
            ->with('success', 'Email sent successfully.');
    }

    public function show(Communication $communication): View
    {
        $this->authorize('view', $communication);
        $communication->load(['client', 'author']);

        if ($communication->isReceived() && ! $communication->read) {
            $communication->update(['read' => true]);
        }

        return view('communications.show', compact('communication'));
    }

    public function destroy(Communication $communication): RedirectResponse
    {
        $this->authorize('delete', $communication);
        $communication->delete();

        return redirect()->route('communications.index')->with('success', 'Message deleted.');
    }

    public function markAsRead(Communication $communication)
    {
        $this->authorize('view', $communication);
        $communication->update(['read' => true]);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Message marked as read.');
    }
}
