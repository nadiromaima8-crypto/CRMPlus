<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Collection;

class SearchService
{
    public function search(User $user, ?string $query): Collection
    {
        if (blank($query)) {
            return collect();
        }

        $term = '%'.$query.'%';

        $clients = Client::where('user_id', $user->id)
            ->where(function ($q) use ($term) {
                $q->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term);
            })
            ->limit(5)
            ->get()
            ->map(fn ($c) => ['type' => 'client', 'label' => $c->fullName(), 'url' => route('clients.show', $c)]);

        $leads = Lead::where('user_id', $user->id)
            ->where(function ($q) use ($term) {
                $q->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('company', 'like', $term);
            })
            ->limit(5)
            ->get()
            ->map(fn ($l) => ['type' => 'lead', 'label' => $l->fullName(), 'url' => route('leads.show', $l)]);

        $deals = Deal::where('user_id', $user->id)
            ->where('name', 'like', $term)
            ->limit(5)
            ->get()
            ->map(fn ($d) => ['type' => 'deal', 'label' => $d->name, 'url' => route('deals.show', $d)]);

        return $clients->concat($leads)->concat($deals);
    }
}
