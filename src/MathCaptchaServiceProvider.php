<?php

namespace Vivekco\MathCaptcha;

use Illuminate\Support\ServiceProvider;
use Vivekco\MathCaptcha\Helpers\MathCaptcha;

class MathCaptchaServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('mathcaptcha', function () {
            return new MathCaptcha();
        });
    }

    public function boot()
    {
     
        if (function_exists('resource_path')) {
            $this->loadViewsFrom(__DIR__ . '/Views', 'mathcaptcha');
        }

        if (function_exists('config_path')) {
            $this->publishes([
                __DIR__ . '/../config/mathcaptcha.php' => config_path('mathcaptcha.php'),
            ], 'config');
        }
    }
}
