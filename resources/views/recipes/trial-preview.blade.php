@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back to home link -->
    <a href="{{ route('welcome') }}" class="link-animated text-xs mb-5 inline-block">
        &larr; Kembali ke Beranda
    </a>

    <!-- Premium Call to Action Banner -->
    <div class="mb-6 p-6 rounded-xl flex flex-col md:flex-row items-center justify-between gap-6 animate-slide-down border-2" style="background: linear-gradient(135deg, var(--accent-subtle) 0%, var(--bg-surface) 100%); border-color: var(--accent)">
        <div class="flex items-start">
            <span class="text-3xl mr-4 emoji-hover">🎉</span>
            <div>
                <h3 class="text-sm font-bold font-title text-accent uppercase tracking-wider">Demo AI Resep Tamu Berhasil!</h3>
                <p class="text-xs mt-1" style="color:var(--text-secondary)">Daftar akun gratis sekarang untuk menyimpan resep ini secara permanen ke akun Anda secara otomatis!</p>
            </div>
        </div>
        <div class="w-full md:w-auto">
            <a href="{{ route('register') }}" class="btn-primary px-6 py-3 text-xs font-bold uppercase tracking-wider block text-center shadow-lg transition-transform hover:-translate-y-1">
                💾 Daftar Gratis &amp; Simpan Resep
            </a>
        </div>
    </div>

    <div class="surface-card overflow-hidden animate-fade-in-up">
        <!-- Accent bar -->
        <div class="h-1.5" style="background:var(--accent)"></div>

        <div class="p-6 sm:p-8">
            <!-- Header -->
            <div class="md:flex md:items-start md:justify-between mb-6 pb-6" style="border-bottom:1px solid var(--border-default)">
                <div>
                    <span class="badge badge-accent mb-3">🤖 Hasil Uji Coba AI</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold font-title leading-tight" style="color:var(--text-primary)">{{ $recipe['title'] }}</h1>
                    @if(!empty($recipe['description']))
                        <p class="text-sm mt-2 italic leading-relaxed" style="color:var(--text-secondary)">&ldquo;{{ $recipe['description'] }}&rdquo;</p>
                    @endif
                </div>
            </div>

            <!-- Info Pills -->
            <div class="grid grid-cols-3 gap-3 mb-8">
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Alat Masak</span>
                    <strong class="text-xs font-title" style="color:var(--text-primary)">{{ $recipe['cooking_tool'] }}</strong>
                </div>
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Waktu Masak</span>
                    <strong class="text-xs font-title" style="color:var(--text-primary)">{{ $recipe['cooking_time'] }} Menit</strong>
                </div>
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Estimasi Biaya</span>
                    <strong class="text-xs font-title text-accent">Rp {{ number_format($recipe['estimated_cost'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <!-- Ingredients + Steps -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                <div class="md:col-span-2">
                    <h3 class="text-base font-bold font-title mb-3" style="color:var(--text-primary)">📝 Bahan-bahan</h3>
                    <ul class="space-y-2">
                        @foreach($recipe['ingredients'] as $ingredient)
                            <li>
                                <label class="flex items-start text-sm cursor-pointer select-none group" style="color:var(--text-secondary)">
                                    <input type="checkbox" class="mt-0.5 mr-3 rounded" style="accent-color:var(--accent)">
                                    <span class="group-hover:line-through transition-all leading-normal">{{ $ingredient }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="md:col-span-3">
                    <h3 class="text-base font-bold font-title mb-3" style="color:var(--text-primary)">🍛 Cara Memasak</h3>
                    <ol class="space-y-4">
                        @foreach($recipe['steps'] as $index => $step)
                            <li class="flex items-start">
                                <span class="w-6 h-6 rounded-full flex-shrink-0 flex items-center justify-center text-[10px] font-bold mr-3 mt-0.5" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">{{ $index + 1 }}</span>
                                <p class="text-sm leading-relaxed" style="color:var(--text-secondary)">{{ $step }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <!-- Promotion Footer Panel -->
            <div class="mt-8 pt-8 flex flex-col items-center text-center border-t" style="border-top:1px solid var(--border-default)">
                <span class="text-4xl mb-3 animate-float">💡</span>
                <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">Suka Dengan Resep Hasil AI Ini?</h3>
                <p class="text-xs max-w-lg mb-6 leading-relaxed" style="color:var(--text-secondary)">
                    Daftar akun di SekosWeb untuk mendapatkan resep kuliner tanpa batas, menyimpan resep ke halaman pribadi, membagikan kreasi Anda, dan merancang <strong>AI Budget Meal Planner</strong> yang disesuaikan dengan anggaran bulanan Anda!
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
                    <a href="{{ route('register') }}" class="btn-primary w-full sm:w-auto px-8 py-3 text-xs font-bold uppercase tracking-wider">
                        🎁 Daftar Akun Gratis
                    </a>
                    <a href="{{ route('welcome') }}" class="btn-outline w-full sm:w-auto px-8 py-3 text-xs font-bold uppercase tracking-wider" style="border-color:var(--border-default)">
                        Kembali Ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
