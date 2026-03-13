<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(SettingsSeeder::class);
        $this->call(DefaultAdminSeeder::class);
        $this->call(DefaultMerchantSeeder::class);
        $this->call(ReferralCodeUsersSeeder::class);
        $this->call(ReferredMerchantsSeeder::class);
        $this->call(ReferredPayinPayoutDemoSeeder::class);
        $this->call(PayinDemoDataSeeder::class);
    }
}
