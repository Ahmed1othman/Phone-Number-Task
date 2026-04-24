<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\PhoneNumberService;

class PhoneNumberSeeder extends Seeder
{
    /**
     * Sample phone numbers for testing
     * Mix of valid and invalid numbers from different countries
     */
    private array $samplePhoneNumbers = [
        // Cameroon - valid
        '(237) 22234567',
        '(237) 33456789',
        '(237) 677889900',
        '(237) 8123456789',
        '(237) 21111111',
        '(237) 699999999',
        '(237) 85555555',

        // Cameroon - invalid
        '(237) 12345678',  // starts with 1
        '(237) 923456',    // too short
        '(237) 51234567',  // starts with 5
        '(237) 699',       // too short

        // Ethiopia - valid
        '(251) 111234567',
        '(251) 251234567',
        '(251) 912345678',
        '(251) 587654321',
        '(251) 311111111',
        '(251) 422222222',
        '(251) 988888888',

        // Ethiopia - invalid
        '(251) 012345678', // starts with 0
        '(251) 61234567',  // starts with 6
        '(251) 711111111', // starts with 7
        '(251) 912',       // too short

        // Morocco - valid
        '(212) 512345678',
        '(212) 661234567',
        '(212) 777889900',
        '(212) 987654321',
        '(212) 811111111',
        '(212) 599999999',
        '(212) 600000000',

        // Morocco - invalid
        '(212) 412345678', // starts with 4
        '(212) 12345',     // too short
        '(212) 311111111', // starts with 3
        '(212) 6111',      // too short

        // Mozambique - valid
        '(258) 21234567',
        '(258) 823456789',
        '(258) 287654321',
        '(258) 2987654321',
        '(258) 844444444',
        '(258) 25555555',
        '(258) 850000000',

        // Mozambique - invalid
        '(258) 312345678', // starts with 3
        '(258) 912345',    // starts with 9 but wrong format
        '(258) 744444444', // starts with 7
        '(258) 844',       // too short

        // Uganda - valid
        '(256) 123456789',
        '(256) 987654321',
        '(256) 555666777',
        '(256) 111222333',
        '(256) 777777777',
        '(256) 333333333',
        '(256) 888888888',

        // Uganda - invalid
        '(256) 12345678',  // too short
        '(256) 1234567890', // too long
        '(256) 12345',     // too short
        '(256) 12345678901', // too long

        // Unknown country codes - invalid
        '(999) 123456789',
        '(123) 987654321',
        '(333) 123456789',
        '(44) 12345',
        '+44 20 7946 0958', // UK format
        '+1 555 123 4567',  // US format
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $phoneNumberService = app(PhoneNumberService::class);

        foreach ($this->samplePhoneNumbers as $phoneNumber) {
            $phoneNumberService->createPhoneNumber($phoneNumber);
        }
    }
}