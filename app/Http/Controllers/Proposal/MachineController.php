<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Proposal\Traits\Submit;

class MachineController extends Controller
{
    use Submit;

    public function __construct()
    {
        $this->desc_tag_names = [
            'machinery_list_attach',
            'balance_machinery_list_attach',
            'construction_list_attach',
            'balance_construction_list_attach',
            'updated_construction_list_attach',
            'updated_machinery_list_attach',
        ];
    }

    public function index()
    {
        return view('proposal.machine-tab');
    }

    public function save()
    {
    }
}
