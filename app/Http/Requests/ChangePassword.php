<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChangePassword extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'currentPassword' => 'current_password:web'
        ];
    }

    public function attributes(){
        return [
            'currentPassword' => 'contraseña actual'
        ];
    }
}
