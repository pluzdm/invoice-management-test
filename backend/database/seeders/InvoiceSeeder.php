<?php

namespace Database\Seeders;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $invoices = [
            [
                'number' => 'DEMO-001',
                'supplier_name' => 'Northstar Office Supplies',
                'supplier_tax_id' => 'PL1234567890',
                'net_amount' => '1200.00',
                'vat_amount' => '276.00',
                'gross_amount' => '1476.00',
                'currency' => 'PLN',
                'status' => InvoiceStatus::Pending,
                'issue_date' => '2026-08-01',
                'due_date' => '2026-08-15',
            ],
            [
                'number' => 'DEMO-002',
                'supplier_name' => 'Baltic Logistics',
                'supplier_tax_id' => 'PL0987654321',
                'net_amount' => '850.00',
                'vat_amount' => '195.50',
                'gross_amount' => '1045.50',
                'currency' => 'EUR',
                'status' => InvoiceStatus::Approved,
                'issue_date' => '2026-08-05',
                'due_date' => '2026-08-19',
            ],
            [
                'number' => 'DEMO-003',
                'supplier_name' => 'Greenfield Consulting',
                'supplier_tax_id' => 'PL1122334455',
                'net_amount' => '640.00',
                'vat_amount' => '147.20',
                'gross_amount' => '787.20',
                'currency' => 'USD',
                'status' => InvoiceStatus::Rejected,
                'issue_date' => '2026-08-10',
                'due_date' => '2026-08-24',
            ],
        ];

        foreach ($invoices as $invoice) {
            Invoice::query()->updateOrCreate(
                ['number' => $invoice['number']],
                $invoice,
            );
        }
    }
}
