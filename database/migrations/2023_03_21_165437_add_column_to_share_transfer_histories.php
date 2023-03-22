<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToShareTransferHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('share_transfer_histories', function (Blueprint $table) {
            $table->text('incash')->nullable();
            $table->text('inkind')->nullable();
            $table->text('loan')->nullable();
            $table->text('ckltotal')->nullable();
            $table->integer('currency2_id')->nullable();
            $table->integer('totalpercent')->nullable();
            $table->text('ultiInvest')->nullable();
            $table->integer('ultiCountry')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('share_transfer_histories', function (Blueprint $table) {
            $table->dropColumn([
                'incash',
                'inkind',
                'loan',
                'ckltotal',
                'currency2_id',
                'totalpercent',
                'ultiInvest',
                'ultiCountry'
            ]);
        });
    }
}
