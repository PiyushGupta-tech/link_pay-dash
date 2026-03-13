<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payout_requests')) {
            return;
        }
        if (!Schema::hasColumn('payout_requests', 'userid')) {
            Schema::table('payout_requests', function (Blueprint $table) {
                $table->string('userid')->nullable()->after('id');
            });
        }
        if (!Schema::hasColumn('payout_requests', 'amount')) {
            Schema::table('payout_requests', function (Blueprint $table) {
                $table->decimal('amount', 15, 2)->default(0)->after('userid');
            });
        }
        if (!Schema::hasColumn('payout_requests', 'status')) {
            Schema::table('payout_requests', function (Blueprint $table) {
                $table->tinyInteger('status')->default(0)->after('amount');
            });
        }
        if (!Schema::hasColumn('payout_requests', 'transaction_id')) {
            Schema::table('payout_requests', function (Blueprint $table) {
                $table->string('transaction_id')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        // Optional: drop added columns if needed
    }
};
