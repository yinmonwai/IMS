<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointedLabourOpeningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointed_labour_openings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); 
            $table->unsignedBigInteger('profile_id');
            $table->text('LabourName');
            $table->text('PassportNo');
            $table->text('phone');
            $table->text('email');
            $table->unsignedBigInteger('nationality_id'); 
            $table->date('DateOfBirth');
            $table->string('gender');
            $table->string('MartialStatus');
            $table->double('CurrentSalary');
            $table->unsignedBigInteger('currency_id'); 
            $table->unsignedBigInteger('country_id');
            $table->date('PassportIssueDate')->nullable();
            $table->date('PassportExpireDate')->nullable();
            $table->date('ArrivalDate')->nullable();
            $table->date('StayExpireDate')->nullable();
            $table->string('StayExtensionTime')->nullable();
            $table->text('LocalAddress')->nullable();
            $table->text('ForeignAddress')->nullable();
            $table->date('StartWorkingDate')->nullable();
            $table->date('EndWorkingDate')->nullable();
            $table->unsignedBigInteger('position_id'); 
            $table->unsignedBigInteger('stayExtension_id')->nullable(); 
            $table->text('ApproveLetterNo');
            $table->date('ApproveDate');
            $table->string('PermitNo')->nullable();
            $table->date('PermitDate')->nullable();
            $table->string('salary')->nullable();
            $table->string('WorkDuration')->nullable();
            $table->string('Graduated')->nullable();

            $table->text('MICPermitAttach')->nullable();
            $table->string('MICPermitFileSize')->nullable();
            $table->text('CompanyResignAttach')->nullable();
            $table->string('CompanyResignFileSize')->nullable();
            $table->text('PassportCopyAttach')->nullable();
            $table->string('PassportCopyFileSize')->nullable();
            $table->text('CertificateAttach')->nullable();
            $table->string('CertificateFileSize')->nullable();
            $table->text('NotryAttach')->nullable();
            $table->string('NotryFileSize')->nullable();
            $table->text('LabourPhotoAttach')->nullable();
            $table->string('LabourPhotoFileSize')->nullable();
            $table->enum('ResignStatus', ['yes', 'no']);
            $table->date('CompanyResignDate')->nullable();
            $table->date('SystemResignDate')->nullable();
            $table->text('SystemResignAttach')->nullable();
            $table->string('SystemResignFileSize')->nullable();
            $table->enum('finish', ['yes', 'no']);
            $table->foreign('profile_id')->references('id')->on('profiles');
            $table->foreign('position_id')->references('id')->on('positions');
            $table->foreign('nationality_id')->references('id')->on('nationalities');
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
        Schema::dropIfExists('appointed_labour_openings');
    }
}
