<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuarterlyPeriodReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'quarterlyPeriod',
        'quarterly_period_from_date',
        'quarterly_period_to_date',
        'quarterly_period_due_date',
        'CompanyName',
        'PermitNo',
        'PermitDate',
        'CompanyRegistrationNo',
        'office_region_id',
        'office_district_id',
        'office_township_id',
        'OfficeAddress',
        'formOfInvestment',
        'businessActivity_id',
        'CommencementDate',
        'expected_commence_date',
        'landProgress',
        'buildingProgress',
        'building_progress_date',
        'machineProgress',
        'machine_progress_date',
        'capital_MIC_approved',
        'nonCapital_MIC_approved',
        'capital_last_quarter',
        'nonCapital_last_quarter',
        'capital_quarter',
        'nonCapital_quarter',
        'foreign_loan_MIC_approved',
        'local_loan_MIC_approved',
        'foreign_loan_last_quarter',
        'local_loan_last_quarter',
        'foreign_loan_quarter',
        'local_loan_quarter',
        'total_revenue_quarter',
        'total_value_export_quarter',
        'total_value_import_quarter',
        'value_raw_import_quarter', 'mic_approve_local_emp',
        'mic_approve_foreign_emp',
        'appointed_emp',
    ];

    public function quarterly_attachments()
    {
        return $this->hasMany(QuarterlyPeriodAttachment::class, 'quarterly_report_id', 'id');
    }

    public function quarterly_share()
    {
        return $this->hasMany(QuarterlyReportShareholder::class, 'quarterly_report_id', 'id');
    }

    public function quarterly_insurace()
    {
        return $this->hasMany(QuarterlyReportInsurance::class, 'quarterly_report_id', 'id');
    }

    public function quarterly_localEmployee()
    {
        return $this->hasMany(QuarterlyReportLocalEmployee::class, 'quarterly_report_id', 'id');
    }

    public function quarterly_product()
    {
        return $this->hasMany(QuarterlyReportProduct::class, 'quarterly_report_id', 'id');
    }

    public function capital_incash()
    {
        return $this->hasMany(QuarterlyPeriodCapitalInCash::class, 'quarterly_report_id', 'id');
    }

    public function loan()
    {
        return $this->hasMany(QuarterlyPeriodLoan::class, 'quarterly_report_id', 'id');
    }
}
