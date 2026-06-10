<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Communication;
use App\Models\CrmNotification;
use App\Models\Deal;
use App\Models\DealContract;
use App\Models\Lead;
use App\Models\Note;
use App\Models\Task;
use App\Models\User;
use App\Policies\ClientPolicy;
use App\Policies\CommunicationPolicy;
use App\Policies\DealContractPolicy;
use App\Policies\DealPolicy;
use App\Policies\LeadPolicy;
use App\Policies\NotePolicy;
use App\Policies\TaskPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Client::class, ClientPolicy::class);
        Gate::policy(Lead::class, LeadPolicy::class);
        Gate::policy(Deal::class, DealPolicy::class);
        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(Note::class, NotePolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Communication::class, CommunicationPolicy::class);
        Gate::policy(DealContract::class, DealContractPolicy::class);

        View::composer('partials.navbar', function ($view) {
            if (! auth()->check()) {
                return;
            }

            $view->with(
                'unreadCount',
                CrmNotification::where('user_id', auth()->id())->where('read', false)->count()
            );
        });
    }
}
