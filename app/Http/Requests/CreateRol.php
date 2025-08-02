<?php

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateRol extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['unique' => Rule::unique(Role::class)]
        ];
    }

    public function attributes(){
        return [
            'name' => 'nombre del rol'
        ];
    }
}
