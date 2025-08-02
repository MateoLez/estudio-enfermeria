<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;


class CreateUser extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => ['unique' => Rule::unique(User::class)],
            'document' => ['unique' => Rule::unique(User::class)]
        ];
    }

    public function attributes(){
        return [
            'email' => 'correo electrónico',
            'document' => 'número de documento'
        ];
    }
}
