<?php

namespace App\DTOs;

final readonly class CreateInvoiceData
{
    public function __construct(
        public string $number,
        public string $supplierName,
        public string $supplierTaxId,
        public string $netAmount,
        public string $vatAmount,
        public string $currency,
        public string $issueDate,
        public string $dueDate,
    ) {}
}
