<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Accounting;

use App\Models\Supplier;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class AccountStatementFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'party_type' => ['nullable', 'in:supplier,admin'],
            'supplier_id' => [
                'nullable',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === null || $value === '' || $value === 'all') {
                        return;
                    }

                    if (! ctype_digit((string) $value) || ! Supplier::query()->whereKey((int) $value)->exists()) {
                        $fail('المورد المختار غير صالح.');
                    }
                },
            ],
            'admin_id' => ['nullable', 'integer', 'exists:admins,id'],
            'currency' => ['nullable', 'in:both,EGP,EUR'],
            'status' => ['nullable', 'in:all,due,partial,paid'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }
}
