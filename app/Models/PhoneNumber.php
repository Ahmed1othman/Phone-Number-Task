<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * PhoneNumber Model
 * 
 * Represents a phone number data entity
 * Business logic has been moved to the service layer
 */
class PhoneNumber extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'phone_numbers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'phone_number',
        'country',
        'country_code',
        'number',
        'is_valid'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_valid' => 'boolean',
    ];

    /**
     * Get the validation status as a human-readable string
     *
     * @return string
     */
    public function getValidationStatusAttribute(): string
    {
        return $this->is_valid ? 'Valid' : 'Invalid';
    }

    /**
     * Get the formatted display for the phone number
     *
     * @return string
     */
    public function getFormattedNumberAttribute(): string
    {
        if ($this->country_code && $this->number) {
            return $this->country_code . ' ' . $this->number;
        }
        
        return $this->phone_number;
    }

    /**
     * Scope a query to only include valid phone numbers.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeValid(Builder $query): Builder
    {
        return $query->where('is_valid', true);
    }

    /**
     * Scope a query to only include invalid phone numbers.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInvalid(Builder $query): Builder
    {
        return $query->where('is_valid', false);
    }

    /**
     * Scope a query to filter by country.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $country
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByCountry(Builder $query, string $country): Builder
    {
        return $query->where('country', $country);
    }

    /**
     * Scope a query to filter by validation state.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $state
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByState(Builder $query, string $state): Builder
    {
        $isValid = $state === 'valid';
        return $query->where('is_valid', $isValid);
    }
}