<?php

namespace App\Exceptions;

use RuntimeException;

final class InvoiceNotEditableException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('Only pending invoices can be updated.');
    }
}
