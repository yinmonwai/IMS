<?php

use App\Models\Currency;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeCurrencyColumnTypeToLoanInformation extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_information', function (Blueprint $table) {
            //dropping old column type
            $table->dropColumn('currency');
            //adding new column type
            $table->foreignIdFor(Currency::class)->nullable()->constrained();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loan_information', function (Blueprint $table) {
            //adding old column
            $table->text('currency')->nullable()->after('LoanAmount');
            //dropping new column
            $table->dropConstrainedForeignId('currency_id');
        });
    }
}
