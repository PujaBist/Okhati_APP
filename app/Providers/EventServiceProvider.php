<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Listeners\GenerateOtpAfterLogin;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Login::class => [
            GenerateOtpAfterLogin::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}