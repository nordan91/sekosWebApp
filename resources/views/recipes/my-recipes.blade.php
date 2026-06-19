@extends('layouts.app')

@section('content')
<div class="mb-8 animate-fade-in-up">
    <h1 class="text-3xl font-extrabold font-title" style="color:var(--text-primary)">✍️ Resep Saya</h1>
    <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Koleksi masakan kreasi Anda, baik resep kustom maupun rancangan AI.</p>
</div>

@if($recipes->isEmpty())
    <div class="surface-card p-16 text-center max-w-lg mx-auto">
        <span class="text-5xl block mb-4 animate-float">🍽️</span>
        <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">Belum Ada Resep</h3>
        <p class="text-sm mb-6" style="color:var(--text-muted)">
            Anda belum menulis resep kustom atau menyimpan resep hasil AI.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('recipes.create') }}" class="btn-primary px-5 py-3 text-xs">Tulis Resep Mandiri</a>
            <a href="{{ route('recipes.generator') }}" class="btn-outline px-5 py-3 text-xs">Buat Resep AI</a>
        </div>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($recipes as $recipe)
            <div class="surface-card overflow-hidden card-hover flex flex-col h-full group">
                <!-- Visual Header -->
                <div class="h-36 relative flex items-center justify-center overflow-hidden" style="background:var(--bg-muted); border-bottom:1px solid var(--border-subtle)">
                    @if($recipe->image_url)
                        <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center food-pattern">
                            <span class="text-5xl emoji-hover">{{ $recipe->is_ai_generated ? '🤖' : '🍛' }}</span>
                        </div>
                    @endif
                    
                    <!-- Badges -->
                    <span class="badge badge-accent absolute top-3 left-3">{{ $recipe->cooking_tool }}</span>
                    @if($recipe->is_ai_generated)
                        <span class="badge badge-muted absolute top-3 right-3">AI</span>
                    @else
                        <span class="badge badge-accent absolute top-3 right-3">Kustom</span>
                    @endif
                    
                    @if(!$recipe->is_public)
                        <span class="badge absolute bottom-3 right-3" style="background:var(--danger-muted); color:var(--danger); border-color:rgba(220,38,38,0.2)">Privat</span>
                    @endif
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="text-base font-bold font-title mb-1.5 group-hover:text-accent transition-colors" style="color:var(--text-primary)">
                        {{ $recipe->title }}
                    </h3>
                    <p class="text-xs line-clamp-2 leading-relaxed flex-grow mb-4" style="color:var(--text-secondary)">
                        {{ $recipe->description }}
                    </p>

                    <div class="flex items-center justify-between pt-3 text-xs" style="border-top:1px solid var(--border-subtle)">
                        <span style="color:var(--text-muted)">⏱ {{ $recipe->cooking_time }} mnt</span>
                        <span class="font-bold text-accent">Rp {{ number_format($recipe->estimated_cost, 0, ',', '.') }}</span>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-2 gap-2 mt-4 pt-4" style="border-top:1px dashed var(--border-default)">
                        <a href="{{ route('recipes.edit', $recipe) }}" class="btn-outline py-2 text-xs text-center flex items-center justify-center space-x-1">
                            <span>✏️</span><span>Ubah</span>
                        </a>
                        <form action="{{ route('recipes.destroy', $recipe) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus resep ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full btn-outline py-2 text-xs flex items-center justify-center space-x-1" style="color:var(--danger); border-color:var(--border-default)">
                                <span>✕</span><span>Hapus</span>
                            </button>
                        </form>
                    </div>

                    <a href="{{ route('recipes.show', $recipe) }}" class="mt-2.5 btn-primary w-full py-2 text-xs text-center block">
                        Lihat Resep
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-10 flex justify-center">{{ $recipes->links() }}</div>
@endif
@endsection
