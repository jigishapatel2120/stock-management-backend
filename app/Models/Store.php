<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Store extends Model
{
    protected $table = 'stores';
    protected $fillable = [
        'store_name',
        'branch_code',
        'status',
    ];
    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }
    public function stocks()
    {
        return $this->hasMany(StockEntry::class, 'store_id');
    }
}
