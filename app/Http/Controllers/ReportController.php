<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Lead;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function userReport(Request $request)
    {
        $users = User::all();

        $query = Lead::query();

        // ================= FILTER USER =================
        if ($request->user_id) {
            $query->where('assigned_to', $request->user_id);
        }

        // ================= FILTER DATE RANGE =================
        if ($request->from_date && $request->to_date) {
            $query->whereBetween('created_at', [
                $request->from_date,
                $request->to_date
            ]);
        }

        $leads = $query->get();

        // ================= SUMMARY =================
        $summary = [
            'total' => $leads->count(),
            'pending' => $leads->where('status', 'pending')->count(),
            'converted' => $leads->where('status', 'converted')->count(),
        ];

        // ================= GRAPH (LAST 7 DAYS REAL DATA) =================
        $graphLabels = [];
        $graphData = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = Carbon::now()->subDays($i);

            $graphLabels[] = $date->format('d M');

            $graphData[] = Lead::whereDate('created_at', $date)
                ->when($request->user_id, function ($q) use ($request) {
                    $q->where('assigned_to', $request->user_id);
                })
                ->when($request->from_date && $request->to_date, function ($q) use ($request) {
                    $q->whereBetween('created_at', [
                        $request->from_date,
                        $request->to_date
                    ]);
                })
                ->count();
        }

        return view('reports.user-report', compact(
            'users',
            'leads',
            'summary',
            'graphLabels',
            'graphData'
        ));
    }
}