<?php

use App\Models\Currency;
use App\Models\QuarterlyPeriodReport;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDividendAndRetainedEarningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dividend_and_retained_earnings', function (Blueprint $table) {
            $table->foreignIdFor(QuarterlyPeriodReport::class);
            $table->foreignIdFor(Profile::class);
            $table->foreignIdFor(Currency::class);
            $table->double('profitAfterTax')->nullable();
            $table->double('dividend')->nullable();
            $table->double('retainedEarnings')->nullable();
            $table->id();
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
        Schema::dropIfExists('dividend_and_retained_earnings');
    }
}
