<?php

namespace App\Livewire\Customers;

use App\Models\Customer;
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($this->editingId)],
            'id_number' => ['required', 'string', 'max:50', Rule::unique('customers', 'id_number')->ignore($this->editingId)],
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
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $customer = Customer::findOrFail($id);

        $this->resetValidation();
        $this->editingId = $customer->id;
        $this->name = $customer->name;
        $this->email = $customer->email;
        $this->id_number = $customer->id_number;
        $this->phone = $customer->phone;
        $this->address = $customer->address;
        $this->notes = $customer->notes ?? '';
        $this->showForm = true;
    }

    public function save(): void
    {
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
        $customers = Customer::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('email', 'like', "%{$this->search}%")
                      ->orWhere('id_number', 'like', "%{$this->search}%")
                      ->orWhere('phone', 'like', "%{$this->search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.customers.index', compact('customers'));
    }
}