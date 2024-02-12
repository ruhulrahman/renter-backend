<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTenantAgreementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tenant_agreements', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_id')->nullable()->comment('related to applications table');
            $table->unsignedInteger('apartment_id')->nullable();
            $table->unsignedInteger('unit_id')->nullable()->comment('related to apartment_units table');
            $table->unsignedInteger('tenant_id')->nullable()->comment('related to stakeholders table');
            $table->unsignedInteger('agreement_status_id')->nullable()->comment('related to statuses table');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedInteger('rent_amount')->nullable()->default(0);
            $table->unsignedInteger('service_charge')->nullable()->default(0);
            $table->unsignedInteger('adv_amount')->nullable()->default(0);
            $table->boolean('gas_bill_required')->nullable()->default(0)->comment('0 = no, 1 = yes [tenant will pay or not]');
            $table->boolean('electricity_bill_required')->nullable()->default(0)->comment('0 = no, 1 = yes [tenant will pay or not]');
            $table->boolean('water_bill_required')->nullable()->default(0)->comment('0 = no, 1 = yes [tenant will pay or not]');
            $table->boolean('parking_included')->nullable()->default(0)->comment('0 = no, 1 = yes');
            $table->unsignedInteger('parking_charge')->nullable()->default(0);
            $table->unsignedInteger('agreement_doc_media_id')->nullable()->comment('related to aws_media table');
            $table->boolean('creator_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tenant_agreements');
    }
}
