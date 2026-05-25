<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id','product_id','product_name','product_variant','product_weight','quantity','price'];

    public function order() { return $this->belongsTo(Order::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function getSubtotalAttribute() { return $this->price * $this->quantity; }
    public function getFormattedPriceAttribute() { return 'Rp ' . number_format($this->price, 0, ',', '.'); }
    public function getFormattedSubtotalAttribute() { return 'Rp ' . number_format($this->subtotal, 0, ',', '.'); }
}
