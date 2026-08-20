<?php

namespace App\Actions;

use App\DTOs\CreateInvoiceData;
use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use App\Repositories\InvoiceRepositoryInterface;
use Brick\Math\BigDecimal;

final readonly class CreateInvoiceAction
{
    public function __construct(
        private InvoiceRepositoryInterface $invoices,
    ) {}

    public function execute(CreateInvoiceData $data): Invoice
    {
        $invoice = new Invoice([
            'number' => $data->number,
            'supplier_name' => $data->supplierName,
            'supplier_tax_id' => $data->supplierTaxId,
            'net_amount' => $data->netAmount,
            'vat_amount' => $data->vatAmount,
            'gross_amount' => (string) BigDecimal::of($data->netAmount)->plus($data->vatAmount),
            'currency' => $data->currency,
            'status' => InvoiceStatus::Pending,
            'issue_date' => $data->issueDate,
            'due_date' => $data->dueDate,
        ]);

        return $this->invoices->save($invoice);
    }
}
