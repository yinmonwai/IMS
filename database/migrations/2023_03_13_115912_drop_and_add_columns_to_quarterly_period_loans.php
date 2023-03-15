<?php

use App\Models\LoanInformation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Shareholder;

class DropAndAddColumnsToQuarterlyPeriodLoans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quarterly_period_loans', function (Blueprint $table) {
            //dropping previous columns
            $table->dropConstrainedForeignId('loanType_id');
            $table->dropColumn('quarterly_share_id');
            $table->dropColumn('debtInsLast');
            $table->dropColumn('newDebtLast');
            $table->dropColumn('debtExtLast');
            $table->dropColumn('totalDebtLast');
            $table->dropColumn('debtIns');
            $table->dropColumn('newDebt');
            $table->dropColumn('debtExt');
            $table->dropColumn('debt');
            $table->dropColumn('totalDebtIns');
            $table->dropColumn('totalNewDebt');
            $table->dropColumn('totalDebtExt');
            $table->dropColumn('totalDebt');

            //adding new columns
            $table->double('loanBeginningStock')->nullable();
            $table->double('disbursement')->nullable();
            $table->foreignIdFor(LoanInformation::class);
            $table->double('repayment')->nullable();
            $table->double('loanEndingStock')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quarterly_period_loans', function (Blueprint $table) {
            //dropping new columns
            $table->dropColumn('loan_information_id');
            $table->dropConstrainedForeignId('loanBeginningStock');
            $table->dropColumn('disbursement');
            $table->dropColumn('repayment');
            $table->dropColumn('loanEndingStock');

            //adding old columns
            $table->unsignedBigInteger('quarterly_share_id');
            $table->unsignedBigInteger('loanType_id');
            $table->foreign('loanType_id')->references('id')->on('loan_types');
            $table->double('debtInsLast')->nullable();
            $table->double('newDebtLast')->nullable();
            $table->double('debtExtLast')->nullable();
            $table->double('totalDebtLast')->nullable();
            $table->double('debtIns')->nullable();
            $table->double('newDebt')->nullable();
            $table->double('debtExt')->nullable();
            $table->double('debt')->nullable();
            $table->double('totalDebtIns')->nullable();
            $table->double('totalNewDebt')->nullable();
            $table->double('totalDebtExt')->nullable();
            $table->double('totalDebt')->nullable();
        });
    }
}
