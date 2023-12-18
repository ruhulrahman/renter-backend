<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamilyMembersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_id')->comment('related to applications table');
            $table->unsignedInteger('apartment_id')->nullable();
            $table->unsignedInteger('unit_id')->nullable()->comment('related to apartment_units table');
            $table->unsignedInteger('dmp_tenant_reg_form_id')->nullable();
            $table->unsignedInteger('tenant_id')->nullable();
            $table->string('name')->nullable();
            $table->string('age')->nullable();
            $table->string('profession')->nullable();
            $table->string('mobile')->nullable();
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
        Schema::dropIfExists('family_members');
    }
}
