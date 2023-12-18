<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDmpTenantRegFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dmp_tenant_reg_forms', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_id')->comment('related to applications table');
            $table->unsignedInteger('apartment_id')->nullable();
            $table->unsignedInteger('unit_id')->nullable()->comment('related to apartment_units table');
            // $table->string('owner_name')->nullable();
            $table->string('tenant_id')->nullable();
            $table->string('dmp_division')->nullable();
            $table->string('dmp_station')->nullable()->comment('Thana');
            $table->string('flat_or_floor')->nullable();
            $table->string('house_or_holding')->nullable();
            $table->string('road')->nullable();
            $table->string('area')->nullable();
            $table->string('post_code')->nullable();
            $table->string('tenant_name')->nullable();
            $table->unsignedInteger('avatar_media_id')->nullable();
            $table->string('father_name')->nullable();
            $table->string('dob')->nullable();
            $table->unsignedInteger('marital_status_id')->nullable()->comment('related to status table');
            $table->string('permanent_address')->nullable();
            $table->string('temporary_address')->nullable();
            $table->string('profession_and_work_address')->nullable();
            $table->unsignedInteger('religious_status_id')->nullable()->comment('related to status table');
            $table->string('educational_qualification')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();
            $table->string('nid')->nullable();
            $table->string('passport')->nullable();
            $table->string('emg_name')->nullable()->comment('Emergency Contact');
            $table->string('emg_relation')->nullable()->comment('Emergency Contact');
            $table->string('emg_address')->nullable()->comment('Emergency Contact');
            $table->string('emg_mobile')->nullable()->comment('Emergency Contact');
            $table->string('servant_name')->nullable()->comment('Home servant');
            $table->string('servant_nid')->nullable()->comment('Home servant');
            $table->string('servant_mobile')->nullable()->comment('Home servant');
            $table->string('servant_permanent_address')->nullable()->comment('Home servant');
            $table->string('driver_name')->nullable()->comment('Driver');
            $table->string('driver_nid')->nullable()->comment('Driver');
            $table->string('driver_mobile')->nullable()->comment('Driver');
            $table->string('driver_permanent_address')->nullable()->comment('Driver');
            $table->string('prev_owner_name')->nullable()->comment('Previous House Owner');
            $table->string('prev_owner_mobile')->nullable()->comment('Previous House Owner');
            $table->string('prev_owner_address')->nullable()->comment('Previous House Owner');
            $table->string('prev_house_leave_reason')->nullable()->comment('Previous House');
            $table->string('present_owner_name')->nullable()->comment('Present House Owner');
            $table->string('present_owner_mobile')->nullable()->comment('Present House Owner');
            $table->date('present_house_rent_date')->nullable()->comment('Present House start living date');
            $table->date('signing_date')->nullable()->comment('Form signing date');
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
        Schema::dropIfExists('dmp_tenant_reg_forms');
    }
}
