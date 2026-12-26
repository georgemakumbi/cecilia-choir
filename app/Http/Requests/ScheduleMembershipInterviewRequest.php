<?php

namespace App\Http\Requests;

use App\Models\MembershipApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ScheduleMembershipInterviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $application = $this->route('membershipApplication');

        return $application instanceof MembershipApplication
            && ($this->user()?->can('scheduleInterview', $application) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'scheduled_at' => ['required', 'date', 'after:now'],
            'venue' => ['nullable', 'string', 'max:255'],
            'reschedule_from_id' => ['nullable', 'integer', Rule::exists('interview_assessments', 'id')],
        ];
    }
}
