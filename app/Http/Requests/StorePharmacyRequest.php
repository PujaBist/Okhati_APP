<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePharmacyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pharmacy_name' => ['required'],
            'owner_name' => ['required'],
            'phone' => ['required'],
            'address' => ['required'],

            'drug_license_number' => ['required'],
            'pharmacist_registration_number' => ['required'],
            'pan_vat_number' => ['required'],

            'pharmacy_type' => ['required', Rule::in(['retail','wholesale','hospital'])],

            'documents' => ['required'],
        ];
    }
}