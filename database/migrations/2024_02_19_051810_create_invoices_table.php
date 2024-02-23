<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_id')->nullable()->comment('related to applications table');
            $table->unsignedInteger('apartment_id')->nullable();
            $table->unsignedInteger('floor_number')->nullable();
            $table->unsignedInteger('unit_id')->nullable()->comment('related to apartment_units table');
            $table->unsignedInteger('tenant_id')->nullable()->comment('related to stakeholders table');
            // $table->unsignedInteger('tenant_agreement_id')->nullable()->comment('related to tenant_agreements table');
            // $table->string('particular')->nullable();
            $table->date('invoice_date')->nullable();
            $table->decimal('rent_amount')->nullable()->default(0);
            $table->decimal('service_charge')->nullable()->default(0);
            $table->decimal('gas_bill')->nullable()->default(0);
            $table->decimal('electricity_bill')->nullable()->default(0);
            $table->decimal('water_bill')->nullable()->default(0);
            $table->decimal('parking_charge')->nullable()->default(0);
            $table->decimal('other_charge')->nullable()->default(0);
            $table->decimal('total')->nullable()->default(0);
            $table->decimal('paid_amount')->nullable()->default(0);
            $table->decimal('due')->nullable()->default(0);
            $table->unsignedInteger('payment_status_id')->nullable();
            $table->unsignedInteger('creator_id')->nullable();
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
        Schema::dropIfExists('invoices');
    }
}
