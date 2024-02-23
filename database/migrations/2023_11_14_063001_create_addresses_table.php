<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddressesTable extends Migration{

    public function up(){

        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->string('model')->nullable();
            $table->integer('model_id')->unsigned()->nullable();
            $table->string('care_of')->nullable();
            $table->text('address')->nullable();
            $table->string('house_or_holding')->nullable();
            $table->string('road')->nullable();
            $table->string('area')->nullable();
            $table->string('district')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->integer('country_id')->nullable();
            $table->decimal('latitude', 10, 10)->nullable();
            $table->decimal('longitude', 10, 10)->nullable();
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('addresses');
    }
}
