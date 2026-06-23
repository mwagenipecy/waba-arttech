<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePhotographerRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', Rule::in(['male', 'female'])],
            'dob' => ['required', 'date', 'before:today'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:photographer_registrations,email'],
            'address' => ['nullable', 'string', 'max:500'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'has_id' => ['nullable', Rule::in(['0', '1'])],
            'id_number' => ['required_if:has_id,1', 'nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:20'],
            'camera' => ['nullable', 'string', 'max:255'],
            'professional_status' => ['required', Rule::in(['professional', 'part-time', 'amateur'])],
            'specialties' => ['required', 'array', 'min:1'],
            'specialties.*' => [Rule::in(array_keys(\App\Models\PhotographerRegistration::SPECIALTY_LABELS))],
            'social_links' => ['nullable', 'string', 'max:500'],
            'prior_exhibition' => ['nullable', Rule::in(['0', '1'])],
            'prior_details' => ['required_if:prior_exhibition,1', 'nullable', 'string', 'max:1000'],
            'motivation' => ['required', 'string', 'min:20', 'max:5000'],
            'photos' => ['required', 'array', 'size:6'],
            'photos.*' => ['required', 'image', 'mimes:jpeg,jpg,png', 'max:5120'],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'photos.size' => 'Please upload exactly 6 photographs.',
            'photos.*.max' => 'Each photograph must be 5MB or smaller.',
            'consent.accepted' => 'You must confirm your information is accurate.',
            'email.unique' => 'This email has already been used for a registration.',
        ];
    }
}
