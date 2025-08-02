<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUser extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $userId = $this->route('user')->id;
        return [
            'email' => ['unique' => Rule::unique(User::class)->ignore($userId)],
        ];
    }

    public function attributes()
    {
        return [
            'email' => 'correo electrónico',
        ];
    }
}
