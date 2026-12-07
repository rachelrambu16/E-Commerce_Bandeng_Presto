@extends('layouts.app')

@section('content')
<div class="min-h-[70vh] bg-orange-50/30 pt-32 pb-20 flex items-center justify-center">
    <div class="bg-white p-10 rounded-2xl shadow-lg shadow-orange-500/5 border border-orange-100 max-w-lg w-full text-center">
        <div id="payment-icon" class="w-20 h-20 bg-orange-50 rounded-full flex items-center justify-center mx-auto mb-6 text-orange-500">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </div>
        <h2 id="payment-title" class="text-3xl font-bold text-gray-900 mb-4">Pesanan Menunggu Pembayaran</h2>
        <p id="payment-message" class="text-gray-600 mb-4">Silakan selesaikan pembayaran melalui payment gateway sebelum batas waktu berakhir.</p>
        <p id="payment-expiry" class="text-sm text-gray-500 mb-8">
            Batas pembayaran: {{ optional($transaction->payment_expires_at)->format('d M Y, H:i') }} WIB
        </p>
        <button id="pay-button" type="button" class="{{ $transaction->payment_status === 'paid' ? 'hidden' : '' }} inline-block px-8 py-3 bg-orange-500 text-white rounded-xl font-semibold hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/20 w-full mb-3">
            Bayar Sekarang
        </button>
        <a href="/katalog" class="inline-block px-8 py-3 border border-orange-200 text-gray-700 rounded-xl font-semibold hover:bg-orange-50 transition-colors w-full">
            Kembali Berbelanja
        </a>
    </div>
</div>
    <script src="https://app{{ config('services.midtrans.is_production') ? '' : '.sandbox' }}.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        document.getElementById('pay-button').addEventListener('click', function () {
            window.snap.pay(@json($transaction->payment_token), {
                onSuccess: async function () {
                    try {
                        const response = await fetch(@json(route('checkout.refresh_status', $transaction)), {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                            }
                        });
                        if (!response.ok) throw new Error('Status pembayaran belum dapat diverifikasi.');
                    } catch (error) {
                        console.error(error);
                    }
                    checkPaymentStatus();
                },
                onPending: function () { checkPaymentStatus(); },
                onError: function (result) {
                    alert('Pembayaran gagal dibuat. Silakan coba lagi.');
                    console.error(result);
                },
                onClose: function () {}
            });
        });
        const checkPaymentStatus = async () => {
            const title = document.getElementById('payment-title');
            const message = document.getElementById('payment-message');
            const payButton = document.getElementById('pay-button');
            for (let attempt = 0; attempt < 30; attempt++) {
                try {
                    const response = await fetch(@json(route('checkout.status', $transaction)), { headers: { 'Accept': 'application/json' } });
                    const data = await response.json();
                    if (data.payment_status === 'paid') {
                        title.textContent = 'Pembayaran Berhasil!';
                        message.textContent = 'Pembayaran diterima dan pesanan sedang diproses.';
                        payButton.classList.add('hidden');
                        return;
                    }
                } catch (error) { console.error(error); }
                await new Promise(resolve => setTimeout(resolve, 3000));
            }
            message.textContent = 'Pembayaran sedang diverifikasi. Halaman ini akan diperbarui otomatis setelah konfirmasi diterima.';
        };
        @if ($transaction->payment_status === 'paid')
            document.getElementById('payment-title').textContent = 'Pembayaran Berhasil!';
            document.getElementById('payment-message').textContent = 'Pembayaran Anda telah diterima.';
        @else
            checkPaymentStatus();
        @endif
    </script>
    @endsection
