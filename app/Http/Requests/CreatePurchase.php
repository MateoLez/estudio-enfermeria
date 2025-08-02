<?php

namespace App\Http\Requests;

use App\Models\Purchase;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePurchase extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'lot' => ['nullable','unique' => Rule::unique(Purchase::class)]
        ];
    }

    public function attributes(){
        return [
            'lot' => 'Lote'
        ];
    }
}
