<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
}
