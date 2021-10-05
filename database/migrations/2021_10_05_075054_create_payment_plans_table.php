<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentPlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_plans', function (Blueprint $table) {
            $table->id();
            $table->string('plan_title');
            $table->integer('booking_fee');
            $table->integer('member_fee');
            $table->integer('down_payment');
            $table->integer('allotment_fee');
            $table->integer('registry_fee');
            $table->integer('annual_charges');
            $table->integer('total_months');
            $table->string('plan_details');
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
        Schema::dropIfExists('payment_plans');
    }
}
