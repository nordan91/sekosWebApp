@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-8 animate-fade-in-up">
        <span class="badge badge-accent mb-4 text-[10px]">🍳 Asisten AI</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-title" style="color:var(--text-primary)">Isi Kulkas Anda</h1>
        <p class="mt-2 text-sm max-w-lg mx-auto" style="color:var(--text-secondary)">
            Pilih sisa bahan di kulkas Anda. AI akan merancang resep lezat yang sesuai anggaran Anda.
        </p>
    </div>

    <!-- Main 2-Column Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10 animate-fade-in-up delay-100">
        <!-- Form Generator Panel (col-span-2) -->
        <div class="lg:col-span-2 surface-card p-6 sm:p-8" id="generator-form-panel">
            <form action="{{ route('recipes.generate') }}" method="POST" id="ai-generator-form" class="space-y-6">
                @csrf

                <div>
                    <h3 class="text-sm font-bold font-title mb-3 flex items-center" style="color:var(--text-primary)">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mr-2" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">1</span>
                        Pilih Bahan yang Tersedia
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                        @foreach($commonIngredients as $ingredient)
                            <label class="flex items-center p-3 rounded-lg cursor-pointer select-none transition-all group ingredient-checkbox-label" style="background:var(--bg-muted); border:1px solid var(--border-subtle)" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border-subtle)'">
                                <input type="checkbox" name="ingredients[]" value="{{ $ingredient }}" class="mr-2.5 rounded" style="accent-color:var(--accent)">
                                <span class="text-xs font-medium ingredient-name" style="color:var(--text-secondary)">{{ $ingredient }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="mt-4">
                        <label class="block text-xs font-semibold mb-1.5" style="color:var(--text-muted)">Bahan lainnya (pisah koma):</label>
                        <input id="custom_ingredients" type="text" class="input-field w-full px-4 py-2.5 text-sm" placeholder="contoh: kecap asin, udang, cabai rawit">
                    </div>
                </div>

                <div class="divider"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <h3 class="text-sm font-bold font-title mb-2.5 flex items-center" style="color:var(--text-primary)">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mr-2" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">2</span>
                            Alat Masak
                        </h3>
                        <select id="cooking_tool" name="cooking_tool" required class="input-field w-full px-4 py-2.5 text-sm">
                            <option value="Rice Cooker">Rice Cooker saja</option>
                            <option value="Kompor Gas" selected>Kompor Gas / Listrik</option>
                            <option value="Wajan / Teflon">Wajan / Teflon</option>
                            <option value="Panci">Panci Rebus</option>
                            <option value="Tanpa Alat Masak">Tanpa Alat (Cold Prep)</option>
                        </select>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold font-title mb-2.5 flex items-center" style="color:var(--text-primary)">
                            <span class="w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold mr-2" style="background:var(--accent-subtle); color:var(--accent-text); border:1px solid var(--accent-muted)">3</span>
                            Preferensi (Opsional)
                        </h3>
                        <input id="preferences" name="preferences" type="text" value="{{ old('preferences') }}" class="input-field w-full px-4 py-2.5 text-sm" placeholder="pedas, berkuah, rendah kalori...">
                    </div>
                </div>



                <button type="submit" class="w-full btn-primary py-4 text-sm font-bold flex items-center justify-center space-x-2">
                    <span class="text-lg">🍳</span>
                    <span>Rancang Masakan dengan AI</span>
                </button>
            </form>
        </div>

        <!-- Acuan Harga Panel (col-span-1) -->
        <div class="surface-card p-6 flex flex-col justify-between h-fit space-y-4">
            <div>
                <h3 class="text-sm font-bold font-title mb-3 flex items-center" style="color:var(--text-primary)">
                    <span>🪙</span>
                    <span class="ml-2">Acuan Harga Bahan 2026</span>
                </h3>
                <p class="text-xs mb-4 leading-relaxed" style="color:var(--text-secondary)">
                    Ketik bahan makanan untuk melihat estimasi harga pasar di Indonesia tahun 2026. Klik bahan untuk memasukkannya ke resep Anda!
                </p>

                <div class="space-y-3">
                    <input type="text" id="sidebar-price-search" placeholder="Cari acuan harga bahan..." class="input-field w-full px-3 py-2 text-xs" style="background:var(--bg-base)">
                    
                    <div class="flex gap-1 overflow-x-auto pb-1 scrollbar-none">
                        <button type="button" class="sidebar-category-btn px-2.5 py-1.5 rounded-lg text-[9px] font-bold transition-all bg-emerald-600 text-white" data-category="all">Semua</button>
                        <button type="button" class="sidebar-category-btn px-2.5 py-1.5 rounded-lg text-[9px] font-bold transition-all" style="background:var(--bg-muted); color:var(--text-secondary)" data-category="sembako">Sembako</button>
                        <button type="button" class="sidebar-category-btn px-2.5 py-1.5 rounded-lg text-[9px] font-bold transition-all" style="background:var(--bg-muted); color:var(--text-secondary)" data-category="protein">Protein</button>
                        <button type="button" class="sidebar-category-btn px-2.5 py-1.5 rounded-lg text-[9px] font-bold transition-all" style="background:var(--bg-muted); color:var(--text-secondary)" data-category="bumbu-sayur">Bumbu & Sayur</button>
                    </div>

                    <div class="overflow-y-auto max-h-[300px] pr-1" style="border:1px solid var(--border-default); border-radius:var(--radius-md)">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr style="background:var(--bg-muted); border-bottom:1px solid var(--border-default)">
                                    <th class="p-2 font-bold" style="color:var(--text-secondary)">Bahan</th>
                                    <th class="p-2 font-bold text-right" style="color:var(--text-secondary)">Harga 2026</th>
                                </tr>
                            </thead>
                            <tbody id="sidebar-price-body">
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="sembako" data-name="Nasi" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Beras Premium</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Nasi</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 15k - 18k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="sembako" data-name="Nasi" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Beras Medium</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Nasi</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 13k - 15k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="protein" data-name="Telur" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Telur Ayam</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Telur</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 29k - 35k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg (~2.5k/btr)</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="protein" data-name="Daging Ayam" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Daging Ayam</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 font-bold">Custom</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 38k - 45k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="protein" data-name="Tempe" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Tempe Papan</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Tempe</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 5k - 8k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per papan</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="protein" data-name="Tahu" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Tahu Putih</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Tahu</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 4k - 6k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per bks (10pcs)</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="sembako" data-name="Minyak Goreng" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Minyak Goreng</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300 font-bold">Custom</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 18k - 22k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per liter</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="bumbu-sayur" data-name="Bawang Merah" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Bawang Merah</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Bw. Merah</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 35k - 45k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="bumbu-sayur" data-name="Bawang Putih" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Bawang Putih</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Bw. Putih</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 38k - 46k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="bumbu-sayur" data-name="Cabai" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Cabai Rawit</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Cabai</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 50k - 80k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="sembako" data-name="Mie Instan" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Mie Instan</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Mie</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 3.5k - 4.5k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per bks</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="bumbu-sayur" data-name="Kangkung" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Sayur Kangkung</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Kangkung</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 3k - 5k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per ikat</span></td>
                                </tr>
                                <tr class="sidebar-price-row border-b cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="bumbu-sayur" data-name="Bayam" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Sayur Bayam</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Bayam</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 3k - 5k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per ikat</span></td>
                                </tr>
                                <tr class="sidebar-price-row cursor-pointer hover:bg-emerald-50 dark:hover:bg-emerald-950/20 transition-colors" data-category="bumbu-sayur" data-name="Sayur Kol">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">
                                        <div class="font-bold text-xs">Sayur Kol</div>
                                        <span class="text-[9px] py-0.5 px-1.5 rounded bg-emerald-100 dark:bg-emerald-900/40 text-emerald-800 dark:text-emerald-300 font-bold">Pilih Sayur Kol</span>
                                    </td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 10k - 14k <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="text-[10px]" style="color:var(--text-muted)">
                * Klik baris untuk otomatis mencentang/menambahkan bahan tersebut ke form kulkas.
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="ai-loading-overlay" class="hidden fixed inset-0 z-50 flex items-center justify-center" style="background:rgba(0,0,0,0.5); backdrop-filter:blur(4px)">
        <div class="max-w-sm w-full mx-4 p-8 surface-card text-center animate-fade-in-up" style="border-radius:var(--radius-xl)">
            <div class="relative w-16 h-16 mx-auto mb-5">
                <div class="absolute inset-0 rounded-full" style="border:3px solid var(--border-default)"></div>
                <div class="absolute inset-0 rounded-full animate-spin" style="border:3px solid var(--accent); border-top-color:transparent"></div>
            </div>
            <h2 class="text-lg font-bold font-title mb-1" style="color:var(--text-primary)">AI sedang memasak...</h2>
            <p id="rotating-loading-text" class="text-xs font-semibold text-accent h-5 transition-opacity">Membuka kulkas Anda...</p>
            <p class="text-[11px] mt-3" style="color:var(--text-muted)">Estimasi biaya, langkah memasak, dan gizi sedang dihitung.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('ai-generator-form');
    const overlay = document.getElementById('ai-loading-overlay');
    const customInput = document.getElementById('custom_ingredients');
    const textEl = document.getElementById('rotating-loading-text');
    const phrases = ["Membuka kulkas Anda...","Mengecek sisa telur...","Mencari panci bersih...","Mencocokkan bahan & alat...","Memanggil koki AI Sekos...","Meracik bumbu hemat...","Menghitung biaya pasar...","Menghitung kalori...","Hampir siap!"];
    let idx = 0;

    if (form && overlay) {
        form.addEventListener('submit', (e) => {
            if (customInput && customInput.value.trim()) {
                customInput.value.split(',').forEach(v => {
                    if (v.trim()) { const h = document.createElement('input'); h.type='hidden'; h.name='ingredients[]'; h.value=v.trim(); form.appendChild(h); }
                });
            }
            let has = false;
            document.querySelectorAll('input[name="ingredients[]"]').forEach(el => { if (el.type==='hidden'||el.checked) has=true; });
            if (!has) { e.preventDefault(); alert("Pilih minimal 1 bahan!"); return; }
            overlay.classList.remove('hidden');
            setInterval(() => { idx=(idx+1)%phrases.length; textEl.style.opacity=0; setTimeout(()=>{textEl.innerText=phrases[idx];textEl.style.opacity=1;},250); }, 2500);
        });
    }

    // Sidebar Acuan Harga Search & Category Filter
    const searchInput = document.getElementById('sidebar-price-search');
    const categoryBtns = document.querySelectorAll('.sidebar-category-btn');
    const priceRows = document.querySelectorAll('.sidebar-price-row');

    let currentCategory = 'all';
    let currentSearchQuery = '';

    function filterPrices() {
        priceRows.forEach(row => {
            const rowText = row.innerText.toLowerCase();
            const rowCategory = row.getAttribute('data-category');
            
            const matchesCategory = (currentCategory === 'all' || rowCategory === currentCategory);
            const matchesSearch = rowText.includes(currentSearchQuery);

            if (matchesCategory && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            currentSearchQuery = e.target.value.toLowerCase().trim();
            filterPrices();
        });
    }

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            categoryBtns.forEach(b => {
                b.classList.remove('bg-emerald-600', 'text-white');
                b.style.background = 'var(--bg-muted)';
                b.style.color = 'var(--text-secondary)';
            });
            btn.classList.add('bg-emerald-600', 'text-white');
            btn.style.background = '';
            btn.style.color = '';

            currentCategory = btn.getAttribute('data-category');
            filterPrices();
        });
    });

    // Row Click Interactivity: Auto-select or Add to custom
    priceRows.forEach(row => {
        row.addEventListener('click', () => {
            const targetName = row.getAttribute('data-name');
            
            // 1. Try to find corresponding checkbox by checking ingredient-name text content
            let foundCheckbox = false;
            document.querySelectorAll('.ingredient-checkbox-label').forEach(label => {
                const nameSpan = label.querySelector('.ingredient-name');
                if (nameSpan && nameSpan.innerText.toLowerCase().trim() === targetName.toLowerCase().trim()) {
                    const checkbox = label.querySelector('input[type="checkbox"]');
                    if (checkbox) {
                        checkbox.checked = true;
                        
                        // Add flash animation / highlight effect
                        label.style.transform = 'scale(0.95)';
                        label.style.borderColor = 'var(--accent)';
                        label.style.background = 'var(--accent-subtle)';
                        setTimeout(() => {
                            label.style.transform = '';
                        }, 150);
                        
                        foundCheckbox = true;
                    }
                }
            });

            // 2. If no checkbox matches, append it to custom ingredients input
            if (!foundCheckbox && customInput) {
                const currentVal = customInput.value.trim();
                const cleanedTargetName = targetName.trim();
                
                if (currentVal === '') {
                    customInput.value = cleanedTargetName;
                } else {
                    // Check if it already exists in custom ingredients
                    const items = currentVal.split(',').map(i => i.trim().toLowerCase());
                    if (!items.includes(cleanedTargetName.toLowerCase())) {
                        customInput.value = currentVal + ', ' + cleanedTargetName;
                    }
                }
                
                // Highlight input field
                customInput.focus();
                customInput.style.borderColor = 'var(--accent)';
                setTimeout(() => {
                    customInput.style.borderColor = '';
                }, 1000);
            }
        });
    });
});
</script>
@endsection
