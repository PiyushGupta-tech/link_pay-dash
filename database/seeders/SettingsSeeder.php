<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            ['name' => 'app_name', 'value' => 'LinkPay'],
        ];

        foreach ($settings as $row) {
            if (DB::table('settings')->where('name', $row['name'])->doesntExist()) {
                DB::table('settings')->insert(array_merge($row, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
            }
        }
    }
}
