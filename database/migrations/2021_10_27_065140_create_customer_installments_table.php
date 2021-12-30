<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerInstallmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_installments', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->integer('property_id');
            $table->string('monthly_installment');
            $table->unsignedBigInteger('OI_ID');//on installment id
            $table->date('due_date');
            $table->boolean('status');
            $table->foreign('OI_ID')->references('id')->on('on_installments')->onDelete('restrict');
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
        Schema::dropIfExists('customer_installments');
    }
}
