<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CustomersExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(
        private ?string $from = null,
        private ?string $to = null,
    ) {}

    public function query()
    {
        return Customer::query()
            ->withCount(['interactions', 'tickets'])
            ->when($this->from, fn ($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn ($q) => $q->whereDate('created_at', '<=', $this->to))
            ->orderBy('name');
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'ID Number', 'Phone', 'Address', 'Interactions', 'Tickets', 'Created'];
    }

    public function map($customer): array
    {
        return [
            $customer->id,
            $customer->name,
            $customer->email,
            $customer->id_number,
            $customer->phone,
            $customer->address,
            $customer->interactions_count,
            $customer->tickets_count,
            $customer->created_at->format('Y-m-d H:i'),
        ];
    }
}