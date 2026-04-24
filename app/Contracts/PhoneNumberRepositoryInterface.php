<?php

namespace App\Contracts;

use App\Models\PhoneNumber;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Phone Number Repository Interface
 * 
 * Defines the contract for phone number data access operations
 */
interface PhoneNumberRepositoryInterface
{
    /**
     * Get all phone numbers with optional filtering and pagination
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedWithFilters(array $filters = [], int $perPage = 15): LengthAwarePaginator;

    /**
     * Get all phone numbers
     *
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * Get a cursor of all phone numbers for memory-efficient iteration
     *
     * @return \Illuminate\Support\LazyCollection
     */
    public function cursor(): \Illuminate\Support\LazyCollection;

    /**
     * Find a phone number by ID
     *
     * @param int $id
     * @return PhoneNumber|null
     */
    public function findById(int $id): ?PhoneNumber;

    /**
     * Create a new phone number
     *
     * @param array $data
     * @return PhoneNumber
     */
    public function create(array $data): PhoneNumber;

    /**
     * Update a phone number
     *
     * @param PhoneNumber $phoneNumber
     * @param array $data
     * @return PhoneNumber
     */
    public function update(PhoneNumber $phoneNumber, array $data): PhoneNumber;

    /**
     * Delete a phone number
     *
     * @param PhoneNumber $phoneNumber
     * @return bool
     */
    public function delete(PhoneNumber $phoneNumber): bool;

    /**
     * Get unique countries
     *
     * @return SupportCollection
     */
    public function getUniqueCountries(): SupportCollection;

    /**
     * Get statistics about phone numbers
     *
     * @return array
     */
    public function getStatistics(): array;

    /**
     * Get phone numbers by country
     *
     * @param string $country
     * @return Collection
     */
    public function getByCountry(string $country): Collection;

    /**
     * Get phone numbers by validation state
     *
     * @param bool $isValid
     * @return Collection
     */
    public function getByValidationState(bool $isValid): Collection;

    /**
     * Search phone numbers
     *
     * @param string $search
     * @return Collection
     */
    public function search(string $search): Collection;

    /**
     * Bulk update phone numbers
     *
     * @param array $phoneNumbers
     * @return int Number of updated records
     */
    public function bulkUpdate(array $phoneNumbers): int;

    /**
     * Count total phone numbers
     *
     * @return int
     */
    public function count(): int;

    /**
     * Count valid phone numbers
     *
     * @return int
     */
    public function countValid(): int;

    /**
     * Count invalid phone numbers
     *
     * @return int
     */
    public function countInvalid(): int;
}