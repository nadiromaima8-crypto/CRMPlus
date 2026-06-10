<?php

namespace App\Http\Controllers;

use App\Http\Requests\DealContractRequest;
use App\Models\Deal;
use App\Models\DealContract;
use App\Services\DealContractService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DealContractController extends Controller
{
    public function __construct(private DealContractService $contractService) {}

    public function store(DealContractRequest $request, Deal $deal): RedirectResponse
    {
        $this->authorize('update', $deal);
        $this->authorize('create', [DealContract::class, $deal]);

        $this->contractService->storeMany($deal, auth()->user(), $request->file('contracts', []));

        return back()->with('success', 'Contract(s) uploaded successfully.');
    }

    public function download(Deal $deal, DealContract $contract): StreamedResponse
    {
        $this->authorize('view', $deal);
        abort_unless($contract->deal_id === $deal->id, 404);
        $this->authorize('view', $contract);

        return Storage::disk('public')->download($contract->file_path, $contract->original_name);
    }

    public function destroy(Deal $deal, DealContract $contract): RedirectResponse
    {
        $this->authorize('update', $deal);
        abort_unless($contract->deal_id === $deal->id, 404);
        $this->authorize('delete', $contract);

        $this->contractService->delete($contract);

        return back()->with('success', 'Contract deleted successfully.');
    }
}
