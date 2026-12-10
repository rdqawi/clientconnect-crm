<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div>
        <flux:heading size="xl">Reports</flux:heading>
        <flux:text class="mt-1">Choose a report and filters, check the preview, then download it as CSV or PDF.</flux:text>
    </div>

    {{-- Report options --}}
    <div class="grid gap-4 rounded-xl border border-neutral-200 p-6 md:grid-cols-2 dark:border-neutral-700">
        <div class="md:col-span-2">
            <flux:select wire:model.live="type" label="Report type">
                <flux:select.option value="tickets">Tickets</flux:select.option>
                <flux:select.option value="customers">Customers</flux:select.option>
            </flux:select>
        </div>

        <flux:input wire:model.live="from" type="date" label="From (created date)" />
        <flux:input wire:model.live="to" type="date" label="To (created date)" />

        @if ($type === 'tickets')
            <flux:select wire:model.live="status" label="Status">
                <flux:select.option value="">All statuses</flux:select.option>
                @foreach ($statuses as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model.live="priority" label="Priority">
                <flux:select.option value="">All priorities</flux:select.option>
                @foreach ($priorities as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        @endif

        <div class="flex flex-wrap gap-2 md:col-span-2">
            <flux:button variant="primary" icon="arrow-down-tray" wire:click="downloadCsv">Download CSV</flux:button>
            <flux:button variant="primary" icon="document-arrow-down" wire:click="downloadPdf">Download PDF</flux:button>
            <flux:button wire:click="resetFilters">Reset filters</flux:button>
        </div>
    </div>

    {{-- Preview --}}
    <div class="flex items-center justify-between">
        <flux:heading size="lg">Preview</flux:heading>
        <flux:text>
            {{ $total }} {{ $type === 'customers' ? 'customer(s)' : 'ticket(s)' }} match
            @if ($total > 10) · showing the first 10 @endif
        </flux:text>
    </div>

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-xs uppercase text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">
                @if ($type === 'customers')
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3 text-center">Interactions</th>
                        <th class="px-4 py-3 text-center">Tickets</th>
                        <th class="px-4 py-3">Created</th>
                    </tr>
                @else
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Priority</th>
                        <th class="px-4 py-3">Assigned to</th>
                        <th class="px-4 py-3">Created</th>
                    </tr>
                @endif
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($preview as $row)
                    @if ($type === 'customers')
                        <tr wire:key="c-{{ $row->id }}">
                            <td class="px-4 py-3 font-medium">{{ $row->name }}</td>
                            <td class="px-4 py-3">{{ $row->email }}</td>
                            <td class="px-4 py-3">{{ $row->phone }}</td>
                            <td class="px-4 py-3 text-center">{{ $row->interactions_count }}</td>
                            <td class="px-4 py-3 text-center">{{ $row->tickets_count }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $row->created_at->format('d M Y') }}</td>
                        </tr>
                    @else
                        <tr wire:key="t-{{ $row->id }}">
                            <td class="px-4 py-3 text-neutral-500">{{ $row->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $row->title }}</td>
                            <td class="px-4 py-3">{{ $row->customer->name }}</td>
                            <td class="px-4 py-3">{{ $statuses[$row->status] ?? $row->status }}</td>
                            <td class="px-4 py-3">{{ $priorities[$row->priority] ?? $row->priority }}</td>
                            <td class="px-4 py-3">{{ $row->assignee?->name ?? 'Unassigned' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $row->created_at->format('d M Y') }}</td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-neutral-500">
                            Nothing matches these filters.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>