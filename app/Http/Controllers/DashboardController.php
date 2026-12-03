<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\DailyCheck;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // DASHBOARD USER
        if ($user->role === 'user') {
            $tickets = $user->reportedTickets();

            $stats = [
                'total' => (clone $tickets)->count(),
                'open' => (clone $tickets)->where('status', 'open')->count(),
                'in_progress' => (clone $tickets)->where('status', 'in_progress')->count(),
                'resolved' => (clone $tickets)->where('status', 'resolved')->count(),
            ];

            $recentTickets = (clone $tickets)
                ->with('handler')
                ->latest()
                ->take(5)
                ->get();
        }

        // DASHBOARD IT, ADMIN, SUPERVISOR
        else {
            $tickets = Ticket::query();

            $stats = [
                'total' => (clone $tickets)->count(),
                'open' => (clone $tickets)->where('status', 'open')->count(),
                'in_progress' => (clone $tickets)->where('status', 'in_progress')->count(),
                'resolved' => (clone $tickets)->where('status', 'resolved')->count(),
                'my_handled' => (clone $tickets)->where('handled_by', $user->id)->count(),
                'users' => User::where('role', 'user')->count(),
                'it' => User::where('role', 'it')->count(),
            ];

            $recentTickets = (clone $tickets)
                ->with(['reporter', 'handler'])
                ->latest()
                ->take(5)
                ->get();

            // MONITORING DAILY CHECK HARI INI
            $today = now()->toDateString();

            $activeAgents = Agent::where('is_active', true)->count();

            $todayChecks = DailyCheck::query()
                ->whereDate('check_date', $today)
                ->whereHas('agent', function ($query) {
                    $query->where('is_active', true);
                });

            $checked = (clone $todayChecks)->count();

            $monitoring = [
                'total_agents' => $activeAgents,
                'checked' => $checked,
                'ok' => (clone $todayChecks)->where('status', 'ok')->count(),
                'problem' => (clone $todayChecks)->where('status', 'problem')->count(),
                'unchecked' => max(0, $activeAgents - $checked),
            ];

            // DAFTAR AGEN BERMASALAH
            $problemAgents = (clone $todayChecks)
                ->where('status', 'problem')
                ->with(['agent', 'examiner'])
                ->get();
        }

        return view('dashboard', compact(
            'stats',
            'recentTickets',
            'monitoring',
            'problemAgents'
        ));
    }
}
