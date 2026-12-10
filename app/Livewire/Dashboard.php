<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\Interaction;
use App\Models\Ticket;
use Livewire\Component;

class Dashboard extends Component
{
    private const ACTIVE_STATUSES = ['open', 'in_progress'];

    public function render()
    {
        // Stat cards
        $pendingFollowUps = Interaction::query()
            ->whereNotNull('follow_up_date')
            ->where('follow_up_done', false);

        $stats = [
            'customers' => Customer::count(),
            'activeTickets' => Ticket::whereIn('status', self::ACTIVE_STATUSES)->count(),
            'highPriority' => Ticket::whereIn('status', self::ACTIVE_STATUSES)->where('priority', 'high')->count(),
            'pendingFollowUps' => (clone $pendingFollowUps)->count(),
            'overdueFollowUps' => (clone $pendingFollowUps)->whereDate('follow_up_date', '<', today())->count(),
        ];

        // Chart 1: tickets by status
        $statusCounts = Ticket::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = [
            'type' => 'doughnut',
            'data' => [
                'labels' => array_values(Ticket::STATUSES),
                'datasets' => [[
                    'data' => collect(Ticket::STATUSES)->keys()->map(fn ($key) => (int) ($statusCounts[$key] ?? 0))->all(),
                    'backgroundColor' => ['#3b82f6', '#f59e0b', '#22c55e', '#a3a3a3'],
                ]],
            ],
            'options' => [
                'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['color' => '#a3a3a3']]],
            ],
        ];

        // Chart 2: interactions per day, last 14 days
        $start = today()->subDays(13);

        $perDay = Interaction::query()
            ->where('interacted_at', '>=', $start)
            ->selectRaw('DATE(interacted_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $days = collect(range(0, 13))->map(fn ($i) => $start->copy()->addDays($i));

        $interactionChart = [
            'type' => 'bar',
            'data' => [
                'labels' => $days->map(fn ($d) => $d->format('d M'))->all(),
                'datasets' => [[
                    'label' => 'Interactions',
                    'data' => $days->map(fn ($d) => (int) ($perDay[$d->format('Y-m-d')] ?? 0))->all(),
                    'backgroundColor' => '#6366f1',
                    'borderRadius' => 4,
                ]],
            ],
            'options' => [
                'plugins' => ['legend' => ['display' => false]],
                'scales' => [
                    'x' => ['ticks' => ['color' => '#a3a3a3']],
                    'y' => ['beginAtZero' => true, 'ticks' => ['color' => '#a3a3a3', 'precision' => 0]],
                ],
            ],
        ];

        // Lists
        $recentInteractions = Interaction::with(['customer', 'user'])
            ->latest('interacted_at')
            ->limit(5)
            ->get();

        $upcomingFollowUps = Interaction::with('customer')
            ->whereNotNull('follow_up_date')
            ->where('follow_up_done', false)
            ->orderBy('follow_up_date')
            ->limit(5)
            ->get();

        $activeTickets = Ticket::with(['customer', 'assignee'])
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
            ->latest()
            ->limit(5)
            ->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'statusChart' => $statusChart,
            'interactionChart' => $interactionChart,
            'recentInteractions' => $recentInteractions,
            'upcomingFollowUps' => $upcomingFollowUps,
            'activeTickets' => $activeTickets,
            'types' => Interaction::TYPES,
            'statuses' => Ticket::STATUSES,
            'priorities' => Ticket::PRIORITIES,
        ]);
    }
}