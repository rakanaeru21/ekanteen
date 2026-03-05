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
}
