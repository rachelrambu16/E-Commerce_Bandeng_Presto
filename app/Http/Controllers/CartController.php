<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    private const CART_EXPIRY_DAYS = 30;

    public function index()
    {
        $this->removeExpiredCarts();
        $carts = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('keranjang', compact('carts'));
    }

    public function store(Request $request, $productId)
    {
        $this->removeExpiredCarts();
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($productId);
        $jumlah = (int) $request->jumlah;

        if ($product->stok < $jumlah) {
            return back()
                ->withErrors([
                    'jumlah' => 'Jumlah yang dipilih melebihi stok tersedia.',
                ])
                ->withInput();
        }

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        $jumlahBaru = $cart
            ? $cart->quantity + $jumlah
            : $jumlah;

        if ($jumlahBaru > $product->stok) {
            return back()
                ->withErrors([
                    'jumlah' => 'Total produk di keranjang melebihi stok tersedia.',
                ])
                ->withInput();
        }

        if ($cart) {
            $cart->quantity = $jumlahBaru;
            $cart->expires_at = now()->addDays(self::CART_EXPIRY_DAYS);
            $cart->save();
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'quantity' => $jumlah,
                'expires_at' => now()->addDays(self::CART_EXPIRY_DAYS),
            ]);
        }

        return redirect()
            ->route('keranjang')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, $cartId)
    {
        $this->removeExpiredCarts();
        $cart = Cart::where('user_id', auth()->id())
            ->where('id', $cartId)
            ->firstOrFail();

        if ($request->filled('quantity')) {
            if ($cart->product->stok < 1) {
                return $this->cartUpdateError($request, 'Stok produk sudah habis.');
            }
            $validated = $request->validate([
                'quantity' => ['required', 'integer', 'min:1', 'max:' . $cart->product->stok],
            ]);
            $cart->quantity = (int) $validated['quantity'];
        } elseif ($request->action === 'plus') {
            if ($cart->quantity >= $cart->product->stok) {
                return $this->cartUpdateError($request, 'Maksimal stok tercapai untuk ' . $cart->product->nama_produk);
            }
            $cart->quantity++;
        } elseif ($request->action === 'minus') {
            $cart->quantity = max(1, $cart->quantity - 1);
        } else {
            return $this->cartUpdateError($request, 'Jumlah barang tidak valid.');
        }

        $cart->expires_at = now()->addDays(self::CART_EXPIRY_DAYS);
        $cart->save();

        if ($request->expectsJson()) {
            $carts = Cart::with('product')->where('user_id', auth()->id())->get();
            $subtotal = $carts->sum(fn ($item) => $item->product->harga * $item->quantity);

            return response()->json([
                'quantity' => $cart->quantity,
                'itemSubtotal' => $cart->product->harga * $cart->quantity,
                'subtotal' => $subtotal,
                'formattedItemSubtotal' => 'Rp ' . number_format($cart->product->harga * $cart->quantity, 0, ',', '.'),
                'formattedSubtotal' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            ]);
        }

        return redirect()->route('keranjang');
    }

    private function cartUpdateError(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return redirect()->route('keranjang')->withErrors(['stok' => $message]);
    }

    public function destroy($cartId)
    {
        $cart = Cart::where('user_id', auth()->id())
            ->where('id', $cartId)
            ->firstOrFail();

        $cart->delete();

        return redirect()
            ->route('keranjang')
            ->with('success', 'Produk dihapus dari keranjang.');
    }

    private function removeExpiredCarts(): void
    {
        Cart::where('user_id', auth()->id())
            ->whereNull('expires_at')
            ->update(['expires_at' => now()->addDays(self::CART_EXPIRY_DAYS)]);

        Cart::where('user_id', auth()->id())
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', Carbon::now())
            ->delete();
    }
}
