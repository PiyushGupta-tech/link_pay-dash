<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Ensures 10 users exist with referral codes LP001–LP010.
 * When each user logs in with their own code, they are redirected per config/referral.php.
 */
class ReferralCodeUsersSeeder extends Seeder
{
    public const CODES = ['LP001', 'LP002', 'LP003', 'LP004', 'LP005', 'LP006', 'LP007', 'LP008', 'LP009', 'LP010'];

    public function run()
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'referral_code')) {
            return;
        }

        $defaultPassword = Hash::make('password123');

        foreach (self::CODES as $index => $code) {
            $userid = 'MERCHANT' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $exists = DB::table('users')->where('userid', $userid)->first();

            if ($exists) {
                DB::table('users')->where('userid', $userid)->update([
                    'referral_code' => $code,
                    'updated_at' => now(),
                ]);
            } else {
                $row = [
                    'userid' => $userid,
                    'name' => 'Merchant ' . $code,
                    'email' => 'merchant' . strtolower($code) . '@linkpay.local',
                    'mobile' => '999999999' . ($index + 1),
                    'password' => $defaultPassword,
                    'isadmin' => null,
                    'referral_code' => $code,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                if (Schema::hasColumn('users', 'status')) {
                    $row['status'] = '1';
                }
                DB::table('users')->insert($row);
            }

            $this->ensureWallet($userid);
        }
    }

    private function ensureWallet(string $userid): void
    {
        if (!Schema::hasTable('wallets')) {
            return;
        }
        if (DB::table('wallets')->where('userid', $userid)->exists()) {
            return;
        }
        $row = [
            'userid' => $userid,
            'wallet' => 0,
            'data1' => '0',
            'created_at' => now(),
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('wallets', 'payin')) {
            $row['payin'] = 0;
        }
        if (Schema::hasColumn('wallets', 'payout')) {
            $row['payout'] = 0;
        }
        if (Schema::hasColumn('wallets', 'hold')) {
            $row['hold'] = 0;
        }
        DB::table('wallets')->insert($row);
    }
}
