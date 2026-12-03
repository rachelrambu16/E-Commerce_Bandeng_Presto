<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    private function authorizeProductManagement()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'karyawan'])) {
            abort(403, "Anda tidak berhak mengakses kelola produk");
        }
    }

    private function authorizeAdminOnly($message = "Anda bukan admin")
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, $message);
        }
    }

    /**
     * Menampilkan semua produk
     */
    public function index(Request $request)
    {
        $this->authorizeProductManagement();

        $search = $request->input('search');

        $products = Product::when($search, function ($query, $search) {
                return $query->where('nama_produk', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.kelola_produk', compact('products', 'search'));
    }

    /**
     * Form tambah produk
     */
    public function create()
    {
        $this->authorizeAdminOnly();

        return view("admin.tambah_produk");
    }

    /**
     * Simpan produk baru
     */
    public function store(Request $request)
    {
        $this->authorizeAdminOnly("Anda tidak berhak menambahkan barang");

        if ($request->has('harga')) {
            $request->merge([
                'harga' => str_replace('.', '', $request->harga)
            ]);
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $path = $request->file('gambar')->store('produk', 'public');

        Product::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $path
        ]);

        return redirect()->route('admin.kelola_produk')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Form edit produk
     */
    public function edit($id)
    {
        $this->authorizeProductManagement();

        $product = Product::findOrFail($id);

        return view('admin.edit_produk', compact('product'));
    }

    /**
     * Update produk
     */
    public function update(Request $request, $id)
    {
        $this->authorizeProductManagement();

        if ($request->has('harga')) {
            $request->merge([
                'harga' => str_replace('.', '', $request->harga)
            ]);
        }

        $product = Product::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }

            $path = $request->file('gambar')->store('produk', 'public');
            $product->gambar = $path;
        }

        $product->update([
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $product->gambar
        ]);

        return redirect()->route('admin.kelola_produk')
            ->with('success', 'Produk berhasil diupdate!');
    }

    /**
     * Hapus produk
     */
    public function destroy($id)
    {
        $this->authorizeAdminOnly();

        $product = Product::findOrFail($id);

        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.kelola_produk')
            ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Daftar pelanggan
     */
    public function pelanggan()
    {
        $this->authorizeAdminOnly();

        $pelanggan = User::where('role', 'pelanggan')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.daftarpelanggan', compact('pelanggan'));
    }

    /**
     * Blokir akun pelanggan
     */
    public function blokirPelanggan($id)
    {
        $this->authorizeAdminOnly();

        $pelanggan = User::where('role', 'pelanggan')
            ->findOrFail($id);

        $pelanggan->status_akun = 'nonaktif';
        $pelanggan->save();

        return redirect()
            ->route('admin.daftarpelanggan')
            ->with('success', 'Akun pelanggan berhasil diblokir!');
    }

    /**
     * Aktifkan kembali akun pelanggan
     */
    public function aktifkanPelanggan($id)
    {
        $this->authorizeAdminOnly();

        $pelanggan = User::where('role', 'pelanggan')
            ->findOrFail($id);

        $pelanggan->status_akun = 'aktif';
        $pelanggan->save();

        return redirect()
            ->route('admin.daftarpelanggan')
            ->with('success', 'Akun pelanggan berhasil diaktifkan kembali!');
    }

    /**
     * Daftar karyawan
     */
    public function karyawan()
    {
        $this->authorizeAdminOnly();

        $karyawan = User::where('role', 'karyawan')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.kelola_karyawan', compact('karyawan'));
    }

    /**
     * Form edit profil karyawan
     */
    public function editKaryawan($id)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role === 'admin') {
            $karyawan = User::where('role', 'karyawan')->findOrFail($id);
        } elseif (Auth::user()->role === 'karyawan') {
            if (Auth::id() != $id) {
                abort(403, 'Anda hanya dapat mengedit profil sendiri.');
            }

            $karyawan = User::where('role', 'karyawan')->findOrFail($id);
        } else {
            abort(403, 'Anda tidak berhak mengakses halaman ini.');
        }

        return view('admin.edit_karyawan', compact('karyawan'));
    }

    /**
     * Update profil karyawan
     */
    public function updateKaryawan(Request $request, $id)
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role === 'admin') {
            $karyawan = User::where('role', 'karyawan')->findOrFail($id);
        } elseif (Auth::user()->role === 'karyawan') {
            if (Auth::id() != $id) {
                abort(403, 'Anda hanya dapat mengedit profil sendiri.');
            }

            $karyawan = User::where('role', 'karyawan')->findOrFail($id);
        } else {
            abort(403, 'Anda tidak berhak mengubah profil ini.');
        }

        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => Str::lower(trim($request->input('email')))
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'string',
                'email:rfc',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
                'max:254',
                'unique:users,email,' . $karyawan->id
            ],

            // Nomor telepon wajib tepat 12 digit
            'phone_number' => [
                'required',
                'string',
                'digits:12'
            ],

            'alamat' => 'nullable|string|max:1000',

        ], [
            'name.required' => 'Nama karyawan wajib diisi.',
            'name.max' => 'Nama karyawan maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan domain @gmail.com.',
            'email.max' => 'Email maksimal 254 karakter.',
            'email.unique' => 'Email sudah digunakan akun lain.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.digits' => 'Nomor telepon harus tepat 12 digit angka.',

            'alamat.max' => 'Alamat maksimal 1000 karakter.',
        ]);

        $karyawan->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'alamat' => $request->alamat,
        ]);

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.karyawan')
                ->with('success', 'Profil karyawan berhasil diperbarui!');
        }

        return redirect()->route('karyawan.profil')
            ->with('success', 'Profil Anda berhasil diperbarui!');
    }

    /**
     * Form tambah akun karyawan
     */
    public function createKaryawan()
    {
        $this->authorizeAdminOnly();

        return view('admin.tambah_karyawan');
    }

    /**
     * Simpan akun karyawan baru
     */
    public function storeKaryawan(Request $request)
    {
        $this->authorizeAdminOnly();

        if (is_string($request->input('email'))) {
            $request->merge([
                'email' => Str::lower(trim($request->input('email')))
            ]);
        }

        $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'string',
                'email:rfc',
                'regex:/^[A-Za-z0-9._%+-]+@gmail\.com$/i',
                'max:254',
                'unique:users,email'
            ],

            // Nomor telepon wajib tepat 12 digit
            'phone_number' => [
                'required',
                'string',
                'digits:12'
            ],

            'alamat' => 'nullable|string|max:1000',

            'password' => [
                'required',
                'string',
                'max:8',
                'confirmed'
            ],

        ], [
            'name.required' => 'Nama karyawan wajib diisi.',
            'name.max' => 'Nama karyawan maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan format nama@gmail.com.',
            'email.max' => 'Email maksimal 254 karakter.',
            'email.unique' => 'Email sudah digunakan akun lain.',

            'phone_number.required' => 'Nomor telepon wajib diisi.',
            'phone_number.digits' => 'Nomor telepon harus tepat 12 digit angka.',

            'alamat.max' => 'Alamat maksimal 1000 karakter.',

            'password.max' => 'Password maksimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'alamat' => $request->alamat,
            'password' => Hash::make($request->password),
            'role' => 'karyawan',
        ]);

        return redirect()->route('admin.karyawan')
            ->with('success', 'Karyawan berhasil ditambahkan!');
    }

    /**
     * Hapus akun karyawan
     */
    public function destroyKaryawan($id)
    {
        $this->authorizeAdminOnly();

        $karyawan = User::where('role', 'karyawan')->findOrFail($id);

        $karyawan->delete();

        return redirect()->route('admin.karyawan')
            ->with('success', 'Profil karyawan berhasil dihapus!');
    }

    /**
     * Lihat profil karyawan
     */
    public function showKaryawan($id)
    {
        $this->authorizeAdminOnly();

        $karyawan = User::where('role', 'karyawan')->findOrFail($id);

        return view('admin.profil_karyawan', compact('karyawan'));
    }

    /**
     * Halaman profil karyawan
     */
    public function profilKaryawan()
    {
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        if (Auth::user()->role === 'karyawan') {
            $karyawan = Auth::user();
        } elseif (Auth::user()->role === 'admin') {
            return redirect()->route('admin.karyawan');
        } else {
            abort(403, 'Anda tidak berhak mengakses halaman ini.');
        }

        return view('admin.profil_karyawan', compact('karyawan'));
    }
}