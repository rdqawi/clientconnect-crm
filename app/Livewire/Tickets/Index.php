<?php

namespace App\Livewire\Tickets;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Gate;

class Index extends Component
{
    use WithPagination;

    // Search and filters (kept in the URL)
    #[Url]
    public string $search = '';

    #[Url(as: 'status')]
    public string $filterStatus = '';

    #[Url(as: 'priority')]
    public string $filterPriority = '';

    #[Url(as: 'assignee')]
    public string $filterAssignee = '';

    public bool $showForm = false;
    public ?int $editingId = null;

    // Form fields
    public string $customer_id = '';
    public string $title = '';
    public string $description = '';
    public string $status = 'open';
    public string $priority = 'medium';
    public string $assigned_to = '';

    protected function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['required', Rule::in(array_keys(Ticket::PRIORITIES))],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'customer_id' => 'customer',
            'assigned_to' => 'assignee',
        ];
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'filterStatus', 'filterPriority', 'filterAssignee'])) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->reset(['search', 'filterStatus', 'filterPriority', 'filterAssignee']);
        $this->resetPage();
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $ticket = Ticket::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $ticket->id;
        $this->customer_id = (string) $ticket->customer_id;
        $this->title = $ticket->title;
        $this->description = $ticket->description;
        $this->status = $ticket->status;
        $this->priority = $ticket->priority;
        $this->assigned_to = (string) ($ticket->assigned_to ?? '');
        $this->showForm = true;
    }

    public function save(): void
    {
        if ($this->editingId) {
            Gate::authorize('manage-tickets');
        }

        $data = $this->validate();
        $data['assigned_to'] = $data['assigned_to'] ?: null;

        // Only admin/support can set status and assignee.
        if (Gate::denies('manage-tickets')) {
            $data['status'] = 'open';
            $data['assigned_to'] = null;
        }

        if ($this->editingId) {
            Ticket::findOrFail($this->editingId)->update($data);
            session()->flash('status', 'Ticket updated.');
        } else {
            $data['created_by'] = auth()->id();
            Ticket::create($data);
            session()->flash('status', 'Ticket created.');
        }

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Ticket::findOrFail($id)->delete();
        session()->flash('status', 'Ticket deleted.');
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'customer_id', 'title', 'description', 'status', 'priority', 'assigned_to']);
        $this->resetValidation();
    }

    public function render()
    {
        $tickets = Ticket::query()
            ->with(['customer', 'assignee'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', "%{$this->search}%")
                      ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$this->search}%"));
                });
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterPriority, fn ($q) => $q->where('priority', $this->filterPriority))
            ->when($this->filterAssignee === 'none', fn ($q) => $q->whereNull('assigned_to'))
            ->when($this->filterAssignee && $this->filterAssignee !== 'none', fn ($q) => $q->where('assigned_to', $this->filterAssignee))
            ->latest()
            ->paginate(10);

        return view('livewire.tickets.index', [
            'tickets' => $tickets,
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'statuses' => Ticket::STATUSES,
            'priorities' => Ticket::PRIORITIES,
        ]);
    }
}