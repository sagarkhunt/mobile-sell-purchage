<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequest extends FormRequest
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
            'customer_name' => 'required|string|max:255',
            // 'customer_mobile' => 'required|string|max:15',
            // 'address' => 'required|string',
            'mobile_model' => 'required|string|max:255',
            'purchase_price' => 'required|numeric|min:0',
            'imei_no' => 'nullable|string|max:255',
            'id_proof_front' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'id_proof_back' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // 'invoice_bill_photo' => ($this->isMethod('put') || $this->isMethod('patch')) ? 'nullable|image|mimes:jpeg,png,jpg|max:2048' : 'required|image|mimes:jpeg,png,jpg|max:2048',
            'live_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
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
            'customer_name.required' => 'Customer name is required.',
            // 'customer_mobile.required' => 'Customer mobile number is required.',
            // 'address.required' => 'Customer address is required.',
            'mobile_model.required' => 'Mobile model is required.',
            'purchase_price.required' => 'Purchase price is required.',
            'purchase_price.numeric' => 'Purchase price must be a valid number.',
            'purchase_price.min' => 'Purchase price cannot be negative.',
            // 'invoice_bill_photo.required' => 'Invoice bill photo is required.',
            // 'invoice_bill_photo.image' => 'Invoice bill photo must be an image.',
            // 'invoice_bill_photo.mimes' => 'Invoice bill photo must be a JPEG, PNG, or JPG file.',
            // 'invoice_bill_photo.max' => 'Invoice bill photo size cannot exceed 2MB.',
        ];
    }
}
