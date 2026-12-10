<div class="flex flex-col gap-6">
    <div>
        <flux:heading size="xl">Dashboard</flux:heading>
        <flux:text class="mt-1">Welcome back, {{ auth()->user()->name }}. Here's what's happening.</flux:text>
    </div>

    {{-- Stat cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('customers.index') }}" wire:navigate class="rounded-xl border border-neutral-200 p-5 transition hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
            <flux:text>Total customers</flux:text>
            <div class="mt-2 text-3xl font-semibold">{{ $stats['customers'] }}</div>
        </a>

        <a href="{{ route('tickets.index') }}" wire:navigate class="rounded-xl border border-neutral-200 p-5 transition hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
            <flux:text>Active tickets</flux:text>
            <div class="mt-2 text-3xl font-semibold">{{ $stats['activeTickets'] }}</div>
            <div class="mt-1 text-xs text-neutral-500">Open or in progress</div>
        </a>

        <a href="{{ route('interactions.index') }}" wire:navigate class="rounded-xl border border-neutral-200 p-5 transition hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
            <flux:text>Pending follow-ups</flux:text>
            <div class="mt-2 text-3xl font-semibold">{{ $stats['pendingFollowUps'] }}</div>
            <div class="mt-1 text-xs {{ $stats['overdueFollowUps'] ? 'text-red-600 dark:text-red-400' : 'text-neutral-500' }}">
                {{ $stats['overdueFollowUps'] }} overdue
            </div>
        </a>

        <a href="{{ route('tickets.index', ['priority' => 'high']) }}" wire:navigate class="rounded-xl border border-neutral-200 p-5 transition hover:bg-neutral-50 dark:border-neutral-700 dark:hover:bg-neutral-800">
            <flux:text>High-priority tickets</flux:text>
            <div class="mt-2 text-3xl font-semibold {{ $stats['highPriority'] ? 'text-red-600 dark:text-red-400' : '' }}">{{ $stats['highPriority'] }}</div>
            <div class="mt-1 text-xs text-neutral-500">Still active</div>
        </a>
    </div>

    {{-- Charts --}}
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
            <flux:heading size="lg">Tickets by status</flux:heading>
            <div class="mx-auto mt-4 max-w-64" wire:ignore>
                <canvas data-chart="{{ json_encode($statusChart) }}"></canvas>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 p-5 lg:col-span-2 dark:border-neutral-700">
            <flux:heading size="lg">Interactions, last 14 days</flux:heading>
            <div class="mt-4" wire:ignore>
                <canvas data-chart="{{ json_encode($interactionChart) }}"></canvas>
            </div>
        </div>
    </div>

    {{-- Lists --}}
    <div class="grid gap-4 lg:grid-cols-3">
        {{-- Recent interactions --}}
        <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">Recent interactions</flux:heading>
                <flux:link :href="route('interactions.index')" wire:navigate class="text-sm">View all</flux:link>
            </div>
            <ul class="mt-4 divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($recentInteractions as $interaction)
                    <li class="py-3 text-sm">
                        <div class="flex justify-between gap-2">
                            <span class="font-medium">{{ $interaction->customer->name }}</span>
                            <span class="whitespace-nowrap text-neutral-500">{{ $interaction->interacted_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-neutral-500">
                            {{ $types[$interaction->type] ?? $interaction->type }}
                            @if ($interaction->user) · by {{ $interaction->user->name }} @endif
                        </div>
                    </li>
                @empty
                    <li class="py-3 text-sm text-neutral-500">No interactions yet.</li>
                @endforelse
            </ul>
        </div>

        {{-- Upcoming follow-ups --}}
        <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">Pending follow-ups</flux:heading>
                <flux:link :href="route('interactions.index')" wire:navigate class="text-sm">View all</flux:link>
            </div>
            <ul class="mt-4 divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($upcomingFollowUps as $followUp)
                    @php $overdue = $followUp->follow_up_date->isPast() && ! $followUp->follow_up_date->isToday(); @endphp
                    <li class="py-3 text-sm">
                        <div class="flex justify-between gap-2">
                            <span class="font-medium">{{ $followUp->customer->name }}</span>
                            <span class="whitespace-nowrap {{ $overdue ? 'text-red-600 dark:text-red-400' : 'text-neutral-500' }}">
                                {{ $followUp->follow_up_date->format('d M Y') }}{{ $overdue ? ' (overdue)' : '' }}
                            </span>
                        </div>
                        <div class="truncate text-neutral-500">{{ $followUp->notes ?: 'No notes' }}</div>
                    </li>
                @empty
                    <li class="py-3 text-sm text-neutral-500">No pending follow-ups.</li>
                @endforelse
            </ul>
        </div>

        {{-- Active tickets --}}
        <div class="rounded-xl border border-neutral-200 p-5 dark:border-neutral-700">
            <div class="flex items-center justify-between">
                <flux:heading size="lg">Active tickets</flux:heading>
                <flux:link :href="route('tickets.index')" wire:navigate class="text-sm">View all</flux:link>
            </div>
            <ul class="mt-4 divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($activeTickets as $ticket)
                    <li class="py-3 text-sm">
                        <div class="flex justify-between gap-2">
                            <span class="truncate font-medium">#{{ $ticket->id }} {{ $ticket->title }}</span>
                            <span class="whitespace-nowrap {{ $ticket->priority === 'high' ? 'text-red-600 dark:text-red-400' : 'text-neutral-500' }}">
                                {{ $priorities[$ticket->priority] ?? $ticket->priority }}
                            </span>
                        </div>
                        <div class="text-neutral-500">
                            {{ $ticket->customer->name }} · {{ $statuses[$ticket->status] ?? $ticket->status }}
                            · {{ $ticket->assignee?->name ?? 'Unassigned' }}
                        </div>
                    </li>
                @empty
                    <li class="py-3 text-sm text-neutral-500">No active tickets.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>