@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back / Discard link via form POST to cancel -->
    <form id="cancel-link-form" action="{{ route('recipes.generator.cancel') }}" method="POST" class="inline-block mb-5">
        @csrf
        <button type="submit" class="link-animated text-xs border-0 bg-transparent p-0 cursor-pointer" style="color:var(--text-secondary); outline:none">
            &larr; Batal & Kembali ke Generator
        </button>
    </form>

    <!-- Alert Banner -->
    <div class="mb-6 p-5 rounded-xl flex items-start animate-slide-down" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">
        <span class="text-2xl mr-3 emoji-hover">👀</span>
        <div>
            <h3 class="text-sm font-bold font-title text-accent">Pratinjau Resep AI (Belum Disimpan)</h3>
            <p class="text-xs mt-1" style="color:var(--text-secondary)">Tinjau hasil rancangan AI sebelum memutuskan untuk menyimpannya ke resep Anda.</p>
        </div>
    </div>

    <div class="surface-card overflow-hidden animate-fade-in-up">
        <!-- Accent bar -->
        <div class="h-1.5" style="background:var(--accent)"></div>

        <div class="p-6 sm:p-8">
            <!-- Header -->
            <div class="md:flex md:items-start md:justify-between mb-6 pb-6" style="border-bottom:1px solid var(--border-default)">
                <div>
                    <span class="badge badge-accent mb-3">🤖 Hasil Rancang AI</span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold font-title leading-tight" style="color:var(--text-primary)">{{ $recipe['title'] }}</h1>
                    @if(!empty($recipe['description']))
                        <p class="text-sm mt-2 italic leading-relaxed" style="color:var(--text-secondary)">&ldquo;{{ $recipe['description'] }}&rdquo;</p>
                    @endif
                </div>
            </div>

            <!-- Info Pills -->
            <div class="grid grid-cols-3 gap-3 mb-8">
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Alat</span>
                    <strong class="text-xs font-title" style="color:var(--text-primary)">{{ $recipe['cooking_tool'] }}</strong>
                </div>
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Waktu</span>
                    <strong class="text-xs font-title" style="color:var(--text-primary)">{{ $recipe['cooking_time'] }} Menit</strong>
                </div>
                <div class="pill text-center">
                    <span class="text-[10px] block mb-0.5 uppercase font-bold tracking-wider" style="color:var(--text-muted)">Biaya</span>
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

            <!-- Nutrition Info -->
            @if(!empty($recipe['nutritional_info']))
                <div class="mt-8 pt-6" style="border-top:1px solid var(--border-default)">
                    <h3 class="text-base font-bold font-title mb-3" style="color:var(--text-primary)">🥗 Estimasi Gizi</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach(['calories' => 'Energi', 'protein' => 'Protein', 'carbs' => 'Karbo', 'fat' => 'Lemak'] as $key => $label)
                            <div class="pill text-center">
                                <span class="text-[9px] uppercase font-bold tracking-wider block mb-0.5" style="color:var(--text-muted)">{{ $label }}</span>
                                <span class="text-xs font-bold text-accent">{{ $recipe['nutritional_info'][$key] ?? '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Confirmation Form -->
            <div class="mt-8 pt-6 border-t" style="border-top:1px solid var(--border-default)">
                <form action="{{ route('recipes.generator.save') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Visibilitas Publik Checkbox -->
                    <div class="flex items-start p-4 rounded-xl" style="background:var(--bg-muted); border:1px solid var(--border-subtle)">
                        <input id="is_public" name="is_public" type="checkbox" value="1" checked
                            class="h-4.5 w-4.5 rounded mt-0.5" style="accent-color:var(--accent)">
                        <div class="ml-3">
                            <label for="is_public" class="text-xs font-bold block" style="color:var(--text-primary)">
                                Bagikan resep hasil AI ini ke katalog publik
                            </label>
                            <span class="text-[10px] block leading-relaxed mt-0.5" style="color:var(--text-muted)">
                                Jika dicentang, pengguna lain dapat mencari dan melihat resep ini. Jika tidak, resep ini hanya dapat diakses oleh Anda di menu "Resep Saya".
                            </span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2">
                        <button type="button" onclick="document.getElementById('cancel-form').submit();" class="w-full sm:w-auto btn-outline py-3 px-6 text-sm font-bold flex items-center justify-center space-x-2" style="border-color:var(--danger); color:var(--danger)">
                            <span>✕</span>
                            <span>Batal & Buang</span>
                        </button>
                        <button type="submit" class="w-full sm:w-auto btn-primary py-3 px-6 text-sm font-bold flex items-center justify-center space-x-2">
                            <span>💾</span>
                            <span>Simpan ke Resep Saya</span>
                        </button>
                    </div>
                </form>

                <!-- Hidden Cancel Form -->
                <form id="cancel-form" action="{{ route('recipes.generator.cancel') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
