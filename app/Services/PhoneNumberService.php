<?php

namespace App\Services;

use App\Contracts\PhoneNumberRepositoryInterface;
use App\Services\CountryPhoneValidator;
use App\Models\PhoneNumber;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\Log;

/**
 * Phone Number Service
 * 
 * Handles business logic for phone number operations
 */
class PhoneNumberService
{
    /**
     * @var PhoneNumberRepositoryInterface
     */
    protected PhoneNumberRepositoryInterface $repository;

    /**
     * @var CountryPhoneValidator
     */
    protected CountryPhoneValidator $validator;

    /**
     * Constructor
     *
     * @param PhoneNumberRepositoryInterface $repository
     * @param CountryPhoneValidator $validator
     */
    public function __construct(
        PhoneNumberRepositoryInterface $repository,
        CountryPhoneValidator $validator
    ) {
        $this->repository = $repository;
        $this->validator = $validator;
    }

    /**
     * Get paginated phone numbers with filters
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedPhoneNumbers(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Sanitize and validate filters
        $cleanFilters = $this->sanitizeFilters($filters);
        
        return $this->repository->getPaginatedWithFilters($cleanFilters, $perPage);
    }

    /**
     * Get all phone numbers
     *
     * @return Collection
     */
    public function getAllPhoneNumbers(): Collection
    {
        return $this->repository->getAll();
    }

    /**
     * Create a new phone number with validation
     *
     * @param string $phoneNumber
     * @return PhoneNumber
     */
    public function createPhoneNumber(string $phoneNumber): PhoneNumber
    {
        // Process and validate the phone number
        $processedData = $this->processPhoneNumber($phoneNumber);
        
        $result = $this->repository->create($processedData);
        \Illuminate\Support\Facades\Cache::forget('stats');
        
        return $result;
    }

    /**
     * Update an existing phone number
     *
     * @param int $id
     * @param string $phoneNumber
     * @return PhoneNumber|null
     */
    public function updatePhoneNumber(int $id, string $phoneNumber): ?PhoneNumber
    {
        $existingPhoneNumber = $this->repository->findById($id);
        
        if (!$existingPhoneNumber) {
            return null;
        }

        // Process and validate the new phone number
        $processedData = $this->processPhoneNumber($phoneNumber);
        
        $result = $this->repository->update($existingPhoneNumber, $processedData);
        \Illuminate\Support\Facades\Cache::forget('stats');
        
        return $result;
    }

    /**
     * Delete a phone number
     *
     * @param int $id
     * @return bool
     */
    public function deletePhoneNumber(int $id): bool
    {
        $phoneNumber = $this->repository->findById($id);
        
        if (!$phoneNumber) {
            return false;
        }

        $result = $this->repository->delete($phoneNumber);
        \Illuminate\Support\Facades\Cache::forget('stats');
        
        return $result;
    }

    /**
     * Get available filter options
     *
     * @return array
     */
    public function getFilterOptions(): array
    {
        $countries = $this->repository->getUniqueCountries();
        $supportedCountries = $this->validator->getSupportedCountries();
        $states = ['valid', 'invalid'];

        return [
            'countries' => $countries,
            'supported_countries' => $supportedCountries,
            'states' => $states,
        ];
    }

    /**
     * Get comprehensive statistics
     *
     * @return array
     */
    public function getStatistics(): array
    {
        return \Illuminate\Support\Facades\Cache::remember('stats', 60, function () {
            $basicStats = $this->repository->getStatistics();
            
            // Add additional business logic statistics
            $basicStats['countries_supported'] = count($this->validator->getSupportedCountries());
            $basicStats['validation_rules'] = $this->validator->getAllCountries();
            
            return $basicStats;
        });
    }

    /**
     * Bulk validate and update phone numbers
     *
     * @return array
     */
    public function bulkValidatePhoneNumbers(): array
    {
        $processed = 0;
        $errors = [];
        $total = $this->repository->count();

        try {
            foreach ($this->repository->cursor() as $phoneNumber) {
                $processedData = $this->processPhoneNumber($phoneNumber->phone_number);
                $this->repository->update($phoneNumber, $processedData);
                $processed++;
            }
        } catch (\Exception $e) {
            Log::error('Bulk validation error: ' . $e->getMessage());
            $errors[] = $e->getMessage();
        }

        if ($processed > 0) {
            \Illuminate\Support\Facades\Cache::forget('stats');
        }

        return [
            'processed' => $processed,
            'total' => $total,
            'errors' => $errors,
            'success' => empty($errors)
        ];
    }

    /**
     * Import phone numbers from array
     *
     * @param array $phoneNumbers
     * @return array
     */
    public function importPhoneNumbers(array $phoneNumbers): array
    {
        $imported = 0;
        $errors = [];
        $duplicates = 0;

        foreach ($phoneNumbers as $phoneNumberString) {
            try {
                // Check if phone number already exists
                $existingNumbers = $this->repository->search($phoneNumberString);
                if ($existingNumbers->isNotEmpty()) {
                    $duplicates++;
                    continue;
                }

                $this->createPhoneNumber($phoneNumberString);
                $imported++;
            } catch (\Exception $e) {
                Log::error('Import error for number ' . $phoneNumberString . ': ' . $e->getMessage());
                $errors[] = "Error importing {$phoneNumberString}: " . $e->getMessage();
            }
        }

        if ($imported > 0) {
            \Illuminate\Support\Facades\Cache::forget('stats');
        }

        return [
            'imported' => $imported,
            'duplicates' => $duplicates,
            'errors' => $errors,
            'total_processed' => count($phoneNumbers),
            'success' => empty($errors)
        ];
    }

    /**
     * Search phone numbers with business logic
     *
     * @param string $search
     * @param array $additionalFilters
     * @return Collection
     */
    public function searchPhoneNumbers(string $search, array $additionalFilters = []): Collection
    {
        // Combine search with additional filters
        $filters = array_merge($additionalFilters, ['search' => $search]);
        $cleanFilters = $this->sanitizeFilters($filters);
        
        // For search, we'll get all results instead of paginated
        return $this->repository->search($cleanFilters['search']);
    }

    /**
     * Get phone numbers by country with validation info
     *
     * @param string $country
     * @return array
     */
    public function getPhoneNumbersByCountry(string $country): array
    {
        $phoneNumbers = $this->repository->getByCountry($country);
        $countryConfig = $this->validator->getCountryConfig($country);
        
        return [
            'country' => $country,
            'phone_numbers' => $phoneNumbers,
            'country_config' => $countryConfig,
            'total' => $phoneNumbers->count(),
            'valid' => $phoneNumbers->where('is_valid', true)->count(),
            'invalid' => $phoneNumbers->where('is_valid', false)->count(),
        ];
    }

    /**
     * Validate a single phone number without saving
     *
     * @param string $phoneNumber
     * @return array
     */
    public function validateSinglePhoneNumber(string $phoneNumber): array
    {
        $processedData = $this->processPhoneNumber($phoneNumber);
        
        return [
            'phone_number' => $phoneNumber,
            'is_valid' => $processedData['is_valid'],
            'country' => $processedData['country'],
            'country_code' => $processedData['country_code'],
            'number' => $processedData['number'],
            'validation_details' => [
                'detected_country' => $processedData['country'],
                'matches_pattern' => $processedData['is_valid'],
                'supported_country' => $this->validator->isCountrySupported($processedData['country'] ?? ''),
            ]
        ];
    }

    /**
     * Process phone number with validation logic
     *
     * @param string $phoneNumber
     * @return array
     */
    protected function processPhoneNumber(string $phoneNumber): array
    {
        // Get country from phone number
        $country = $this->validator->getCountryFromPhoneNumber($phoneNumber);
        
        // Get country code
        $countryCode = $this->validator->getCountryCodeFromPhoneNumber($phoneNumber);
        
        // Extract the number part
        $number = $this->validator->extractNumber($phoneNumber);
        
        // Determine if the number is valid
        $isValid = false;
        if ($country !== null) {
            $isValid = $this->validator->validatePhoneNumber($phoneNumber, $country);
        }

        return [
            'phone_number' => $phoneNumber,
            'country' => $country,
            'country_code' => $countryCode,
            'number' => $number,
            'is_valid' => $isValid,
        ];
    }

    /**
     * Sanitize and validate filters
     *
     * @param array $filters
     * @return array
     */
    protected function sanitizeFilters(array $filters): array
    {
        $cleanFilters = [];

        // Country filter
        if (isset($filters['country']) && is_string($filters['country'])) {
            $cleanFilters['country'] = trim($filters['country']);
        }

        // State filter
        if (isset($filters['state']) && in_array($filters['state'], ['valid', 'invalid', 'all'])) {
            $cleanFilters['state'] = $filters['state'];
        }

        // Search filter
        if (isset($filters['search']) && is_string($filters['search'])) {
            $cleanFilters['search'] = trim($filters['search']);
        }

        return $cleanFilters;
    }
}