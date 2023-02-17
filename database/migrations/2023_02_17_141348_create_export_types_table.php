<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExportTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('form_of_investments', function (Blueprint $table) {
            $table->dropColumn(['ExportTypeEN',  'ExportTypeMM']);
        });

        Schema::create('export_types', function (Blueprint $table) {
            $table->id();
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
        Schema::dropIfExists('export_types');

        Schema::table('form_of_investments', function (Blueprint $table) {
            $table->text('ExportTypeEN')->nullable();
            $table->text('ExportTypeMM')->nullable();
        });
    }
}
