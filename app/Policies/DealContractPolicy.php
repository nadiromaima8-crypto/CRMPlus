<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\DealContract;
use App\Models\User;

class DealContractPolicy
{
    public function create(User $user, Deal $deal): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, DealContract $contract): bool
    {
        return true;
    }

    public function delete(User $user, DealContract $contract): bool
    {
        return $user->isAdmin();
    }
}
