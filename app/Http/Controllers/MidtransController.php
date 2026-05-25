<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config as MidtransConfig;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {
        $this->configureMidtrans();
        try { $notification = new Notification(); } catch (\Exception $e) { return response()->json(['message' => 'Invalid notification'], 400); }

        $order = Order::where('order_number', $notification->order_id)->first();
        if (!$order) return response()->json(['message' => 'Order not found'], 404);

        $hashed = hash('sha512', $notification->order_id . $notification->status_code . $notification->gross_amount . config('midtrans.server_key'));
        if ($hashed !== $notification->signature_key) return response()->json(['message' => 'Invalid signature'], 403);

        $status = $notification->transaction_status;
        $fraud = $notification->fraud_status ?? null;

        if ($status === 'settlement' || ($status === 'capture' && ($fraud === 'accept' || !$fraud))) {
            $order->update(['status' => 'paid', 'midtrans_transaction_id' => $notification->transaction_id ?? null, 'paid_at' => now()]);
        } elseif ($status === 'pending') {
            $order->update(['status' => 'pending']);
        } elseif (in_array($status, ['deny', 'cancel', 'failure'])) {
            $order->update(['status' => 'failed']);
            $this->restoreStock($order);
        } elseif ($status === 'expire') {
            $order->update(['status' => 'expired']);
            $this->restoreStock($order);
        }
        return response()->json(['message' => 'OK']);
    }

    private function restoreStock(Order $order)
    {
        foreach ($order->items as $item) { if ($item->product) $item->product->addStock($item->quantity); }
    }

    private function configureMidtrans()
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
    }
}
