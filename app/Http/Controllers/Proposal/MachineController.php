<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index()
    {
        return view('proposal.machine-tab');
    }

    public function store() {}
}
