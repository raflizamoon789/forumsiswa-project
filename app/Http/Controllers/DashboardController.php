<?php

namespace App\Http\Controllers;

use App\Support\DashboardStats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $kpis = DashboardStats::adminKpis();

        return view('admin.dashboard', compact('kpis'));
    }

    public function adminCharts(): JsonResponse
    {
        return response()->json([
            'posts_per_day'        => DashboardStats::postsPerDay(30),
            'reports_by_reason'    => DashboardStats::reportsByReason(),
            'top_communities'      => DashboardStats::topCommunities(5),
            'users_by_role'        => DashboardStats::usersByRole(),
            'resolutions_per_week' => DashboardStats::resolutionsPerWeek(8),
        ]);
    }

    public function moderator(Request $request)
    {
        $kpis = DashboardStats::moderatorKpis($request->user());
        $oldestPending = DashboardStats::oldestPending(5);

        return view('moderator.dashboard', compact('kpis', 'oldestPending'));
    }

    public function moderatorCharts(): JsonResponse
    {
        return response()->json([
            'reports_by_status'    => DashboardStats::reportsByStatus(),
            'resolutions_per_week' => DashboardStats::resolutionsPerWeek(8),
        ]);
    }
}
