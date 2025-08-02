<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Client;
use App\Models\Contact;

class CreateClient extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => ['unique' => Rule::unique(Contact::class)],
            'document' => ['unique' => Rule::unique(Client::class)]
        ];
    }

    public function attributes(){
        return [
            'email' => 'correo electrónico',
            'document' => 'número de documento'
        ];
    }
}
