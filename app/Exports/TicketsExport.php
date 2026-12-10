<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TicketsExport implements FromQuery, WithHeadings, WithMapping
{
    public function __construct(
        private ?string $from = null,
        private ?string $to = null,
        private ?string $status = null,
        private ?string $priority = null,
    ) {}

    public function query()
    {
        return Ticket::query()
            ->with(['customer', 'assignee'])
            ->when($this->from, fn ($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn ($q) => $q->whereDate('created_at', '<=', $this->to))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->when($this->priority, fn ($q) => $q->where('priority', $this->priority))
            ->latest();
    }

    public function headings(): array
    {
        return ['ID', 'Title', 'Customer', 'Status', 'Priority', 'Assigned To', 'Created'];
    }

    public function map($ticket): array
    {
        return [
            $ticket->id,
            $ticket->title,
            $ticket->customer->name,
            Ticket::STATUSES[$ticket->status] ?? $ticket->status,
            Ticket::PRIORITIES[$ticket->priority] ?? $ticket->priority,
            $ticket->assignee?->name ?? 'Unassigned',
            $ticket->created_at->format('Y-m-d H:i'),
        ];
    }
}