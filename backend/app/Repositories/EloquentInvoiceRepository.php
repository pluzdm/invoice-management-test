<?php

namespace App\Repositories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Collection;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    /**
     * @return Collection<int, Invoice>
     */
    public function all(): Collection
    {
        return Invoice::query()
            ->latest()
            ->get();
    }

    public function findOrFail(int $id): Invoice
    {
        return Invoice::query()->findOrFail($id);
    }

    public function save(Invoice $invoice): Invoice
    {
        $invoice->save();

        return $invoice;
    }
}
