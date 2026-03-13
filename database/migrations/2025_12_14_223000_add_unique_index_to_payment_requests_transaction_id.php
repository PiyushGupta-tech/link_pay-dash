<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            $connection = Schema::getConnection();
            $dbName = $connection->getDatabaseName();
            $connection->statement("
                DELETE pr1 FROM payment_requests pr1
                INNER JOIN payment_requests pr2 
                WHERE pr1.id > pr2.id 
                AND pr1.transaction_id = pr2.transaction_id
            ");
            $indexExists = $connection->selectOne(
                "SELECT COUNT(*) as count FROM information_schema.statistics 
                 WHERE table_schema = ? AND table_name = 'payment_requests' AND index_name = 'unique_transaction_id'",
                [$dbName]
            );
            if (!$indexExists || $indexExists->count == 0) {
                Schema::table('payment_requests', function (Blueprint $table) {
                    $table->unique('transaction_id', 'unique_transaction_id');
                });
            }
            return;
        }

        // SQLite: just add unique index (schema builder handles it)
        if (Schema::hasTable('payment_requests') && Schema::hasColumn('payment_requests', 'transaction_id')) {
            Schema::table('payment_requests', function (Blueprint $table) {
                $table->unique('transaction_id', 'unique_transaction_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_requests', function (Blueprint $table) {
            $table->dropUnique('unique_transaction_id');
        });
    }
};
