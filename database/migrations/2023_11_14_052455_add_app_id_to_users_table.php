<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAppIdToUsersTable extends Migration{

    public function up(){

        Schema::table('users', function (Blueprint $table) {
            $table->integer('app_id')->unsigned()->nullable()->after('remember_token');
        });

    }

    public function down(){

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('app_id');
        });

    }
}
