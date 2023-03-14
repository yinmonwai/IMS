<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToApplicationDetailFinishedGoods extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('application_detail_finished_goods', function (Blueprint $table) {
            //
            $table->text('Description')->nullable();
            $table->text('code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('application_detail_finished_goods', function (Blueprint $table) {
            //
            $table->dropColumn([
                'Description',
                'code'
            ]);
        });
    }
}
