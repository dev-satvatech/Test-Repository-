<?php

namespace App\Http\Requests;

use App\Models\ContactInquiry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactInquiryRequest extends FormRequest
{
    /**
     * Anyone may submit the public contact form.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Trim and normalise input before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => is_string($this->email) ? mb_strtolower(trim($this->email)) : $this->email,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:190'],
            'company' => ['nullable', 'string', 'max:150'],
            'project_type' => ['required', 'string', Rule::in(array_keys(ContactInquiry::PROJECT_TYPES))],
            'budget_range' => ['required', 'string', Rule::in(array_keys(ContactInquiry::BUDGET_RANGES))],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            // Honeypot: real visitors never see or fill this field.
            'website' => ['prohibited'],
        ];
    }

    /**
     * Friendly validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Please tell us your name.',
            'email.required' => 'We need your email address to reply.',
            'email.email' => 'Please enter a valid email address.',
            'project_type.required' => 'Choose the type of project.',
            'project_type.in' => 'Choose one of the listed project types.',
            'budget_range.required' => 'Choose an approximate budget.',
            'budget_range.in' => 'Choose one of the listed budget ranges.',
            'message.required' => 'Tell us a little about your project.',
            'message.min' => 'Please add a few more details (at least :min characters).',
            'website.prohibited' => 'Your submission could not be processed.',
        ];
    }

    /**
     * Friendly attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'name',
            'email' => 'email address',
            'company' => 'company name',
            'project_type' => 'project type',
            'budget_range' => 'budget range',
        ];
    }

    /**
     * Send non-JS visitors back to the contact section on failure.
     */
    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }
}
