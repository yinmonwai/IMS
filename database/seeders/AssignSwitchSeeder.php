<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Profile;
use App\Models\ProfileRemark;
use App\Models\ProfileRemarkHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssignSwitchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $companyNames = [
            'Gold Marcati (Myanmar) Optics Manufacture Co.,Ltd', //10
            'Kido Yangon Co., Ltd.', //199
            'ASIA LINK (MYANMAR) FASHION COMPANY LIMITED', //83
            'North Shore Group Company Limited', //250
            'Guotai Fuhua Garment(Myanmar)Co.,Ltd', //201
            'Ba An Myanmar Limited', //194
            'Bondsin Metal (Myanmar) Company Limited', //212
            'CERES ENTERPRISE LIMITED', //257
            'G & F (Myanmar) Garment Co., Ltd.', //133
            'General Textile (Myanmar) Apparel Co.,Ltd', //114
            'HENGDA (MYANMAR) APPAREL CO.LTD.', //214
            'MAGWAY HYBRID POWER COMPANY LIMITED', //279
            'DONGYI(MYANMAR) COMPANY LIMITED', //73
            'SD POWER GENERATION COMPANY LIMITED', //158
            'BELINK (MYANMAR) TECHNOLOGY CO.,LTD', //61
            'MEGA ONE GARMENT CO.,LTD', //200
            'Oaktree Enterprises(Myanmar)Co.,Ltd', //219
            'Burst Transmission Co.,LTD', //123
            'DA HUA (MYANMAR)COMPANY LTD', //237
            'FMIDecaux Company Limited', //100
            'Myanmar Smelting and Refining', //252
            'Mountain Top Global Limited', //290
            'MYANMAR DONGTAI GARMENTS COMPANY LIMITED', //270
        ];

        $admin_usernames = [
            'mic_ad_labour_znh', //2
            'mic_so_labour_lkk', //4
            'mic_dso_labour_hhw', //5
            'mic_dso_labour_atd', //26
            'mic_dso_labour_wp', //25
            'mic_dd_labour_hhs', //3
        ];

        $dd_labour_id = 3;
        $profile_ids = [10,199,83,250,201,194,212,257,133,114,214,279,73,158,61,200,219,123,237,100,252,290,270];
        $admin_ids = [2,26,5,2,4,26,5,2,26,4,5,2,2,26,4,4,2,2,26,2,26,4,25];

        $submissionData = array_combine($profile_ids, $admin_ids);

        // $profile_id_models = [
        //     ProfileRemark::class,
        //     ProfileRemarkHistory::class,
        // ];

        foreach ($submissionData as $profileId => $adminId) {
            Profile::where('id', $profileId)->update(['assign_id' => $adminId]);
        }

        // foreach ($profile_id_models as $model) {
        //     foreach ($submissionData as $profileId => $adminId) {
        //         $model::where('profile_id', $profileId)->update(['submitted_by' => $adminId]);
        //     }
        // }

        Profile::where('assign_id', '!=', null)->where('assignby_id', null)->update(['assignby_id' => $dd_labour_id]);
    }
}
