<?php

namespace App\Http\Requests;

use App\DTOs\CreateInvoiceData;
use App\Rules\GrossAmountMatches;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class CreateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:255', 'unique:invoices,number'],
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_tax_id' => ['required', 'string', 'max:255'],
            'net_amount' => ['required', 'numeric', 'gt:0'],
            'vat_amount' => ['required', 'numeric', 'gte:0'],
            'gross_amount' => ['required', 'numeric', 'gte:0', new GrossAmountMatches],
            'currency' => ['required', 'string', 'size:3', 'uppercase'],
            'issue_date' => ['required', 'date_format:Y-m-d'],
            'due_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:issue_date'],
        ];
    }

    public function toDto(): CreateInvoiceData
    {
        $data = $this->validated();

        return new CreateInvoiceData(
            number: $data['number'],
            supplierName: $data['supplier_name'],
            supplierTaxId: $data['supplier_tax_id'],
            netAmount: (string) $data['net_amount'],
            vatAmount: (string) $data['vat_amount'],
            currency: $data['currency'],
            issueDate: $data['issue_date'],
            dueDate: $data['due_date'],
        );
    }
}
