<?php

use Doctrine\DBAL\Types\FloatType;
use Doctrine\DBAL\Types\Type;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeToColumnNullableProposalEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Type::hasType('double')) {
            Type::addType('double', FloatType::class);
        }

        Schema::table('proposal_employees', function (Blueprint $table) {
            $table->unsignedBigInteger('currency_id')->nullable()->change();
            $table->double('amount')->unsigned()->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Type::hasType('double')) {
            Type::addType('double', FloatType::class);
        }

        Schema::table('proposal_employees', function (Blueprint $table) {
            $table->unsignedBigInteger('currency_id')->nullable(false)->change();
            $table->double('amount')->nullable(false)->change();
        });
    }
}
