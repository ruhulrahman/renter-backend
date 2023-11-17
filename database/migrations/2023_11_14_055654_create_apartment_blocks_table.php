<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApartmentBlocksTable extends Migration{

    public function up(){

        Schema::create('apartment_blocks', function(Blueprint $table){
            $table->id();
            $table->integer('app_id')->unsigned();
            $table->integer('apartment_id')->unsigned();
            $table->integer('block_type_id')->unsigned();
            $table->string('block_name')->nullable();
            $table->boolean('is_rental')->default(0);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('apartment_blocks');
    }
}
