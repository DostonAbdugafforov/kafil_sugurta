<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order')->orderBy('id')->get();

        return view('team', compact('members'));
    }
}