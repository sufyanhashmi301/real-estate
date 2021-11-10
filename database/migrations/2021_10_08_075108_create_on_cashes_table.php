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
          $table->integer('customer_id');
          $table->integer('property_id');
          $table->integer('fileno_id');
          $table->integer('plotno_id');
          $table->integer('agent_id')->nullable();
          $table->string('agent_commission')->nullable();
          $table->string('commission_schedule')->nullable();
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
