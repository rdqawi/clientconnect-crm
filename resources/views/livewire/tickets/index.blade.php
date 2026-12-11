@php
    $statusColors = [
        'open' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-200',
        'in_progress' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
        'resolved' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-200',
        'closed' => 'bg-neutral-200 text-neutral-700 dark:bg-neutral-700 dark:text-neutral-300',
    ];
    $priorityColors = [
        'low' => 'bg-neutral-100 text-neutral-700 dark:bg-neutral-700 dark:text-neutral-300',
        'medium' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-200',
        'high' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-200',
    ];
@endphp

<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <flux:heading size="xl">Tickets</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="create">New ticket</flux:button>
    </div>

    {{-- Success message --}}
    @if (session('status'))
        <div class="rounded-lg bg-green-100 px-4 py-2 text-sm text-green-800 dark:bg-green-900/40 dark:text-green-200">
            {{ session('status') }}
        </div>
    @endif

    {{-- Add / edit form --}}
    @if ($showForm)
        <form wire:submit="save" class="grid gap-4 rounded-xl border border-neutral-200 p-6 md:grid-cols-2 dark:border-neutral-700">
            <flux:heading size="lg" class="md:col-span-2">
                {{ $editingId ? 'Edit ticket' : 'New ticket' }}
            </flux:heading>

            <flux:select wire:model="customer_id" label="Customer" placeholder="Choose a customer...">
                @foreach ($customers as $c)
                    <flux:select.option value="{{ $c->id }}">{{ $c->name }}</flux:select.option>
                @endforeach
            </flux:select>

            {{-- Only admin and support can assign tickets --}}
            @can('manage-tickets')
                <flux:select wire:model="assigned_to" label="Assign to">
                    <flux:select.option value="">Unassigned</flux:select.option>
                    @foreach ($users as $u)
                        <flux:select.option value="{{ $u->id }}">{{ $u->name }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endcan

            <div class="md:col-span-2">
                <flux:input wire:model="title" label="Title" />
            </div>

            <div class="md:col-span-2">
                <flux:textarea wire:model="description" label="Description" rows="4" />
            </div>

            {{-- Only admin and support can change status --}}
            @can('manage-tickets')
                <flux:select wire:model="status" label="Status">
                    @foreach ($statuses as $value => $label)
                        <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endcan

            <flux:select wire:model="priority" label="Priority">
                @foreach ($priorities as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex gap-2 md:col-span-2">
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? 'Update ticket' : 'Create ticket' }}
                </flux:button>
                <flux:button type="button" wire:click="cancel">Cancel</flux:button>
            </div>
        </form>
    @endif

    {{-- Search and filters --}}
    <div class="grid gap-4 md:grid-cols-4">
        <div class="md:col-span-4">
            <flux:input
                wire:model.live.debounce.300ms="search"
                icon="magnifying-glass"
                placeholder="Search by ticket title or customer name"
            />
        </div>

        <flux:select wire:model.live="filterStatus" label="Status">
            <flux:select.option value="">All statuses</flux:select.option>
            @foreach ($statuses as $value => $label)
                <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="filterPriority" label="Priority">
            <flux:select.option value="">All priorities</flux:select.option>
            @foreach ($priorities as $value => $label)
                <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="filterAssignee" label="Assignee">
            <flux:select.option value="">Anyone</flux:select.option>
            <flux:select.option value="none">Unassigned</flux:select.option>
            @foreach ($users as $u)
                <flux:select.option value="{{ $u->id }}">{{ $u->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <div class="flex items-end">
            <flux:button wire:click="clearFilters" class="w-full">Clear filters</flux:button>
        </div>
    </div>

    {{-- Ticket table --}}
    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-xs uppercase text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Priority</th>
                    <th class="px-4 py-3">Assigned to</th>
                    <th class="px-4 py-3">Created</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($tickets as $ticket)
                    <tr wire:key="ticket-{{ $ticket->id }}">
                        <td class="px-4 py-3 text-neutral-500">{{ $ticket->id }}</td>
                        <td class="max-w-xs px-4 py-3">
                            <div class="font-medium">{{ $ticket->title }}</div>
                            <div class="truncate text-xs text-neutral-500" title="{{ $ticket->description }}">{{ $ticket->description }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $ticket->customer->name }}</td>
                        <td class="px-4 py-3">
                            <span class="whitespace-nowrap rounded-full px-2 py-1 text-xs font-medium {{ $statusColors[$ticket->status] ?? '' }}">
                                {{ $statuses[$ticket->status] ?? $ticket->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-medium {{ $priorityColors[$ticket->priority] ?? '' }}">
                                {{ $priorities[$ticket->priority] ?? $ticket->priority }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $ticket->assignee?->name ?? 'Unassigned' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $ticket->created_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                {{-- Only admin and support can edit or delete --}}
                                @can('manage-tickets')
                                    <flux:button size="sm" wire:click="edit({{ $ticket->id }})">Edit</flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="delete({{ $ticket->id }})"
                                        wire:confirm="Delete ticket #{{ $ticket->id }}?"
                                    >Delete</flux:button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-neutral-500">
                            No tickets found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $tickets->links() }}
</div>