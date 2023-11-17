<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStatusesTable extends Migration{

    public function up(){

        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->integer('status_group_id')->unsigned();
            $table->string('name');
            $table->string('code')->unique();            
            $table->string('value')->nullable();
            $table->json('data')->nullable();
            $table->integer('serial')->unsigned();
            $table->boolean('active')->default(1);
            $table->boolean('editable')->default(1);
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('statuses');
    }
}
