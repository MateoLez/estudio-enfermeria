<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContractsRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'number_contract' => 'string |min:1',
            'purpose_contract' => 'string |min:4 |required',
            'date_subscription_contract' => 'date |required',
            'date_expiration_contract' => 'date |required',
            'days_notice' => 'integer |required',
            'functional_area_service' => 'required |integer',
            'name_responsible_manager' => 'required |string',
            'value_contract' => 'required ',
            'contractor_party' => 'required',
            'contracting_party' => 'required',
            'description_contract',
            'policies_added' => 'required',
            'valid_signatory' => 'required',
        ];
    }
}
