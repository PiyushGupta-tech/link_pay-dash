<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DefaultAdminSeeder extends Seeder
{
    public function run(): void
    {
        $userid = 'admin';
        if (DB::table('users')->where('userid', $userid)->exists()) {
            return;
        }

        $row = [
            'userid' => $userid,
            'name' => 'Admin',
            'email' => 'admin@linkpay.local',
            'mobile' => '0000000000',
            'password' => Hash::make('password123'),
            'status' => '1',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('users', 'isadmin')) {
            $row['isadmin'] = '1';
        }
        if (Schema::hasColumn('users', 'role')) {
            $row['role'] = 'admin';
        }
        DB::table('users')->insert($row);

        if (!DB::table('wallets')->where('userid', $userid)->exists()) {
            $wallet = ['userid' => $userid, 'created_at' => now(), 'updated_at' => now()];
            if (Schema::hasColumn('wallets', 'wallet')) {
                $wallet['wallet'] = '0';
            }
            if (Schema::hasColumn('wallets', 'data1')) {
                $wallet['data1'] = '0';
            }
            if (Schema::hasColumn('wallets', 'payin')) {
                $wallet['payin'] = 0;
            }
            if (Schema::hasColumn('wallets', 'payout')) {
                $wallet['payout'] = 0;
            }
            if (Schema::hasColumn('wallets', 'hold')) {
                $wallet['hold'] = 0;
            }
            DB::table('wallets')->insert($wallet);
        }

        $this->command->info('Default admin created: userid=admin, password=password123');
    }
}
