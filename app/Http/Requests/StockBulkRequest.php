<?php
namespace App\Http\Requests;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
class StockBulkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'rows'                   => 'required|array|min:1',
            'rows.*.item_code'       => 'required|string|max:100',
            'rows.*.item_name'       => 'required|string|max:255',
            'rows.*.quantity'        => 'required|integer|min:1',
            'rows.*.location'        => 'nullable|string|max:255',
            'rows.*.store_id'        => 'required|integer|exists:stores,id',
            'rows.*.in_stock_date'   => 'required|date|date_format:Y-m-d',
        ];
    }
    public function messages(): array
    {
        return [
            'rows.required'                 => 'At least one stock row is required.',
            'rows.*.item_code.required'     => 'Item code is required for every row.',
            'rows.*.item_name.required'     => 'Item name is required for every row.',
            'rows.*.quantity.required'      => 'Quantity is required for every row.',
            'rows.*.quantity.integer'       => 'Quantity must be a number.',
            'rows.*.store_id.required'      => 'Store is required for every row.',
            'rows.*.store_id.exists'        => 'One or more selected stores are invalid.',
            'rows.*.in_stock_date.required' => 'In-stock date is required for every row.',
        ];
    }
}
