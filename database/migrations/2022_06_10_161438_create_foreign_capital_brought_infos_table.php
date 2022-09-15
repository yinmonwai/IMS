<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForeignCapitalBroughtInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('foreign_capital_brought_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('type')->nullable();
            $table->date('CapitalBroughtDateFrom')->nullable();
            $table->date('CapitalBroughtDateTo')->nullable();
            $table->integer('capital_brought_year')->nullable();
            $table->integer('capital_brought_month')->nullable();
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('foreign_capital_brought_infos');
    }
}
