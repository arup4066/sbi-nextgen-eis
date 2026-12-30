<?php

namespace Arup\SbiNextgenEis;

use Illuminate\Support\ServiceProvider;

/**
 * Class SbiNextgenEisServiceProvider
 *
 * Registers and bootstraps the SBI NextGen EIS Laravel package.
 *
 * Responsibilities:
 * - Register package configuration.
 * - Merge package configuration with Laravel application configuration.
 * - Publish package configuration to the application's config directory.
 * - Provide configuration customization for the host application.
 *
 * @package Arup\SbiNextgenEis
 */
class SbiNextgenEisServiceProvider extends ServiceProvider
{
    /*
    |--------------------------------------------------------------------------
    | Register Package Services
    |--------------------------------------------------------------------------
    */

    /**
     * Register package services and configuration.
     *
     * Merges the default SBI NextGen EIS configuration
     * with the application's existing configuration.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/config/sbi-nextgen-eis.php',
            'sbi-nextgen-eis'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Bootstrap Package Services
    |--------------------------------------------------------------------------
    */

    /**
     * Bootstrap package services.
     *
     * Registers the configuration publishing mechanism
     * so the application can publish and customize
     * the SBI NextGen EIS configuration file.
     *
     * Publish command:
     * php artisan vendor:publish --tag=sbi-nextgen-config
     *
     * @return void
     */
    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/config/sbi-nextgen-eis.php'
                => config_path('sbi-nextgen-eis.php'),
        ], 'sbi-nextgen-config');
    }
}
