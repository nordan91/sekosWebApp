@extends('layouts.app')

@section('content')
<div class="mb-8 animate-fade-in-up">
    <h1 class="text-3xl font-extrabold font-title" style="color:var(--text-primary)">❤️ Resep Favorit Saya</h1>
    <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Kumpulan resep masakan kosan yang telah Anda simpan.</p>
</div>

@if($savedRecipes->isEmpty())
    <div class="surface-card p-16 text-center max-w-lg mx-auto">
        <span class="text-5xl block mb-4 animate-float">💔</span>
        <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">Belum Ada Resep Favorit</h3>
        <p class="text-sm mb-6" style="color:var(--text-muted)">
            Daftar ini masih kosong. Cari resep yang Anda sukai di Jelajah Resep, lalu tandai sebagai favorit!
        </p>
        <a href="{{ route('recipes.index') }}" class="btn-primary px-6 py-3 text-sm inline-block">Mulai Cari Resep</a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($savedRecipes as $recipe)
            <div class="surface-card overflow-hidden card-hover flex flex-col h-full group">
                <div class="h-36 relative flex items-center justify-center overflow-hidden" style="background:var(--bg-muted); border-bottom:1px solid var(--border-subtle)">
                    @if($recipe->image_url)
                        <img src="{{ $recipe->image_url }}" alt="{{ $recipe->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center food-pattern">
                            <span class="text-5xl emoji-hover">{{ $recipe->is_ai_generated ? '🤖' : '🍛' }}</span>
                        </div>
                    @endif
                    <span class="badge badge-accent absolute top-3 left-3">{{ $recipe->cooking_tool }}</span>
                    <form action="{{ route('recipes.favorite.remove', $recipe) }}" method="POST" class="absolute top-3 right-3">
                        @csrf
                        <button type="submit" class="w-8 h-8 rounded-full flex items-center justify-center text-xs transition-all" style="background:var(--bg-surface); border:1px solid var(--border-default); color:var(--danger)" title="Hapus dari Favorit">✕</button>
                    </form>
                </div>

                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="text-base font-bold font-title mb-1.5 group-hover:text-accent transition-colors" style="color:var(--text-primary)">{{ $recipe->title }}</h3>
                    <p class="text-xs line-clamp-2 leading-relaxed flex-grow mb-4" style="color:var(--text-secondary)">{{ $recipe->description }}</p>
                    <div class="flex items-center justify-between pt-3 text-xs" style="border-top:1px solid var(--border-subtle)">
                        <span style="color:var(--text-muted)">⏱ {{ $recipe->cooking_time }} mnt</span>
                        <span class="font-bold text-accent">Rp {{ number_format($recipe->estimated_cost, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('recipes.show', $recipe) }}" class="mt-4 btn-outline w-full py-2.5 text-xs text-center block">Lihat Resep</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-10 flex justify-center">{{ $savedRecipes->links() }}</div>
@endif
@endsection
