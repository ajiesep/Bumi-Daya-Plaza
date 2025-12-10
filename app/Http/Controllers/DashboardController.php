<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $tasksByMonth = Task::where('status', 4)
            ->select(
                DB::raw('EXTRACT(YEAR FROM updated_at) as year'),
                DB::raw('EXTRACT(MONTH FROM updated_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        // Project bermasalah
        $problematicProjects = Project::with('tasks')->get()->filter(function($project) {
            return $project->is_problematic;
        });

        // Semua project dengan statistik
        $projects = Project::with('tasks')->get();

        return view('dashboard', compact('tasksByMonth', 'problematicProjects', 'projects'));
    }
}
