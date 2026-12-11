<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public function mount(): void
    {
        Gate::authorize('manage-users');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function changeRole(int $id, string $role): void
    {
        Gate::authorize('manage-users');
        abort_unless(array_key_exists($role, User::ROLES), 422);

        $user = User::findOrFail($id);

        if ($user->is(auth()->user())) {
            session()->flash('error', "You can't change your own role.");
            return;
        }

        $user->forceFill(['role' => $role])->save();
        session()->flash('status', "{$user->name} is now " . User::ROLES[$role] . '.');
    }

    public function delete(int $id): void
    {
        Gate::authorize('manage-users');

        $user = User::findOrFail($id);

        if ($user->is(auth()->user())) {
            session()->flash('error', "You can't delete your own account here.");
            return;
        }

        $user->delete();
        session()->flash('status', 'User deleted.');
    }

    public function render()
    {
        $users = User::query()
            ->withCount('assignedTickets')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%");
                });
            })
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.users.index', [
            'users' => $users,
            'roles' => User::ROLES,
        ]);
    }
}