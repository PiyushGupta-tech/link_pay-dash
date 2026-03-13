<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

/**
 * Demo PayIn and PayOut for referred merchants (REF001..REF020) so Referral Panel shows data.
 */
class ReferredPayinPayoutDemoSeeder extends Seeder
{
    private const REFERRER_USERID = 'MERCHANT001';
    private const TOTAL_MERCHANTS = 20;
    private const MODES = ['UPI', 'Credit Card', 'Debit Card', 'Net Banking'];
    private const BANKS = ['HDFC Bank', 'ICICI Bank', 'State Bank', 'Axis Bank', 'Kotak'];
    private const AMOUNTS = [199, 499, 999, 1499, 2499, 4999, 9999, 19999];

    public function run(): void
    {
        $referredUserIds = [];
        for ($n = 1; $n <= self::TOTAL_MERCHANTS; $n++) {
            $userid = 'REF' . str_pad((string) $n, 3, '0', STR_PAD_LEFT);
            if (DB::table('users')->where('userid', $userid)->exists()) {
                $referredUserIds[] = $userid;
            }
        }
        if (empty($referredUserIds)) {
            $this->command->warn('Run ReferredMerchantsSeeder first.');
            return;
        }

        $hasCallbackPayload = Schema::hasColumn('payment_requests', 'callback_payload');
        $hasData6 = Schema::hasColumn('payment_requests', 'data6');
        $now = Carbon::now();

        // PayIn: ~8–12 per referred merchant, mixed success/pending/failed
        $payinInserted = 0;
        foreach ($referredUserIds as $userid) {
            $count = rand(8, 14);
            for ($i = 0; $i < $count; $i++) {
                $daysAgo = rand(0, 30);
                $createdAt = $now->copy()->subDays($daysAgo)->setTime(rand(8, 20), rand(0, 59), 0);
                $status = (int) [0, 1, 1, 1, 2][rand(0, 4)];
                $amount = (string) (self::AMOUNTS[array_rand(self::AMOUNTS)] + rand(0, 99));
                $tax = $status === 1 ? (string) round((float) $amount * 0.02, 2) : '0';
                $mode = self::MODES[array_rand(self::MODES)];
                $bank = self::BANKS[array_rand(self::BANKS)];
                $txnId = 'R' . $userid . 'T' . $createdAt->format('YmdHis') . $i;
                $utr = 'UTR' . $createdAt->format('YmdHis') . str_pad((string) $i, 4, '0');
                $payload = null;
                if ($hasCallbackPayload) {
                    $payload = json_encode([
                        'mode' => $mode,
                        'payment_mode' => $mode,
                        'bank_name' => $bank,
                        'processor_name' => $bank,
                    ]);
                }
                $row = [
                    'transaction_id' => $txnId,
                    'userid' => $userid,
                    'amount' => $amount,
                    'tax' => $tax,
                    'data1' => $utr,
                    'data2' => $bank,
                    'data3' => '1',
                    'data4' => $utr,
                    'data5' => $mode,
                    'status' => (string) $status,
                    'created_at' => $createdAt->format('Y-m-d H:i:s'),
                    'updated_at' => $createdAt->format('Y-m-d H:i:s'),
                ];
                if ($hasData6) {
                    $row['data6'] = (string) rand(1, 5);
                }
                if ($hasCallbackPayload) {
                    $row['callback_payload'] = $payload;
                }
                try {
                    DB::table('payment_requests')->insert($row);
                    $payinInserted++;
                } catch (\Throwable $e) {
                    // skip duplicate
                }
            }
        }

        // PayOut: only if table has required columns
        $payoutInserted = 0;
        if (Schema::hasTable('payout_requests') && Schema::hasColumn('payout_requests', 'userid') && Schema::hasColumn('payout_requests', 'amount')) {
            foreach ($referredUserIds as $userid) {
                $count = rand(3, 8);
                for ($i = 0; $i < $count; $i++) {
                    $daysAgo = rand(0, 25);
                    $createdAt = $now->copy()->subDays($daysAgo)->setTime(rand(9, 18), rand(0, 59), 0);
                    $status = (int) [0, 1, 1, 2][rand(0, 3)];
                    $amount = (float) (self::AMOUNTS[array_rand(self::AMOUNTS)] + rand(0, 99));
                    $tax = $status === 1 ? round($amount * 0.01, 2) : 0;
                    $txnId = 'PO' . $userid . $createdAt->format('YmdHis') . $i;
                    $row = [
                        'userid' => $userid,
                        'amount' => $amount,
                        'status' => $status,
                        'created_at' => $createdAt->format('Y-m-d H:i:s'),
                        'updated_at' => $createdAt->format('Y-m-d H:i:s'),
                    ];
                    if (Schema::hasColumn('payout_requests', 'transaction_id')) {
                        $row['transaction_id'] = $txnId;
                    }
                    if (Schema::hasColumn('payout_requests', 'tax')) {
                        $row['tax'] = $tax;
                    }
                    if (Schema::hasColumn('payout_requests', 'account_no')) {
                        $row['account_no'] = 'XXXX' . rand(1000, 9999);
                    }
                    if (Schema::hasColumn('payout_requests', 'holder_name')) {
                        $row['holder_name'] = 'Account Holder';
                    }
                    if (Schema::hasColumn('payout_requests', 'ifsc_code')) {
                        $row['ifsc_code'] = 'HDFC0001234';
                    }
                    try {
                        DB::table('payout_requests')->insert($row);
                        $payoutInserted++;
                    } catch (\Throwable $e) {
                        // skip
                    }
                }
            }
        }

        $this->command->info("Referred demo: {$payinInserted} PayIn + {$payoutInserted} PayOut for " . count($referredUserIds) . " merchants.");
    }
}
