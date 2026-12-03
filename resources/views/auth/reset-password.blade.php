@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-orange-50/30 py-12 px-4">
    <div class="max-w-md w-full bg-white p-8 border border-orange-100 rounded-2xl shadow-lg">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Buat password baru</h1>
        <p class="text-sm text-gray-600 mb-6">Atur password baru untuk masuk kembali ke akun Anda.</p>
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 mb-5 rounded-xl" role="alert">
                @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Alamat email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required maxlength="254" autocomplete="email" autocapitalize="none" spellcheck="false" pattern="[^@\s]+@[^@\s]+\.[^@\s]{2,}" title="Gunakan email dengan domain seperti nama@example.com" class="w-full border border-orange-200 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password baru</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="w-full border border-orange-200 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="w-full border border-orange-200 rounded-xl p-3 focus:ring-2 focus:ring-orange-500 focus:outline-none">
            </div>
            <button class="w-full bg-orange-500 text-white font-semibold py-3 rounded-xl hover:bg-orange-600">Simpan password baru</button>
        </form>
    </div>
</div>
@endsection
