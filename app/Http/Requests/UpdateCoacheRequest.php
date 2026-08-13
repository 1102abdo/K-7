<?php

namespace App\Http\Requests;

// use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCoacheRequest extends FormRequest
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
            'name'          =>   'string',
            'position'      =>   'string',
            'experience'    =>   'string',
            'headCoeach'    =>   'boolean',
            'biography'     =>   'string',
            'image'         =>   'mimes:jpg,png',
        ];
    }
}
