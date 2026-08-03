@extends('layouts.app')

@section('content')
<!-- ═══════════════ HERO SECTION ═══════════════ -->
<section class="relative py-16 sm:py-24 overflow-hidden food-pattern rounded-3xl mb-16" style="background: linear-gradient(135deg, var(--bg-muted) 0%, var(--bg-subtle) 100%); border:1px solid var(--border-default); box-shadow: var(--shadow-md)">
    <div class="relative z-10 text-center max-w-3xl mx-auto px-6">
        <div class="animate-fade-in-up">
            <span class="badge badge-accent mb-5 text-[11px] font-bold tracking-wider uppercase">
                ✨ Smart Eating & Kitchen Optimization System
            </span>
        </div>

        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black font-title leading-[1.1] tracking-tight animate-fade-in-up delay-100" style="color:var(--text-primary)">
            Optimalkan Dapur,<br>
            <span class="text-accent">Masak Hemat & Sehat</span>
        </h1>

        <p class="mt-5 text-base sm:text-lg leading-relaxed max-w-xl mx-auto animate-fade-in-up delay-200" style="color:var(--text-secondary)">
            Selamat datang di <strong>SekosWeb</strong>. Kami membantu Anda merencanakan menu harian secara cerdas, menghemat belanja pangan, dan mengolah bahan sisa kulkas menjadi hidangan lezat berbekal teknologi kecerdasan buatan (AI).
        </p>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3 animate-fade-in-up delay-300">
            <a href="{{ route('recipes.index') }}" class="btn-primary px-8 py-3.5 text-sm font-semibold w-full sm:w-auto text-center shadow-lg">
                Jelajahi Resep Komunitas
            </a>
            @auth
                <a href="{{ route('recipes.generator') }}" class="btn-outline px-8 py-3.5 text-sm font-semibold w-full sm:w-auto text-center flex items-center justify-center gap-2">
                    🍳 Mulai Buat Resep AI
                </a>
            @else
                <a href="{{ route('recipes.trial') }}" class="btn-outline px-8 py-3.5 text-sm font-semibold w-full sm:w-auto text-center flex items-center justify-center gap-2" style="background:var(--bg-surface); border-color:var(--border-default)">
                    ⚡ Coba Demo AI Gratis
                </a>
            @endauth
        </div>
    </div>

    <!-- Decorative floating emojis -->
    <div class="absolute top-8 left-8 text-4xl opacity-15 animate-float hidden sm:block" style="animation-delay: 0s">🍚</div>
    <div class="absolute top-16 right-12 text-3xl opacity-15 animate-float hidden sm:block" style="animation-delay: 1s">🥚</div>
    <div class="absolute bottom-10 left-16 text-3xl opacity-15 animate-float hidden sm:block" style="animation-delay: 2s">🍜</div>
    <div class="absolute bottom-8 right-8 text-4xl opacity-15 animate-float hidden sm:block" style="animation-delay: 0.5s">🥬</div>
</section>

<!-- ═══════════════ STATS BAR ═══════════════ -->
<section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-16 animate-fade-in-up delay-200">
    <div class="surface-card p-5 text-center card-hover">
        <span class="text-2xl sm:text-3xl font-black font-title text-accent block">Rp 8rb</span>
        <span class="text-[11px] font-medium mt-1 block" style="color:var(--text-muted)">Resep Termurah</span>
    </div>
    <div class="surface-card p-5 text-center card-hover">
        <span class="text-2xl sm:text-3xl font-black font-title text-accent block">5 mnt</span>
        <span class="text-[11px] font-medium mt-1 block" style="color:var(--text-muted)">Tercepat Dimasak</span>
    </div>
    <div class="surface-card p-5 text-center card-hover">
        <span class="text-2xl sm:text-3xl font-black font-title text-accent block">Gemini 2.5</span>
        <span class="text-[11px] font-medium mt-1 block" style="color:var(--text-muted)">Teknologi AI Terkini</span>
    </div>
    <div class="surface-card p-5 text-center card-hover">
        <span class="text-2xl sm:text-3xl font-black font-title text-accent block">100% Pas</span>
        <span class="text-[11px] font-medium mt-1 block" style="color:var(--text-muted)">Kepatuhan Budget AI</span>
    </div>
</section>

<!-- ═══════════════ AI FEATURES ═══════════════ -->
<section class="mb-16">
    <div class="text-center mb-10">
        <h2 class="text-2xl sm:text-3xl font-extrabold font-title" style="color:var(--text-primary)">Dua Fitur AI Andalan</h2>
        <p class="mt-2 text-sm" style="color:var(--text-secondary)">Teknologi kecerdasan buatan yang memahami kebutuhan manajemen makanan harian Anda.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Feature 1 -->
        <div class="surface-card p-8 card-hover group relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-5 group-hover:opacity-10 transition-opacity" style="background:var(--accent); transform: translate(30%, -30%)"></div>
            <div class="relative z-10">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-5 text-2xl emoji-hover" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">🍳</div>
                <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">AI "Isi Kulkas Anda"</h3>
                <p class="text-sm leading-relaxed mb-5" style="color:var(--text-secondary)">
                    Punya telur, mie instan, dan kecap? Centang bahan yang Anda miliki, pilih alat masak, dan AI akan merancang resep lengkap dengan langkah memasak, estimasi biaya, dan informasi gizi.
                </p>
                @auth
                    <a href="{{ route('recipes.generator') }}" class="link-animated text-sm">Buka Generator AI &rarr;</a>
                @else
                    <a href="{{ route('recipes.trial') }}" class="link-animated text-sm">Coba AI Demo Gratis &rarr;</a>
                @endauth
            </div>
        </div>

        <!-- Feature 2 -->
        <div class="surface-card p-8 card-hover group relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-5 group-hover:opacity-10 transition-opacity" style="background:var(--accent); transform: translate(30%, -30%)"></div>
            <div class="relative z-10">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-5 text-2xl emoji-hover" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">📅</div>
                <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">AI Budget Meal Planner</h3>
                <p class="text-sm leading-relaxed mb-5" style="color:var(--text-secondary)">
                    Tentukan budget belanja Anda (misal Rp 150.000 untuk 5 hari). AI akan menyusun jadwal makan pagi-siang-malam, daftar belanja pasar, dan tips hemat belanja.
                </p>
                @auth
                    <a href="{{ route('meal-planner.index') }}" class="link-animated text-sm">Buka Meal Planner &rarr;</a>
                @else
                    <a href="{{ route('login') }}" class="link-animated text-sm">Masuk untuk Mencoba &rarr;</a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════ FEATURED RECIPES ═══════════════ -->
<section class="mb-16">
    <div class="flex items-baseline justify-between mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold font-title" style="color:var(--text-primary)">Menu Populer</h2>
            <p class="text-sm mt-1" style="color:var(--text-muted)">Resep favorit yang dikurasi dan disukai oleh komunitas.</p>
        </div>
        <a href="{{ route('recipes.index') }}" class="link-animated text-sm hidden sm:inline">Lihat Semua &rarr;</a>
    </div>

    @if($featuredRecipes->isEmpty())
        <div class="surface-card p-16 text-center">
            <span class="text-5xl block mb-4 animate-float">🍽️</span>
            <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">Belum Ada Resep</h3>
            <p class="text-sm mb-6" style="color:var(--text-muted)">Database resep masih kosong. Coba buat resep pertama Anda menggunakan AI!</p>
            @auth
                <a href="{{ route('recipes.generator') }}" class="btn-primary px-6 py-3 text-sm inline-block">Buat Resep AI Pertama</a>
            @else
                <a href="{{ route('register') }}" class="btn-primary px-6 py-3 text-sm inline-block">Daftar untuk Memulai</a>
            @endauth
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredRecipes as $index => $recipe)
                <div class="surface-card overflow-hidden card-hover flex flex-col h-full group animate-fade-in-up delay-{{ ($index + 1) * 100 }}">
                    <!-- Visual Header -->
                    <div class="h-36 relative flex items-center justify-center" style="background:var(--bg-muted); border-bottom: 1px solid var(--border-subtle)">
                        <span class="text-5xl emoji-hover">🍛</span>
                        <span class="badge badge-accent absolute top-3 right-3">{{ $recipe->cooking_tool }}</span>
                    </div>

                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="text-base font-bold font-title mb-1.5 group-hover:text-accent transition-colors" style="color:var(--text-primary)">
                            {{ $recipe->title }}
                        </h3>
                        <p class="text-xs line-clamp-2 leading-relaxed flex-grow mb-4" style="color:var(--text-secondary)">
                            {{ $recipe->description }}
                        </p>

                        <div class="flex items-center justify-between pt-3 text-xs" style="border-top:1px solid var(--border-subtle)">
                            <span class="flex items-center" style="color:var(--text-muted)">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $recipe->cooking_time }} mnt
                            </span>
                            <span class="font-bold text-accent">Rp {{ number_format($recipe->estimated_cost, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('recipes.show', $recipe) }}" class="mt-4 btn-outline w-full py-2.5 text-xs text-center block">
                            Lihat Resep
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- ═══════════════ FAQ SECTION ═══════════════ -->
<section class="mb-16 font-title">
    <div class="text-center mb-10">
        <h2 class="text-2xl sm:text-3xl font-extrabold font-title" style="color:var(--text-primary)">Pertanyaan Umum (FAQ)</h2>
        <p class="mt-2 text-sm" style="color:var(--text-secondary)">Temukan jawaban atas pertanyaan seputar penggunaan sistem pintar kami.</p>
    </div>

    <div class="max-w-3xl mx-auto space-y-4">
        <!-- FAQ 1 -->
        <details class="group surface-card p-5 cursor-pointer transition-all" style="background:var(--bg-surface)">
            <summary class="flex justify-between items-center font-bold text-sm select-none" style="color:var(--text-primary)">
                <span>Apa itu SekosWeb?</span>
                <span class="transition-transform duration-300 group-open:rotate-180 text-accent text-lg">&darr;</span>
            </summary>
            <p class="mt-3 text-xs leading-relaxed" style="color:var(--text-secondary)">
                SekosWeb merupakan singkatan dari <strong>Smart Eating & Kitchen Optimization System</strong> berbasis web. Aplikasi ini dirancang untuk membantu masyarakat umum, keluarga, maupun individu dalam mengelola pengeluaran konsumsi pangan, menyusun jadwal menu masakan harian/mingguan (Meal Planner), serta memanfaatkan bahan sisa kulkas agar menekan limbah makanan (*food waste*) dibantu kecerdasan buatan (AI).
            </p>
        </details>

        <!-- FAQ 2 -->
        <details class="group surface-card p-5 cursor-pointer transition-all" style="background:var(--bg-surface)">
            <summary class="flex justify-between items-center font-bold text-sm select-none" style="color:var(--text-primary)">
                <span>Apakah aplikasi ini berbayar atau gratis?</span>
                <span class="transition-transform duration-300 group-open:rotate-180 text-accent text-lg">&darr;</span>
            </summary>
            <p class="mt-3 text-xs leading-relaxed" style="color:var(--text-secondary)">
                Aplikasi SekosWeb <strong>100% gratis digunakan</strong> oleh masyarakat umum. Bagi pengunjung biasa, Anda dapat mencoba fitur generator resep AI sebanyak 3 kali dalam mode tamu. Untuk menggunakan fitur AI tanpa batas, menyimpan resep, dan menggunakan AI Meal Planner, Anda cukup mendaftarkan akun gratis.
            </p>
        </details>

        <!-- FAQ 3 -->
        <details class="group surface-card p-5 cursor-pointer transition-all" style="background:var(--bg-surface)">
            <summary class="flex justify-between items-center font-bold text-sm select-none" style="color:var(--text-primary)">
                <span>Bagaimana cara kerja fitur "Isi Kulkas" berbasis AI?</span>
                <span class="transition-transform duration-300 group-open:rotate-180 text-accent text-lg">&darr;</span>
            </summary>
            <p class="mt-3 text-xs leading-relaxed" style="color:var(--text-secondary)">
                Cukup centang atau klik bahan makanan apa saja yang tersisa di dapur Anda, lalu pilih alat masak utama yang Anda miliki (seperti Rice Cooker atau wajan biasa). AI kami yang ditenagai oleh model Google Gemini akan secara instan memformulasikan resep kreatif yang lezat, lengkap dengan takaran gizi dan estimasi harga belanjanya di pasar lokal.
            </p>
        </details>

        <!-- FAQ 4 -->
        <details class="group surface-card p-5 cursor-pointer transition-all" style="background:var(--bg-surface)">
            <summary class="flex justify-between items-center font-bold text-sm select-none" style="color:var(--text-primary)">
                <span>Bagaimana AI menjamin Meal Plan sesuai anggaran (Budget Constraint)?</span>
                <span class="transition-transform duration-300 group-open:rotate-180 text-accent text-lg">&darr;</span>
            </summary>
            <p class="mt-3 text-xs leading-relaxed" style="color:var(--text-secondary)">
                Pada modul *Meal Planner*, Anda memasukkan batasan anggaran (misal Rp 150.000) dan jumlah hari. Mesin AI kami memadukan algoritma pemetaan harga pasar Indonesia terkini dengan instruksi pembatasan anggaran yang ketat pada AI prompt untuk menjamin rencana menu makan harian serta daftar belanja pasar Anda tidak melebihi nominal anggaran yang ditentukan.
            </p>
        </details>

        <!-- FAQ 5 -->
        <details class="group surface-card p-5 cursor-pointer transition-all" style="background:var(--bg-surface)">
            <summary class="flex justify-between items-center font-bold text-sm select-none" style="color:var(--text-primary)">
                <span>Apakah saya bisa menambahkan resep masakan pribadi saya?</span>
                <span class="transition-transform duration-300 group-open:rotate-180 text-accent text-lg">&darr;</span>
            </summary>
            <p class="mt-3 text-xs leading-relaxed" style="color:var(--text-secondary)">
                Tentu saja! SekosWeb mendukung pembuatan resep kustom di mana Anda dapat menulis resep buatan Anda sendiri, mengunggah foto makanan, dan menyimpannya secara privat atau membagikannya secara publik ke katalog resep komunitas agar dapat di-bookmark dan dimasak oleh pengguna lain.
            </p>
        </details>
    </div>
</section>
@endsection
