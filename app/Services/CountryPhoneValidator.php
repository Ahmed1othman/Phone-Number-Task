<?php

namespace App\Services;

/**
 * Country Phone Number Validator Service
 * 
 * This service provides validation for phone numbers from specific countries
 * using regular expressions. It follows OOP principles with clean code practices.
 */
class CountryPhoneValidator
{
    /**
     * Country configuration with codes and validation patterns
     */
    private const COUNTRIES = [
        'Cameroon' => [
            'code' => '+237',
            'regex' => '/^\(237\)\ ?[2368]\d{7,8}$/'
        ],
        'Ethiopia' => [
            'code' => '+251',
            'regex' => '/^\(251\)\ ?[1-59]\d{8}$/'
        ],
        'Morocco' => [
            'code' => '+212',
            'regex' => '/^\(212\)\ ?[5-9]\d{8}$/'
        ],
        'Mozambique' => [
            'code' => '+258',
            'regex' => '/^\(258\)\ ?[28]\d{7,8}$/'
        ],
        'Uganda' => [
            'code' => '+256',
            'regex' => '/^\(256\)\ ?\d{9}$/'
        ]
    ];

    /**
     * Validate a phone number for a specific country
     *
     * @param string $phoneNumber The phone number to validate
     * @param string $country The country name
     * @return bool True if valid, false otherwise
     */
    public function validatePhoneNumber(string $phoneNumber, string $country): bool
    {
        if (!$this->isCountrySupported($country)) {
            return false;
        }

        $regex = self::COUNTRIES[$country]['regex'];
        return preg_match($regex, $phoneNumber) === 1;
    }

    /**
     * Get the country for a phone number based on its format
     *
     * @param string $phoneNumber The phone number to analyze
     * @return string|null The country name if found, null otherwise
     */
    public function getCountryFromPhoneNumber(string $phoneNumber): ?string
    {
        if (preg_match('/^\((\d{3})\)/', $phoneNumber, $matches)) {
            $extractedCode = '+' . $matches[1];
            
            foreach (self::COUNTRIES as $country => $config) {
                if ($config['code'] === $extractedCode) {
                    return $country;
                }
            }
        }

        return null;
    }

    /**
     * Get the country code from phone number
     *
     * @param string $phoneNumber The phone number
     * @return string|null The country code if found
     */
    public function getCountryCodeFromPhoneNumber(string $phoneNumber): ?string
    {
        $country = $this->getCountryFromPhoneNumber($phoneNumber);
        
        return $country ? self::COUNTRIES[$country]['code'] : null;
    }

    /**
     * Extract the number part without country code formatting
     *
     * @param string $phoneNumber The formatted phone number
     * @return string The clean number part
     */
    public function extractNumber(string $phoneNumber): string
    {
        // Remove country code formatting like (237) and spaces
        return preg_replace('/^\(\d+\)\s?/', '', $phoneNumber);
    }

    /**
     * Check if a country is supported by this validator
     *
     * @param string $country The country name
     * @return bool True if supported, false otherwise
     */
    public function isCountrySupported(string $country): bool
    {
        return array_key_exists($country, self::COUNTRIES);
    }

    /**
     * Get all supported countries
     *
     * @return array List of supported country names
     */
    public function getSupportedCountries(): array
    {
        return array_keys(self::COUNTRIES);
    }

    /**
     * Get country configuration
     *
     * @param string $country The country name
     * @return array|null Country configuration or null if not supported
     */
    public function getCountryConfig(string $country): ?array
    {
        return self::COUNTRIES[$country] ?? null;
    }

    /**
     * Get all countries with their configurations
     *
     * @return array All country configurations
     */
    public function getAllCountries(): array
    {
        return self::COUNTRIES;
    }
}