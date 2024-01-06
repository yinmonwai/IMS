<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Proposal\Traits\HandleUploads;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    use HandleUploads;

    public function __construct()
    {
        $this->validateUploads();
    }
}
