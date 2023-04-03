<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;

class RawController extends Controller
{
    use Submit;

    public function __construct()
    {
        $this->desc_tag_names = [
            'raw_list_attach',
            'balance_raw_list_attach',
            'updated_raw_list_attach',
        ];
    }

    public function index()
    {
        return view('proposal.raw-tab');
    }

    public function save()
    {
    }
}
