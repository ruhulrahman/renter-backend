<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusGroupsTable extends Migration{

    public function up(){

        Schema::create('status_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->boolean('active')->default(1);
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('status_groups');

    }

}
