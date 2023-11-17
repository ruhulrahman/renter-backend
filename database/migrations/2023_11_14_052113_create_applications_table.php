<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationsTable extends Migration{

    public function up(){

        Schema::create('applications', function(Blueprint $table){
            $table->id();
            $table->string('name')->nullable();
            $table->integer('creator_id')->unsinged();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('applications');
    }

}
