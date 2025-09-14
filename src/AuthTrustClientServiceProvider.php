<?php

use Illuminate\Support\ServiceProvider;
use VirtualClick\AuthTrustClient\Contracts\AuthTrustClientInterface;
use VirtualClick\AuthTrustClient\Services\AuthTrustClient;

class AuthTrustClientServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/authtrust-client.php', 'authtrust-client');

        $this->app->singleton(AuthTrustClientInterface::class, AuthTrustClient::class);
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/authtrust-client.php' => config_path('authtrust-client.php'),
        ], 'config');
    }
}
