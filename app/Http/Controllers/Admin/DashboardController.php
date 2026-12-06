<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'projectCount' => Project::count(),
            'featuredCount' => Project::where('is_featured', true)->count(),
            'skillCount' => Skill::count(),
            'totalMessages' => ContactMessage::count(),
            'unreadCount' => ContactMessage::whereNull('read_at')->count(),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}