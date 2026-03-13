<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class ReferredMerchantsSeeder extends Seeder
{
    /** Your userid (Demo Merchant) – these users will appear as "referred by" you. */
    private const REFERRER_USERID = 'MERCHANT001';
    private const TOTAL_MERCHANTS = 20;

    public function run(): void
    {
        if (!DB::table('users')->where('userid', self::REFERRER_USERID)->exists()) {
            $this->command->warn('Run DefaultMerchantSeeder first so MERCHANT001 exists.');
            return;
        }

        $hasSponserid = Schema::hasColumn('users', 'sponserid');
        $hasSponsorId = Schema::hasColumn('users', 'sponsor_id');
        $hasReferralCode = Schema::hasColumn('users', 'referral_code');

        $names = [
            'Referred Shop One', 'Referred Shop Two', 'Referred Shop Three', 'Referred Shop Four', 'Referred Shop Five',
            'Referred Shop Six', 'Referred Shop Seven', 'Referred Shop Eight', 'Referred Shop Nine', 'Referred Shop Ten',
            'Referred Shop Eleven', 'Referred Shop Twelve', 'Referred Shop Thirteen', 'Referred Shop Fourteen', 'Referred Shop Fifteen',
            'Referred Shop Sixteen', 'Referred Shop Seventeen', 'Referred Shop Eighteen', 'Referred Shop Nineteen', 'Referred Shop Twenty',
        ];

        for ($n = 1; $n <= self::TOTAL_MERCHANTS; $n++) {
            $userid = 'REF' . str_pad((string) $n, 3, '0', STR_PAD_LEFT);
            $referralCode = 'REF' . $n . 'CODE';
            $name = $names[$n - 1] ?? "Referred Merchant {$n}";
            $email = 'ref' . $n . '@example.com';
            $mobile = '9876543' . str_pad((string) (200 + $n), 4, '0');

            if (DB::table('users')->where('userid', $userid)->exists()) {
                if ($hasSponserid) {
                    DB::table('users')->where('userid', $userid)->update(['sponserid' => self::REFERRER_USERID]);
                } elseif ($hasSponsorId) {
                    DB::table('users')->where('userid', $userid)->update(['sponsor_id' => self::REFERRER_USERID]);
                }
                if ($hasReferralCode) {
                    DB::table('users')->where('userid', $userid)->update(['referral_code' => $referralCode]);
                }
                continue;
            }

            $row = [
                'userid' => $userid,
                'name' => $name,
                'email' => $email,
                'mobile' => $mobile,
                'password' => Hash::make('password123'),
                'status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ];
            if (Schema::hasColumn('users', 'isadmin')) {
                $row['isadmin'] = null;
            }
            if (Schema::hasColumn('users', 'code')) {
                $row['code'] = $referralCode;
            }
            if ($hasSponserid) {
                $row['sponserid'] = self::REFERRER_USERID;
            }
            if ($hasSponsorId) {
                $row['sponsor_id'] = self::REFERRER_USERID;
            }
            if ($hasReferralCode) {
                $row['referral_code'] = $referralCode;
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
        }

        $this->command->info(self::TOTAL_MERCHANTS . ' referred merchants (REF001–REF' . str_pad((string) self::TOTAL_MERCHANTS, 2, '0') . ') added with ' . self::REFERRER_USERID . ' as referrer.');
    }
}
