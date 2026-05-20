<?php
namespace App\Repositories;
use App\Models\StockEntry;
use Illuminate\Support\Facades\DB;
class StockRepository
{
    public function paginate(array $filters)
    {
        $page   = $filters['page']   ?? 1;
        $size   = $filters['size']   ?? 15;
        $sort   = $filters['sort']   ?? 'created_at';
        $order  = strtolower($filters['order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $search = $filters['search'] ?? '';
        // Whitelist sortable columns to prevent SQL injection
        $allowedSorts = ['id', 'stock_no', 'item_code', 'item_name', 'quantity', 'status', 'in_stock_date', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }
        $query = StockEntry::with(['store:id,store_name,branch_code', 'user:id,name'])
            ->when($search, function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('item_code',  'like', "%{$search}%")
                          ->orWhere('item_name', 'like', "%{$search}%")
                          ->orWhere('stock_no',  'like', "%{$search}%")
                          ->orWhere('location',  'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $order);
        return $query->paginate($size, ['*'], 'page', $page);
    }
    public function findById(int $id): ?StockEntry
    {
        return StockEntry::with(['store', 'user'])->find($id);
    }
    public function create(array $data): StockEntry
    {
        // Atomically get next stock_no
        $nextStockNo = DB::transaction(function () {
            $max = StockEntry::lockForUpdate()->max('stock_no');
            return ($max ?? 0) + 1;
        });
        $data['stock_no'] = $nextStockNo;
        return StockEntry::create($data);
    }
    public function bulkCreate(array $rows): array
    {
        $created = [];
        DB::transaction(function () use ($rows, &$created) {
            foreach ($rows as $row) {
                $created[] = $this->create($row);
            }
        });
        return $created;
    }
    public function update(int $id, array $data): ?StockEntry
    {
        $entry = StockEntry::find($id);
        if (!$entry) {
            return null;
        }
        $entry->update($data);
        return $entry->fresh(['store', 'user']);
    }
    public function delete(int $id): bool
    {
        $entry = StockEntry::find($id);
        if (!$entry) {
            return false;
        }
        return (bool) $entry->delete();
    }
    public function markTodayAsInStock(): int
    {
        return StockEntry::pendingForToday()->update(['status' => 'In-Stock']);
    }
}
