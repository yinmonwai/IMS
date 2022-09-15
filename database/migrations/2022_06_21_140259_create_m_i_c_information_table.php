<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMICInformationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('m_i_c_information', function (Blueprint $table) {
            $table->id();
            $table->text('phone');
            $table->text('fax');
            $table->text('government');
            $table->text('minestry');
            $table->text('address');
            $table->text('adminPosition');
            $table->text('adminName');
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
        Schema::dropIfExists('m_i_c_information');
    }
}
