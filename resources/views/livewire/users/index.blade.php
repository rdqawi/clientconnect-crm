<div class="flex flex-col gap-6">
    <div>
        <flux:heading size="xl">Users</flux:heading>
        <flux:text class="mt-1">Manage staff accounts and their roles.</flux:text>
    </div>

    @if (session('status'))
        <div class="rounded-lg bg-green-100 px-4 py-2 text-sm text-green-800 dark:bg-green-900/40 dark:text-green-200">
            {{ session('status') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-800 dark:bg-red-900/40 dark:text-red-200">
            {{ session('error') }}
        </div>
    @endif

    {{-- Role guide --}}
    <div class="grid gap-3 text-sm md:grid-cols-3">
        <div class="rounded-lg border border-neutral-200 p-3 dark:border-neutral-700"><strong>Admin:</strong> full access, user management, sensitive data and reports.</div>
        <div class="rounded-lg border border-neutral-200 p-3 dark:border-neutral-700"><strong>User:</strong> manages customers and interactions, can create tickets.</div>
        <div class="rounded-lg border border-neutral-200 p-3 dark:border-neutral-700"><strong>Support:</strong> manages tickets, view-only for customers and interactions.</div>
    </div>

    <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search by name or email" />

    <div class="overflow-x-auto rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-xs uppercase text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Role</th>
                    <th class="px-4 py-3 text-center">Assigned tickets</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">
                @forelse ($users as $user)
                    @php $isMe = $user->is(auth()->user()); @endphp
                    <tr wire:key="user-{{ $user->id }}">
                        <td class="px-4 py-3 font-medium">
                            {{ $user->name }}
                            @if ($isMe) <span class="text-xs text-neutral-500">(you)</span> @endif
                        </td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">
                            <select
                                wire:change="changeRole({{ $user->id }}, $event.target.value)"
                                @disabled($isMe)
                                class="rounded-lg border border-neutral-300 bg-white px-2 py-1 text-sm disabled:opacity-50 dark:border-neutral-600 dark:bg-neutral-800"
                            >
                                @foreach ($roles as $value => $label)
                                    <option value="{{ $value }}" @selected($user->role === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-4 py-3 text-center">{{ $user->assigned_tickets_count }}</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right">
                            @unless ($isMe)
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    wire:click="delete({{ $user->id }})"
                                    wire:confirm="Delete {{ $user->name }}? Their assigned tickets will become unassigned."
                                >Delete</flux:button>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-neutral-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
</div>