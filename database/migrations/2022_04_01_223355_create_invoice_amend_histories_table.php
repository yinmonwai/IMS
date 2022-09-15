<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoiceAmendHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_amend_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('invoice_id');
            $table->text('InvoiceNo');
            $table->date('InvoiceDate');
            $table->double('Amount');
            $table->text('Shipment')->nullable();
            $table->text('PortOfLoading')->nullable();
            $table->text('CountryOfOrigin')->nullable();
            $table->text('PortOfDestination')->nullable();
            $table->string('ModeOfTransport')->nullable();
            $table->text('TermOfPayment')->nullable();
            $table->text('Buyer')->nullable();
            $table->text('Seller')->nullable();
            $table->text('InvoiceAttach')->nullable();
            $table->string('FileSize')->nullable();
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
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
        Schema::dropIfExists('invoice_amend_histories');
    }
}
