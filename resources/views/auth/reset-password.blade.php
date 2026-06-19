@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh] py-6">
    <div class="w-full max-w-md animate-fade-in-up">
        <div class="text-center mb-8">
            <span class="text-4xl block mb-3">🔄</span>
            <h2 class="text-2xl font-extrabold font-title" style="color:var(--text-primary)">Reset Kata Sandi</h2>
            <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Masukkan kata sandi baru untuk akun Anda.</p>
        </div>

        <div class="surface-card p-8">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf
                
                <!-- Hidden Token -->
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Alamat Email</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email', $email) }}" class="input-field block w-full px-4 py-3" placeholder="nama@email.com">
                    @error('email')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Kata Sandi Baru</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" class="input-field block w-full px-4 py-3" placeholder="••••••••">
                    @error('password')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input-field block w-full px-4 py-3" placeholder="••••••••">
                </div>

                <button type="submit" class="w-full btn-primary py-3.5 text-sm">Perbarui Kata Sandi</button>
            </form>
        </div>
    </div>
</div>
@endsection
