<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Tampilkan halaman menu makanan untuk user.
     */
    public function menu(Request $request)
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        // Query builder untuk produk
        $query = Product::where('status', 'active')
            ->where('stock', '>', 0)
            ->with('user'); // Eager load penjual info

        // Filter berdasarkan search (nama produk atau penjual)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('description', 'LIKE', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'LIKE', '%' . $search . '%');
                  });
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Ambil produk dengan pagination
        $products = $query->orderBy('created_at', 'desc')
            ->paginate(12)
            ->appends($request->query()); // Preserve query parameters in pagination links

        return view('user.menu', compact('products'));
    }

    /**
     * Tampilkan detail produk.
     */
    public function showProduct($id)
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        $product = Product::where('id', $id)
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->with('user')
            ->firstOrFail();

        return view('user.product-detail', compact('product'));
    }

    /**
     * Tampilkan halaman keranjang.
     */
    public function cart()
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        // Load product details for each cart item
        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            if ($product && $product->status === 'active' && $product->stock > 0) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }

        return view('user.cart', compact('cartItems', 'total'));
    }

    /**
     * Tambah produk ke keranjang.
     */
    public function addToCart(Request $request, $id)
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $product = Product::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        if ($product->status !== 'active' || $product->stock <= 0) {
            return response()->json(['success' => false, 'message' => 'Produk tidak tersedia'], 400);
        }

        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        // Check if product already in cart
        if (isset($cart[$id])) {
            $newQuantity = $cart[$id] + $quantity;

            // Check stock availability
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Tersedia: ' . $product->stock
                ], 400);
            }

            $cart[$id] = $newQuantity;
        } else {
            if ($quantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi. Tersedia: ' . $product->stock
                ], 400);
            }
            $cart[$id] = $quantity;
        }

        session()->put('cart', $cart);

        $cartCount = array_sum($cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cartCount' => $cartCount
        ]);
    }

    /**
     * Update quantity produk di keranjang.
     */
    public function updateCart(Request $request, $id)
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        $quantity = $request->input('quantity', 1);
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan'], 404);
        }

        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Stok tidak mencukupi. Tersedia: ' . $product->stock
            ], 400);
        }

        $cart = session()->get('cart', []);

        if ($quantity <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $quantity;
        }

        session()->put('cart', $cart);

        $cartCount = array_sum($cart);
        $subtotal = $product->price * $quantity;

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil diupdate',
            'cartCount' => $cartCount,
            'subtotal' => $subtotal
        ]);
    }

    /**
     * Hapus produk dari keranjang.
     */
    public function removeFromCart($id)
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        $cartCount = array_sum($cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil dihapus dari keranjang',
            'cartCount' => $cartCount
        ]);
    }

    /**
     * Kosongkan keranjang.
     */
    public function clearCart()
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Keranjang berhasil dikosongkan',
            'cartCount' => 0
        ]);
    }

    /**
     * Proses checkout / pembayaran menggunakan saldo.
     */
    public function checkout(Request $request)
    {
        // Hanya user dengan role 'user' yang bisa akses
        if (Auth::user()->role !== 'user') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong.'
            ], 400);
        }

        // Validasi waktu pengambilan
        $pickupTime = $request->input('pickup_time');
        if (!in_array($pickupTime, ['istirahat_1', 'istirahat_2'])) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan pilih waktu pengambilan terlebih dahulu.'
            ], 400);
        }

        // Gunakan DB transaction untuk menjaga konsistensi data
        try {
            return DB::transaction(function () use ($cart, $request, $pickupTime) {
                $user = User::lockForUpdate()->find(Auth::id());
                $cartItems = [];
                $total = 0;

                // Validasi semua produk di keranjang
                foreach ($cart as $productId => $quantity) {
                    $product = Product::lockForUpdate()->find($productId);

                    if (!$product || $product->status !== 'active') {
                        $productName = $product ? $product->name : 'Unknown';
                        return response()->json([
                            'success' => false,
                            'message' => 'Produk "' . $productName . '" sudah tidak tersedia.'
                        ], 400);
                    }

                    if ($product->stock < $quantity) {
                        return response()->json([
                            'success' => false,
                            'message' => "Stok \"{$product->name}\" tidak mencukupi. Tersedia: {$product->stock}"
                        ], 400);
                    }

                    $subtotal = $product->price * $quantity;
                    $total += $subtotal;

                    $cartItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ];
                }

                // Cek saldo cukup
                if ($user->saldo < $total) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Saldo tidak mencukupi. Saldo Anda: Rp ' . number_format($user->saldo, 0, ',', '.') . ', Total: Rp ' . number_format($total, 0, ',', '.')
                    ], 400);
                }

                // Buat order
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'user_id' => $user->id,
                    'total_amount' => $total,
                    'status' => 'paid',
                    'payment_method' => 'saldo',
                    'pickup_time' => $pickupTime,
                    'pickup_code' => Order::generatePickupCode(),
                    'notes' => $request->input('notes'),
                ]);

                // Buat order items, kurangi stok, tambah saldo penjual
                foreach ($cartItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'seller_id' => $item['product']->user_id,
                        'product_name' => $item['product']->name,
                        'product_price' => $item['product']->price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Kurangi stok produk
                    $item['product']->decrement('stock', $item['quantity']);

                    // Tambah saldo penjual
                    $seller = User::find($item['product']->user_id);
                    if ($seller) {
                        $seller->increment('saldo', $item['subtotal']);
                    }
                }

                // Kurangi saldo user
                $user->decrement('saldo', $total);

                // Kosongkan keranjang
                session()->forget('cart');

                return response()->json([
                    'success' => true,
                    'message' => 'Pembayaran berhasil!',
                    'data' => [
                        'order_number' => $order->order_number,
                        'total_amount' => $total,
                        'saldo_remaining' => $user->fresh()->saldo,
                        'items_count' => count($cartItems),
                        'pickup_time' => $pickupTime === 'istirahat_1' ? 'Istirahat Pertama' : 'Istirahat Kedua',
                        'pickup_code' => $order->pickup_code,
                    ]
                ]);
            });
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Tampilkan riwayat pesanan user.
     */
    public function orders(Request $request)
    {
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        $query = Order::where('user_id', Auth::id())
            ->with(['items.product', 'items.seller']);

        // Filter by status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        // Count by status
        $orderCounts = [
            'all' => Order::where('user_id', Auth::id())->count(),
            'paid' => Order::where('user_id', Auth::id())->where('status', 'paid')->count(),
            'processing' => Order::where('user_id', Auth::id())->where('status', 'processing')->count(),
            'completed' => Order::where('user_id', Auth::id())->where('status', 'completed')->count(),
            'cancelled' => Order::where('user_id', Auth::id())->where('status', 'cancelled')->count(),
        ];

        return view('user.orders', compact('orders', 'orderCounts'));
    }
}
