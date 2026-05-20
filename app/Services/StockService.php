<?php
namespace App\Services;
use App\Repositories\StockRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
class StockService
{
    protected StockRepository $stockRepo;
    public function __construct(StockRepository $stockRepo)
    {
        $this->stockRepo = $stockRepo;
    }
    public function list(array $filters)
    {
        return $this->stockRepo->paginate($filters);
    }
    public function create(array $data)
    {
        $data['created_by'] = Auth::id();
        $data['status']     = 'Pending'; // New entries are always Pending
        return $this->stockRepo->create($data);
    }
    public function bulkCreate(array $rows): array
    {
        $userId = Auth::id();
        $rows = array_map(function ($row) use ($userId) {
            $row['created_by'] = $userId;
            $row['status']     = 'Pending';
            return $row;
        }, $rows);
        return $this->stockRepo->bulkCreate($rows);
    }
    public function update(int $id, array $data)
    {
        unset($data['created_by'], $data['stock_no']);
        return $this->stockRepo->update($id, $data);
    }
    public function delete(int $id): bool
    {
        return $this->stockRepo->delete($id);
    }
    public function runDailyStatusUpdate(): int
    {
        $count = $this->stockRepo->markTodayAsInStock();
        Log::info("StockService::runDailyStatusUpdate — marked {$count} entries as In-Stock.");
        return $count;
    }
}
