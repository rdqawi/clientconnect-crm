<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <flux:heading size="xl">Interactions</flux:heading>
        <flux:button variant="primary" icon="plus" wire:click="create">Log interaction</flux:button>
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
                {{ $editingId ? 'Edit interaction' : 'Log new interaction' }}
            </flux:heading>

            <flux:select wire:model="customer_id" label="Customer" placeholder="Choose a customer...">
                @foreach ($customers as $c)
                    <flux:select.option value="{{ $c->id }}">{{ $c->name }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="type" label="Type">
                @foreach ($types as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="interacted_at" type="datetime-local" label="Date and time" />
            <flux:input wire:model="follow_up_date" type="date" label="Follow-up date (optional)" />

            <div class="md:col-span-2">
                <flux:textarea wire:model="notes" label="Notes" rows="3" />
            </div>

            <div class="flex gap-2 md:col-span-2">
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? 'Update interaction' : 'Save interaction' }}
                </flux:button>
                <flux:button type="button" wire:click="cancel">Cancel</flux:button>
            </div>
        </form>
    @endif

    {{-- Filters --}}
    <div class="grid gap-4 md:grid-cols-2">
        <flux:select wire:model.live="customer" label="Filter by customer">
            <flux:select.option value="">All customers</flux:select.option>
            @foreach ($customers as $c)
                <flux:select.option value="{{ $c->id }}">{{ $c->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model.live="filterType" label="Filter by type">
            <flux:select.option value="">All types</flux:select.option>
            @foreach ($types as $value => $label)
                <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    {{-- Interaction table --}}
    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-xs uppercase text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">
                <tr>
                    <th class="px-4 py-3">Date and time</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Notes</th>
                    <th class="px-4 py-3">Follow-up</th>
                    <th class="px-4 py-3">Logged by</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($interactions as $interaction)
                    <tr wire:key="interaction-{{ $interaction->id }}">
                        <td class="whitespace-nowrap px-4 py-3">{{ $interaction->interacted_at->format('d M Y, h:i A') }}</td>
                        <td class="px-4 py-3 font-medium">{{ $interaction->customer->name }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-neutral-100 px-2 py-1 text-xs dark:bg-neutral-700">
                                {{ $types[$interaction->type] ?? $interaction->type }}
                            </span>
                        </td>
                        <td class="max-w-xs truncate px-4 py-3" title="{{ $interaction->notes }}">{{ $interaction->notes ?: '—' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            @if (! $interaction->follow_up_date)
                                —
                            @elseif ($interaction->follow_up_done)
                                <span class="text-green-600 dark:text-green-400">Done</span>
                            @else
                                <span class="{{ $interaction->follow_up_date->isPast() && ! $interaction->follow_up_date->isToday() ? 'text-red-600 dark:text-red-400' : '' }}">
                                    {{ $interaction->follow_up_date->format('d M Y') }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $interaction->user?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                @can('manage-interactions')
                                    @if ($interaction->follow_up_date && ! $interaction->follow_up_done)
                                        <flux:button size="sm" wire:click="markFollowUpDone({{ $interaction->id }})">Mark done</flux:button>
                                    @endif
                                    <flux:button size="sm" wire:click="edit({{ $interaction->id }})">Edit</flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="delete({{ $interaction->id }})"
                                        wire:confirm="Delete this interaction?"
                                    >Delete</flux:button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-neutral-500">
                            No interactions found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $interactions->links() }}
</div>