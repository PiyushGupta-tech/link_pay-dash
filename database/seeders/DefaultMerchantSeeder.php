<?php

namespace Database\Seeders;

use App\Models\user;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DefaultMerchantSeeder extends Seeder
{
    /** Referral code for this merchant (use on login or when someone signs up with you as referrer). */
    public const REFERRAL_CODE = 'LP001';

    public function run()
    {
        $userid = 'MERCHANT001';
        $exists = user::where('userid', $userid)->first();
        if ($exists) {
            if (Schema::hasColumn('users', 'referral_code')) {
                DB::table('users')->where('userid', $userid)->update(['referral_code' => self::REFERRAL_CODE]);
            }
            return;
        }

        $row = [
            'userid' => $userid,
            'name' => 'Demo Merchant',
            'email' => 'merchant@linkpay.local',
            'mobile' => '9999999999',
            'password' => Hash::make('password123'),
            'status' => '1',
            'isadmin' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('users', 'referral_code')) {
            $row['referral_code'] = self::REFERRAL_CODE;
        }
        DB::table('users')->insert($row);

        if (!DB::table('wallets')->where('userid', $userid)->exists()) {
            $walletData = [
                'userid' => $userid,
                'wallet' => 0,
                'data1' => '0',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('wallets', 'payin')) {
                $walletData['payin'] = 0;
            }
            if (Schema::hasColumn('wallets', 'payout')) {
                $walletData['payout'] = 0;
            }
            if (Schema::hasColumn('wallets', 'hold')) {
                $walletData['hold'] = 0;
            }
            DB::table('wallets')->insert($walletData);
        }
    }
}
