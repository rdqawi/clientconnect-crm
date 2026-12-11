<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    public bool $showForm = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $id_number = '';
    public string $phone = '';
    public string $address = '';
    public string $notes = '';

    protected function rules(): array
    {
        // Non-admins can enter an ID number for a new customer,
        // but can't view or change it afterwards.
        $idNumberRules = $this->editingId && Gate::denies('view-sensitive-data')
            ? ['exclude']
            : ['required', 'string', 'max:50', Rule::unique('customers', 'id_number')->ignore($this->editingId)];

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($this->editingId)],
            'id_number' => $idNumberRules,
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function create(): void
    {
        Gate::authorize('manage-customers');

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        Gate::authorize('manage-customers');

        $customer = Customer::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $customer->id;
        $this->name = $customer->name;
        $this->email = $customer->email;
        $this->id_number = Gate::allows('view-sensitive-data') ? $customer->id_number : '';
        $this->phone = $customer->phone;
        $this->address = $customer->address;
        $this->notes = $customer->notes ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-customers');

        $data = $this->validate();

        if ($this->editingId) {
            Customer::findOrFail($this->editingId)->update($data);
            session()->flash('status', 'Customer updated.');
        } else {
            Customer::create($data);
            session()->flash('status', 'Customer added.');
        }

        $this->resetForm();
    }

    public function delete(int $id): void
    {
        Gate::authorize('manage-customers');

        Customer::findOrFail($id)->delete();
        session()->flash('status', 'Customer deleted.');
    }

    public function cancel(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['showForm', 'editingId', 'name', 'email', 'id_number', 'phone', 'address', 'notes']);
        $this->resetValidation();
    }

    public function render()
    {
        $canSeeSensitive = Gate::allows('view-sensitive-data');

        $customers = Customer::query()
            ->when($this->search, function ($query) use ($canSeeSensitive) {
                $query->where(function ($q) use ($canSeeSensitive) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('phone', 'like', "%{$this->search}%")
                      ->when($canSeeSensitive, fn ($q) => $q->orWhere('id_number', 'like', "%{$this->search}%"));
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.customers.index', compact('customers'));
    }
}