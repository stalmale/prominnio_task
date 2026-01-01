<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
   public function rules()
{
    return [
        'product_name'       => 'required|string|max:255',
        'description'        => 'nullable|string',
        'details'            => 'nullable|string',
        'image'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'brands'             => 'required|array|min:1',
        'brands.*.name'      => 'required|string',
        'brands.*.price'     => 'required|numeric',
        'brands.*.image'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ];
}

    }
