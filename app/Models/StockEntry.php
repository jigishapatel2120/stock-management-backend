<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockEntry extends Model
{
    protected $table = 'stock_entries';
    protected $fillable=[
        'stock_no',
        'item_code',
        'item_name',
        'quantity',
        'location',
        'store_id',
        'in_stock_date',
        'status',
        'created_by'
    ];
    protected $casts = [
        'in_stock_date' => 'date',
        'quantity'      => 'integer',
    ];
    public function getFormattedStockNoAttribute()
    {
        return 'STOCK-' . str_pad($this->stock_no, 5, '0', STR_PAD_LEFT);
    }
    public function store()
    {
        return $this->belongsTo(Store::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class,'created_by');
    }
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    public function scopePendingForToday($query)
    {
        return $query->where('status', 'Pending')->whereDate('in_stock_date', now()->toDateString());
    }
}
