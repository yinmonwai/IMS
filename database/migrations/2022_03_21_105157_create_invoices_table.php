<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationHead_id');
            $table->unsignedBigInteger('user_id');
            $table->string('status_id')->nullable();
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
            $table->string('InvoiceFileSize')->nullable();
            $table->text('SaleContractAttach')->nullable();
            $table->string('SaleContractFileSize')->nullable();
            $table->foreign('applicationHead_id')->references('id')->on('application_heads');
            $table->foreign('user_id')->references('id')->on('users');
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
        Schema::dropIfExists('invoices');
    }
}
