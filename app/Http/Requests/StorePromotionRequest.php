<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:2000'],
            'send_email' => ['sometimes', 'boolean'],
            'send_sms' => ['sometimes', 'boolean'],
            'recipients' => ['required', 'array', 'min:1'],
            'recipients.*' => ['integer', 'exists:photographer_registrations,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'recipients.required' => 'Select at least one photographer to notify.',
            'recipients.min' => 'Select at least one photographer to notify.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if (! $this->boolean('send_email') && ! $this->boolean('send_sms')) {
                $validator->errors()->add('channels', 'Choose at least one delivery channel (email or SMS).');
            }
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'send_email' => $this->boolean('send_email'),
            'send_sms' => $this->boolean('send_sms'),
        ]);
    }
}
