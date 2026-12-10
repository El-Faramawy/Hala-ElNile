<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin\Accounting;

use Illuminate\Foundation\Http\FormRequest;

class AccountStatementFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'party_type' => ['nullable', 'in:supplier,admin'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'admin_id' => ['nullable', 'integer', 'exists:admins,id'],
            'currency' => ['nullable', 'in:both,EGP,EUR'],
            'status' => ['nullable', 'in:all,due,paid,revenue'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ];
    }
}
