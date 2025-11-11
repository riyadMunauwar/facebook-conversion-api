<?php

declare(strict_types=1);

namespace Riyad\FacebookConversionApi\Laravel;

use Illuminate\Support\ServiceProvider;
use Riyad\FacebookConversionApi\Config\Config;
use Riyad\FacebookConversionApi\FacebookConversionApi;
use Riyad\FacebookConversionApi\ValueObjects\UserData;

final class FacebookConversionApiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/config/facebook-capi.php', 'facebook-capi');

        $this->app->singleton(FacebookConversionApi::class, function ($app) {
            $config = new Config(
                config('facebook-capi.access_token'),
                config('facebook-capi.pixel_id'),
                config('facebook-capi.test_mode', false),
                config('facebook-capi.test_event_code'),
                config('facebook-capi.timeout', 30),
                config('facebook-capi.api_version', 'v21.0')
            );

            $api = new FacebookConversionApi($config);

            // Set default user data if configured
            if (config('facebook-capi.auto_populate_user_data', true)) {
                $userData = new UserData();
                
                if ($ip = request()->ip()) {
                    $userData->setClientIpAddress($ip);
                }
                
                if ($userAgent = request()->userAgent()) {
                    $userData->setClientUserAgent($userAgent);
                }

                if ($fbp = request()->cookie('_fbp')) {
                    $userData->setFbp($fbp);
                }

                if ($fbc = request()->cookie('_fbc')) {
                    $userData->setFbc($fbc);
                }

                $api->setDefaultUserData($userData);
            }

            return $api;
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/config/facebook-capi.php' => config_path('facebook-capi.php'),
            ], 'facebook-capi-config');
        }
    }
}
