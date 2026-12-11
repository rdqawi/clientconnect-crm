<?php

namespace App\Livewire\Interactions;

use App\Models\Customer;
use App\Models\Interaction;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    // Filters (kept in the URL)
    #[Url]
    public string $customer = '';

    #[Url]
    public string $filterType = '';

    public bool $showForm = false;
    public ?int $editingId = null;

    // Form fields
    public string $customer_id = '';
    public string $type = 'call';
    public string $interacted_at = '';
    public string $notes = '';
    public string $follow_up_date = '';

    protected function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],
            'type' => ['required', Rule::in(array_keys(Interaction::TYPES))],
            'interacted_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'customer_id' => 'customer',
            'interacted_at' => 'date and time',
        ];
    }

    public function updatedCustomer(): void
    {
        $this->resetPage();
    }

    public function updatedFilterType(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        Gate::authorize('manage-interactions');

        $this->resetForm();
        $this->customer_id = $this->customer; // pre-select if filtered
        $this->interacted_at = now()->format('Y-m-d\TH:i');
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        Gate::authorize('manage-interactions');

        $interaction = Interaction::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $interaction->id;
        $this->customer_id = (string) $interaction->customer_id;
        $this->type = $interaction->type;
        $this->interacted_at = $interaction->interacted_at->format('Y-m-d\TH:i');
        $this->notes = $interaction->notes ?? '';
        $this->follow_up_date = $interaction->follow_up_date?->format('Y-m-d') ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-interactions');

        $data = $this->validate();
        $data['follow_up_date'] = $data['follow_up_date'] ?: null;

        if ($this->editingId) {
            Interaction::findOrFail($this->editingId)->update($data);
            session()->flash('status', 'Interaction updated.');
        } else {
            $data['user_id'] = auth()->id();
            Interaction::create($data);
            session()->flash('status', 'Interaction logged.');
        }

        $this->resetForm();
    }

    public function markFollowUpDone(int $id): void
    {
        Gate::authorize('manage-interactions');

        Interaction::findOrFail($id)->update(['follow_up_done' => true]);
        session()->flash('status', 'Follow-up marked as done.');
    }

    public function delete(int $id): void
    {
        Gate::authorize('manage-interactions');

        Interaction::findOrFail($id)->delete();
        session()->flash('status', 'Interaction deleted.');
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'customer_id', 'type', 'interacted_at', 'notes', 'follow_up_date']);
        $this->resetValidation();
    }

    public function render()
    {
        $interactions = Interaction::query()
            ->with(['customer', 'user'])
            ->when($this->customer, fn ($q) => $q->where('customer_id', $this->customer))
            ->when($this->filterType, fn ($q) => $q->where('type', $this->filterType))
            ->latest('interacted_at')
            ->paginate(10);

        return view('livewire.interactions.index', [
            'interactions' => $interactions,
            'customers' => Customer::orderBy('name')->get(['id', 'name']),
            'types' => Interaction::TYPES,
        ]);
    }
}