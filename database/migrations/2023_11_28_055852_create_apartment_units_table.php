<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApartmentUnitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('apartment_units', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_id')->unsigned();
            $table->unsignedInteger('apartment_id')->unsigned();
            $table->unsignedInteger('floor_number')->nullable();
            // $table->unsignedInteger('floor_id')->unsigned()->comment('id from Status table');
            $table->unsignedInteger('unit_type_id')->unsigned();
            $table->string('unit_name')->nullable();
            $table->decimal('square_feet', 10, 2)->default(0.00);
            $table->boolean('is_rental')->default(0);
            $table->enum('rental_purpose', ['Commercial','Residential'])->nullable();
            $table->unsignedInteger('creator_id')->unsigned()->nullable();
            $table->unsignedInteger('editor_id')->unsigned()->nullable();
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
        Schema::dropIfExists('apartment_units');
    }
}
