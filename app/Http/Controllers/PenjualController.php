<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PenjualController extends Controller
{
    /**
     * Display a listing of seller's products.
     */
    public function products()
    {
        // Check if user is actually a penjual
        if (Auth::user()->role !== 'penjual') {
            return redirect()->route('dashboard');
        }

        $products = Product::belongsToSeller(Auth::id())
                          ->orderBy('created_at', 'desc')
                          ->paginate(12);

        return view('penjual.products', compact('products'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function createProduct()
    {
        // Check if user is actually a penjual
        if (Auth::user()->role !== 'penjual') {
            return redirect()->route('dashboard');
        }

        $categories = Category::orderBy('name')->get();
        return view('penjual.create-product', compact('categories'));
    }

    /**
     * Store a newly created product.
     */
    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|exists:categories,slug',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['user_id'] = Auth::id();

        // Handle file upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        Product::create($validated);

        return redirect()->route('penjual.products')
                        ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function editProduct(Product $product)
    {
        // Check if user owns this product
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::orderBy('name')->get();
        return view('penjual.edit-product', compact('product', 'categories'));
    }

    /**
     * Update the specified product.
     */
    public function updateProduct(Request $request, Product $product)
    {
        // Check if user owns this product
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|exists:categories,slug',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,inactive',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('penjual.products')
                        ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified product.
     */
    public function deleteProduct(Product $product)
    {
        // Check if user owns this product
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete image if exists
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('penjual.products')
                        ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Display incoming orders for the seller.
     */
    public function orders()
    {
        if (Auth::user()->role !== 'penjual') {
            return redirect()->route('dashboard');
        }

        $sellerId = Auth::id();

        // Get all orders that contain items from this seller
        $query = Order::whereHas('items', function ($q) use ($sellerId) {
                $q->where('seller_id', $sellerId);
            })
            ->with(['user', 'items' => function ($q) use ($sellerId) {
                $q->where('seller_id', $sellerId);
            }]);

        // Filter by status if provided
        if ($status = request('status')) {
            $query->where('status', $status);
        }

        // Filter by pickup_time if provided
        if ($pickupTime = request('pickup_time')) {
            $query->where('pickup_time', $pickupTime);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        // Count orders by status for this seller
        $baseQuery = fn() => Order::whereHas('items', fn($q) => $q->where('seller_id', $sellerId));
        $orderCounts = [
            'all' => $baseQuery()->count(),
            'paid' => $baseQuery()->where('status', 'paid')->count(),
            'processing' => $baseQuery()->where('status', 'processing')->count(),
            'completed' => $baseQuery()->where('status', 'completed')->count(),
            'cancelled' => $baseQuery()->where('status', 'cancelled')->count(),
        ];

        // Count orders by pickup time
        $pickupCounts = [
            'all' => $baseQuery()->whereNotNull('pickup_time')->count(),
            'istirahat_1' => $baseQuery()->where('pickup_time', 'istirahat_1')->count(),
            'istirahat_2' => $baseQuery()->where('pickup_time', 'istirahat_2')->count(),
        ];

        return view('penjual.orders', compact('orders', 'orderCounts', 'pickupCounts'));
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        if (Auth::user()->role !== 'penjual') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $sellerId = Auth::id();

        // Verify this order has items from this seller
        $hasItems = $order->items()->where('seller_id', $sellerId)->exists();
        if (!$hasItems) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        $request->validate([
            'status' => 'required|in:processing,completed,cancelled',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        // Validasi alur status
        $allowedTransitions = [
            'paid' => ['processing', 'cancelled'],
            'processing' => ['completed', 'cancelled'],
        ];

        if (!isset($allowedTransitions[$oldStatus]) || !in_array($newStatus, $allowedTransitions[$oldStatus])) {
            return response()->json([
                'success' => false,
                'message' => 'Perubahan status tidak valid.'
            ], 400);
        }

        $order->update(['status' => $newStatus]);

        $statusLabels = [
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];

        return response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diubah menjadi "' . ($statusLabels[$newStatus] ?? $newStatus) . '".',
            'new_status' => $newStatus,
            'new_status_label' => $statusLabels[$newStatus] ?? $newStatus,
        ]);
    }

    /**
     * Display keuangan (finance) page.
     */
    public function keuangan()
    {
        if (Auth::user()->role !== 'penjual') {
            return redirect()->route('dashboard');
        }

        $user = Auth::user();
        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $totalWithdrawn = Withdrawal::where('user_id', $user->id)
            ->where('status', 'approved')
            ->sum('amount');

        $pendingWithdrawals = Withdrawal::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');

        return view('penjual.keuangan', compact('user', 'withdrawals', 'totalWithdrawn', 'pendingWithdrawals'));
    }

    /**
     * Request a withdrawal.
     */
    public function requestWithdrawal(Request $request)
    {
        if (Auth::user()->role !== 'penjual') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'notes' => 'nullable|string|max:500',
        ], [
            'amount.required' => 'Jumlah penarikan wajib diisi.',
            'amount.numeric' => 'Jumlah penarikan harus berupa angka.',
            'amount.min' => 'Jumlah penarikan minimal Rp 10.000.',
        ]);

        $user = Auth::user();
        $amount = $request->amount;

        // Check pending withdrawals
        $pendingAmount = Withdrawal::where('user_id', $user->id)
            ->where('status', 'pending')
            ->sum('amount');

        $availableBalance = $user->saldo - $pendingAmount;

        if ($amount > $availableBalance) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo tidak mencukupi. Saldo tersedia: Rp ' . number_format($availableBalance, 0, ',', '.')
            ], 422);
        }

        $taxRate = 3;
        $taxAmount = round($amount * $taxRate / 100, 2);
        $netAmount = $amount - $taxAmount;

        $withdrawal = Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $amount,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'net_amount' => $netAmount,
            'notes' => $request->notes,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Permintaan penarikan sebesar Rp ' . number_format($amount, 0, ',', '.') . ' berhasil diajukan. Pajak 3%: Rp ' . number_format($taxAmount, 0, ',', '.') . ', diterima: Rp ' . number_format($netAmount, 0, ',', '.'),
            'data' => $withdrawal,
        ]);
    }

    /**
     * Display store profile page.
     */
    public function profilToko()
    {
        if (Auth::user()->role !== 'penjual') {
            return redirect()->route('dashboard');
        }

        $user = Auth::user();
        $totalProducts = Product::where('user_id', $user->id)->count();
        $totalOrders = Order::whereHas('items', fn($q) => $q->where('seller_id', $user->id))
            ->where('status', 'completed')
            ->count();

        return view('penjual.profil-toko', compact('user', 'totalProducts', 'totalOrders'));
    }

    /**
     * Update store profile.
     */
    public function updateProfilToko(Request $request)
    {
        if (Auth::user()->role !== 'penjual') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string|max:1000',
            'store_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'store_address' => 'nullable|string|max:500',
            'store_phone' => 'nullable|string|max:20',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'nomer_hp' => 'nullable|string|max:15',
        ]);

        $user = Auth::user();

        $data = $request->only(['store_name', 'store_description', 'store_address', 'store_phone', 'name', 'email', 'nomer_hp']);

        if ($request->hasFile('store_image')) {
            // Delete old image if exists
            if ($user->store_image && Storage::disk('public')->exists($user->store_image)) {
                Storage::disk('public')->delete($user->store_image);
            }

            $data['store_image'] = $request->file('store_image')->store('stores', 'public');
        }

        $user->update($data);

        return redirect()->route('penjual.profil-toko')->with('success', 'Profil toko berhasil diperbarui!');
    }
}
