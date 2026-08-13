<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
// use PharIo\Manifest\Email;

class StorecontactRequest extends FormRequest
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
        // dd('request');
        return [
            'phone'        => 'string|max:20',
            'whatsapp'     => 'string|max:20',
            'email'        => 'email',
            'address'      => 'string|max:500',
            'working_hours' => 'string',
            'ladias_hours' => 'string',
        ];
    }
}
