@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('recipes.index') }}" class="link-animated text-xs mb-5 inline-block">&larr; Kembali ke Resep</a>

    @if(session('is_new_ai'))
        <div class="mb-6 p-5 rounded-xl flex items-start animate-slide-down" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">
            <span class="text-2xl mr-3 emoji-hover">🤖</span>
            <div>
                <h3 class="text-sm font-bold font-title text-accent">Resep AI Berhasil Dirancang!</h3>
                <p class="text-xs mt-1" style="color:var(--text-secondary)">Hidangan ini dirancang khusus berdasarkan bahan dan peralatan memasak Anda.</p>
            </div>
        </div>
    @endif

    <div class="surface-card overflow-hidden animate-fade-in-up">
        @if($recipe->image_url)
            <div class="w-full h-64 sm:h-[360px] relative overflow-hidden">
                <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover">
                <div class="absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.5), transparent)"></div>
            </div>
        @else
            <!-- Accent bar -->
            <div class="h-1" style="background:var(--accent)"></div>
        @endif

        <div class="p-6 sm:p-8">
            <!-- Header -->
            <div class="md:flex md:items-start md:justify-between mb-6 pb-6" style="border-bottom:1px solid var(--border-default)">
                <div>
                    @if($recipe->is_ai_generated)
                        <span class="badge badge-accent mb-3">🤖 Dibuat Oleh AI</span>
                    @else
                        <span class="badge badge-muted mb-3">✍️ Resep Kustom {{ $recipe->user ? 'oleh ' . $recipe->user->name : '' }}</span>
                    @endif
                    <h1 class="text-2xl sm:text-3xl font-extrabold font-title leading-tight" style="color:var(--text-primary)">{{ $recipe->title }}</h1>
                    <p class="text-sm mt-2 italic leading-relaxed" style="color:var(--text-secondary)">&ldquo;{{ $recipe->description }}&rdquo;</p>
                </div>
                <div class="mt-4 md:mt-0 flex-shrink-0">
                    @auth
                        @if($isSaved)
                            <form action="{{ route('recipes.favorite.remove', $recipe) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-outline px-4 py-2.5 text-xs flex items-center space-x-1.5" style="border-color:var(--danger); color:var(--danger)">
                                    <span>❤️</span><span>Hapus Favorit</span>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('recipes.favorite', $recipe) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-outline px-4 py-2.5 text-xs flex items-center space-x-1.5">
                                    <span>🤍</span><span>Simpan Favorit</span>
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-outline px-4 py-2.5 text-xs flex items-center space-x-1.5">
                            <span>🤍</span><span>Login untuk Simpan</span>
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Info Pills -->
            <div class="grid grid-cols-3 gap-3 mb-8">
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Alat</span>
                    <strong class="text-xs font-title" style="color:var(--text-primary)">{{ $recipe->cooking_tool }}</strong>
                </div>
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Waktu</span>
                    <strong class="text-xs font-title" style="color:var(--text-primary)">{{ $recipe->cooking_time }} Menit</strong>
                </div>
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Biaya</span>
                    <strong class="text-xs font-title text-accent">Rp {{ number_format($recipe->estimated_cost, 0, ',', '.') }}</strong>
                </div>
            </div>

            <!-- Ingredients + Steps -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                <div class="md:col-span-2">
                    <h3 class="text-base font-bold font-title mb-3" style="color:var(--text-primary)">📝 Bahan-bahan</h3>
                    <ul class="space-y-2">
                        @foreach($recipe->ingredients as $ingredient)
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
                        @foreach($recipe->steps as $index => $step)
                            <li class="flex items-start">
                                <span class="w-6 h-6 rounded-full flex-shrink-0 flex items-center justify-center text-[10px] font-bold mr-3 mt-0.5" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">{{ $index + 1 }}</span>
                                <p class="text-sm leading-relaxed" style="color:var(--text-secondary)">{{ $step }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            @if($recipe->nutritional_info)
                <div class="mt-8 pt-6" style="border-top:1px solid var(--border-default)">
                    <h3 class="text-base font-bold font-title mb-3" style="color:var(--text-primary)">🥗 Estimasi Gizi</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach(['calories' => 'Energi', 'protein' => 'Protein', 'carbs' => 'Karbo', 'fat' => 'Lemak'] as $key => $label)
                            <div class="pill text-center">
                                <span class="text-[9px] uppercase font-bold tracking-wider block mb-0.5" style="color:var(--text-muted)">{{ $label }}</span>
                                <span class="text-xs font-bold text-accent">{{ $recipe->nutritional_info[$key] ?? '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @guest
                <div class="mt-8 pt-6 text-center border-t animate-fade-in-up" style="border-top:1px solid var(--border-default)">
                    <div class="p-6 rounded-2xl" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">
                        <span class="text-3xl block mb-2 animate-float">🎉</span>
                        <h3 class="text-sm font-bold font-title text-accent">Ingin Menjelajahi Lebih Banyak Resep?</h3>
                        <p class="text-xs mt-1 mb-4 leading-relaxed" style="color:var(--text-secondary)">Daftar akun Sekos secara gratis untuk mengakses katalog lengkap resep komunitas lainnya, menggunakan fitur <strong>Isi Kulkas AI</strong>, dan menyusun rencana menu makan mingguan Anda sendiri!</p>
                        <div class="flex items-center justify-center gap-3">
                            <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5 text-xs">Daftar Sekarang</a>
                            <a href="{{ route('login') }}" class="btn-outline px-5 py-2.5 text-xs">Masuk Sesi</a>
                        </div>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</div>
@endsection
