<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('store')->with('error', 'Keranjang kosong');
        $cartItems = [];
        $total = 0;
        foreach ($cart as $slug => $item) {
            $product = Product::where('slug', $slug)->first();
            if ($product) {
                $subtotal = $product->price * $item['quantity'];
                $cartItems[] = ['product' => $product, 'quantity' => $item['quantity'], 'subtotal' => $subtotal];
                $total += $subtotal;
            }
        }
        $user = auth()->user();
        return view('checkout.index', compact('cartItems', 'total', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'shipping_address' => 'required|string',
        ]);
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('store')->with('error', 'Keranjang kosong');

        try {
            return DB::transaction(function () use ($request, $cart) {
                $cartItems = [];
                $total = 0;
                foreach ($cart as $slug => $item) {
                    $product = Product::where('slug', $slug)->lockForUpdate()->firstOrFail();
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception('Stok ' . $product->display_name . ' tidak mencukupi. Sisa: ' . $product->stock);
                    }
                    $cartItems[] = ['product' => $product, 'quantity' => $item['quantity']];
                    $total += $product->price * $item['quantity'];
                }

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => auth()->id(),
                    'customer_name' => $request->customer_name,
                    'customer_email' => $request->customer_email,
                    'customer_phone' => $request->customer_phone,
                    'shipping_address' => $request->shipping_address,
                    'notes' => $request->notes,
                    'payment_method' => $request->payment_method === 'cod' ? 'cod' : 'midtrans',
                    'total_price' => $total,
                    'status' => 'pending',
                ]);

                foreach ($cartItems as $ci) {
                    $p = $ci['product'];
                    OrderItem::create([
                        'order_id' => $order->id, 'product_id' => $p->id,
                        'product_name' => $p->name, 'product_variant' => $p->variant,
                        'product_weight' => $p->weight, 'quantity' => $ci['quantity'], 'price' => $p->price,
                    ]);
                    $p->reduceStock($ci['quantity']);
                }

                session()->forget('cart');

                if ($request->payment_method === 'cod') {
                    return redirect()->route('order.status', ['orderNumber' => $order->order_number])->with('success', 'Pesanan berhasil dibuat!');
                }

                $this->configureMidtrans();
                $params = [
                    'transaction_details' => ['order_id' => $order->order_number, 'gross_amount' => $order->total_price],
                    'customer_details' => ['first_name' => $order->customer_name, 'email' => $order->customer_email, 'phone' => $order->customer_phone],
                    'item_details' => $order->items->map(fn($i) => [
                        'id' => $i->product_id, 'price' => $i->price, 'quantity' => $i->quantity,
                        'name' => substr($i->product_name . ($i->product_variant ? ' - ' . $i->product_variant : ''), 0, 50),
                    ])->toArray(),
                ];
                $snapToken = Snap::getSnapToken($params);
                $order->update(['snap_token' => $snapToken]);

                return view('checkout.pay', [
                    'order' => $order, 'snapToken' => $snapToken, 'clientKey' => config('midtrans.client_key'),
                ]);
            });
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    private function configureMidtrans()
    {
        MidtransConfig::$serverKey = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds = config('midtrans.is_3ds');
        
        // Disable SSL Verification for local development (Laragon)
        MidtransConfig::$curlOptions = [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => []
        ];
    }
}
