<?php

namespace App\Traits;

use App\Models\ApplicationHead;
use Carbon\Carbon;
use Illuminate\Http\Request;

trait AppHeadTrait
{
    /**
     * @param  Request  $request
     * @return $this|false|string
     */
    public function referenceIdGenerate()
    {
        $referenceId = ApplicationHead::select('ReferenceID')
            ->where('FirstApplyDate', '=', Carbon::now()->format('Y-m-d'))
            ->latest()->first();

        if ($referenceId == null) {
            $rId = str_replace('-', '', Carbon::now()->format('Y-m-d')).'0001';
            $rId = substr($rId, 2);
        } else {
            $rId = $referenceId->ReferenceID + 1;
        }

        return $rId;
    }

    public function permitTypeGenerate($permitType, $profile)
    {
        $permitType_id = 1;
        if ($permitType->isMIC == 1 && $permitType->isStateRegion == 1) {
            $permitType_id = $profile->formOfInvestment == 1 || $profile->formOfInvestment == 2 ? 1 : $profile->formOfInvestment;
        }

        return $permitType_id;
    }
}
