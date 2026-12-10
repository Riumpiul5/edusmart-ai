<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'siswa'  => User::where('role', 'siswa')->count(),
            'guru'   => User::where('role', 'guru')->count(),
            'kelas'  => SchoolClass::count(),
            'mapel'  => Subject::count(),
            'materi' => Material::count(),
            'quiz'   => Quiz::count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentActivity = ActivityLog::with('user')->latest('created_at')->take(8)->get();

        // Data Grafik (7 hari terakhir)
        $activityChart = ActivityLog::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as count')
        )
        ->where('created_at', '>=', now()->subDays(7))
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $chartLabels[] = now()->subDays($i)->translatedFormat('d M');
            $chartData[] = $activityChart->firstWhere('date', $date)->count ?? 0;
        }

        return view('admin.dashboard', compact(
            'stats', 'recentUsers', 'recentActivity', 'chartLabels', 'chartData'
        ));
    }
}