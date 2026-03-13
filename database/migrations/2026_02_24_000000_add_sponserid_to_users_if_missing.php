<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'sponserid')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('sponserid')->nullable()->after('code');
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'sponserid')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('sponserid');
            });
        }
    }
};
