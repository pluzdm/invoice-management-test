<?php

namespace App\Http\Requests;

use App\DTOs\UpdateInvoiceData;
use App\Rules\GrossAmountMatches;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

final class UpdateInvoiceRequest extends FormRequest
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
            'net_amount' => ['required', 'numeric', 'gt:0'],
            'vat_amount' => ['required', 'numeric', 'gte:0'],
            'gross_amount' => ['required', 'numeric', 'gte:0', new GrossAmountMatches],
            'due_date' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function toDto(): UpdateInvoiceData
    {
        $data = $this->validated();

        return new UpdateInvoiceData(
            netAmount: (string) $data['net_amount'],
            vatAmount: (string) $data['vat_amount'],
            dueDate: $data['due_date'],
        );
    }
}
