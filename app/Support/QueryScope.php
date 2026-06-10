<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class QueryScope
{
    public static function apply(User $user, Builder $query): Builder
    {
        if (! $user->isAdmin()) {
            $query->where($query->getModel()->getTable().'.user_id', $user->id);
        }

        return $query;
    }
}
