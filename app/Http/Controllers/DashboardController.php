<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;
use App\Models\FollowUp;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // =========================
        // ADMIN DASHBOARD
        // =========================
        if ($user->hasRole('admin')) {

            $totalLeads = Lead::count();
            $totalUsers = User::count();

            $pendingFollowups = FollowUp::whereRaw('LOWER(status) = ?', ['pending'])->count();

            $converted = Lead::whereRaw('LOWER(status) = ?', ['converted'])->count();

            return view('dashboard.admin', compact(
                'totalLeads',
                'totalUsers',
                'pendingFollowups',
                'converted'
            ));
        }

        // =========================
        // USER DASHBOARD
        // =========================

        $assignedLeads = Lead::where('assigned_to', $user->id)->count();

        $pendingFollowups = FollowUp::where('user_id', $user->id)
            ->whereRaw('LOWER(status) = ?', ['pending'])
            ->count();

        $converted = Lead::where('assigned_to', $user->id)
            ->whereRaw('LOWER(status) = ?', ['converted'])
            ->count();

        return view('dashboard.user', compact(
            'assignedLeads',
            'pendingFollowups',
            'converted'
        ));
    }
}