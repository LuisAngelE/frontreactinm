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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
//            $table->string('person_name');
            $table->string('postal_code');
            $table->foreignId('state_id')->constrained('states');
            $table->foreignId('municipality_id')->constrained('municipalities');
//            $table->foreignId('property_id')->constrained('properties');
            $table->morphs('addressable');
            $table->string('colony'); //ciudad
            $table->string('street_name');
//            $table->string('number_street'); //numero exterior
            $table->string('number_building')->nullable(); //numero interior
//            $table->longText('references');
//            $table->string('phone'); //numero interior
            $table->string('iframe', 2300);
            $table->string('fractionamient')->nullable();
            $table->string('lote')->nullable();
            $table->string('apple_house')->nullable();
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
        Schema::dropIfExists('addresses');
    }
};
