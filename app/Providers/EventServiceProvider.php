<?php

// Developer: Hasan | Reviewed: 2025-10-17

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\OrderPlaced;
use App\Listeners\UpdateSellerBalanceListener;
use App\Listeners\SendOrderConfirmationListener;
use App\Listeners\AuditTrailListener;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        OrderPlaced::class => [
            UpdateSellerBalanceListener::class,
            SendOrderConfirmationListener::class,
            AuditTrailListener::class,
        ],
    ];

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false; // আমরা ম্যানুয়ালি রেজিস্টার করছি
    }

}
