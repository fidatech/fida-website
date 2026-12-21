<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email:rfc', 'max:190', 'required_without:phone'],
            'phone' => ['nullable', 'string', 'min:7', 'max:30', 'required_without:email'],
            'company' => ['nullable', 'string', 'max:190'],
            'project_type' => ['required', Rule::in(['erp', 'accounting', 'mobile', 'website', 'saas', 'tender', 'training', 'company-profile', 'other'])],
            'budget' => ['nullable', Rule::in(['under-1000', '1000-3000', '3000-10000', '10000-plus', 'not-sure'])],
            'message' => ['required', 'string', 'min:20', 'max:3000'],
            'locale' => ['nullable', Rule::in(array_keys(config('website.locales', [])))],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'interest_slug' => ['nullable', 'string', 'max:190', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:150'],
            // Honeypot: hidden from people, so anything in it means a bot. Checked in the controller.
            'website' => ['nullable', 'string', 'max:2048'],
            // Milliseconds the form was open, filled in by the page script.
            'form_elapsed' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
