<?php

namespace App\Console\Commands;

use App\Services\StockService;
use Illuminate\Console\Command;

class UpdateStockStatus extends Command
{
    protected $signature = 'stock:update-status';
    protected $description = 'Mark stock entries as In-Stock where in_stock_date equals today';
    protected StockService $stockService;
    public function __construct(StockService $stockService)
    {
        parent::__construct();
        $this->stockService = $stockService;
    }
    public function handle(): int
    {
        $this->info('Running stock status update...');
        $count = $this->stockService->runDailyStatusUpdate();
        $this->info("✓ {$count} stock entries marked as In-Stock.");
        return self::SUCCESS;
    }
}
