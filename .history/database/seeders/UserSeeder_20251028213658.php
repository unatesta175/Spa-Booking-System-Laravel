<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Bank;
use App\Models\Referral;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed 3 users
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "User $i",
                'email' => "u$i@gmail.com",
                'image' => null,
                'provider' => null,
                'provider_id' => null,
                'phone' => null,
                'password' => '111',  // Will be hashed by the mutator
                'role' => 'User',
                'reset_token' => null,
            ]);
        }

        User::create([
            'name' => "Muhammad Ilyas Bin Amran",
            'email' => "muhammadilyasamran@gmail.com",
            'image' => null,
            'provider' => null,
            'provider_id' => null,
            'phone' => "01111047614",
            'password' => '111',  // Will be hashed by the mutator
            'role' => 'User',
            'reset_token' => null,
        ]);

        // Seed 3 admins
        for ($i = 1; $i <= 3; $i++) {
            User::create([
                'name' => "Admin $i",
                'email' => "a$i@gmail.com",
                'image' => null,
                'provider' => null,
                'provider_id' => null,
                'phone' => null,
                'password' => "111",  // Will be hashed by the mutator
                'role' => 'Admin',
                'reset_token' => null,
            ]);
        }

        // Seed 3 staffs
        for ($i = 1; $i <= 3; $i++) {
            $staff = User::create([
                'name' => "Staff $i",
                'email' => "s$i@gmail.com",
                'image' => null,
                'provider' => null,
                'provider_id' => null,
                'phone' => "01111047614",
                'password' => '111',  // Will be hashed by the mutator
                'role' => 'Staff',
                'reset_token' => null,
            ]);

            // Create bank information for staff
            Bank::create([
                'user_id' => $staff->id,
                'bank_name' => "Bank of Staff $i",
                'account' => "STF-ACC-$i",
                'qr_code' => "QR-STF-$i",
            ]);

            // Create referral information for staff
            Referral::create([
                'user_id' => $staff->id,
                'code' => "REF-STF-$i",
            ]);
        }

        // Seed 3 managers
        for ($i = 1; $i <= 3; $i++) {
            $manager = User::create([
                'name' => "Manager $i",
                'email' => "m$i@gmail.com",
                'image' => null,
                'provider' => null,
                'provider_id' => null,
                'phone' => null,
                'password' => '111',  // Will be hashed by the mutator
                'role' => 'Manager',
                'reset_token' => null,
            ]);

            // Create bank information for manager
            Bank::create([
                'user_id' => $manager->id,
                'bank_name' => "Bank of Manager $i",
                'account' => "MGR-ACC-$i",
                'qr_code' => "QR-MGR-$i",
            ]);

            // Create referral information for manager
            Referral::create([
                'user_id' => $manager->id,
                'code' => "REF-MGR-$i",
            ]);
        }
    }
}
