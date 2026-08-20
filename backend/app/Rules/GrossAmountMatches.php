<?php

namespace App\Rules;

use Brick\Math\BigDecimal;
use Brick\Math\Exception\MathException;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

final class GrossAmountMatches implements DataAwareRule, ValidationRule
{
    /**
     * @var array<string, mixed>
     */
    private array $data = [];

    /**
     * @param  array<string, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $netAmount = $this->data['net_amount'] ?? null;
        $vatAmount = $this->data['vat_amount'] ?? null;

        if (! is_numeric($netAmount) || ! is_numeric($vatAmount) || ! is_numeric($value)) {
            return;
        }

        try {
            $expectedGrossAmount = BigDecimal::of((string) $netAmount)
                ->plus((string) $vatAmount);

            if (! $expectedGrossAmount->isEqualTo((string) $value)) {
                $fail('The gross amount must equal the net amount plus the VAT amount.');
            }
        } catch (MathException) {
            // The numeric validation rules report malformed values.
        }
    }
}
