<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStakeholdersTable extends Migration{

    public function up(){

        Schema::create('stakeholders', function (Blueprint $table) {
            $table->id();
            $table->integer('app_id')->unsinged();
            // $table->integer('apartment_id')->unsinged();
            // $table->integer('apartment_block_id')->unsinged();
            $table->string('name');
            $table->integer('type_id')->unsigned()->comment('Belongs to statuses table.');
            $table->integer('phone_country_id')->unsigned()->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('nid')->nullable();
            $table->integer('emg_phone_country_id')->unsigned()->nullable();
            $table->string('emg_phone')->nullable();
            $table->string('emg_email')->nullable();
            $table->integer('address_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('tenants');
    }
}
