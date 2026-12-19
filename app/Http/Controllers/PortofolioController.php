<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

class PortofolioController extends Controller
{
    public function index()
    {
        return view('portofolio', [
            'profile'      => Profile::first(),
            'skills'       => Skill::orderBy('category')->get()->groupBy('category'),
            'projects'     => Project::with('skills')->orderByDesc('is_featured')->get(),
            'experiences'  => Experience::orderByDesc('start_date')->get(),
            'certificates' => Certificate::orderByDesc('issued_date')->get(),
        ]);
    }
}