<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class Fresh extends Seeder
{
    protected $whitelist = [
        'admin_sections',
        'admins',
        'app_type_checklists',
        'application_types',
        'approve_letter_nos',
        'attach_descriptions',
        'business_activities',
        'business_systems',
        'business_type_by_sectors',
        'business_zones',
        'categories',
        'company_statuses',
        'company_types',
        'countries',
        'currencies',
        'districts',
        'first_hs_code_gps',
        'form6_amend_status',
        'form_of_investments',
        'hs_codes',
        'investment_divisions',
        'item_types',
        'labour_types',
        'land_types',
        'loan_types',
        'm_i_c_information',
        'machine_types',
        'migrations',
        'mode_of_transports',
        'nationalities',
        'owner_types',
        'permit_endorsement_types',
        'positions',
        'profile_attach_descriptions',
        'ranks',
        'raw_types',
        'regions',
        'reregister_statuses',
        'sec_hs_code_gps',
        'sections',
        'sectors',
        'selected_checklists',
        'status',
        'stay_extensions',
        'subtownships',
        'townships',
        'typeof_businesses',
        'user_codes',
        'work_permit_durations',
        'zones',
    ];
    public function run()
    {

        Schema::disableForeignKeyConstraints();
        Log::critical("disabled foreign key check");
        collect(DB::select('show tables'))
            ->flatMap(fn ($v) => array_values(((array)$v)))
            ->filter(fn ($t) => !in_array($t, $this->whitelist))
            ->each(function ($t) {
                Log::critical("truncating " . $t);
                DB::table($t)->truncate();
                Log::critical("truncated " . $t);
            });
        Schema::enableForeignKeyConstraints();
        Log::critical("enabled foreign key check");
    }
}
