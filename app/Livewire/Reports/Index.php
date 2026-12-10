<?php

namespace App\Livewire\Reports;

use App\Exports\CustomersExport;
use App\Exports\TicketsExport;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class Index extends Component
{
    public string $type = 'tickets';
    public string $from = '';
    public string $to = '';
    public string $status = '';
    public string $priority = '';

    protected function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['customers', 'tickets'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', Rule::in(array_keys(Ticket::STATUSES))],
            'priority' => ['nullable', Rule::in(array_keys(Ticket::PRIORITIES))],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['from' => 'start date', 'to' => 'end date'];
    }

    public function updatedType(): void
    {
        // Status and priority only apply to tickets
        $this->reset(['status', 'priority']);
    }

    public function resetFilters(): void
    {
        $this->reset(['from', 'to', 'status', 'priority']);
        $this->resetValidation();
    }

    private function export(): CustomersExport|TicketsExport
    {
        return $this->type === 'customers'
            ? new CustomersExport($this->from ?: null, $this->to ?: null)
            : new TicketsExport($this->from ?: null, $this->to ?: null, $this->status ?: null, $this->priority ?: null);
    }

    private function fileName(string $extension): string
    {
        return "{$this->type}-report-" . now()->format('Y-m-d-His') . ".{$extension}";
    }

    public function downloadCsv()
    {
        $this->validate();

        return Excel::download($this->export(), $this->fileName('csv'), ExcelFormat::CSV);
    }

    public function downloadPdf()
    {
        $this->validate();

        $pdf = Pdf::loadView("reports.{$this->type}-pdf", [
            'rows' => $this->export()->query()->get(),
            'from' => $this->from,
            'to' => $this->to,
            'status' => $this->status,
            'priority' => $this->priority,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            $this->fileName('pdf')
        );
    }

    public function render()
    {
        $query = $this->export()->query();

        return view('livewire.reports.index', [
            'total' => (clone $query)->count(),
            'preview' => $query->limit(10)->get(),
            'statuses' => Ticket::STATUSES,
            'priorities' => Ticket::PRIORITIES,
        ]);
    }
}