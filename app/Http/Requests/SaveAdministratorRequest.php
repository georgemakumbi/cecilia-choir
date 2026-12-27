<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveAdministratorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admins.manage') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $administrator = $this->route('administrator');
        $administratorId = $administrator instanceof User ? $administrator->id : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email:rfc',
                'max:255',
                Rule::unique('users', 'email')->ignore($administratorId),
            ],
            'role' => [
                'required',
                'string',
                Rule::exists('roles', 'name')->where('guard_name', 'web'),
            ],
            'is_active' => ['nullable', 'boolean'],
            'password' => [
                $administratorId ? 'nullable' : 'required',
                'string',
                'min:12',
                'confirmed',
            ],
        ];
    }
}
