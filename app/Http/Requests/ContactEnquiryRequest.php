<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactEnquiryRequest extends FormRequest
{
    /** Enquiry categories accepted from the public form, keyed by stored value. */
    public const CATEGORIES = [
        'general' => 'General enquiry',
        'onboarding' => 'Getting started',
        'billing' => 'Billing',
        'technical' => 'Technical help',
        'complaint' => 'Complaint',
        'other' => 'Other',
    ];

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:180'],
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }
}
