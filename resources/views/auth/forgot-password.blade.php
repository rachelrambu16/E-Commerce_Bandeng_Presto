@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-orange-50/30 py-12 px-4">
    <div class="max-w-md w-full bg-white p-8 border border-orange-100 rounded-2xl shadow-lg">
        <h1 class="text-2xl font-bold text-gray-900">Lupa password?</h1>
        <p class="text-sm text-gray-600 mt-2 mb-6">Masukkan email akun Anda. Untuk keperluan simulasi, pesan reset akan ditampilkan di inbox simulasi pada halaman ini.</p>

        @if (session('status'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 mb-5 rounded-xl" role="status">
                {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 mb-5 rounded-xl" role="alert">{{ session('error') }}</div>
        @endif
        @error('email') <p class="text-sm text-red-600 mb-4">{{ $message }}</p> @enderror

        @if (session('simulated_mail'))
            <section class="mb-6 overflow-hidden rounded-xl border border-blue-200 bg-blue-50" aria-label="Inbox simulasi">
                <div class="border-b border-blue-200 px-4 py-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-700">Inbox simulasi</p>
                    <p class="mt-1 text-xs text-blue-700">Email untuk: {{ session('simulated_mail.to') }}</p>
                </div>
                <div class="p-4">
                    <p class="font-semibold text-gray-900">{{ session('simulated_mail.subject') }}</p>
                    <p class="mt-1 text-sm text-gray-600">Gunakan tautan di bawah untuk membuat password baru.</p>
                    <a href="{{ session('simulated_mail.url') }}" class="mt-4 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Buka email reset</a>
                    <p class="mt-3 text-xs text-gray-500">Email ini hanya simulasi lokal dan tidak dikirim ke layanan email eksternal.</p>
                </div>
            </section>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus maxlength="254" autocomplete="email" autocapitalize="none" spellcheck="false" pattern="[^@\s]+@[^@\s]+\.[^@\s]{2,}" title="Gunakan email dengan domain seperti nama@example.com" class="w-full border border-orange-200 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <button class="w-full bg-orange-500 text-white font-semibold py-3 rounded-xl hover:bg-orange-600">Kirim tautan reset</button>
        </form>
        <p class="mt-6 text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-orange-600 hover:underline">Kembali ke login</a></p>
    </div>
</div>
@endsection
