@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-8 animate-fade-in-up">
        <span class="badge badge-accent mb-4 text-[10px]">📅 Perencana Belanja AI</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-title" style="color:var(--text-primary)">Rencana Makan & Budget AI</h1>
        <p class="mt-2 text-sm max-w-lg mx-auto" style="color:var(--text-secondary)">
            Tentukan budget belanja Anda. AI Sekos akan menyusun menu makan harian dan merangkum daftar belanja pasar yang paling ekonomis.
        </p>
    </div>

    <!-- Top Grid: Form and active summary -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10 animate-fade-in-up delay-100">
        <!-- Form Generator Panel -->
        <div class="surface-card p-6 h-fit space-y-6">
            <div>
                <h2 class="text-base font-bold font-title mb-5 flex items-center" style="color:var(--text-primary)">
                    <span>📅</span>
                    <span class="ml-2">Atur Menu Baru</span>
                </h2>

                <form action="{{ route('meal-planner.generate') }}" method="POST" id="meal-planner-form" class="space-y-4">
                    @csrf

                    <div>
                        <label for="weekly_budget" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Anggaran Belanja (Rupiah):</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none" style="color:var(--text-muted)"><span class="text-sm">Rp</span></div>
                            <input id="weekly_budget" name="weekly_budget" type="number" required 
                                value="{{ old('weekly_budget', $latestPlan->weekly_budget ?? 100000) }}"
                                min="30000" max="500000" step="5000"
                                class="input-field block w-full pl-10 pr-4 py-3 text-sm font-bold">
                        </div>
                        @error('weekly_budget')
                            <span class="block text-xs mt-1" style="color:var(--danger)">{{ $message }}</span>
                        @enderror
                        <span class="block text-[10px] mt-1.5" style="color:var(--text-muted)">Batas anggaran: Rp 30.000 s/d Rp 500.000 (Saran: Rp 80.000 s/d Rp 150.000)</span>
                    </div>

                    <div>
                        <label for="days" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Durasi Jadwal Makan:</label>
                        <select id="days" name="days" required class="input-field block w-full px-3 py-3 text-sm">
                            <option value="3" {{ old('days', $latestPlan ? count($latestPlan->plan_data['days'] ?? []) : 0) == 3 ? 'selected' : '' }}>3 Hari (Paling Hemat)</option>
                            <option value="5" {{ old('days', $latestPlan ? count($latestPlan->plan_data['days'] ?? []) : 0) == 5 || !$latestPlan ? 'selected' : '' }}>5 Hari (Kegiatan Aktif)</option>
                            <option value="7" {{ old('days', $latestPlan ? count($latestPlan->plan_data['days'] ?? []) : 0) == 7 ? 'selected' : '' }}>7 Hari (Satu Minggu Penuh)</option>
                        </select>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full btn-primary py-3.5 text-sm font-bold">Rancang Menu Baru</button>
                    </div>
                </form>
            </div>

            @if($allPlans->isNotEmpty())
                <div class="divider"></div>
                
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider mb-3.5" style="color:var(--text-secondary)">
                        💾 Rencana Tersimpan ({{ $allPlans->count() }})
                    </h3>
                    <div class="space-y-2 max-h-[300px] overflow-y-auto pr-1">
                        @foreach($allPlans as $plan)
                            <div class="flex items-center justify-between p-2.5 rounded-lg text-xs transition-all {{ $latestPlan && $latestPlan->meal_plan_id == $plan->meal_plan_id ? 'bg-emerald-50 border border-emerald-200' : 'bg-muted border border-transparent' }}" style="background: {{ $latestPlan && $latestPlan->meal_plan_id == $plan->meal_plan_id ? 'var(--accent-subtle)' : 'var(--bg-muted)' }}">
                                <a href="{{ route('meal-planner.index', ['id' => $plan->meal_plan_id]) }}" class="flex-grow font-semibold truncate hover:text-accent mr-2" style="color:var(--text-primary)">
                                    <span class="block text-[10px]" style="color:var(--text-muted)">{{ $plan->start_date->format('d M Y') }}</span>
                                    <span>Rp {{ number_format($plan->weekly_budget, 0, ',', '.') }} ({{ count($plan->plan_data['days'] ?? []) }} Hari)</span>
                                </a>
                                
                                <form action="{{ route('meal-planner.destroy', $plan) }}" method="POST" class="inline flex-shrink-0" onsubmit="return confirm('Hapus rencana makan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-6 h-6 rounded flex items-center justify-center text-red-500 hover:bg-red-50 hover:text-red-700 font-bold transition-all text-xs" style="color:var(--danger)">
                                        ✕
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Plan Meta Info with Tabs -->
        <div class="lg:col-span-2 surface-card p-6 flex flex-col justify-between">
            <div>
                <!-- Tabs Header -->
                <div class="flex border-b mb-5" style="border-color:var(--border-default)">
                    <button type="button" id="tab-cara-kerja-btn" class="px-4 py-2.5 text-xs font-bold border-b-2 transition-all focus:outline-none" style="border-color:var(--accent); color:var(--accent-text)">
                        💡 Cara Kerja Budget Planner
                    </button>
                    <button type="button" id="tab-acuan-harga-btn" class="px-4 py-2.5 text-xs font-bold border-b-2 border-transparent transition-all focus:outline-none" style="color:var(--text-secondary)">
                        🪙 Acuan Harga Bahan 2026 (Inflasi)
                    </button>
                </div>

                <!-- Tab Content: Cara Kerja -->
                <div id="tab-cara-kerja-content" class="block space-y-4">
                    <p class="text-xs leading-relaxed" style="color:var(--text-secondary)">
                        AI kami merancang masakan agar bahan mentah dibeli sekali dan diolah secara silang (<em>cross-cooking</em>) untuk menghemat biaya. Bumbu dapur dan beras dibeli dalam jumlah ekonomis di pasar tradisional lokal.
                    </p>
                    <div class="grid grid-cols-2 gap-3 mt-2">
                        <div class="pill flex items-start">
                            <span class="text-lg mr-2.5">🪙</span>
                            <div>
                                <span class="text-[10px] block font-bold uppercase tracking-wider" style="color:var(--text-muted)">Biaya Rata-rata</span>
                                <span class="text-xs font-bold" style="color:var(--text-primary)">Rp 15.000 - 25.000 / Hari</span>
                            </div>
                        </div>
                        <div class="pill flex items-start">
                            <span class="text-lg mr-2.5">🥗</span>
                            <div>
                                <span class="text-[10px] block font-bold uppercase tracking-wider" style="color:var(--text-muted)">Kualitas Nutrisi</span>
                                <span class="text-xs font-bold" style="color:var(--text-primary)">Gizi Terjamin & Sehat</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content: Acuan Harga 2026 -->
                <div id="tab-acuan-harga-content" class="hidden space-y-4">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="text" id="price-search-input" placeholder="Cari bahan makanan 2026..." class="input-field flex-grow px-3 py-2 text-xs" style="background:var(--bg-base)">
                        <div class="flex gap-1 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
                            <button type="button" class="category-filter-btn px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all bg-emerald-600 text-white" data-category="all">Semua</button>
                            <button type="button" class="category-filter-btn px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all" style="background:var(--bg-muted); color:var(--text-secondary)" data-category="sembako">Sembako</button>
                            <button type="button" class="category-filter-btn px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all" style="background:var(--bg-muted); color:var(--text-secondary)" data-category="protein">Protein</button>
                            <button type="button" class="category-filter-btn px-3 py-1.5 rounded-lg text-[10px] font-bold transition-all" style="background:var(--bg-muted); color:var(--text-secondary)" data-category="bumbu-sayur">Bumbu & Sayur</button>
                        </div>
                    </div>
                    
                    <div class="overflow-y-auto max-h-[170px] pr-1" style="border:1px solid var(--border-default); border-radius:var(--radius-md)">
                        <table class="w-full text-left text-xs border-collapse">
                            <thead>
                                <tr style="background:var(--bg-muted); border-bottom:1px solid var(--border-default)">
                                    <th class="p-2 font-bold" style="color:var(--text-secondary)">Bahan</th>
                                    <th class="p-2 font-bold text-right" style="color:var(--text-secondary)">Estimasi Harga 2026 (Inflasi)</th>
                                </tr>
                            </thead>
                            <tbody id="price-table-body">
                                <tr class="price-row border-b" data-category="sembako" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Beras Premium <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Sembako)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 15.000 - 18.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="sembako" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Beras Medium <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Sembako)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 13.000 - 15.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="protein" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Telur Ayam Negeri <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Protein)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 29.000 - 35.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg (~Rp 2.500/butir)</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="protein" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Daging Ayam Broiler <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Protein)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 38.000 - 45.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="protein" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Tempe Papan Sedang <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Protein)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 5.000 - 8.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per papan</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="protein" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Tahu Putih <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Protein)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 4.000 - 6.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per bungkus (isi 10)</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="sembako" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Minyak Goreng Sawit <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Sembako)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 18.000 - 22.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per liter</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="bumbu-sayur" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Bawang Merah <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Bumbu)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 35.000 - 45.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg (~Rp 4.000/100g)</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="bumbu-sayur" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Bawang Putih <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Bumbu)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 38.000 - 46.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg (~Rp 4.000/100g)</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="bumbu-sayur" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Cabai Rawit Merah <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Bumbu)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 50.000 - 80.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg (~Rp 6.000/100g)</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="sembako" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Mie Instan <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Sembako)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 3.500 - 4.500 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per bungkus</span></td>
                                </tr>
                                <tr class="price-row border-b" data-category="bumbu-sayur" style="border-color:var(--border-subtle)">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Sayur Kangkung/Bayam <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Sayur)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 3.000 - 5.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per ikat</span></td>
                                </tr>
                                <tr class="price-row" data-category="bumbu-sayur">
                                    <td class="p-2 font-semibold" style="color:var(--text-primary)">Sayur Kol / Kubis <span class="text-[9px] font-normal" style="color:var(--text-muted)">(Sayur)</span></td>
                                    <td class="p-2 text-right font-bold text-accent">Rp 10.000 - 14.000 <span class="text-[9px] font-normal block" style="color:var(--text-muted)">per kg</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="text-[10px]" style="color:var(--text-muted)">
                        * Estimasi acuan di atas disesuaikan dengan inflasi pangan dan pelemahan Rupiah per tahun 2026.
                    </div>
                </div>
            </div>
            
            @if($latestPlan)
                <div class="mt-6 pt-5 flex items-center justify-between" style="border-top:1px solid var(--border-default)">
                    <div>
                        <span class="text-[10px] block" style="color:var(--text-muted)">Rencana Makan Aktif</span>
                        <strong class="text-xs text-accent">Dibuat pada {{ $latestPlan->start_date->format('d M Y') }}</strong>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] block" style="color:var(--text-muted)">Target Anggaran</span>
                        <strong class="text-sm text-accent">Rp {{ number_format($latestPlan->weekly_budget, 0, ',', '.') }}</strong>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Active Plan Section -->
    @if(!$latestPlan)
        <div class="surface-card p-16 text-center max-w-xl mx-auto">
            <span class="text-5xl block mb-4 animate-float">📅</span>
            <h3 class="text-lg font-bold font-title mb-2" style="color:var(--text-primary)">Belum Ada Rencana Makan</h3>
            <p class="text-sm mb-6" style="color:var(--text-muted)">
                Masukkan total budget belanja Anda di panel sebelah kiri, lalu tekan tombol Rancang Menu Baru.
            </p>
        </div>
    @else
        <div class="space-y-8 animate-fade-in-up delay-200">
            <!-- Day Calendar Grid -->
            <div>
                <h3 class="text-lg font-bold font-title mb-5 flex items-center" style="color:var(--text-primary)">
                    <span>🗓️</span><span class="ml-2">Jadwal Menu Makan Harian</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($latestPlan->plan_data['days'] ?? [] as $day)
                        <div class="surface-card overflow-hidden card-hover flex flex-col">
                            <div class="px-4 py-3 flex items-center justify-between" style="background:var(--bg-muted); border-bottom:1px solid var(--border-subtle)">
                                <span class="font-extrabold text-xs font-title" style="color:var(--text-primary)">HARI {{ $day['day_number'] }}</span>
                                <span class="text-[10px]" style="color:var(--text-muted)">Menu Harian Hemat</span>
                            </div>

                            <div class="p-4 flex-grow space-y-3.5">
                                <div class="flex items-start">
                                    <span class="text-base mr-3 mt-0.5">🌅</span>
                                    <div>
                                        <span class="text-[9px] uppercase font-bold tracking-wider block" style="color:var(--text-muted)">Pagi</span>
                                        <span class="text-xs font-bold block leading-tight" style="color:var(--text-primary)">{{ $day['meals']['breakfast']['title'] ?? 'Menu Pagi' }}</span>
                                        <span class="text-[9px] block mt-0.5 leading-snug" style="color:var(--text-secondary)">{{ $day['meals']['breakfast']['nutritional_summary'] ?? '' }}</span>
                                    </div>
                                </div>

                                <div class="flex items-start pt-2.5" style="border-top:1px solid var(--border-subtle)">
                                    <span class="text-base mr-3 mt-0.5">☀️</span>
                                    <div>
                                        <span class="text-[9px] uppercase font-bold tracking-wider block" style="color:var(--text-muted)">Siang</span>
                                        <span class="text-xs font-bold block leading-tight" style="color:var(--text-primary)">{{ $day['meals']['lunch']['title'] ?? 'Menu Siang' }}</span>
                                        <span class="text-[9px] block mt-0.5 leading-snug" style="color:var(--text-secondary)">{{ $day['meals']['lunch']['nutritional_summary'] ?? '' }}</span>
                                    </div>
                                </div>

                                <div class="flex items-start pt-2.5" style="border-top:1px solid var(--border-subtle)">
                                    <span class="text-base mr-3 mt-0.5">🌃</span>
                                    <div>
                                        <span class="text-[9px] uppercase font-bold tracking-wider block" style="color:var(--text-muted)">Malam</span>
                                        <span class="text-xs font-bold block leading-tight" style="color:var(--text-primary)">{{ $day['meals']['dinner']['title'] ?? 'Menu Malam' }}</span>
                                        <span class="text-[9px] block mt-0.5 leading-snug" style="color:var(--text-secondary)">{{ $day['meals']['dinner']['nutritional_summary'] ?? '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Shopping List & Tips Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Shopping List -->
                <div class="surface-card p-6">
                    <h3 class="text-base font-bold font-title mb-3 flex items-center" style="color:var(--text-primary)">
                        <span>🛒</span><span class="ml-2">Daftar Belanja Pasar</span>
                    </h3>
                    <p class="text-[11px] mb-4 leading-normal" style="color:var(--text-muted)">Tandai bahan yang sudah dibeli:</p>
                    
                    <ul class="space-y-2">
                        @foreach($latestPlan->plan_data['shopping_list'] ?? [] as $item)
                            <li>
                                <label class="flex items-center p-3 rounded-lg cursor-pointer select-none group transition-all" style="background:var(--bg-muted); border:1px solid var(--border-subtle)">
                                    <input type="checkbox" class="mr-3 rounded" style="accent-color:var(--accent)">
                                    <span class="text-xs font-medium flex-grow group-hover:line-through transition-all" style="color:var(--text-secondary)">{{ $item['item'] }}</span>
                                    <span class="text-xs font-bold text-accent flex-shrink-0">Rp {{ number_format($item['estimated_price'], 0, ',', '.') }}</span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- AI Tips -->
                <div class="surface-card p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold font-title mb-4 flex items-center" style="color:var(--text-primary)">
                            <span>💡</span><span class="ml-2">Tips Belanja & Masak AI</span>
                        </h3>
                        <ul class="space-y-3">
                            @foreach($latestPlan->plan_data['tips'] ?? [] as $tip)
                                <li class="flex items-start">
                                    <span class="text-accent mr-2.5 text-lg mt-0.5">•</span>
                                    <p class="text-xs leading-relaxed pt-0.5" style="color:var(--text-secondary)">{{ $tip }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-6 p-4 rounded-xl text-center" style="background:var(--accent-subtle); border:1px solid var(--accent-muted)">
                        <span class="text-[10px] block" style="color:var(--text-muted)">Total Estimasi Belanja:</span>
                        <strong class="text-xl font-title text-accent block mt-1">
                            Rp 
                            @php
                                $totalShopping = 0;
                                foreach($latestPlan->plan_data['shopping_list'] ?? [] as $item) {
                                    $totalShopping += $item['estimated_price'];
                                }
                                echo number_format($totalShopping, 0, ',', '.');
                            @endphp
                        </strong>
                        <span class="text-[9px] mt-0.5 block" style="color:var(--text-muted)">Sisa Dana: Rp {{ number_format($latestPlan->weekly_budget - $totalShopping, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Loading Overlay -->
    <div id="ai-planner-loading-overlay" class="hidden fixed inset-0 z-50 flex items-center justify-center" style="background:rgba(0,0,0,0.5); backdrop-filter:blur(4px)">
        <div class="max-w-sm w-full mx-4 p-8 surface-card text-center animate-fade-in-up" style="border-radius:var(--radius-xl)">
            <div class="relative w-16 h-16 mx-auto mb-5">
                <div class="absolute inset-0 rounded-full" style="border:3px solid var(--border-default)"></div>
                <div class="absolute inset-0 rounded-full animate-spin" style="border:3px solid var(--accent); border-top-color:transparent"></div>
            </div>
            <h2 class="text-lg font-bold font-title mb-1" style="color:var(--text-primary)">Merancang Rencana Makan AI...</h2>
            <p id="planner-rotating-loading-text" class="text-xs font-semibold text-accent h-5 transition-opacity">Menghitung total budget...</p>
            <p class="text-[11px] mt-3" style="color:var(--text-muted)">AI sedang merancang menu harian dan daftar belanja mingguan Anda.</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // AI Planner Loading
    const form = document.getElementById('meal-planner-form');
    const overlay = document.getElementById('ai-planner-loading-overlay');
    const textElement = document.getElementById('planner-rotating-loading-text');

    const phrases = [
        "Menghitung total budget harian...",
        "Membagi budget untuk porsi makan...",
        "Memilih menu makanan sehat dan hemat harian...",
        "Mengoptimalkan porsi belanja di pasar...",
        "Merangkum daftar belanja terstruktur...",
        "Menulis tips praktis belanja hemat...",
        "Hampir siap! Menyusun kalender makan..."
    ];

    let phraseIndex = 0;

    if (form && overlay) {
        form.addEventListener('submit', () => {
            overlay.classList.remove('hidden');
            setInterval(() => {
                phraseIndex = (phraseIndex + 1) % phrases.length;
                textElement.style.opacity = 0;
                setTimeout(() => {
                    textElement.innerText = phrases[phraseIndex];
                    textElement.style.opacity = 1;
                }, 250);
            }, 2500);
        });
    }

    // Tabs Switcher
    const tabCaraKerjaBtn = document.getElementById('tab-cara-kerja-btn');
    const tabAcuanHargaBtn = document.getElementById('tab-acuan-harga-btn');
    const tabCaraKerjaContent = document.getElementById('tab-cara-kerja-content');
    const tabAcuanHargaContent = document.getElementById('tab-acuan-harga-content');

    if (tabCaraKerjaBtn && tabAcuanHargaBtn && tabCaraKerjaContent && tabAcuanHargaContent) {
        tabCaraKerjaBtn.addEventListener('click', () => {
            tabCaraKerjaBtn.style.borderColor = 'var(--accent)';
            tabCaraKerjaBtn.style.color = 'var(--accent-text)';
            tabAcuanHargaBtn.style.borderColor = 'transparent';
            tabAcuanHargaBtn.style.color = 'var(--text-secondary)';

            tabCaraKerjaContent.classList.remove('hidden');
            tabCaraKerjaContent.classList.add('block');
            tabAcuanHargaContent.classList.remove('block');
            tabAcuanHargaContent.classList.add('hidden');
        });

        tabAcuanHargaBtn.addEventListener('click', () => {
            tabAcuanHargaBtn.style.borderColor = 'var(--accent)';
            tabAcuanHargaBtn.style.color = 'var(--accent-text)';
            tabCaraKerjaBtn.style.borderColor = 'transparent';
            tabCaraKerjaBtn.style.color = 'var(--text-secondary)';

            tabAcuanHargaContent.classList.remove('hidden');
            tabAcuanHargaContent.classList.add('block');
            tabCaraKerjaContent.classList.remove('block');
            tabCaraKerjaContent.classList.add('hidden');
        });
    }

    // Acuan Harga 2026 Search & Category Filter
    const searchInput = document.getElementById('price-search-input');
    const filterBtns = document.querySelectorAll('.category-filter-btn');
    const priceRows = document.querySelectorAll('.price-row');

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

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => {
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
});
</script>
@endsection
