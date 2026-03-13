<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'referral_code')) {
            return;
        }
        DB::table('users')->where('userid', 'MERCHANT001')->update(['referral_code' => 'LP001']);
    }

    public function down()
    {
        // Optional: clear referral_code for MERCHANT001
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'referral_code')) {
            DB::table('users')->where('userid', 'MERCHANT001')->update(['referral_code' => null]);
        }
    }
};
