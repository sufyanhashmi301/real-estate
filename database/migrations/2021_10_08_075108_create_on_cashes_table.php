<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOnCashesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('on_cashes', function (Blueprint $table) {
            $table->id();
            $table->integer('select_customer_id');
            $table->string('select_property_id');
            $table->integer('select_fileno_id');
            $table->integer('select_plotno_id');
            $table->integer('registry_fee');
            $table->string('agents');
            $table->string('target_details');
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
        Schema::dropIfExists('on_cashes');
    }
}
