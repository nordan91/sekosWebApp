@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[75vh] py-6">
    <div class="w-full max-w-md animate-fade-in-up">
        <div class="text-center mb-8">
            <span class="text-4xl block mb-3">🍳</span>
            <h2 class="text-2xl font-extrabold font-title" style="color:var(--text-primary)">Buat Akun Sekos</h2>
            <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Gabung gratis dan mulai masak hemat dengan AI.</p>
        </div>

        <div class="surface-card p-8">
            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Nama Lengkap</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" class="input-field block w-full px-4 py-3" placeholder="Rahmad Wicaksono">
                    @error('name')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="email" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="input-field block w-full px-4 py-3" placeholder="nama@email.com">
                    @error('email')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Kata Sandi</label>
                    <input id="password" name="password" type="password" required class="input-field block w-full px-4 py-3" placeholder="Minimal 8 karakter">
                    @error('password')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required class="input-field block w-full px-4 py-3" placeholder="Ulangi kata sandi">
                </div>
                <div class="pt-1">
                    <button type="submit" class="w-full btn-primary py-3.5 text-sm">Daftar Sekarang</button>
                </div>
            </form>
        </div>

        <p class="mt-6 text-center text-xs" style="color:var(--text-muted)">
            Sudah punya akun? <a href="{{ route('login') }}" class="link-animated text-xs">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
