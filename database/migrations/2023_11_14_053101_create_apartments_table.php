<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApartmentsTable extends Migration{

    public function up(){

        Schema::create('apartments', function (Blueprint $table) {
            $table->id();
            $table->integer('app_id')->unsigned();
            $table->string('name')->nullable();
            $table->integer('owner_type_id')->unsigned()->comment('Related with statuses table.');
            $table->integer('owner_id')->unsigned()->comment('Stackholder id');
            $table->unsignedInteger('floor_number')->nullable();
            $table->integer('address_id')->unsigned()->nullable();
            $table->integer('creator_id')->unsigned();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('apartments');
    }
}
