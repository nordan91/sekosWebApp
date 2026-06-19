@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <a href="{{ route('recipes.my-recipes') }}" class="link-animated text-xs mb-5 inline-block">&larr; Kembali ke Resep Saya</a>

    <div class="text-center mb-8 animate-fade-in-up">
        <span class="badge badge-accent mb-4 text-[10px]">✏️ Edit Resep</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold font-title" style="color:var(--text-primary)">Ubah Resep Anda</h1>
        <p class="mt-2 text-sm max-w-lg mx-auto" style="color:var(--text-secondary)">
            Ubah bahan, instruksi, foto, atau visibilitas dari resep kustom Anda.
        </p>
    </div>

    <div class="surface-card p-6 sm:p-10 animate-fade-in-up delay-100">
        <form action="{{ route('recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- Section 1: Thumbnail & Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                <!-- Thumbnail Upload Column -->
                <div class="md:col-span-2 flex flex-col items-center">
                    <label class="block text-xs font-bold mb-3 uppercase tracking-wider self-start" style="color:var(--text-secondary)">Foto Masakan (Thumbnail)</label>
                    
                    <div class="w-full relative group cursor-pointer rounded-2xl overflow-hidden border-2 flex flex-col items-center justify-center transition-all h-[240px] {{ $recipe->image_url ? 'border-solid' : 'border-dashed' }}" 
                         style="border-color:{{ $recipe->image_url ? 'var(--accent)' : 'var(--border-default)' }}; background:var(--bg-muted)"
                         id="dropzone">
                        
                        <!-- File Input -->
                        <input id="image" name="image" type="file" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">

                        <!-- Preview Container -->
                        <div id="preview-container" class="absolute inset-0 z-10 w-full h-full bg-cover bg-center {{ $recipe->image_url ? '' : 'hidden' }}"
                             style="background-image: {{ $recipe->image_url ? 'url('.$recipe->image_url.')' : 'none' }}">
                            <div class="absolute inset-0 bg-black/45 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity z-10">
                                <span class="text-white text-xs font-bold flex items-center space-x-1.5">
                                    <span>📸</span><span>Ubah Foto</span>
                                </span>
                            </div>
                        </div>

                        <!-- Dropzone Placeholder -->
                        <div id="upload-placeholder" class="text-center p-5 z-0 flex flex-col items-center justify-center {{ $recipe->image_url ? 'hidden' : '' }}">
                            <span class="text-4xl mb-3 emoji-hover">📸</span>
                            <span class="text-xs font-bold text-accent block">Pilih / Drag Foto</span>
                            <span class="text-[10px] mt-1.5 leading-relaxed" style="color:var(--text-muted)">Maksimal file 2MB (JPG, PNG, WEBP)</span>
                        </div>
                    </div>
                    @error('image')<p class="mt-2 text-xs font-medium self-start" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>

                <!-- Basic Info Column -->
                <div class="md:col-span-3 space-y-5">
                    <div>
                        <label for="title" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Nama Hidangan / Judul Resep</label>
                        <input id="title" name="title" type="text" required value="{{ old('title', $recipe->title) }}" 
                            class="input-field block w-full px-4 py-3" placeholder="contoh: Telur Dadar Gulung Sosis">
                        @error('title')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Deskripsi Singkat</label>
                        <textarea id="description" name="description" rows="4" 
                            class="input-field block w-full px-4 py-3 resize-none" placeholder="Jelaskan secara singkat kenikmatan masakan kreasimu ini...">{{ old('description', $recipe->description) }}</textarea>
                        @error('description')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Section 2: Parameters (Tools, Time, Cost) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="cooking_tool" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Alat Utama</label>
                    <select id="cooking_tool" name="cooking_tool" required class="input-field w-full px-4 py-3 text-sm">
                        <option value="Kompor Gas" {{ old('cooking_tool', $recipe->cooking_tool) == 'Kompor Gas' ? 'selected' : '' }}>Kompor Gas / Listrik</option>
                        <option value="Rice Cooker" {{ old('cooking_tool', $recipe->cooking_tool) == 'Rice Cooker' ? 'selected' : '' }}>Rice Cooker saja</option>
                        <option value="Wajan / Teflon" {{ old('cooking_tool', $recipe->cooking_tool) == 'Wajan / Teflon' ? 'selected' : '' }}>Wajan / Teflon</option>
                        <option value="Panci" {{ old('cooking_tool', $recipe->cooking_tool) == 'Panci' ? 'selected' : '' }}>Panci Rebus</option>
                        <option value="Tanpa Alat Masak" {{ old('cooking_tool', $recipe->cooking_tool) == 'Tanpa Alat Masak' ? 'selected' : '' }}>Tanpa Alat (Cold Prep)</option>
                    </select>
                    @error('cooking_tool')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="cooking_time" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Waktu Masak (Menit)</label>
                    <input id="cooking_time" name="cooking_time" type="number" required min="1" value="{{ old('cooking_time', $recipe->cooking_time) }}" 
                        class="input-field block w-full px-4 py-3">
                    @error('cooking_time')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="estimated_cost" class="block text-xs font-bold mb-1.5 uppercase tracking-wider" style="color:var(--text-secondary)">Estimasi Biaya (Rp)</label>
                    <input id="estimated_cost" name="estimated_cost" type="number" required min="0" value="{{ old('estimated_cost', $recipe->estimated_cost) }}" 
                        class="input-field block w-full px-4 py-3">
                    @error('estimated_cost')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="divider"></div>

            <!-- Section 3: Ingredients & Steps -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <div class="flex items-baseline justify-between mb-1.5">
                        <label for="ingredients" class="block text-xs font-bold uppercase tracking-wider" style="color:var(--text-secondary)">Bahan-bahan</label>
                        <span class="text-[10px]" style="color:var(--text-muted)">Satu bahan per baris</span>
                    </div>
                    <textarea id="ingredients" name="ingredients" rows="8" required 
                        class="input-field block w-full px-4 py-3 font-mono text-xs leading-relaxed" 
                        placeholder="2 butir telur&#10;1 bungkus mie instan">{{ old('ingredients', implode("\n", $recipe->ingredients)) }}</textarea>
                    @error('ingredients')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>

                <div>
                    <div class="flex items-baseline justify-between mb-1.5">
                        <label for="steps" class="block text-xs font-bold uppercase tracking-wider" style="color:var(--text-secondary)">Langkah Memasak</label>
                        <span class="text-[10px]" style="color:var(--text-muted)">Satu instruksi per baris</span>
                    </div>
                    <textarea id="steps" name="steps" rows="8" required 
                        class="input-field block w-full px-4 py-3 font-mono text-xs leading-relaxed" 
                        placeholder="Rebus mie instan hingga setengah matang&#10;Goreng di teflon">{{ old('steps', implode("\n", $recipe->steps)) }}</textarea>
                    @error('steps')<p class="mt-1.5 text-xs font-medium" style="color:var(--danger)">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="divider"></div>

            <!-- Visibilitas Publik Checkbox -->
            <div class="flex items-start">
                <input id="is_public" name="is_public" type="checkbox" value="1" 
                    {{ old('is_public', $recipe->is_public) ? 'checked' : '' }}
                    class="h-4.5 w-4.5 rounded mt-0.5" style="accent-color:var(--accent)">
                <div class="ml-3">
                    <label for="is_public" class="text-xs font-bold block" style="color:var(--text-primary)">
                        Tampilkan di katalog publik sekosWeb
                    </label>
                    <span class="text-[10px] block leading-relaxed" style="color:var(--text-muted)">
                        Jika dinonaktifkan, resep ini hanya bisa dilihat oleh Anda di halaman "Resep Saya".
                    </span>
                </div>
            </div>

            <div class="divider"></div>

            <button type="submit" class="w-full btn-primary py-4 text-sm font-bold flex items-center justify-center space-x-2">
                <span>💾</span>
                <span>Simpan Perubahan Resep</span>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('image');
    const previewContainer = document.getElementById('preview-container');
    const placeholder = document.getElementById('upload-placeholder');
    const dropzone = document.getElementById('dropzone');

    if (fileInput && previewContainer) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.addEventListener('load', function() {
                    previewContainer.style.backgroundImage = `url(${this.result})`;
                    previewContainer.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                    dropzone.style.borderStyle = 'solid';
                    dropzone.style.borderColor = 'var(--accent)';
                });
                reader.readAsDataURL(file);
            }
        });

        // Simple drag & drop highlighting
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.style.borderColor = 'var(--accent)';
                dropzone.style.background = 'var(--accent-subtle)';
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                if (!fileInput.files.length) {
                    if (previewContainer.classList.contains('hidden')) {
                        dropzone.style.borderColor = 'var(--border-default)';
                        dropzone.style.borderStyle = 'dashed';
                    } else {
                        dropzone.style.borderColor = 'var(--accent)';
                        dropzone.style.borderStyle = 'solid';
                    }
                    dropzone.style.background = 'transparent';
                }
            }, false);
        });
    }
});
</script>
@endsection
