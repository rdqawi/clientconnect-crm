<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <flux:heading size="xl">Customers</flux:heading>
        @can('manage-customers')
            <flux:button variant="primary" icon="plus" wire:click="create">Add customer</flux:button>
        @endcan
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
                {{ $editingId ? 'Edit customer' : 'New customer' }}
            </flux:heading>

            <flux:input wire:model="name" label="Name" />
            <flux:input wire:model="email" type="email" label="Email" />

            @if (! $editingId || auth()->user()->can('view-sensitive-data'))
                <flux:input wire:model="id_number" label="ID number" />
            @endif

            <flux:input wire:model="phone" label="Phone number" />

            <div class="md:col-span-2">
                <flux:textarea wire:model="address" label="Address" rows="2" />
            </div>
            <div class="md:col-span-2">
                <flux:textarea wire:model="notes" label="Notes (optional)" rows="2" />
            </div>

            <div class="flex gap-2 md:col-span-2">
                <flux:button type="submit" variant="primary">
                    {{ $editingId ? 'Update customer' : 'Save customer' }}
                </flux:button>
                <flux:button type="button" wire:click="cancel">Cancel</flux:button>
            </div>
        </form>
    @endif

    {{-- Search --}}
    <flux:input
        wire:model.live.debounce.300ms="search"
        icon="magnifying-glass"
        placeholder="Search customers"
    />

    {{-- Customer table --}}
    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-xs uppercase text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">ID number</th>
                    <th class="px-4 py-3">Phone</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($customers as $customer)
                    <tr wire:key="customer-{{ $customer->id }}">
                        <td class="px-4 py-3 font-medium">{{ $customer->name }}</td>
                        <td class="px-4 py-3">{{ $customer->email }}</td>
                        <td class="px-4 py-3 font-mono">
                            @can('view-sensitive-data')
                                {{ $customer->id_number }}
                            @else
                                {{ \Illuminate\Support\Str::mask($customer->id_number, '*', 0, -4) }}
                            @endcan
                        </td>
                        <td class="px-4 py-3">{{ $customer->phone }}</td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" :href="route('interactions.index', ['customer' => $customer->id])" wire:navigate>History</flux:button>
                                @can('manage-customers')
                                    <flux:button size="sm" wire:click="edit({{ $customer->id }})">Edit</flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        wire:click="delete({{ $customer->id }})"
                                        wire:confirm="Delete {{ $customer->name }}? This cannot be undone."
                                    >Delete</flux:button>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-neutral-500">
                            {{ $search ? 'No customers match your search.' : 'No customers yet.' }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $customers->links() }}
</div>