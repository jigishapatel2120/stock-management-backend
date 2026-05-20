<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
class StockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Protected by auth:api middleware at route level
    }
    public function rules(): array
    {
        return [
            'item_code'     => 'required|string|max:100',
            'item_name'     => 'required|string|max:255',
            'quantity'      => 'required|integer|min:1',
            'location'      => 'nullable|string|max:255',
            'store_id'      => 'required|integer|exists:stores,id',
            'in_stock_date' => 'required|date|date_format:Y-m-d',
            'status'        => 'sometimes|in:Pending,In-Stock',
        ];
    }
    public function messages(): array
    {
        return [
            'item_code.required'     => 'Item code is required.',
            'item_name.required'     => 'Item name is required.',
            'quantity.required'      => 'Quantity is required.',
            'quantity.integer'       => 'Quantity must be a whole number.',
            'quantity.min'           => 'Quantity must be at least 1.',
            'store_id.required'      => 'Please select a store.',
            'store_id.exists'        => 'Selected store does not exist.',
            'in_stock_date.required' => 'In-stock date is required.',
            'in_stock_date.date'     => 'Please provide a valid date.',
        ];
    }
}
