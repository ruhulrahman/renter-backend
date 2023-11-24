<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameColumnToApartmentsTable extends Migration{

    public function up(){
        Schema::table('apartments', function (Blueprint $table){
            $table->string('name')->nullable()->after('app_id');
        });
    }

    public function down(){
        Schema::table('apartments', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }
    
}
