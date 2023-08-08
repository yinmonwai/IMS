<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreColumnsToApplicationDetailLaboursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->string('stay_duration')->nullable();
            $table->string('entry');
            $table->text('receipt');
            $table->string('receiptFileSize')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('application_detail_labours', function (Blueprint $table) {
            $table->dropColumn('stay_duration');
            $table->dropColumn('entry');
            $table->dropColumn('receipt');
            $table->dropColumn('receiptFileSize');
        });
    }
}
