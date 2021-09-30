<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_nic');
            $table->string('father_name');
            $table->string('home_phone_no');
            $table->string('office_phone_no');
            $table->string('cell_no');
            $table->string('residential_address');
            $table->string('postal_address');
            $table->string('nextOfKin_name');
            $table->string('nextOfKin_relation');
            $table->string('nextOfKin_nic');
            $table->string('nextOfKin_home_phone_no');
            $table->string('nextOfKin_office_phone_no');
            $table->string('nextOfKin_cell_no');
            $table->string('nextOfKin_permanent_address');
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
        Schema::dropIfExists('customers');
    }
}
