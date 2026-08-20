<?php

namespace App\Repositories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;

interface InvoiceRepositoryInterface
{
    /**
     * @return Collection<int, Invoice>
     */
    public function all(): Collection;

    public function findOrFail(int $id): Invoice;

    public function save(Invoice $invoice): Invoice;
}
