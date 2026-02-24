<?php

namespace GabrielRavelo\TelegramNotifier;

use Illuminate\Support\ServiceProvider;

class TelegramServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/telegram.php', 'telegram');

        $this->app->singleton('telegram', function ($app) {
            return new Telegram();
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/telegram.php' => config_path('telegram.php'),
            ], 'config');
        }
    }
}
