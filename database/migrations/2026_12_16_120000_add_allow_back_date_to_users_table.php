<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllowBackDateToUsersTable extends Migration
{
    public function up()
    {
        $schema = Schema::connection('mysql');
        if (!$schema->hasColumn('users', 'allow_back_date')) {
            $schema->table('users', function (Blueprint $table) {
                $table->unsignedInteger('allow_back_date')->default(0);
            });
        }
    }

    public function down()
    {
        // Some installations already had this permission. Preserve their values.
    }
}
