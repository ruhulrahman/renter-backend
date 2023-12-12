<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsInStakeholdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('stakeholders', function (Blueprint $table) {
            $table->after('nid', function ($table) {
                $table->unsignedInteger('avatar_media_id')->nullable();
                $table->unsignedInteger('nid_media_id')->nullable();
                $table->string('emg_name')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stakeholders', function (Blueprint $table) {
            $table->dropColumn('avatar_media_id');
            $table->dropColumn('nid_media_id');
            $table->dropColumn('emg_name');
        });
    }
}
