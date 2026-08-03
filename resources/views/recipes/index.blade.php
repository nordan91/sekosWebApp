@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 animate-fade-in-up gap-4">
    <div>
        <h1 class="text-3xl font-extrabold font-title" style="color:var(--text-primary)">Jelajahi Resep Komunitas</h1>
        <p class="mt-1.5 text-sm" style="color:var(--text-secondary)">Temukan inspirasi masakan murah, lezat, dan ramah kantong.</p>
    </div>
    <div class="flex-shrink-0">
        <a href="{{ route('recipes.create') }}" class="btn-primary px-5 py-3 text-xs flex items-center justify-center space-x-1.5">
            <span>✍️</span><span>Tulis Resep Sendiri</span>
        </a>
    </div>
</div>

<!-- Search & Filters -->
<div class="surface-card p-5 mb-8 animate-fade-in-up delay-100">
    <form action="{{ route('recipes.index') }}" method="GET" class="flex flex-col lg:flex-row gap-3">
        <div class="flex-grow relative">
            <svg class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:var(--text-muted)"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input name="search" type="text" value="{{ request('search') }}" class="input-field w-full pl-10 pr-4 py-2.5 text-sm" placeholder="Cari resep (misal: nasi goreng, telur)...">
        </div>
        <select name="tool" class="input-field px-3 py-2.5 text-sm lg:w-44">
            @foreach($tools as $tool)
                <option value="{{ $tool }}" {{ request('tool') == $tool ? 'selected' : '' }}>{{ $tool == 'Semua' ? 'Semua Alat' : $tool }}</option>
            @endforeach
        </select>
        <select name="budget" class="input-field px-3 py-2.5 text-sm lg:w-44">
            <option value="">Semua Budget</option>
            <option value="under-10" {{ request('budget') == 'under-10' ? 'selected' : '' }}>&lt; Rp 10.000</option>
            <option value="10-25" {{ request('budget') == '10-25' ? 'selected' : '' }}>Rp 10rb - 25rb</option>
            <option value="over-25" {{ request('budget') == 'over-25' ? 'selected' : '' }}>&gt; Rp 25.000</option>
        </select>
        <select name="time" class="input-field px-3 py-2.5 text-sm lg:w-44">
            <option value="">Semua Waktu</option>
            <option value="quick" {{ request('time') == 'quick' ? 'selected' : '' }}>&le; 10 menit</option>
            <option value="medium" {{ request('time') == 'medium' ? 'selected' : '' }}>11-20 menit</option>
            <option value="long" {{ request('time') == 'long' ? 'selected' : '' }}>&gt; 20 menit</option>
        </select>
        <button type="submit" class="btn-primary px-6 py-2.5 text-sm">Filter</button>
    </form>
</div>

<!-- Grid -->
@if($recipes->isEmpty())
    <div class="surface-card p-16 text-center max-w-lg mx-auto">
        <span class="text-5xl block mb-4 animate-float">🔍</span>
        <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">Tidak Ada Hasil</h3>
        <p class="text-sm mb-6" style="color:var(--text-muted)">Coba ubah filter pencarian atau buat resep baru dengan AI.</p>
        <a href="{{ route('recipes.index') }}" class="btn-outline px-5 py-2.5 text-xs inline-block">Reset Filter</a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($recipes as $recipe)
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
                    @if($recipe->is_ai_generated)
                        <span class="badge badge-muted absolute top-3 right-3">AI</span>
                    @else
                        <span class="badge badge-accent absolute top-3 right-3">Kustom</span>
                    @endif
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="text-base font-bold font-title mb-1 group-hover:text-accent transition-colors" style="color:var(--text-primary)">{{ $recipe->title }}</h3>
                    @if(!$recipe->is_ai_generated)
                        <span class="text-[10px] font-medium block mb-2.5" style="color:var(--text-muted)">
                            Oleh: <span class="font-bold" style="color:var(--text-secondary)">{{ $recipe->user->name ?? 'Pengguna Sekos' }}</span>
                        </span>
                    @else
                        <span class="text-[10px] font-medium block mb-2.5" style="color:var(--text-muted)">
                            Oleh: <span class="font-bold text-accent">Koki AI Sekos</span>
                        </span>
                    @endif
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
    <div class="mt-10 flex justify-center">{{ $recipes->links() }}</div>
@endif
@endsection
