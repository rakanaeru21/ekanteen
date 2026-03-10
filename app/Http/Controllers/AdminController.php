<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Category;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    /**
     * Tampilkan halaman kelola penjual
     */
    public function sellers()
    {
        return view('admin.sellers');
    }

    /**
     * Tambah penjual baru oleh admin
     */
    public function storeSeller(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nomer_hp' => ['nullable', 'string', 'max:15'],
            'password' => ['required', 'string', 'min:8'],
            'status'   => ['required', 'in:pending,active'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'nomer_hp.max'       => 'Nomor HP maksimal 15 karakter.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'status.required'    => 'Status wajib dipilih.',
            'status.in'          => 'Status tidak valid.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'nomer_hp' => $request->nomer_hp,
            'role'     => 'penjual',
            'status'   => $request->status, // Admin bisa langsung set status
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Penjual berhasil ditambahkan!',
            'data'    => $user
        ]);
    }

    /**
     * Approve penjual
     */
    public function approveSeller($id)
    {
        $seller = User::where('role', 'penjual')->findOrFail($id);
        $seller->update(['status' => 'active']);

        return response()->json([
            'success' => true,
            'message' => 'Penjual berhasil disetujui!'
        ]);
    }

    /**
     * Update penjual
     */
    public function updateSeller(Request $request, $id)
    {
        try {
            $seller = User::where('role', 'penjual')->findOrFail($id);

            $validated = $request->validate([
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
                'nomer_hp' => ['nullable', 'string', 'max:15'],
                'status'   => ['required', 'in:pending,active,inactive'],
            ], [
                'name.required'      => 'Nama lengkap wajib diisi.',
                'email.required'     => 'Email wajib diisi.',
                'email.email'        => 'Format email tidak valid.',
                'email.unique'       => 'Email sudah digunakan oleh pengguna lain.',
                'nomer_hp.max'       => 'Nomor HP maksimal 15 karakter.',
                'status.required'    => 'Status wajib dipilih.',
                'status.in'          => 'Status tidak valid.',
            ]);

            $seller->update([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'nomer_hp' => $validated['nomer_hp'],
                'status'   => $validated['status'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data penjual berhasil diupdate!',
                'data'    => $seller->fresh()
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate data penjual.'
            ], 500);
        }
    }

    /**
     * Hapus penjual
     */
    public function deleteSeller($id)
    {
        $seller = User::where('role', 'penjual')->findOrFail($id);
        $seller->delete();

        return response()->json([
            'success' => true,
            'message' => 'Penjual berhasil dihapus!'
        ]);
    }

    /**
     * Update data pengguna/siswa
     */
    public function updateUser(Request $request, $id)
    {
        try {
            $user = User::where('role', 'user')->findOrFail($id);

            // Debug: Log request data
            Log::info('Update User Request Data:', $request->all());

            $validated = $request->validate([
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
                'kelas'    => ['nullable', 'string', 'in:10,11,12'],
                'jurusan'  => ['nullable', 'string', 'in:Rekayasa Perangkat Lunak,Manjemen Perkantoran,Desain Komunikasi Visual 1,Desain Komunikasi Visual 2,Bisnis Retail,Akutansi'],
                'nomer_hp' => ['nullable', 'string', 'max:15'],
            ], [
                'name.required'      => 'Nama lengkap wajib diisi.',
                'email.required'     => 'Email wajib diisi.',
                'email.email'        => 'Format email tidak valid.',
                'email.unique'       => 'Email sudah digunakan oleh pengguna lain.',
                'kelas.in'           => 'Kelas harus 10, 11, atau 12.',
                'jurusan.in'         => 'Jurusan tidak valid.',
                'nomer_hp.max'       => 'Nomor HP maksimal 15 karakter.',
            ]);

            // Debug: Log validated data
            Log::info('Validated User Data:', $validated);

            $user->update([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'kelas'    => $validated['kelas'],
                'jurusan'  => $validated['jurusan'],
                'nomer_hp' => $validated['nomer_hp'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil diupdate!',
                'data'    => $user->fresh()
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Debug: Log validation errors
            Log::error('Validation Errors:', $e->errors());

            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // Debug: Log general errors
            Log::error('Update User Error:', ['error' => $e->getMessage()]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengupdate data siswa.'
            ], 500);
        }
    }

    /**
     * Hapus pengguna/siswa
     */
    public function deleteUser($id)
    {
        try {
            $user = User::where('role', 'user')->findOrFail($id);
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data siswa berhasil dihapus!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data siswa.'
            ], 500);
        }
    }

    /**
     * Tampilkan halaman top up saldo
     */
    public function topUpPage()
    {
        return view('admin.topup');
    }

    /**
     * Cari user berdasarkan nomor HP
     */
    public function searchUserByPhone(Request $request)
    {
        $request->validate([
            'nomer_hp' => ['required', 'string', 'max:15'],
        ]);

        $user = User::where('nomer_hp', $request->nomer_hp)
                     ->where('role', 'user')
                     ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User dengan nomor HP tersebut tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'id'       => $user->id,
                'name'     => $user->name,
                'email'    => $user->email,
                'nomer_hp' => $user->nomer_hp,
                'kelas'    => $user->kelas,
                'jurusan'  => $user->jurusan,
                'saldo'    => $user->saldo,
            ]
        ]);
    }

    /**
     * Top up saldo user
     */
    public function topUpSaldo(Request $request)
    {
        $request->validate([
            'nomer_hp' => ['required', 'string', 'max:15'],
            'amount'   => ['required', 'numeric', 'min:1000'],
        ], [
            'nomer_hp.required' => 'Nomor HP wajib diisi.',
            'amount.required'   => 'Jumlah top up wajib diisi.',
            'amount.numeric'    => 'Jumlah top up harus berupa angka.',
            'amount.min'        => 'Jumlah top up minimal Rp 1.000.',
        ]);

        try {
            $user = User::where('nomer_hp', $request->nomer_hp)
                         ->where('role', 'user')
                         ->first();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User dengan nomor HP tersebut tidak ditemukan.'
                ], 404);
            }

            $previousSaldo = $user->saldo;
            $user->saldo += $request->amount;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Saldo berhasil ditambahkan!',
                'data' => [
                    'name'           => $user->name,
                    'nomer_hp'       => $user->nomer_hp,
                    'previous_saldo' => $previousSaldo,
                    'top_up_amount'  => $request->amount,
                    'current_saldo'  => $user->saldo,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat top up saldo.'
            ], 500);
        }
    }

    /**
     * Tampilkan halaman kelola penarikan saldo
     */
    public function withdrawals()
    {
        $query = Withdrawal::with('user')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc');

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $withdrawals = $query->paginate(20);

        $counts = [
            'all' => Withdrawal::count(),
            'pending' => Withdrawal::where('status', 'pending')->count(),
            'approved' => Withdrawal::where('status', 'approved')->count(),
            'rejected' => Withdrawal::where('status', 'rejected')->count(),
        ];

        return view('admin.withdrawals', compact('withdrawals', 'counts'));
    }

    /**
     * Approve penarikan saldo
     */
    public function approveWithdrawal($id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Penarikan ini sudah diproses sebelumnya.'
            ], 400);
        }

        $user = $withdrawal->user;

        if ($user->saldo < $withdrawal->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Saldo penjual tidak mencukupi.'
            ], 422);
        }

        $user->saldo -= $withdrawal->amount;
        $user->save();

        $withdrawal->update([
            'status' => 'approved',
            'processed_by' => auth()->user()->id,
            'processed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Penarikan berhasil disetujui. Total dipotong: Rp ' . number_format($withdrawal->amount, 0, ',', '.') . ' (Pajak 3%: Rp ' . number_format($withdrawal->tax_amount, 0, ',', '.') . ', Diterima penjual: Rp ' . number_format($withdrawal->net_amount, 0, ',', '.') . ')'
        ]);
    }

    /**
     * Reject penarikan saldo
     */
    public function rejectWithdrawal(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);

        if ($withdrawal->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Penarikan ini sudah diproses sebelumnya.'
            ], 400);
        }

        $withdrawal->update([
            'status' => 'rejected',
            'admin_notes' => $request->input('admin_notes', 'Ditolak oleh admin'),
            'processed_by' => auth()->user()->id,
            'processed_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Penarikan berhasil ditolak.'
        ]);
    }

    // ==================== KATEGORI ====================

    /**
     * Tampilkan halaman kelola kategori
     */
    public function categories()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        return view('admin.categories', compact('categories'));
    }

    /**
     * Simpan kategori baru
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'name.unique' => 'Kategori ini sudah ada.',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'slug' => \Illuminate\Support\Str::slug($request->name),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan!',
            'data' => $category,
        ]);
    }

    /**
     * Update kategori
     */
    public function updateCategory(Request $request, $id)
    {
        try {
            $category = Category::findOrFail($id);

            $request->validate([
                'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $id],
            ], [
                'name.required' => 'Nama kategori wajib diisi.',
                'name.max' => 'Nama kategori maksimal 100 karakter.',
                'name.unique' => 'Kategori ini sudah ada.',
            ]);

            $oldSlug = $category->slug;
            $newSlug = \Illuminate\Support\Str::slug($request->name);

            $category->update([
                'name' => $request->name,
                'slug' => $newSlug,
            ]);

            // Update products yang menggunakan slug lama
            if ($oldSlug !== $newSlug) {
                \App\Models\Product::where('category', $oldSlug)->update(['category' => $newSlug]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil diupdate!',
                'data' => $category->fresh(),
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid.',
                'errors' => $e->errors(),
            ], 422);
        }
    }

    /**
     * Hapus kategori
     */
    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);

        $productCount = \App\Models\Product::where('category', $category->slug)->count();
        if ($productCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Kategori tidak bisa dihapus karena masih digunakan oleh {$productCount} produk.",
            ], 422);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus!',
        ]);
    }
}
