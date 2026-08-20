<?php

namespace App\Actions;

use App\DTOs\UpdateInvoiceData;
use App\Enums\InvoiceStatus;
use App\Exceptions\InvoiceNotEditableException;
use App\Models\Invoice;
use App\Repositories\InvoiceRepositoryInterface;
use Brick\Math\BigDecimal;
use Illuminate\Validation\ValidationException;

final readonly class UpdateInvoiceAction
{
    public function __construct(
        private InvoiceRepositoryInterface $invoices,
    ) {}

    /**
     * @throws InvoiceNotEditableException
     * @throws ValidationException
     */
    public function execute(int $id, UpdateInvoiceData $data): Invoice
    {
        $invoice = $this->invoices->findOrFail($id);

        if ($invoice->status !== InvoiceStatus::Pending) {
            throw new InvoiceNotEditableException;
        }

        if ($invoice->issue_date->isAfter($data->dueDate)) {
            throw ValidationException::withMessages([
                'due_date' => ['The due date must be on or after the issue date.'],
            ]);
        }

        $invoice->fill([
            'net_amount' => $data->netAmount,
            'vat_amount' => $data->vatAmount,
            'gross_amount' => (string) BigDecimal::of($data->netAmount)->plus($data->vatAmount),
            'due_date' => $data->dueDate,
        ]);

        return $this->invoices->save($invoice);
    }
}
