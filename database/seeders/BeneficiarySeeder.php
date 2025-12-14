<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Beneficiary;
use App\Models\User;

class BeneficiarySeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::where('role', 'staff')->first();
        
        $beneficiaries = [
            [
                'beneficiary_id' => 'BEN-001',
                'first_name' => 'John',
                'last_name' => 'Jose',
                'contact_number' => '09123456789',
                'address' => '123 Main Street',
                'city' => 'Catanduanes',
                'barangay' => 'Santo Domingo',
                'household_size' => 4,
                'status' => 'active',
                'registered_by' => $staff->id,
            ],
            [
                'beneficiary_id' => 'BEN-002',
                'first_name' => 'Jane',
                'last_name' => 'Cruz',
                'contact_number' => '09234567890',
                'address' => '456 Oak Avenue',
                'city' => 'Quezon City',
                'barangay' => 'Batasan Hills',
                'household_size' => 3,
                'status' => 'active',
                'registered_by' => $staff->id,
            ],
            [
                'beneficiary_id' => 'BEN-003',
                'first_name' => 'Maria',
                'last_name' => 'Garcia',
                'contact_number' => '09345678901',
                'address' => '789 Pine Road',
                'city' => 'Quezon City',
                'barangay' => 'Commonwealth',
                'household_size' => 5,
                'status' => 'active',
                'registered_by' => $staff->id,
            ],
        ];

        foreach ($beneficiaries as $beneficiary) {
            Beneficiary::create($beneficiary);
        }

        $this->command->info('✓ Beneficiaries seeded successfully');
    }
}