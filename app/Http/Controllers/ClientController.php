<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Services\ClientReportPdfService;
use App\Services\GeocodingService;
use App\Services\SpreadsheetExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClientController extends Controller
{
    public function __construct(
        private SpreadsheetExportService $spreadsheetExport,
        private ClientReportPdfService $pdfService,
        private GeocodingService $geocodingService,
    ) {}

    public function index(Request $request): View
    {
        $query = Client::query();

        if ($search = $request->get('search')) {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            });
        }

        $clients = $query->with(['deals', 'relatedNotes.author', 'communications'])->latest()->paginate(10)->withQueryString();

        return view('clients.index', compact('clients', 'search'));
    }

    public function create(): View
    {
        $this->authorize('create', Client::class);

        return view('clients.create');
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        $this->authorize('create', Client::class);

        $data = $this->geocodingService->appendCoordinates($request->validated());
        auth()->user()->clients()->create($data);

        return redirect()->route('clients.index')->with('success', 'Client added successfully.');
    }

    public function show(Client $client): View
    {
        $this->authorize('view', $client);
        $client->load(['deals', 'relatedNotes.author', 'communications' => fn ($q) => $q->latest()->take(5)]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        $this->authorize('update', $client);

        return view('clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, Client $client): RedirectResponse
    {
        $this->authorize('update', $client);

        $data = $this->geocodingService->appendCoordinates($request->validated(), $client);
        $client->update($data);

        return redirect()->route('clients.index')->with('success', 'Client updated successfully.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->authorize('delete', $client);
        $client->delete();

        return redirect()->route('clients.index')->with('success', 'Client deleted successfully.');
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('export', Client::class);

        $query = Client::query();

        if ($search = $request->get('search')) {
            $term = '%'.$search.'%';
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            });
        }

        $clients = $query->latest()->get();

        $headers = ['First Name', 'Last Name', 'Phone', 'Email', 'Address', 'Status', 'Created At'];
        $rows = $clients->map(fn (Client $client) => [
            $client->first_name,
            $client->last_name,
            $client->phone,
            $client->email,
            $client->address,
            $client->status->value,
            $client->created_at->format('Y-m-d'),
        ])->all();

        return $this->spreadsheetExport->downloadXlsx($headers, $rows, 'clients-'.now()->format('Y-m-d').'.xlsx');
    }

    public function exportPdf(Client $client)
    {
        $this->authorize('view', $client);

        return $this->pdfService->download($client);
    }
}
