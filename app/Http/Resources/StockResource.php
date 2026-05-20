<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class StockResource extends JsonResource
{
    /**
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id'             => $this->id,
            'stock_no'       => $this->stock_no,
            'stock_no_label' => $this->formatted_stock_no, // e.g. STOCK-00001
            'item_code'      => $this->item_code,
            'item_name'      => $this->item_name,
            'quantity'       => $this->quantity,
            'location'       => $this->location,
            'in_stock_date'  => $this->in_stock_date ? $this->in_stock_date->format('Y-m-d') : null,
            'status'         => $this->status,
            'created_at'     => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'store' => $this->whenLoaded('store', function () {
                return [
                    'id'          => $this->store->id,
                    'store_name'  => $this->store->store_name,
                    'branch_code' => $this->store->branch_code,
                ];
            }),
            'created_by' => $this->whenLoaded('user', function () {
                return [
                    'id'   => $this->user->id,
                    'name' => $this->user->name,
                ];
            }),
        ];
    }
}
