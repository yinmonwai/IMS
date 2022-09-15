<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationHeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('application_heads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('applicationType_id');    
            $table->unsignedBigInteger('section_id');       
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('profile_id');
            $table->unsignedBigInteger('permitType_id');
            $table->unsignedBigInteger('status_id')->nullable();
            $table->string('Year')->nullable();
            $table->integer('reRegisterStatus')->nullable();
            $table->integer('InvestorApplyTimes')->nullable();
            $table->string('ReferenceID')->nullable();
            $table->string('CompanyName')->nullable();
            $table->string('PermitNo')->nullable();
            $table->date('PermitDate')->nullable();
            $table->string('CompanyRegistrationNo')->nullable();
            $table->date('CommercialDate')->nullable();
            $table->unsignedBigInteger('InvestmentType')->nullable();
            $table->text('LocalAddress')->nullable();
            $table->unsignedBigInteger('businessActivity_id')->nullable();
            $table->text('subject')->nullable();
            $table->text('reason')->nullable();
            $table->date('meetingDate')->nullable();
            $table->text('meetingTimes')->nullable();
            $table->date('FirstApplyDate')->nullable();
            $table->date('FinalApplyDate')->nullable();
            $table->date('AmendApproveDate')->nullable();
            
            $table->date('ApprovedDate')->nullable();
            $table->unsignedBigInteger('approveLetter_id')->nullable();
            $table->text('ApprovedLetterNo')->nullable()->unique();
            $table->unsignedBigInteger('approvedAdmin_id')->nullable(); 
            $table->unsignedBigInteger('approvedAdminRank_id')->nullable();
            $table->unsignedBigInteger('stayExtension_id')->nullable();
            $table->date('AnnualRawStartDate')->nullable();
            $table->date('AnnualRawEndDate')->nullable();

            $table->text('AmmendType')->nullable();
            $table->string('IsIncreaseInv')->nullable();

            $table->date('RejectDate')->nullable();
            $table->text('RejectComment')->nullable();
            $table->unsignedBigInteger('rejectAdmin_id')->nullable(); 
            $table->unsignedBigInteger('rejectRank_id')->nullable(); 

            $table->date('SendBackDate')->nullable();
            $table->text('SendBackComment')->nullable();
            $table->unsignedBigInteger('sendbackAdmin_id')->nullable(); 
            $table->unsignedBigInteger('sendbackRank_id')->nullable();

            $table->unsignedBigInteger('requestAdmin_id')->nullable();
            $table->unsignedBigInteger('requestAdminRank_id')->nullable();

            $table->unsignedBigInteger('caseAssignOfficer_id')->nullable();
            $table->unsignedBigInteger('caseAssignOfficerRank_id')->nullable();
            $table->text('assign_mgs')->nullable();
            $table->unsignedBigInteger('caseOfficer_id')->nullable();
            $table->unsignedBigInteger('caseOfficerRank_id')->nullable();            
            $table->text('paymentRemark')->nullable(); 

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->foreign('approveLetter_id')->references('id')->on('approve_letter_nos');
            $table->foreign('approvedAdminRank_id')->references('id')->on('ranks');
            $table->foreign('approvedAdmin_id')->references('id')->on('admins');
            $table->foreign('rejectAdmin_id')->references('id')->on('admins');
            $table->foreign('rejectRank_id')->references('id')->on('ranks');
            $table->foreign('sendbackAdmin_id')->references('id')->on('admins');
            $table->foreign('sendbackRank_id')->references('id')->on('ranks');
            $table->foreign('requestAdmin_id')->references('id')->on('admins');
            $table->foreign('requestAdminRank_id')->references('id')->on('ranks');
            $table->foreign('caseOfficerRank_id')->references('id')->on('ranks');
            $table->foreign('caseOfficer_id')->references('id')->on('admins');
            $table->foreign('caseAssignOfficer_id')->references('id')->on('admins');
            $table->foreign('caseAssignOfficerRank_id')->references('id')->on('ranks');
            $table->foreign('applicationType_id')->references('id')->on('application_types'); 
            $table->foreign('section_id')->references('id')->on('sections');            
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
        Schema::dropIfExists('application_heads');
    }
}
