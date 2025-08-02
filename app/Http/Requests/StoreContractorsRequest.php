<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContractorsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required|min:4',
            'type_document' => 'required',
            'document_number' => 'string|unique:contractors',
            'name_legal_representant' => 'required|min:4|string',
            'company_name' => 'required',
            'email' => 'email',
            'phone' => 'integer',
            'status' => 'required',
        ];
    }
}
