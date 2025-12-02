<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\DataHistory;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder{

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $branchDefaultAdminEmail = 'inv.admin@kazibufastnet.com';

        // Ensure branch exists
        // $branch = Branch::firstOrCreate(
        //     ['name' => 'Inventory Branch'],
        // );

        // // Check if user already exists for that branch
        // $existingUser = User::where('email', $branchDefaultAdminEmail)->first();
        $admin = User::create([
            'name'              => 'Joshua Salvador',
            'username'          => 'josh07',
            'email'             => 'josh@example.com',
            'branch_id'         => 1,
            'address'           => 'Bohol',
            'mobile_number'     => '09121121sadsa',
            'password'          =>  Hash::make('password'),
            'user_type'         => 'admin',
            'status'            => 'active',
            'registration_date' => now(),
            
        ]);

    }

}
