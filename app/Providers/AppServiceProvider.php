<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Ticket;
use App\Policies\CategoryPolicy;
use App\Policies\TicketPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Ticket::class, TicketPolicy::class);
        Gate::policy(Category::class, CategoryPolicy::class);
    }
}
