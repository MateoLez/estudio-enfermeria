<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Product;

class CreateProduct extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'internal_id' => 'nullable',['unique' => Rule::unique(Product::class)]
        ];
    }

    public function attributes(){
        return [
            'internal_id' => 'ID interno'
        ];
    }
}
