<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFormOfInvestmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('form_of_investments', function (Blueprint $table) {
            $table->id();
            $table->text('descriptionNameMM')->nullable();
            $table->text('descriptionNameENG')->nullable();
            $table->text('ExportTypeEN')->nullable();
            $table->text('ExportTypeMM')->nullable();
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
        Schema::dropIfExists('form_of_investments');
    }
}
