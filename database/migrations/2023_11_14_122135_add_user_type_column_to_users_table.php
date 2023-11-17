<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserTypeColumnToUsersTable extends Migration{

    public function up(){

        Schema::table('users', function (Blueprint $table) {
            $table->integer('type_id')->unsigned()->nullable()->comment('belongs_to_statuses_table.')->after('app_id');
        });

    }

    public function down(){

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('type_id');
        });

    }
}
