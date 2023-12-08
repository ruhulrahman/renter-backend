<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCurrentTenantIdToApartmentUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('apartment_units', function (Blueprint $table) {
            $table->unsignedInteger('current_tenant_id')->nullable()->comment('related to stakeholders table')->after('is_rental');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('apartment_units', function (Blueprint $table) {
            $table->dropColumn('current_tenant_id');
        });
    }
}
