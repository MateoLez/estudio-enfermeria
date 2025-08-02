<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Provider;

class CreateProvider extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'document' => ['unique' => Rule::unique(Provider::class)]
        ];
    }

    public function attributes(){
        return [
            'document' => 'número de documento'
        ];
    }
}
