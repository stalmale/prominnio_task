<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSellerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       return [
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:sellers,email',
            'mobile_no' => 'required|digits:10|unique:sellers,mobile_no',
            'country'   => 'required|string|max:100',
            'state'     => 'required|string|max:100',
            'skills'    => 'nullable|array',
            'skills.*'  => 'string',
            'password'  => 'required|min:8|confirmed',
        ];
    }
}
