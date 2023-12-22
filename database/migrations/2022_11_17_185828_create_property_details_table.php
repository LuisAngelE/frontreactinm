<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('property_details', function (Blueprint $table) {
            $table->id();
//            $table->foreignId('property_id')->constrained('properties');
            $table->morphs('detailable');
//            $table->string('latitude',200);
//            $table->string('longitude',200);
            $table->integer('age');
            $table->integer('rooms');
            $table->integer('parking');
            $table->integer('half_bath');
            $table->boolean('remodel');
            $table->integer('bathroom');
            $table->integer('laundry_room')->nullable();
            $table->double('size',9,2);
            $table->double('size_total', 9, 2)->nullable();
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
        Schema::dropIfExists('property_details');
    }
};
