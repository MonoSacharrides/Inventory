<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmsSetting;
use App\Models\Branch;
use App\Models\User;

class SmsSettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $branches = Branch::all();

        foreach ($branches as $branch) {
            // SmsSetting::create([
            //     'name' => 'SMS_FOR_BILLING',
            //     'description' => 'Send SMS notifications to customers about their current monthly billing.',
            //     'branch_id' => $branch->id,
            //     'is_active' => false,
            // ]);

            // SmsSetting::create([
            //     'name' => 'SMS_FOR_PAYMENT',
            //     'description' => 'Send SMS confirmations to customers after successful payment.',
            //     'branch_id' => $branch->id,
            //     'is_active' => false,
            // ]);

            // SmsSetting::create([
            //     'name' => 'SMS_FOR_ADVISORY',
            //     'description' => 'Send SMS alerts to all customers regarding maintenance, service interruptions, or other important advisories.',
            //     'branch_id' => $branch->id,
            //     'is_active' => false,
            // ]);

            User::create([
                'name'              => 'main-dev',
                'username'          => 'devmain',
                'email'             => 'kazibudev@kazibufastnet.dev',
                'branch_id'         => 1,
                'address'           => 'Bohol',
                'mobile_number'     => '09991111'. $branch->id,
                'password'          => \Hash::make('dev3'),
                'user_type'         => 'admin',
                'status'            => 'active',
                'registration_date' => now(),
            ]);
        }
    }
}
