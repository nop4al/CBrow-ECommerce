<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function status($orderNumber = null)
    {
        $order = null;
        if ($orderNumber) $order = Order::with('items')->where('order_number', $orderNumber)->first();
        return view('orders.status', compact('order', 'orderNumber'));
    }

    public function lookup(Request $request)
    {
        $request->validate(['order_number' => 'required|string']);
        return redirect()->route('order.status', ['orderNumber' => $request->order_number]);
    }

    public function history()
    {
        $user = auth()->user();
        $orders = Order::with('items')->where('user_id', $user->id)->orderBy('created_at', 'desc')->get();
        return view('orders.history', compact('orders', 'user'));
    }
}
