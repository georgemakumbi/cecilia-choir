<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMembershipApplicationRequest extends FormRequest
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
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'gender' => ['nullable', Rule::in(['female', 'male', 'prefer_not_to_say'])],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'residential_address' => ['required', 'string', 'max:2000'],
            'voice_section' => ['required', Rule::in(['Soprano', 'Alto', 'Tenor', 'Bass', 'Not sure'])],
            'previous_choir_experience' => ['nullable', 'string', 'max:5000'],
            'musical_skills' => ['nullable', 'string', 'max:5000'],
            'reason_for_joining' => ['required', 'string', 'max:5000'],
            'privacy_consent' => ['accepted'],
        ];
    }
}
