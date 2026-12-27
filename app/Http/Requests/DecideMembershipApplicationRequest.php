<?php

namespace App\Http\Requests;

use App\Models\MembershipApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DecideMembershipApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $application = $this->route('membershipApplication');

        return $application instanceof MembershipApplication
            && ($this->user()?->can('decide', $application) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'reason' => ['nullable', 'string', 'max:5000', 'required_if:decision,rejected'],
            'voice_section' => ['nullable', Rule::in(['Soprano', 'Alto', 'Tenor', 'Bass', 'Not sure'])],
        ];
    }
}
