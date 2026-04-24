<?php

namespace App\Providers;

use App\Contracts\PhoneNumberRepositoryInterface;
use App\Repositories\PhoneNumberRepository;
use App\Services\CountryPhoneValidator;
use App\Services\PhoneNumberService;
use Illuminate\Support\ServiceProvider;

/**
 * Phone Number Service Provider
 * 
 * Registers dependencies for the phone number domain
 */
class PhoneNumberServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind the repository interface to its implementation
        $this->app->bind(
            PhoneNumberRepositoryInterface::class,
            PhoneNumberRepository::class
        );

        // Register the CountryPhoneValidator as a singleton
        $this->app->singleton(CountryPhoneValidator::class, function ($app) {
            return new CountryPhoneValidator();
        });

        // Register the PhoneNumberService as a singleton
        $this->app->singleton(PhoneNumberService::class, function ($app) {
            return new PhoneNumberService(
                $app->make(PhoneNumberRepositoryInterface::class),
                $app->make(CountryPhoneValidator::class)
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array<int, string>
     */
    public function provides(): array
    {
        return [
            PhoneNumberRepositoryInterface::class,
            CountryPhoneValidator::class,
            PhoneNumberService::class,
        ];
    }
}