<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Services\MidtransPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $this->removeExpiredCarts();
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('katalog');
        }

        return view('checkout', compact('carts'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'phone' => ['required', 'string', 'max:16', 'regex:/^(?:\\+?62|0)8[1-9][0-9]{6,11}$/'],
        ]);

        $this->removeExpiredCarts();
        $carts = Cart::with('product')->where('user_id', auth()->id())->get();
        if ($carts->isEmpty()) {
            return redirect()->route('katalog');
        }

        $subtotal = $carts->sum(function ($cart) {
            return $cart->product->harga * $cart->quantity;
        });
        $shipping = 15000;
        $total = $subtotal + $shipping;

        $transaction = DB::transaction(function () use ($carts, $request, $total) {
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'shipping_address' => $request->shipping_address,
                'phone' => $request->phone,
                'payment_order_id' => 'BE-'.Str::upper(Str::random(20)),
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($carts as $cart) {
                $product = $cart->product;
                $updated = Product::query()
                    ->whereKey($cart->product_id)
                    ->whereRaw('CAST(stok AS INTEGER) >= ?', [$cart->quantity])
                    ->decrement('stok', $cart->quantity);

                if ($updated !== 1) {
                    throw ValidationException::withMessages([
                        'stock' => "Stok {$product->nama_produk} tidak mencukupi.",
                    ]);
                }

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $cart->product_id,
                    'quantity' => $cart->quantity,
                    'price' => $product->harga,
                ]);
            }

            Cart::where('user_id', auth()->id())->delete();

            return $transaction->load(['details.product', 'user']);
        });

        try {
            $paymentToken = app(MidtransPaymentService::class)->createSnapToken($transaction);
        } catch (\Throwable $exception) {
            foreach ($transaction->details()->with('product')->get() as $detail) {
                $detail->product?->increment('stok', $detail->quantity);
            }

            $transaction->update([
                'payment_status' => 'failed',
                'status' => 'dibatalkan',
            ]);

            report($exception);

            return back()
                ->withErrors(['payment' => 'Pembayaran tidak dapat dibuat. Silakan coba lagi.'])
                ->withInput();
        }

        $transaction->update([
            'payment_token' => $paymentToken,
            'payment_expires_at' => now()->addDay(),
        ]);

        return redirect()->route('checkout.success', $transaction);
    }

    public function success(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        return view('success', compact('transaction'));
    }

    public function status(Transaction $transaction)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        $transaction->refresh();

        return response()->json([
            'payment_status' => $transaction->payment_status,
            'status' => $transaction->status,
        ]);
    }

    public function refreshStatus(Transaction $transaction, MidtransPaymentService $paymentService)
    {
        abort_unless($transaction->user_id === auth()->id(), 403);

        if ($transaction->payment_status !== 'paid') {
            try {
                $transaction = $paymentService->syncStatus($transaction);
            } catch (\Throwable $exception) {
                report($exception);

                return response()->json([
                    'message' => 'Status pembayaran belum dapat diverifikasi.',
                ], 502);
            }
        }

        return response()->json([
            'payment_status' => $transaction->payment_status,
            'status' => $transaction->status,
        ]);
    }

    public function notification(MidtransPaymentService $paymentService)
    {
        try {
            $paymentService->syncNotification();
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json(['message' => 'notifikasi pembayaran tidak valid.'], 422);
        }

        return response()->json(['message' => 'notifikasi pembayaran diproses.']);
    }

    private function removeExpiredCarts(): void
    {
        Cart::where('user_id', auth()->id())
            ->whereNull('expires_at')
            ->update(['expires_at' => now()->addDays(30)]);

        Cart::where('user_id', auth()->id())
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->delete();
    }
}
