<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'variant', 'weight', 'price', 'stock', 'image', 'description'];

    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function isOutOfStock() { return $this->stock <= 0; }
    public function reduceStock($qty) { $this->decrement('stock', $qty); }
    public function addStock($qty) { $this->increment('stock', $qty); }
    public function getFormattedPriceAttribute() { return 'Rp ' . number_format($this->price, 0, ',', '.'); }
    public function getDisplayNameAttribute() { return $this->name . ($this->variant ? ' - ' . $this->variant : ''); }
}
