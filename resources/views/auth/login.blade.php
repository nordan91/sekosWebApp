@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh] py-6">
    <div class="w-full max-w-md animate-fade-in-up">
        <div class="text-center mb-8">
            <span class="text-4xl block mb-3">👋</span>
            <h2 class="text-2xl font-extrabold font-title" style="color:var(--text-primary)">Selamat Datang Kembali</h2>
            <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Masuk ke akun Sekos Anda.</p>
        </div>

        <div class="surface-card p-8">
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="input-field block w-full px-4 py-3" placeholder="nama@email.com">
                    @error('email')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
                <div>
                    <div class="flex justify-between items-center mb-1.5">
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider" style="color:var(--text-secondary)">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-[10px] font-semibold text-accent hover:underline">Lupa Kata Sandi?</a>
                    </div>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="input-field block w-full px-4 py-3" placeholder="••••••••">
                    @error('password')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 rounded" style="accent-color:var(--accent)">
                    <label for="remember" class="ml-2 block text-xs" style="color:var(--text-muted)">Ingat saya</label>
                </div>
                <button type="submit" class="w-full btn-primary py-3.5 text-sm">Masuk</button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs" style="color:var(--text-muted)">
            Belum punya akun? <a href="{{ route('register') }}" class="link-animated text-xs">Daftar gratis</a>
        </p>
    </div>
</div>
@endsection
