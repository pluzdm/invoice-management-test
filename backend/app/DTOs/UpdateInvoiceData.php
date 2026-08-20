<?php

namespace App\DTOs;

final readonly class UpdateInvoiceData
{
    public function __construct(
        public string $netAmount,
        public string $vatAmount,
        public string $dueDate,
    ) {}
}
