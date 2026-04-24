<?php

namespace App\Repositories;

use App\Contracts\PhoneNumberRepositoryInterface;
use App\Models\PhoneNumber;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;

/**
 * Phone Number Repository
 * 
 * Handles all data access operations for phone numbers
 */
class PhoneNumberRepository implements PhoneNumberRepositoryInterface
{
    /**
     * @var PhoneNumber
     */
    protected PhoneNumber $model;

    /**
     * Constructor
     *
     * @param PhoneNumber $model
     */
    public function __construct(PhoneNumber $model)
    {
        $this->model = $model;
    }

    /**
     * Get all phone numbers with optional filtering and pagination
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedWithFilters(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        // Apply filters
        $this->applyFilters($query, $filters);

        return $query->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get all phone numbers
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->model->all();
    }

    /**
     * Get a cursor of all phone numbers
     *
     * @return \Illuminate\Support\LazyCollection
     */
    public function cursor(): \Illuminate\Support\LazyCollection
    {
        return $this->model->cursor();
    }

    /**
     * Find a phone number by ID
     *
     * @param int $id
     * @return PhoneNumber|null
     */
    public function findById(int $id): ?PhoneNumber
    {
        return $this->model->find($id);
    }

    /**
     * Create a new phone number
     *
     * @param array $data
     * @return PhoneNumber
     */
    public function create(array $data): PhoneNumber
    {
        return $this->model->create($data);
    }

    /**
     * Update a phone number
     *
     * @param PhoneNumber $phoneNumber
     * @param array $data
     * @return PhoneNumber
     */
    public function update(PhoneNumber $phoneNumber, array $data): PhoneNumber
    {
        $phoneNumber->update($data);
        return $phoneNumber->fresh();
    }

    /**
     * Delete a phone number
     *
     * @param PhoneNumber $phoneNumber
     * @return bool
     */
    public function delete(PhoneNumber $phoneNumber): bool
    {
        return $phoneNumber->delete();
    }

    /**
     * Get unique countries
     *
     * @return SupportCollection
     */
    public function getUniqueCountries(): SupportCollection
    {
        return $this->model->whereNotNull('country')
            ->distinct()
            ->pluck('country')
            ->sort()
            ->values();
    }

    /**
     * Get statistics about phone numbers
     *
     * @return array
     */
    public function getStatistics(): array
    {
        $total = $this->count();
        $valid = $this->countValid();
        $invalid = $this->countInvalid();
        
        $byCountry = $this->model->whereNotNull('country')
            ->select([
                'country',
                DB::raw('COUNT(*) as total_count'),
                DB::raw('SUM(CASE WHEN is_valid = 1 THEN 1 ELSE 0 END) as valid_count'),
                DB::raw('SUM(CASE WHEN is_valid = 0 THEN 1 ELSE 0 END) as invalid_count')
            ])
            ->groupBy('country')
            ->get()
            ->map(function ($item) {
                return [
                    'country' => $item->country,
                    'total' => $item->total_count,
                    'valid' => $item->valid_count,
                    'invalid' => $item->invalid_count,
                    'valid_percentage' => $item->total_count > 0 
                        ? round(($item->valid_count / $item->total_count) * 100, 2) 
                        : 0,
                ];
            });

        return [
            'total' => $total,
            'valid' => $valid,
            'invalid' => $invalid,
            'valid_percentage' => $total > 0 ? round(($valid / $total) * 100, 2) : 0,
            'by_country' => $byCountry,
        ];
    }

    /**
     * Get phone numbers by country
     *
     * @param string $country
     * @return Collection
     */
    public function getByCountry(string $country): Collection
    {
        return $this->model->where('country', $country)->get();
    }

    /**
     * Get phone numbers by validation state
     *
     * @param bool $isValid
     * @return Collection
     */
    public function getByValidationState(bool $isValid): Collection
    {
        return $this->model->where('is_valid', $isValid)->get();
    }

    /**
     * Search phone numbers
     *
     * @param string $search
     * @return Collection
     */
    public function search(string $search): Collection
    {
        return $this->model->where(function ($query) use ($search) {
            $query->where('phone_number', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%")
                  ->orWhere('country_code', 'LIKE', "%{$search}%")
                  ->orWhere('number', 'LIKE', "%{$search}%");
        })->get();
    }

    /**
     * Bulk update phone numbers
     *
     * @param array $phoneNumbers
     * @return int Number of updated records
     */
    public function bulkUpdate(array $phoneNumbers): int
    {
        $updated = 0;
        
        foreach ($phoneNumbers as $phoneNumberData) {
            if (isset($phoneNumberData['id'])) {
                $phoneNumber = $this->findById($phoneNumberData['id']);
                if ($phoneNumber) {
                    $this->update($phoneNumber, $phoneNumberData);
                    $updated++;
                }
            }
        }
        
        return $updated;
    }

    /**
     * Count total phone numbers
     *
     * @return int
     */
    public function count(): int
    {
        return $this->model->count();
    }

    /**
     * Count valid phone numbers
     *
     * @return int
     */
    public function countValid(): int
    {
        return $this->model->where('is_valid', true)->count();
    }

    /**
     * Count invalid phone numbers
     *
     * @return int
     */
    public function countInvalid(): int
    {
        return $this->model->where('is_valid', false)->count();
    }

    /**
     * Apply filters to the query
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filters
     * @return void
     */
    protected function applyFilters($query, array $filters): void
    {
        // Filter by country
        if (isset($filters['country']) && $filters['country'] !== 'all' && !empty($filters['country'])) {
            $query->where('country', $filters['country']);
        }

        // Filter by state (valid/invalid)
        if (isset($filters['state']) && $filters['state'] !== 'all' && !empty($filters['state'])) {
            $isValid = $filters['state'] === 'valid';
            $query->where('is_valid', $isValid);
        }

        // Search filter
        if (isset($filters['search']) && !empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('phone_number', 'LIKE', "%{$search}%")
                  ->orWhere('country', 'LIKE', "%{$search}%")
                  ->orWhere('country_code', 'LIKE', "%{$search}%")
                  ->orWhere('number', 'LIKE', "%{$search}%");
            });
        }
    }
}