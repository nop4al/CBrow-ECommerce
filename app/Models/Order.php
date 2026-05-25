<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'customer_name', 'customer_email',
        'customer_phone', 'shipping_address', 'notes', 'payment_method',
        'total_price', 'status', 'snap_token', 'midtrans_transaction_id', 'paid_at'
    ];
    protected $casts = ['paid_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }

    public static function generateOrderNumber()
    {
        $date = now()->format('ymd');
        $rand = mt_rand(1000, 9999);
        return 'CB-' . $date . '-' . $rand;
    }

    public function getStatusLabelAttribute()
    {
        return ['pending'=>'Menunggu Pembayaran','paid'=>'Pembayaran Diterima','processing'=>'Diproses','shipped'=>'Dikirim','completed'=>'Selesai','failed'=>'Gagal','expired'=>'Kedaluwarsa'][$this->status] ?? $this->status;
    }

    public function getFormattedTotalAttribute() { return 'Rp ' . number_format($this->total_price, 0, ',', '.'); }
}
