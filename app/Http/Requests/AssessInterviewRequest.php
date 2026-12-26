<?php

namespace App\Http\Requests;

use App\Models\InterviewAssessment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssessInterviewRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $interview = $this->route('interviewAssessment');

        return $interview instanceof InterviewAssessment
            && ($this->user()?->can('assess', $interview) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'outcome' => ['required', Rule::in(['passed', 'failed', 'deferred'])],
            'assessment_notes' => ['required', 'string', 'max:5000'],
            'recommendation' => ['required', 'string', 'max:5000'],
        ];
    }
}
