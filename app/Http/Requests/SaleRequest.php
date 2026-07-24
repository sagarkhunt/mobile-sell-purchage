<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'purchase_id'      => 'nullable|exists:purchases,id',
            'customer_name'    => 'required|string|max:255',
            'customer_mobile'  => 'required|string|max:15',
            'mobile_model'     => 'required|string|max:255',
            'sell_price'       => 'required|numeric|min:0',
            'purchase_price'   => 'nullable|numeric|min:0',
            'profit_loss'      => 'nullable|numeric',
            'imei_no'          => 'nullable|string|max:255',
            'invoice_bill_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

            // Exchange details validation
            'exchange_model'     => 'nullable|string|max:255',
            'exchange_imei'      => 'nullable|string|max:255',
            'exchange_price'     => 'nullable|numeric|min:0',
            'exchange_condition' => 'nullable|string',
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_name.required'   => 'Customer name is required.',
            'customer_mobile.required' => 'Customer mobile number is required.',
            'mobile_model.required'    => 'Mobile model is required.',
            'sell_price.required'      => 'Selling price is required.',
            'sell_price.numeric'       => 'Selling price must be a valid number.',
            'sell_price.min'           => 'Selling price cannot be negative.',
            'exchange_price.numeric'   => 'Exchange price must be a valid number.',
            'exchange_price.min'       => 'Exchange price cannot be negative.',
            'purchase_id.exists'       => 'The selected purchase does not exist.',
        ];
    }
}
