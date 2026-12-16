<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('status_id') === '' || $this->input('status_id') === '0') {
            $this->merge(['status_id' => null]);
        }
    }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'status_id' => ['nullable', 'integer', 'exists:statuses,id'],
        ];
    }
}
