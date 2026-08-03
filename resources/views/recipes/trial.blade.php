@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-8 animate-fade-in-up">
        <span class="badge badge-accent mb-4 text-[10px] font-bold uppercase tracking-wider">🎁 Uji Coba Mode Tamu</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-title" style="color:var(--text-primary)">Coba AI SekosWeb</h1>
        <p class="mt-2 text-sm max-w-lg mx-auto" style="color:var(--text-secondary)">
            Masukkan sisa bahan masakan Anda untuk diolah oleh kecerdasan buatan Gemini AI secara gratis (3x kesempatan trial).
        </p>
        @php
            $trialCount = session('guest_trial_count', 0);
            $remaining = max(0, 3 - $trialCount);
        @endphp
        <div class="mt-4 flex justify-center">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold shadow-sm" style="background:var(--accent-subtle); color:var(--accent-text); border: 1px solid var(--accent-muted)">
                <span>⚡</span> Sisa Kesempatan Uji Coba: <strong class="text-accent">{{ $remaining }} / 3</strong>
            </span>
        </div>
    </div>

    <!-- Trial Form card -->
    <div class="surface-card p-6 sm:p-8 animate-fade-in-up delay-100" style="border: 2px solid var(--accent); background: var(--bg-surface)">
        @if(session('error'))
            <div class="p-4 mb-6 rounded-xl text-sm font-semibold flex items-center gap-2" style="background:var(--danger-muted); color:var(--danger)">
                <span>⚠️</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <form action="{{ route('recipes.trial.generate') }}" method="POST" id="trial-generator-form" class="space-y-6">
            @csrf

            <!-- Step 1: Ingredients -->
            <div>
                <h3 class="text-sm font-bold font-title mb-3 flex items-center" style="color:var(--text-primary)">
                    <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mr-2" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">1</span>
                    Pilih Bahan di Dapur Anda
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($commonIngredients as $ingredient)
                        <button type="button" class="trial-ing-btn px-4 py-2 text-xs rounded-full border transition-all font-semibold select-none cursor-pointer" 
                            style="background:var(--bg-muted); border-color:var(--border-default); color:var(--text-primary);"
                            data-ingredient="{{ $ingredient }}"
                            onclick="toggleIngredientTrial(this)">
                            {{ $ingredient }}
                        </button>
                    @endforeach
                </div>
                <!-- Container for hidden inputs -->
                <div id="trial-inputs-container"></div>
                
                <div class="mt-4">
                    <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-muted)">Atau tambahkan bahan lain sendiri (pisahkan dengan koma):</label>
                    <input id="custom_ingredients" type="text" class="input-field w-full px-4 py-2.5 text-sm" placeholder="contoh: saus sambal, brokoli, bakso sapi">
                </div>
                @error('ingredients')
                    <span class="text-xs text-red-500 block mt-1">{{ $message }}</span>
                @enderror
            </div>

            <div class="divider" style="border-top: 1px solid var(--border-subtle)"></div>

            <!-- Step 2: Tools & Options -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <h3 class="text-sm font-bold font-title mb-2.5 flex items-center" style="color:var(--text-primary)">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mr-2" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">2</span>
                        Pilih Alat Masak Utama
                    </h3>
                    <select name="cooking_tool" required class="input-field w-full px-4 py-2.5 text-sm">
                        <option value="Rice Cooker">Rice Cooker</option>
                        <option value="Kompor Gas" selected>Kompor Gas / Wajan</option>
                        <option value="Panci">Panci Rebus</option>
                        <option value="Tanpa Alat Masak">Tanpa Alat Masak (Cold Prep)</option>
                    </select>
                </div>
                <div>
                    <h3 class="text-sm font-bold font-title mb-2.5 flex items-center" style="color:var(--text-primary)">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mr-2" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">3</span>
                        Preferensi Rasa / Gizi (Opsional)
                    </h3>
                    <input name="preferences" type="text" value="{{ old('preferences') }}" class="input-field w-full px-4 py-2.5 text-sm" placeholder="contoh: pedas manis, gurih, ramah anak...">
                </div>
            </div>

            <button type="submit" class="w-full btn-primary py-4 text-sm font-bold flex items-center justify-center space-x-2 shadow-md">
                <span class="text-lg">⚡</span>
                <span>Hasilkan Resep Demo AI</span>
            </button>
        </form>
    </div>

    <!-- Info banner -->
    <div class="mt-6 p-4 rounded-xl text-xs leading-relaxed text-center" style="background:var(--bg-muted); color:var(--text-secondary); border:1px solid var(--border-default)">
        ℹ️ <strong>Tips:</strong> Setelah demo selesai, Anda dapat langsung mendaftarkan akun gratis agar resep demo tersebut disimpan otomatis ke dashboard pribadi Anda!
    </div>

    <!-- Loading Overlay -->
    <div id="ai-loading-overlay" class="hidden fixed inset-0 z-50 flex items-center justify-center" style="background:rgba(0,0,0,0.6); backdrop-filter:blur(4px)">
        <div class="max-w-sm w-full mx-4 p-8 surface-card text-center animate-fade-in-up" style="border-radius:var(--radius-xl)">
            <div class="relative w-16 h-16 mx-auto mb-5">
                <div class="absolute inset-0 rounded-full" style="border:3px solid var(--border-default)"></div>
                <div class="absolute inset-0 rounded-full animate-spin" style="border:3px solid var(--accent); border-top-color:transparent"></div>
            </div>
            <h2 class="text-lg font-bold font-title mb-1" style="color:var(--text-primary)">AI sedang meracik resep...</h2>
            <p id="rotating-loading-text" class="text-xs font-semibold text-accent h-5 transition-opacity">Membuka kulkas mode tamu...</p>
            <p class="text-[10px] mt-3" style="color:var(--text-muted)">Ini akan memakan waktu sekitar 3-5 detik saja.</p>
        </div>
    </div>
</div>

<script>
function toggleIngredientTrial(btn) {
    const ingredient = btn.getAttribute('data-ingredient');
    const container = document.getElementById('trial-inputs-container');
    let hiddenInput = document.getElementById('trial-hidden-' + ingredient);
    
    if (hiddenInput) {
        hiddenInput.remove();
        btn.style.background = 'var(--bg-muted)';
        btn.style.borderColor = 'var(--border-default)';
        btn.style.color = 'var(--text-primary)';
    } else {
        hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'ingredients[]';
        hiddenInput.value = ingredient;
        hiddenInput.id = 'trial-hidden-' + ingredient;
        container.appendChild(hiddenInput);
        
        btn.style.background = 'var(--accent)';
        btn.style.borderColor = 'var(--accent)';
        btn.style.color = '#ffffff';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('trial-generator-form');
    const overlay = document.getElementById('ai-loading-overlay');
    const customInput = document.getElementById('custom_ingredients');
    const textEl = document.getElementById('rotating-loading-text');
    const phrases = [
        "Membuka kulkas mode tamu...",
        "Mengumpulkan bahan masakan...",
        "Memanggil koki AI SekosWeb...",
        "Memformulasikan bumbu lokal...",
        "Menaksir estimasi harga bahan...",
        "Hampir siap menyajikan!"
    ];
    let idx = 0;

    // Initialize first ingredient as selected by default
    const defaultBtn = document.querySelector('.trial-ing-btn[data-ingredient="Telur"]');
    if (defaultBtn) {
        toggleIngredientTrial(defaultBtn);
    }

    if (form && overlay) {
        form.addEventListener('submit', (e) => {
            // Append custom ingredients
            if (customInput && customInput.value.trim()) {
                customInput.value.split(',').forEach(v => {
                    if (v.trim()) {
                        const h = document.createElement('input');
                        h.type = 'hidden';
                        h.name = 'ingredients[]';
                        h.value = v.trim();
                        form.appendChild(h);
                    }
                });
            }

            // Check if any ingredients chosen
            let has = false;
            document.querySelectorAll('input[name="ingredients[]"]').forEach(el => {
                if (el.type === 'hidden' || el.checked) has = true;
            });

            if (!has) {
                e.preventDefault();
                alert("Pilih minimal 1 bahan makanan untuk uji coba!");
                return;
            }

            overlay.classList.remove('hidden');
            setInterval(() => {
                idx = (idx + 1) % phrases.length;
                textEl.style.opacity = 0;
                setTimeout(() => {
                    textEl.innerText = phrases[idx];
                    textEl.style.opacity = 1;
                }, 250);
            }, 2500);
        });
    }
});
</script>
@endsection
