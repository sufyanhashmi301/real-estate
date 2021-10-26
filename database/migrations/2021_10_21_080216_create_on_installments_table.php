<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOnInstallmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('on_installments', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->integer('property_id');
            $table->integer('fileno_id');
            $table->integer('plotno_id');
            $table->integer('installment_plan_id');
            $table->string('booking_fee');
            $table->string('member_fee');
            $table->string('down_payment');
            $table->string('allotment_fee');
            $table->string('registry_fee');
            $table->string('annual_charges');
            $table->string('total_installments');
            $table->string('monthly_installment');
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
        Schema::dropIfExists('on_installments');
    }
}
