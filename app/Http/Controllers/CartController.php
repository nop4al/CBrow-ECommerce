<?php
namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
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
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate(['slug' => 'required|exists:products,slug', 'quantity' => 'required|integer|min:1']);
        $product = Product::where('slug', $request->slug)->firstOrFail();
        $cart = session('cart', []);
        $currentQty = isset($cart[$request->slug]) ? $cart[$request->slug]['quantity'] : 0;
        $newQty = $currentQty + $request->quantity;
        if ($newQty > $product->stock) {
            if ($request->ajax()) return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi. Sisa stok: ' . $product->stock]);
            return back()->with('error', 'Stok tidak mencukupi. Sisa stok: ' . $product->stock);
        }
        $cart[$request->slug] = ['quantity' => $newQty];
        session(['cart' => $cart]);
        if ($request->ajax()) return response()->json(['success' => true, 'message' => 'Produk ditambahkan ke keranjang', 'cartCount' => $this->getCartCount()]);
        return back()->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request)
    {
        $request->validate([
            'slug' => 'required|exists:products,slug',
            'action' => 'required|in:increase,decrease',
        ]);
        
        $product = Product::where('slug', $request->slug)->firstOrFail();
        $cart = session('cart', []);
        
        if (!isset($cart[$request->slug])) {
            return back();
        }
        
        $currentQty = $cart[$request->slug]['quantity'];
        
        if ($request->action === 'increase') {
            if ($currentQty + 1 <= $product->stock) {
                $cart[$request->slug]['quantity'] = $currentQty + 1;
            } else {
                return back()->with('error', 'Stok tidak mencukupi');
            }
        } elseif ($request->action === 'decrease') {
            if ($currentQty > 1) {
                $cart[$request->slug]['quantity'] = $currentQty - 1;
            } else {
                unset($cart[$request->slug]); // hapus jika qty jadi 0
            }
        }

        session(['cart' => $cart]);
        
        if ($request->ajax()) return response()->json(['success' => true, 'cartCount' => $this->getCartCount()]);
        return back();
    }

    public function remove($slug)
    {
        $cart = session('cart', []);
        unset($cart[$slug]);
        session(['cart' => $cart]);
        if (request()->ajax()) return response()->json(['success' => true, 'cartCount' => $this->getCartCount()]);
        return back()->with('success', 'Produk dihapus dari keranjang');
    }

    public function clear()
    {
        session()->forget('cart');
        return response()->json(['success' => true]);
    }

    private function getCartCount()
    {
        $cart = session('cart', []);
        return array_sum(array_column($cart, 'quantity'));
    }
}
