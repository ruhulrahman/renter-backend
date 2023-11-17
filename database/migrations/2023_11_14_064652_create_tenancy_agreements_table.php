<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenancyAgreementsTable extends Migration{

    public function up(){

        Schema::create('tenancy_agreements', function (Blueprint $table) {
            $table->id();
            $table->integer('app_id')->unsinged();
            $table->integer('apartment_id')->unsinged();
            $table->integer('apartment_block_id')->unsinged();
            $table->integer('stakeholder_id')->unsinged();
            $table->integer('agreement_status_id')->unsinged();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->decimal('adv_amount', 10, 2)->default(0.00);
            $table->text('adv_description')->nullable();
            $table->decimal('rent_amount', 10, 2)->default(0.00);
            $table->integer('billing_cycle_id')->unsigned();

            $table->integer('common_electricity_bill_type_id')->unsigned();
            $table->decimal('common_electricity_bill', 10, 2)->default(0.00);

            $table->integer('electricity_bill_type_id')->unsigned();
            $table->decimal('electricity_bill', 10, 2)->default(0.00);

            $table->integer('gas_bill_type_id')->unsigned();
            $table->decimal('gas_bill', 10, 2)->default(0.00);

            $table->integer('water_bill_type_id')->unsigned();
            $table->decimal('water_bill', 10, 2)->default(0.00);

            $table->integer('community_bill_type_id')->unsigned();
            $table->decimal('community_bill', 10, 2)->default(0.00);

            $table->integer('service_charge_type_id')->unsigned();
            $table->decimal('service_charge', 10, 2)->default(0.00);

            $table->integer('attachment_id')->unsigned();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('tenancy_agreements');
    }

}
