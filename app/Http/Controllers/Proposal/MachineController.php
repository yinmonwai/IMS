<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;

class MachineController extends Controller
{
    use Submit;

    public function index()
    {
        return view('proposal.machine-tab');
    }

    public function store()
    {
    }
}
