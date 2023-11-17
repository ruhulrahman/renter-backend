<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRentsTable extends Migration{

    public function up(){

        Schema::create('rents', function (Blueprint $table) {
            $table->id();
            $table->integer('app_id')->unsinged();
            $table->integer('apartment_id')->unsinged();
            $table->integer('apartment_block_id')->unsinged();
            $table->integer('tenancy_agreement_id')->unsinged();
            $table->integer('payment_status_id')->unsinged();
            $table->integer('payment_method_id')->unsinged();
            $table->decimal('rent_amount', 10, 2)->default(0.00);
            $table->decimal('common_electricity_bill', 10, 2)->default(0.00);
            $table->decimal('electricity_bill', 10, 2)->default(0.00);
            $table->decimal('gas_bill', 10, 2)->default(0.00);
            $table->decimal('water_bill', 10, 2)->default(0.00);
            $table->decimal('community_bill', 10, 2)->default(0.00);
            $table->decimal('service_charge', 10, 2)->default(0.00);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('rents');
    }
}
