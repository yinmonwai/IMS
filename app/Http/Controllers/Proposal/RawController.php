<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;

class RawController extends Controller
{
    use Submit;

    public function index()
    {
        return view('proposal.raw-tab');
    }

    public function save()
    {
    }
}
