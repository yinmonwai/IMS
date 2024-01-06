<?php

namespace Database\Seeders;

use App\Models\ActualProduct;
use App\Models\ActualService;
use App\Models\AffiliateInvestCompany;
use App\Models\AgricultureOilAndGasProduction;
use App\Models\AmendAttachment;
use App\Models\AmendBalanceAmt;
use App\Models\AnnualReport;
use App\Models\AnnualReportLoanInfo;
use App\Models\AppDetailChangeBusinessSystem;
use App\Models\AppDetailCommercialDate;
use App\Models\AppDetailReinvestmentAmount;
use App\Models\ApplicationDetailInitialRaw;
use App\Models\ApplicationDetailInvoiceAmend;
use App\Models\ApplicationDetailLabour;
use App\Models\ApplicationDetailLabourDraft;
use App\Models\ApplicationDetailLabourIncrease;
use App\Models\ApplicationDetailMachineAmend;
use App\Models\ApplicationHead;
use App\Models\ApplicationLabourOtherAttachment;
use App\Models\AppointedLabourOpening;
use App\Models\ApprovedProposalMachine;
use App\Models\ApprovedProposalRaw;
use App\Models\AskQuestion;
use App\Models\Attachment;
use App\Models\BuildingInformation;
use App\Models\BusinessSystem;
use App\Models\ChangeBusinessSystemHistory;
use App\Models\ChangeLocationofInvAmendHistory;
use App\Models\ConstructionPeriodInformation;
use App\Models\ConstructionReceipt;
use App\Models\CostofOperation;
use App\Models\CustomRemark;
use App\Models\DetailLabourIncreaseDraft;
use App\Models\DirectorProfile;
use App\Models\Education;
use App\Models\EducationDraft;
use App\Models\ElectricityProduction;
use App\Models\ExportCountry;
use App\Models\FinancialPosition;
use App\Models\FiscalYearAnnualEquity;
use App\Models\ForeignCapitalBroughtInfo;
use App\Models\HotelTourismReceipt;
use App\Models\InvestmentCapitalChange;
use App\Models\InvestmentCapitalChangeHistory;
use App\Models\InvestmentFormAmendment;
use App\Models\InvestmentFormAmendmentHistory;
use App\Models\InvestmentPlanChange;
use App\Models\InvestmentPlanChangeHistory;
use App\Models\InvestorAmendment;
use App\Models\InvestorAmendmentHistory;
use App\Models\Invoice;
use App\Models\InvoiceAmendHistory;
use App\Models\ItemAttach;
use App\Models\LabourIncreaseAttachment;
use App\Models\LabourIncreaseOpening;
use App\Models\LabourIncreaseReason;
use App\Models\LabourOtherAttachmentDraft;
use App\Models\LoanInformation;
use App\Models\Manpower;
use App\Models\MicApproveLetter;
use App\Models\NotesheetHistory;
use App\Models\OtherInvestmentPlanChange;
use App\Models\OtherInvestmentPlanChangeHistory;
use App\Models\OtherProposalCapital;
use App\Models\ParentCompanyAmendment;
use App\Models\ParentCompanyAmendmentHistory;
use App\Models\PermitLand;
use App\Models\PermitLandOld;
use App\Models\ProductSaleRatioHistory;
use App\Models\Profile;
use App\Models\ProfileAdditionalAttachment;
use App\Models\ProfileAttatchment;
use App\Models\ProfileRemark;
use App\Models\ProfileRemarkHistory;
use App\Models\ProfitTransfer;
use App\Models\ProposalAnnualEquity;
use App\Models\ProposalCapital;
use App\Models\ProposalEmployee;
use App\Models\ProposalEmploymentPlan;
use App\Models\ProposalInvPeriod;
use App\Models\ProposalLand;
use App\Models\ProposalLandArea;
use App\Models\ProposalLandLease;
use App\Models\QtyAmend;
use App\Models\QuarterlyPeriodCapitalInCash;
use App\Models\QuarterlyPeriodLoan;
use App\Models\QuarterlyPeriodReport;
use App\Models\QuarterlyReportInsurance;
use App\Models\QuarterlyReportLocalEmployee;
use App\Models\QuarterlyReportProduct;
use App\Models\QuarterlyReportShareholder;
use App\Models\Remark;
use App\Models\RemarkAttachment;
use App\Models\SelectedChecklist;
use App\Models\SendBack;
use App\Models\SendBackHistory;
use App\Models\Shareholder;
use App\Models\ShareTransfer;
use App\Models\ShareTransferHistory;
use App\Models\SpecificProduct;
use App\Models\TotalAnnualEquity;
use App\Models\User;
use App\Models\YearlyProduct;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DeleteTestAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user_ids = User::whereIn('id', [45, 52, 151, 194, 244, 330])->pluck('id');
        $profile_ids = Profile::whereIn('user_id', $user_ids)->pluck('id');

        function del_att($attachmentPath) {
            if (File::exists($attachmentPath)) {
                File::delete($attachmentPath);
            }
        }

        $profile_attaches = ProfileAttatchment::whereIn('profile_id', $profile_ids)->get();

        foreach ($profile_attaches as $attach) {
            del_att(public_path().$attach->FilePath);
            $attach->delete();
        }

        $profileId_models = [
            AffiliateInvestCompany::class,
            BusinessSystem::class,
            ProposalInvPeriod::class,
            ConstructionPeriodInformation::class,
            DirectorProfile::class,
            Shareholder::class,
            PermitLand::class,
            ProposalLand::class,
            ProposalLandArea::class,
            ProposalLandLease::class,
            BuildingInformation::class,
            OtherProposalCapital::class,
            ProposalCapital::class,
            ForeignCapitalBroughtInfo::class,
            // LoanInformation::class,
            ExportCountry::class,
            ApplicationDetailLabourIncrease::class,
            ProfileRemark::class,
            OtherInvestmentPlanChangeHistory::class,
            QuarterlyPeriodLoan::class,
            QuarterlyPeriodCapitalInCash::class,
            QuarterlyReportInsurance::class,
            QuarterlyReportLocalEmployee::class,
            QuarterlyPeriodReport::class,
            QuarterlyReportProduct::class,
            ProfileRemarkHistory::class,
            QuarterlyReportShareholder::class,
        ];

        foreach ($profileId_models as $profilemodel) {
            $profilemodel::whereIn('profile_id', $profile_ids)->delete();
        }

        $appointed_labour_attaches = AppointedLabourOpening::whereIn('user_id', $user_ids)->get();

        foreach ($appointed_labour_attaches as $att) {
            del_att(public_path().$att->MICPermitAttach);
            del_att(public_path().$att->PassportCopyAttach);
            del_att(public_path().$att->LabourPhotoAttach);
            del_att(public_path().$att->SystemResignAttach);
            del_att(public_path().$att->PledgeAllegianceAttach);
            del_att(public_path().$att->AirlineTicket);
            del_att(public_path().$att->MICPermitResign);
            del_att(public_path().$att->LabourCardAttach);
            $att->delete();
        }

        $profile_add_attaches = ProfileAdditionalAttachment::whereIn('user_id', $user_ids)->get();

        foreach ($profile_add_attaches as $att) {
            del_att(public_path().$att->file_path);
            $att->delete();
        }

        $userId_models = [
            AppDetailReinvestmentAmount::class,
            ProfitTransfer::class,
            ProposalEmployee::class,
            ProposalEmploymentPlan::class,
            LabourIncreaseOpening::class,
            SpecificProduct::class,
            YearlyProduct::class,
            ActualProduct::class,
            ActualService::class,
            DetailLabourIncreaseDraft::class,
            AgricultureOilAndGasProduction::class,
            AmendBalanceAmt::class,
            AnnualReportLoanInfo::class,
            AnnualReport::class,
            ChangeLocationofInvAmendHistory::class,
            ConstructionReceipt::class,
            CostofOperation::class,
            ElectricityProduction::class,
            FinancialPosition::class,
            FiscalYearAnnualEquity::class,
            HotelTourismReceipt::class,
            Manpower::class,
            PermitLandOld::class,
            LoanInformation::class,
            ProposalAnnualEquity::class,
            TotalAnnualEquity::class,
            ApplicationDetailMachineAmend::class,
            ProductSaleRatioHistory::class,
            ShareTransfer::class,
        ];

        foreach ($userId_models as $usermodel) {
            $usermodel::whereIn('user_id', $user_ids)->delete();
        }

        function delRawMachine($items) {
            foreach ($items as $item) {
                QtyAmend::where('item_id', $item->id)->delete();
                $item->delete();
            }
        }

        $proposal_machines = ApprovedProposalMachine::whereIn('user_id', $user_ids)->get();
        $proposal_raws = ApprovedProposalRaw::whereIn('user_id', $user_ids)->get();

        delRawMachine($proposal_machines);
        delRawMachine($proposal_raws);

        $detailLabourDrafts = ApplicationDetailLabourDraft::whereIn('user_id', $user_ids)->get();
        $d_l_d_ids = ApplicationDetailLabourDraft::whereIn('user_id', $user_ids)->pluck('id');
        EducationDraft::whereIn('labourDetailDraft_id', $d_l_d_ids)->delete();

        $lbotatths = LabourOtherAttachmentDraft::whereIn('labourDraft_id', $d_l_d_ids)->get();

        foreach ($lbotatths as $attach) {
            del_att(public_path().$attach->attachment);
            $attach->delete();
        }

        foreach ($detailLabourDrafts as $draft) {
            del_att(public_path().$draft->MICPermitAttach);
            del_att(public_path().$draft->CompanyResignAttach);
            del_att(public_path().$draft->PassportCopyAttach);
            del_att(public_path().$draft->CertificateAttach);
            del_att(public_path().$draft->NotryAttach);
            del_att(public_path().$draft->LabourPhotoAttach);
            del_att(public_path().$draft->CompanyAgreementAttach);
            del_att(public_path().$draft->PledgeAllegianceAttach);
            del_att(public_path().$draft->listEmploymentAtt);
            del_att(public_path().$draft->appointedListAtt);
            del_att(public_path().$draft->cvFormAtt);
            del_att(public_path().$draft->TaxReturnsAttach);
            del_att(public_path().$draft->LastQuarterlyReportAttach);
            del_att(public_path().$draft->CompanyExtractAttach);
            del_att(public_path().$draft->receipt);
            $draft->delete();
        }


        $apphead_ids = ApplicationHead::whereIn('profile_id', $profile_ids)->pluck('id');
        $remark_ids = Remark::whereIn('applicationHead_id', $apphead_ids)->pluck('id');
        $remarkAtths = RemarkAttachment::whereIn('remark_id', $remark_ids)->get();

        foreach ($remarkAtths as $att) {
            del_att(public_path().$att->path);
            $att->delete();
        }

        $amend_attachs = AmendAttachment::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($amend_attachs as $att){
            del_att(public_path().$att->path);
            $att->delete();
        }

        $itemAtts = ItemAttach::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($itemAtts as $attach) {
            del_att(public_path().$attach->path);
            $attach->delete();
        }

        $appdetailinvamends = ApplicationDetailInvoiceAmend::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($appdetailinvamends as $att) {
            del_att(public_path().$att->InvoiceAttach);
            $att->delete();
        }

        $invamendhistory = InvoiceAmendHistory::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($invamendhistory as $att) {
            del_att(public_path().$att->InvoiceAttach);
            $att->delete();
        }

        $mic_approveletter = MicApproveLetter::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($mic_approveletter as $att) {
            del_att(public_path().$att->LetterAttach);
            $att->delete();
        }

        $attachments = Attachment::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($attachments as $att) {
            del_att(public_path().$att->path);
            $att->delete();
        }

        $appheadId_models = [
            SelectedChecklist::class,
            SendBackHistory::class,
            SendBack::class,
            LabourIncreaseReason::class,
            Remark::class,
            AppDetailChangeBusinessSystem::class,
            ChangeBusinessSystemHistory::class,
            AppDetailCommercialDate::class,
            InvestmentCapitalChange::class,
            InvestmentCapitalChangeHistory::class,
            OtherInvestmentPlanChange::class,
            InvestmentPlanChangeHistory::class,
            InvestmentPlanChange::class,
            InvestmentFormAmendmentHistory::class,
            InvestmentFormAmendment::class,
            InvestorAmendmentHistory::class,
            InvestorAmendment::class,
            AskQuestion::class,
            ParentCompanyAmendmentHistory::class,
            ParentCompanyAmendment::class,
            ApplicationDetailInitialRaw::class,
            Invoice::class,
            NotesheetHistory::class,
            ShareTransferHistory::class,
        ];

        foreach ($appheadId_models as $appheadmodel) {
            $appheadmodel::whereIn('applicationHead_id', $apphead_ids)->delete();
        }

        $appdetaillabours = ApplicationDetailLabour::whereIn('applicationHead_id', $apphead_ids)->get();
        $appdetail_labour_ids = ApplicationDetailLabour::whereIn('applicationHead_id', $apphead_ids)->pluck('id');
        Education::whereIn('labourDetail_id', $appdetail_labour_ids)->delete();

        $applbotatths = ApplicationLabourOtherAttachment::whereIn('labour_id', $appdetail_labour_ids)->get();

        foreach ($applbotatths as $attach) {
            del_att(public_path().$attach->attachment);
            $attach->delete();
        }

        foreach ($appdetaillabours as $labour) {
            del_att(public_path().$labour->SystemResignAttach);
            del_att(public_path().$labour->MICPermitResign);
            del_att(public_path().$labour->MICPermitAttach);
            del_att(public_path().$labour->CompanyResignAttach);
            del_att(public_path().$labour->PassportCopyAttach);
            del_att(public_path().$labour->CertificateAttach);
            del_att(public_path().$labour->NotryAttach);
            del_att(public_path().$labour->LabourPhotoAttach);
            del_att(public_path().$labour->CompanyAgreementAttach);
            del_att(public_path().$labour->PledgeAllegianceAttach);
            del_att(public_path().$labour->TaxReturnsAttach);
            del_att(public_path().$labour->LastQuarterlyReportAttach);
            del_att(public_path().$labour->AirlineTicket);
            del_att(public_path().$labour->TaxReturnsAttach);
            del_att(public_path().$labour->CompanyExtractAttach);
            del_att(public_path().$labour->cvFormAtt);
            del_att(public_path().$labour->receipt);
            del_att(public_path().$labour->CurrentAppointedLabourLocal);
            $labour->delete();
        }

        CustomRemark::whereIn('application_head_id', $apphead_ids)->delete();

        $labourIncAtths = LabourIncreaseAttachment::whereIn('applicationHead_id', $apphead_ids)->get();

        foreach ($labourIncAtths as $attach) {
            del_att(public_path().$attach->companyLetterPath);
            del_att(public_path().$attach->BODPermitPath);
            del_att(public_path().$attach->IncreasePermitPath);
            del_att(public_path().$attach->IssuedCapitalPath);
            del_att(public_path().$attach->LastQuarterlyReportAttach);
            $attach->delete();
        }

        ApplicationHead::whereIn('profile_id', $profile_ids)->delete();
        Profile::whereIn('user_id', $user_ids)->delete();
        User::whereIn('id', $user_ids)->delete();
    }
}
