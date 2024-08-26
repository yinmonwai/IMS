<?php

namespace Database\Seeders;

use App\Models\ProfileAttachDescription;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttachDescriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ProfileAttachDescription::truncate();

        $profile_attach_descriptions = [
            [
                'name' => 'Permit/Endorsement/Decision(Including Previous Amendments of Permit/Endorsement)',
                'nameMM' => 'ခွင့်ပြုမိန့်၊ အတည်ပြုမိန့် နှင့် ဆုံးဖြတ်ချက်စာရွက်စာတမ်း(ယခင် ခွင့်ပြုမိန့်၊ အတည်ပြုမိန့် ပြင်ဆင်ခဲ့သည့် စာရွက်စာတမ်းများ ပူးတွဲဖော်ပြရန်)',
                'group' => '0',
                'tag_name' => 'permit_attach',
            ], [
                'name' => 'Evidence for Land Ownership',
                'nameMM' => 'မြေပိုင်ဆိုင်မှုအထောက်အထား',
                'group' => '0',
                'tag_name' => 'land_evidence_attach',
            ], [
                'name' => 'Investment Plan (as per proposal)',
                'nameMM' => 'အဆိုပြုချက်ပါ ရင်းနှီးမြှုပ်နှံမှုပုံစံ',
                'group' => '0',
                'tag_name' => 'investment_plan_attach',
            ], [
                'name' => 'Letter for extension of investment period',
                'nameMM' => 'ရင်းနှီးမြှုပ်နှံမှုသက်တမ်းတိုးမြှင့်ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'investment_extension_attach',
            ], [
                'name' => 'Revised Investment Plan approved by MIC',
                'nameMM' => 'နောက်ဆုံးပြင်ဆင်ထားသည့် ရင်းနှီးမြှုပ်နှံမှုပုံစံ (ကော်မရှင်ခွင့်ပြုပြီး)',
                'group' => '0',
                'tag_name' => 'investment_plan_approved_attach',
            ], [
                'name' => 'Production List (as per proposal)',
                'nameMM' => 'မူလအဆိုပြုချက်ပါ ထုတ်ကုန်စာရင်း',
                'group' => '0',
                'tag_name' => 'production_list_attach',
            ], [
                'name' => 'Amendment of Production List (if applicable)',
                'nameMM' => 'ပြင်ဆင်ထုတ်ကုန်စာရင်း (ရှိပါက)',
                'group' => '0',
                'tag_name' => 'amend_production_list_attach',
            ], [
                'name' => 'Service List (as per proposal)',
                'nameMM' => 'မူလအဆိုပြုချက်ပါ ဝန်ဆောင်မှုစာရင်း',
                'group' => '0',
                'tag_name' => 'service_list_attach',
            ], [
                'name' => 'Machinery List (as per proposal)',
                'nameMM' => 'မူလအဆိုပြုချက်ပါ စက်ပစ္စည်းစာရင်း',
                'group' => '0',
                'tag_name' => 'machinery_list_attach',
            ], [
                'name' => 'Amendment of Machinery List (if applicable)',
                'nameMM' => 'ပြင်ဆင်စက်ပစ္စည်းစာရင်း (ရှိပါက)',
                'group' => '0',
                'tag_name' => 'amend_machinery_list_attach',
            ], [
                'name' => 'Updated Machinery List approved by MIC',
                'nameMM' => 'နောက်ဆုံးပြင်ဆင်ခွင့်ပြုခဲ့သည့် စက်ပစ္စည်းစာရင်း (ကော်မရှင်ခွင့်ပြုပြီး)',
                'group' => '0',
                'tag_name' => 'updated_machinery_list_attach',
            ], [
                'name' => 'Balance of Machinery List (which must include MIC approval letter number and date)',
                'nameMM' => 'စက်ပစ္စည်းလက်ကျန်စာရင်း (ကော်မရှင်မှ ခွင့်ပြုခဲ့သည့် စာအမှတ်၊ ရက်စွဲများ ဖော်ပြပေးရန်)',
                'group' => '0',
                'tag_name' => 'balance_machinery_list_attach',
            ], [
                'name' => 'Raw Material List (as per proposal)',
                'nameMM' => 'မူလအဆိုပြုချက်ပါကုန်ကြမ်းပစ္စည်းစာရင်း',
                'group' => '0',
                'tag_name' => 'raw_list_attach',
            ], [
                'name' => 'Amendment of Raw Material List (if applicable)',
                'nameMM' => 'ပြင်ဆင်ကုန်ကြမ်းပစ္စည်းစာရင်း (ရှိပါက)',
                'group' => '0',
                'tag_name' => 'amend_raw_list_attach',
            ], [
                'name' => 'Updated Raw Material List approved by MIC',
                'nameMM' => 'နောက်ဆုံးပြင်ဆင်ခွင့်ပြုခဲ့သည့် ကုန်ကြမ်းပစ္စည်းစာရင်း (ကော်မရှင်ခွင့်ပြုပြီး)',
                'group' => '0',
                'tag_name' => 'updated_raw_list_attach',
            ], [
                'name' => 'Balance of Raw Material List (which must include MIC approval letter number and date)',
                'nameMM' => 'ကုန်ကြမ်းပစ္စည်း လက်ကျန်စာရင်း (ကော်မရှင်မှ ခွင့်ပြုခဲ့သည့် စာအမှတ်၊ ရက်စွဲများဖော်ပြပေးရန်)',
                'group' => '0',
                'tag_name' => 'balance_raw_list_attach',
            ], [
                'name' => 'Construction Material List (as per proposal)',
                'nameMM' => 'မူလအဆိုပြုချက်ပါ ‌ဆောက်လုပ်ရေးပစ္စည်းစာရင်း',
                'group' => '0',
                'tag_name' => 'construction_list_attach',
            ], [
                'name' => 'Amendment of Construction Material List (if applicable)',
                'nameMM' => 'ပြင်ဆင်ဆောက်လုပ်ရေးပစ္စည်းစာရင်း (ရှိပါက)',
                'group' => '0',
                'tag_name' => 'amend_constrction_list_attach',
            ], [
                'name' => 'Updated Construction Material List approvd by MIC',
                'nameMM' => 'နောက်ဆုံးပြင်ဆင်ခွင့်ပြုခဲ့သည့် ဆောက်လုပ်ရေးပစ္စည်းစာရင်း (ကော်မရှင်ခွင့်ပြုပြီး)',
                'group' => '0',
                'tag_name' => 'updated_construction_list_attach',
            ], [
                'name' => 'Balance of Construction Material List (which must include MIC approval letter number and date)',
                'nameMM' => 'ဆောက်လုပ်ရေးပစ္စည်း လက်ကျန်စာရင်း (ကော်မရှင်မှ ခွင့်ပြုခဲ့သည့် စာအမှတ်၊ ရက်စွဲများဖော်ပြပေးရန်)',
                'group' => '0',
                'tag_name' => 'balance_construction_list_attach',
            ], [
                'name' => 'Letter for commencement date of commercial operation',
                'nameMM' => 'စီးပွားဖြစ်စတင်သောနေ့အဖြစ် သတ်မှတ်ကြောင်းခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'commencement_date_attach',
            ], [
                'name' => 'Letter for extension of construction period',
                'nameMM' => 'လုပ်ငန်းတည်ဆောက်ရေးကာလတိုးမြှင့်ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'construction_extension_attach',
            ], [
                'name' => 'Updated Quarterly Report (Form 10)',
                'nameMM' => 'နောက်ဆုံးတင်ပြခဲ့သည့် သုံးလပတ်လုပ်ငန်းဆောင်ရွက်မှုအစီရင်ခံစာ (ပုံစံ-၁၀)',
                'group' => '0',
                'tag_name' => 'updated_quarterly_report_attach',
            ], [
                'name' => 'Temporary Suspension letter of Investment project (if applicable)',
                'nameMM' => 'လုပ်ငန်းယာယီရပ်ဆိုင်းထားရှိမှု အထောက်အထား (ရှိပါက)',
                'group' => '0',
                'tag_name' => 'temporary_suspension_attach',
            ], [
                'name' => 'List of employment (as per proposal)',
                'nameMM' => 'အဆိုပြုချက်ပါ ပြည်တွင်း/ပြည်ပဝန်ထမ်းစာရင်း',
                'group' => '0',
                'tag_name' => 'employment_list_attach',
            ], [
                'name' => 'Increased list of employment approved by MIC',
                'nameMM' => 'တိုးမြှင့်/ လျှော့ချ ခွင့်ပြုထားသည် ဝန်ထမ်းအင်အားစာရင်း',
                'group' => '0',
                'tag_name' => 'increased_employment_list_attach',
            ], [
                'name' => 'Appointed List of employment',
                'nameMM' => 'ခန့်ထားပြီး ပြည်တွင်း/ပြည်ပဝန်ထမ်းစာရင်း',
                'group' => '0',
                'tag_name' => 'appointed_employment_list_attach',
            ], [
                'name' => 'Land Lease Agreement',
                'nameMM' => 'မြေငှားရမ်းမှုသဘောတူစာချုပ်',
                'group' => '1',
                'tag_name' => 'land_lease_agreement_attach',
            ], [
                'name' => 'Product Sharing Contract (PSC)',
                'nameMM' => 'ထုတ်လုပ်မှုအပေါ် ခွဲဝေခံစားရေးစာချုပ်',
                'group' => '1',
                'tag_name' => 'product_sharing_contract_attach',
            ], [
                'name' => 'Joint Venture Agreement (JV)',
                'nameMM' => 'ဖက်စပ်သဘောတူစာချုပ်',
                'group' => '1',
                'tag_name' => 'joint_venture_agreement_attach',
            ], [
                'name' => 'Joint Operation Agreement (JOA)',
                'nameMM' => 'ဖက်စပ်လုပ်ငန်းဆောင်ရွက်မှု သဘောတူညီချက်စာချုပ်',
                'group' => '1',
                'tag_name' => 'joint_operation_agreement_attach',
            ], [
                'name' => 'Build,
                 Operate and Transfer Agreement (BOT)',
                'nameMM' => 'တည်ဆောက်၊ လုပ်ဆောင်၊ လွှဲပြောင်းခြင်းဆိုင်ရာ သဘောတူစာချုပ်',
                'group' => '1',
                'tag_name' => 'transfer_agreement_attach',
            ], [
                'name' => 'Company Extract',
                'nameMM' => 'ကုမ္ပဏီ အချက်အလက် အကျဉ်းချုပ်',
                'group' => '0',
                'tag_name' => 'company_extract_attach',
            ], [
                'name' => 'Commission Approve Letter',
                'nameMM' => 'ကော်မရှင်ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'commission_approve_attach',
            ], [
                'name' => 'Company Registration Attachment',
                'nameMM' => 'ကုမ္ပဏီမှတ်ပုံတင်လက်မှတ်',
                'group' => '0',
                'tag_name' => 'company_registration_attach',
            ], [
                'name' => 'Amendment of Service (if applicable)',
                'nameMM' => 'ပြင်ဆင်ဝန်ဆောင်မှုအမျိုးအစား (ရှိပါက)',
                'group' => '0',
                'tag_name' => 'amend_service_list_attach',
            ], [
                'name' => 'Investor (NRC/Passport) Copy',
                'nameMM' => 'ရင်းနှီးမြှုပ်နှံသူ၏(မှတ်ပုံတင်/နိုင်ငံကူးလက်မှတ်)မိတ္တူ',
                'group' => '0',
                'tag_name' => 'investor_passport_copy',
            ], [
                'name' => 'Clarification of No Commercial Commencement Permit',
                'nameMM' => 'စီးပွားဖြစ်စတင်ခဲ့သည့် ခွင့်ပြုစာမရှိကြောင်း ရှင်းလင်းစာ',
                'group' => '0',
                'tag_name' => 'clarification_no_commencement_attach',
            ], [
                'name' => 'Capital Increase/Decrease Letter',
                'nameMM' => 'မတည်ငွေရင်း တိုးမြှင့်/လျှော့ချခဲ့သည့် ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'capital_increase_decrease_attach',
            ], [
                'name' => 'If there is a loan, a letter of permission to borrow a loan',
                'nameMM' => 'ချေးငွေရှိပါက ချေးငွေ ချေးယူခွင့် ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'loan_permission_attach',
            ], [
                'name' => 'Letter of permission if reinvested',
                'nameMM' => 'ပြန်လည်ရင်းနှီးမြှုပ်နှံခဲ့ပါက ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'reinvest_permission_attach',
            ], [
                'name' => 'Letter of permission if transferred foreign currency',
                'nameMM' => 'ဘဏ္ဍာငွေလွှဲပြောင်းခဲ့ပါက ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'transferred_foreign_currency_permission_attach',
            ], [
                'name' => 'Land area increased/reduced, commission approval letter',
                'nameMM' => 'မြေနေရာ တိုးမြှင့်/လျှော့ချထားပါက ကော်မရှင်ခွင့်ပြုစာ',
                'group' => '0',
                'tag_name' => 'land_increase_decrease_approve_attach',
            ], [
                'name' => 'Last Amend Business Type Attachment',
                'nameMM' => 'နောက်ဆုံးပြင်ဆင်ထားသည့် လုပ်ငန်းအမျိုးအစား ပူးတွဲပါဖိုင်',
                'group' => '0',
                'tag_name' => 'last_amend_business_type_attach',
            ],
        ];

        DB::transaction(
            fn () => collect($profile_attach_descriptions)
                ->each(fn ($item) => ProfileAttachDescription::create($item))
        );
    }
}
