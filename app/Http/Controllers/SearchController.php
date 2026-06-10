<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __construct(private SearchService $searchService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $results = $this->searchService->search(auth()->user(), $request->get('q'));

        return response()->json($results);
    }
}
