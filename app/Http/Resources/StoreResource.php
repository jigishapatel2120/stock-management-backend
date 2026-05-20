<?php
namespace App\Http\Resources;
use Illuminate\Http\Resources\Json\JsonResource;
class StoreResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'          => $this->id,
            'store_name'  => $this->store_name,
            'branch_code' => $this->branch_code,
            'status'      => $this->status,
        ];
    }
}
