<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManpowersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manpowers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('report_id')->nullable();
            $table->double('ExecutiveSalary')->nullable();
            $table->double('ExecutiveProposalLocal')->nullable();
            $table->double('ExecutiveProposalExpatriate')->nullable();
            $table->double('ExecutiveAppointedLocal')->nullable();
            $table->double('ExecutiveAppointedExpatriate')->nullable();
            $table->double('ManagerSalary')->nullable();
            $table->double('ManagerProposalLocal')->nullable();
            $table->double('ManagerProposalExpatriate')->nullable();
            $table->double('ManagerAppointedLocal')->nullable();
            $table->double('ManagerAppointedExpatriate')->nullable();
            $table->double('ProfessionSalary')->nullable();
            $table->double('ProfessionProposalLocal')->nullable();
            $table->double('ProfessionProposalExpatriate')->nullable();
            $table->double('ProfessionAppointedLocal')->nullable();
            $table->double('ProfessionAppointedExpatriate')->nullable();
            $table->double('TechnicalSalary')->nullable();
            $table->double('TechnicalProposalLocal')->nullable();
            $table->double('TechnicalProposalExpatriate')->nullable();
            $table->double('TechnicalAppointedLocal')->nullable();
            $table->double('TechnicalAppointedExpatriate')->nullable();
            $table->double('AdvisorSalary')->nullable();
            $table->double('AdvisorProposalLocal')->nullable();
            $table->double('AdvisorProposalExpatriate')->nullable();
            $table->double('AdvisorAppointedLocal')->nullable();
            $table->double('AdvisorAppointedExpatriate')->nullable();
            $table->double('SkilledSalary')->nullable();
            $table->double('SkilledProposalLocal')->nullable();
            $table->double('SkilledProposalExpatriate')->nullable();
            $table->double('SkilledAppointedLocal')->nullable();
            $table->double('SkilledAppointedExpatriate')->nullable();
            $table->double('UnskilledSalary')->nullable();
            $table->double('UnskilledProposalLocal')->nullable();
            $table->double('UnskilledProposalExpatriate')->nullable();
            $table->double('UnskilledAppointedLocal')->nullable();
            $table->double('UnskilledAppointedExpatriate')->nullable();
            $table->double('SalaryRateTotal')->nullable();
            $table->double('ProposalLocalTotal')->nullable();
            $table->double('ProposalExpatriateTotal')->nullable();
            $table->double('AppointedLocalTotal')->nullable();
            $table->double('AppointedExpatriateTotal')->nullable();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('profile_id')->references('id')->on('profiles');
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
        Schema::dropIfExists('manpowers');
    }
}
