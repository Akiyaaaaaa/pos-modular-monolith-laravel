<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Event::listen(
            \App\Modules\Sales\Events\TransactionCreated::class,
            \App\Modules\Inventory\Listeners\DeductStockFromLedger::class
        );
        \Illuminate\Support\Facades\Event::listen(
            \App\Modules\Sales\Events\TransactionCreated::class,
            \App\Modules\CRM\Listeners\CalculateAndDistributeLoyaltyPoints::class
        );
        \Illuminate\Support\Facades\Event::listen(
            \App\Modules\Sales\Events\TransactionCreated::class,
            \App\Modules\Sales\Listeners\DispatchWhatsAppReceipt::class
        );
        \Illuminate\Support\Facades\Event::listen(
            \App\Modules\Identity\Events\ShiftClosed::class,
            \App\Modules\Identity\Listeners\CalculateCashDiscrepancy::class
        );
        \Illuminate\Support\Facades\Event::listen(
            \App\Modules\HR\Events\EmployeeRoleAssigned::class,
            \App\Modules\Identity\Listeners\SyncUserRole::class
        );
    }
}
