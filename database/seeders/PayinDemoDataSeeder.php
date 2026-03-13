<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class PayinDemoDataSeeder extends Seeder
{
    private const USERID = 'MERCHANT001';
    private const MODES = ['UPI', 'Credit Card', 'Debit Card', 'Net Banking'];
    private const BANKS = ['HDFC Bank', 'ICICI Bank', 'State Bank', 'Axis Bank', 'Kotak'];
    private const AMOUNTS = [199, 499, 999, 1499, 2499, 4999, 9999, 19999, 49999];

    public function run(): void
    {
        if (!DB::table('users')->where('userid', self::USERID)->exists()) {
            $this->command->warn('Run DefaultMerchantSeeder first.');
            return;
        }

        $hasCallbackPayload = Schema::hasColumn('payment_requests', 'callback_payload');
        $hasData6 = Schema::hasColumn('payment_requests', 'data6');

        $inserted = 0;
        $now = Carbon::now();

        for ($i = 0; $i < 75; $i++) {
            $daysAgo = rand(0, 30);
            $hours = rand(8, 20);
            $mins = rand(0, 59);
            $createdAt = $now->copy()->subDays($daysAgo)->setTime($hours, $mins, 0);

            $status = (int) [0, 1, 1, 1, 2][rand(0, 4)]; // more success, some pending/failed
            $amount = (string) (self::AMOUNTS[array_rand(self::AMOUNTS)] + rand(0, 99));
            $tax = $status === 1 ? (string) round((float) $amount * 0.02, 2) : '0';
            $mode = self::MODES[array_rand(self::MODES)];
            $bank = self::BANKS[array_rand(self::BANKS)];

            $txnId = 'TXN' . strtoupper(substr(uniqid(), -8)) . $i;
            $utr = 'UTR' . $createdAt->format('YmdHis') . str_pad((string) $i, 4, '0');

            $payload = null;
            if ($hasCallbackPayload) {
                $payload = json_encode([
                    'mode' => $mode,
                    'payment_mode' => $mode,
                    'reference_no' => $txnId,
                    'TransactionId' => 'GW' . $utr,
                    'traceNumber' => $utr,
                    'processorRefId' => $utr,
                    'bank_name' => $bank,
                    'processor_name' => $bank,
                    'settlement_amount' => $status === 1 ? (float) $amount - (float) $tax : null,
                    'merchantFee' => $status === 1 ? (float) $tax : 0,
                    'gateway_fee' => $status === 1 ? (float) $tax : 0,
                    'upi_va' => $mode === 'UPI' ? 'customer' . rand(100, 999) . '@paytm' : null,
                    'card_number' => in_array($mode, ['Credit Card', 'Debit Card']) ? '4111****1111' : null,
                    'card_type' => $mode === 'Credit Card' ? 'Credit' : ($mode === 'Debit Card' ? 'Debit' : null),
                ]);
            }

            $row = [
                'transaction_id' => $txnId,
                'userid' => self::USERID,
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
                $inserted++;
            } catch (\Throwable $e) {
                // duplicate transaction_id or other - skip
            }
        }

        $this->command->info("Inserted {$inserted} demo payin records for " . self::USERID);
    }
}
