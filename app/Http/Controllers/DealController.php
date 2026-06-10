<?php



namespace App\Http\Controllers;



use App\Http\Requests\DealRequest;

use App\Models\Client;

use App\Models\Deal;

use App\Services\DealContractService;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\View\View;



class DealController extends Controller

{

    public function __construct(private DealContractService $contractService) {}



    public function index(Request $request): View

    {

        $query = Deal::with(['client', 'contracts.user']);



        if ($search = $request->get('search')) {

            $query->where('name', 'like', '%'.$search.'%');

        }



        $deals = $query->latest()->paginate(10)->withQueryString();



        $stats = Deal::query()

            ->selectRaw('COALESCE(SUM(value), 0) as total_value')

            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'Won' THEN value ELSE 0 END), 0) as won_value")

            ->selectRaw("COALESCE(SUM(CASE WHEN status = 'Lost' THEN value ELSE 0 END), 0) as lost_value")

            ->first();



        $totalValue = (float) $stats->total_value;

        $wonValue = (float) $stats->won_value;

        $lostValue = (float) $stats->lost_value;



        $clients = Client::orderBy('first_name')->get();

        return view('deals.index', compact('deals', 'search', 'totalValue', 'wonValue', 'lostValue', 'clients'));

    }



    public function create(): View

    {

        $this->authorize('create', Deal::class);

        $clients = Client::orderBy('first_name')->get();



        return view('deals.create', compact('clients'));

    }



    public function store(DealRequest $request): RedirectResponse

    {

        $this->authorize('create', Deal::class);



        $deal = auth()->user()->deals()->create($request->validated());



        if ($request->hasFile('contracts')) {

            $this->contractService->storeMany($deal, auth()->user(), $request->file('contracts'));

        }



        return redirect()->route('deals.index')->with('success', 'Deal added successfully.');

    }



    public function show(Deal $deal): View

    {

        $this->authorize('view', $deal);

        $deal->load(['client', 'contracts.user']);



        return view('deals.show', compact('deal'));

    }



    public function edit(Deal $deal): View

    {

        $this->authorize('update', $deal);

        $clients = Client::orderBy('first_name')->get();

        $deal->load('contracts');



        return view('deals.edit', compact('deal', 'clients'));

    }



    public function update(DealRequest $request, Deal $deal): RedirectResponse

    {

        $this->authorize('update', $deal);

        $deal->update($request->validated());



        if ($request->hasFile('contracts')) {

            $this->contractService->storeMany($deal, auth()->user(), $request->file('contracts'));

        }



        return redirect()->route('deals.index')->with('success', 'Deal updated successfully.');

    }



    public function destroy(Deal $deal): RedirectResponse

    {

        $this->authorize('delete', $deal);



        foreach ($deal->contracts as $contract) {

            $this->contractService->delete($contract);

        }



        $deal->delete();



        return redirect()->route('deals.index')->with('success', 'Deal deleted successfully.');

    }

}


