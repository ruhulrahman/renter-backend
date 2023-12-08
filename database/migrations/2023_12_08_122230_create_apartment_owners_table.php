<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApartmentOwnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apartment_owners', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_id');
            $table->unsignedInteger('apartment_id')->nullable();
            $table->unsignedInteger('unit_id')->nullable()->comment('related to apartment_units table');
            $table->unsignedInteger('owner_id')->nullable()->comment('related to stakeholders table');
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
        Schema::dropIfExists('apartment_owners');
    }
}
