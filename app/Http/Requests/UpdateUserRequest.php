<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('admin');
    }

    public function rules(): array
    {
        return [
            'name'     => ['required','string','max:120'],
            'email'    => [
                'required','email','max:150',
                Rule::unique('users','email')->ignore($this->route('user')->id),
            ],
            'password' => ['nullable','string','min:6'],
            'role'     => ['required','in:admin,gerente,empleado'],
        ];
    }
}
