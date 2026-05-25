<?php
namespace App\Http\Controllers;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login()
    {
        if (session('is_admin')) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate(['username' => 'required', 'password' => 'required']);
        $admin = Admin::where('username', $request->username)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['is_admin' => true, 'admin_username' => $admin->username]);
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function dashboard()
    {
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();
        $products = Product::all();
        $users = User::all();
        $paidStatuses = ['paid', 'processing', 'shipped', 'completed'];
        $totalRevenue = $orders->whereIn('status', $paidStatuses)->sum('total_price');
        $totalOrders = $orders->count();
        $paidOrders = $orders->whereIn('status', $paidStatuses);
        $avgOrder = $paidOrders->count() > 0 ? round($totalRevenue / $paidOrders->count()) : 0;
        $totalCustomers = $users->count();
        $statusCounts = collect(['pending','paid','processing','shipped','completed'])->mapWithKeys(fn($s) => [$s => $orders->where('status', $s)->count()])->toArray();
        $productSales = $products->map(fn($p) => [
            'name' => $p->display_name,
            'sold' => $p->orderItems()->whereHas('order', fn($q) => $q->whereIn('status', $paidStatuses))->sum('quantity'),
        ])->toArray();
        $allOrders = $orders;
        $recentOrders = $orders->take(5);
        $customers = $users;
        return view('admin.dashboard', compact('allOrders','recentOrders','products','customers','totalRevenue','totalOrders','avgOrder','totalCustomers','statusCounts','productSales'));
    }

    public function updateStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'stock' => 'required|integer|min:0',
        ]);
        
        $product = Product::findOrFail($request->product_id);
        $product->update(['stock' => $request->stock]);

        if ($request->ajax()) return response()->json(['success' => true, 'stock' => $product->stock]);
        return back()->with('success', 'Stok berhasil diperbarui');
    }

    public function updateOrderStatus(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id', 'status' => 'required|in:pending,paid,processing,shipped,completed,failed,expired']);
        Order::findOrFail($request->order_id)->update(['status' => $request->status]);
        if ($request->ajax()) return response()->json(['success' => true]);
        return back()->with('success', 'Status pesanan berhasil diperbarui');
    }

    public function showOrder($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }

    public function logout()
    {
        session()->forget(['is_admin', 'admin_username']);
        return redirect()->route('admin.login');
    }
}
