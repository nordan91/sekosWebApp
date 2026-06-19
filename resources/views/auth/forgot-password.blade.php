@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh] py-6">
    <div class="w-full max-w-md animate-fade-in-up">
        <div class="text-center mb-8">
            <span class="text-4xl block mb-3">🔑</span>
            <h2 class="text-2xl font-extrabold font-title" style="color:var(--text-primary)">Lupa Kata Sandi</h2>
            <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Masukkan email Anda untuk menerima tautan reset kata sandi.</p>
        </div>

        <div class="surface-card p-8">
            <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Alamat Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" class="input-field block w-full px-4 py-3" placeholder="nama@email.com">
                    @error('email')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
                
                <button type="submit" class="w-full btn-primary py-3.5 text-sm">Kirim Tautan Reset</button>
            </form>

            @if(session('demo_reset_link'))
                <div class="mt-6 p-4 rounded-xl text-xs space-y-2 animate-slide-down animate-pulse-soft" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">
                    <span class="font-bold block text-accent">🔗 [Developer Demo Mode] Tautan Reset Password:</span>
                    <a href="{{ session('demo_reset_link') }}" class="underline font-bold text-accent break-all hover:text-accent-hover">{{ session('demo_reset_link') }}</a>
                    <p class="text-[10px]" style="color:var(--text-muted)">* Tautan ini otomatis dicatat ke storage/logs/laravel.log dan ditampilkan di sini untuk mempermudah testing lokal.</p>
                </div>
            @endif
        </div>

        <p class="mt-6 text-center text-xs" style="color:var(--text-muted)">
            Kembali ke <a href="{{ route('login') }}" class="link-animated text-xs">Halaman Masuk</a>
        </p>
    </div>
</div>
@endsection
