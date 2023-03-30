<?php

namespace App\Http\Controllers\Proposal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttachmentController extends Controller
{
    public function index()
    {
        return view('proposal.attachment-tab');
    }

    public function store() {}
}
