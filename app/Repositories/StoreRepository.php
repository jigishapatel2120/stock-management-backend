<?php
namespace App\Repositories;
use App\Models\Store;
class StoreRepository
{
    public function allActive(): \Illuminate\Database\Eloquent\Collection
    {
        return Store::active()->orderBy('store_name')->get();
    }
    public function findById(int $id): ?Store
    {
        return Store::find($id);
    }
}
