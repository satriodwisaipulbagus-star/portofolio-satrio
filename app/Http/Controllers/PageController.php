<?php

namespace App\Http\Controllers;

use App\Models\Award;
use App\Models\Certificate;
use App\Models\Memory;
use App\Models\Project;
use App\Models\Skill;

class PageController extends Controller
{
    /**
     * Beranda: proyek unggulan, skills per kategori, dan jumlahnya.
     */
    public function home()
    {
        return view('home', [
            'featuredProjects' => Project::where('is_featured', true)
                ->orderBy('sort_order')
                ->get(),
            'skillGroups' => Skill::orderBy('sort_order')
                ->get()
                ->groupBy('category'),
            'projectCount' => Project::count(),
            'skillCount' => Skill::count(),
            'education' => config('portfolio.education', []),
            'experience' => config('portfolio.experience', []),
            'certificates' => Certificate::orderBy('sort_order')->orderBy('id')->get(),
            'awards' => Award::orderBy('sort_order')->orderBy('id')->get(),
            'memories' => Memory::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    /**
     * Halaman semua proyek.
     */
    public function projects()
    {
        return view('projects', [
            'projects' => Project::orderBy('sort_order')->get(),
        ]);
    }
}