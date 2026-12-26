@php
    $isEdit = $product->exists;
    $selectedCategory = old('category', $product->category);
    $selectedStatus = old('status', $product->status ?? \App\Models\Product::STATUS_AVAILABLE);
    $priceValue = old('price', $product->price !== null ? (float) $product->price : '');
    $stockValue = old('stock', $product->stock ?? 0);
    $inputBase = 'w-full px-gutter-md py-gutter-sm rounded border bg-light-surface-container-lowest font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/60 focus:border-light-primary focus:outline-none focus:ring-2 focus:ring-light-primary/20';
    $labelBase = 'font-label text-label-md text-light-on-surface';
@endphp

<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-xs border-b border-light-outline-variant pb-gutter-sm">
        <h2 class="font-headline text-headline-md text-light-on-surface">{{ $isEdit ? 'Formulir Edit Produk' : 'Formulir Tambah Produk' }}</h2>
        <span class="font-label text-label-sm text-light-secondary">{{ $isEdit ? 'Perbarui detail produk & gambar' : 'Lengkapi detail produk & unggah foto' }}</span>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-md border border-light-error/30 bg-light-error-container text-light-on-error-container px-gutter-md py-gutter-sm font-body text-body-md flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
            <span>Periksa kembali isian formulir. Terdapat {{ $errors->count() }} kolom yang perlu diperbaiki.</span>
        </div>
    @endif

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md" novalidate>
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        {{-- Nama Produk --}}
        <div class="flex flex-col gap-gutter-xs">
            <label for="name" class="{{ $labelBase }}">Nama Produk</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $product->name) }}"
                required
                maxlength="255"
                placeholder="Contoh: Beras Organik Pandan Wangi"
                @class([$inputBase, 'border-light-error' => $errors->has('name'), 'border-light-outline' => ! $errors->has('name')])
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
            >
            @error('name')
                <p id="name-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kategori --}}
        <div class="flex flex-col gap-gutter-xs">
            <label for="category" class="{{ $labelBase }}">Kategori</label>
            <select
                id="category"
                name="category"
                required
                @class([$inputBase, 'border-light-error' => $errors->has('category'), 'border-light-outline' => ! $errors->has('category')])
                @error('category') aria-invalid="true" aria-describedby="category-error" @enderror
            >
                <option value="" disabled @selected($selectedCategory === null || $selectedCategory === '')>Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')
                <p id="category-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div class="md:col-span-2 flex flex-col gap-gutter-xs">
            <label for="description" class="{{ $labelBase }}">Deskripsi Produk</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                required
                maxlength="5000"
                placeholder="Tuliskan deskripsi singkat mengenai kualitas, asal kebun, dan keunggulan produk..."
                @class([$inputBase, 'border-light-error' => $errors->has('description'), 'border-light-outline' => ! $errors->has('description')])
                @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
            >{{ old('description', $product->description) }}</textarea>
            @error('description')
                <p id="description-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Harga --}}
        <div class="flex flex-col gap-gutter-xs">
            <label for="price" class="{{ $labelBase }}">Harga (Rp)</label>
            <input
                id="price"
                name="price"
                type="number"
                min="0"
                step="0.01"
                inputmode="decimal"
                value="{{ $priceValue }}"
                required
                placeholder="85000"
                @class([$inputBase, 'font-mono text-mono-md tabular-nums', 'border-light-error' => $errors->has('price'), 'border-light-outline' => ! $errors->has('price')])
                @error('price') aria-invalid="true" aria-describedby="price-error" @enderror
            >
            <p class="font-body text-body-sm text-light-on-surface-variant">Harga tidak boleh negatif. Contoh: 85000 atau 85000.50.</p>
            @error('price')
                <p id="price-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Stok & Satuan --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
            <div class="flex flex-col gap-gutter-xs">
                <label for="stock" class="{{ $labelBase }}">Stok</label>
                <input
                    id="stock"
                    name="stock"
                    type="number"
                    min="0"
                    step="1"
                    inputmode="numeric"
                    value="{{ $stockValue }}"
                    required
                    placeholder="48"
                    @class([$inputBase, 'font-mono text-mono-md tabular-nums', 'border-light-error' => $errors->has('stock'), 'border-light-outline' => ! $errors->has('stock')])
                    @error('stock') aria-invalid="true" aria-describedby="stock-error" @enderror
                >
                @error('stock')
                    <p id="stock-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="unit" class="{{ $labelBase }}">Satuan</label>
                <input
                    id="unit"
                    name="unit"
                    type="text"
                    value="{{ old('unit', $product->unit) }}"
                    required
                    maxlength="50"
                    placeholder="5 kg"
                    @class([$inputBase, 'border-light-error' => $errors->has('unit'), 'border-light-outline' => ! $errors->has('unit')])
                    @error('unit') aria-invalid="true" aria-describedby="unit-error" @enderror
                >
                @error('unit')
                    <p id="unit-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Status Ketersediaan --}}
        <div class="flex flex-col gap-gutter-xs">
            <label for="status" class="{{ $labelBase }}">Status Ketersediaan</label>
            <select
                id="status"
                name="status"
                required
                @class([$inputBase, 'border-light-error' => $errors->has('status'), 'border-light-outline' => ! $errors->has('status')])
                @error('status') aria-invalid="true" aria-describedby="status-error" @enderror
            >
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')
                <p id="status-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Upload Gambar --}}
        <div class="flex flex-col gap-gutter-xs" x-data="{ preview: null, fileName: 'Pilih foto produk (JPG/PNG/WEBP, maks. 2 MB)' }">
            <label for="image" class="{{ $labelBase }}">Upload Gambar Produk</label>
            <div class="flex items-start gap-gutter-md">
                <div class="w-20 h-20 rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container flex items-center justify-center shrink-0">
                    @if ($isEdit && $product->image_url)
                        <img src="{{ $product->image_url }}" alt="Gambar saat ini {{ $product->name }}" class="w-full h-full object-cover" x-show="! preview">
                    @else
                        <span class="material-symbols-outlined text-headline-md text-light-on-surface-variant" aria-hidden="true" x-show="! preview">image</span>
                    @endif
                    <img x-show="preview" x-cloak :src="preview" alt="Pratinjau gambar produk baru" class="w-full h-full object-cover">
                </div>

                <label for="image" class="flex-1 min-w-0 border-2 border-dashed border-light-outline-variant rounded-md px-gutter-md py-gutter-sm flex items-center gap-gutter-sm bg-light-surface-container-low cursor-pointer hover:border-light-primary transition-colors">
                    <span class="material-symbols-outlined text-headline-md text-light-primary shrink-0" aria-hidden="true">cloud_upload</span>
                    <div class="flex flex-col min-w-0">
                        <span class="font-label text-label-md text-light-on-surface truncate" x-text="fileName">Pilih foto produk (JPG/PNG/WEBP, maks. 2 MB)</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant">Klik untuk unggah atau ganti gambar</span>
                    </div>
                    <input
                        id="image"
                        name="image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="sr-only"
                        @error('image') aria-invalid="true" aria-describedby="image-error" @enderror
                        @change="
                            const file = $event.target.files[0];
                            if (file) {
                                fileName = file.name;
                                const reader = new FileReader();
                                reader.onload = (event) => { preview = event.target.result; };
                                reader.readAsDataURL(file);
                            }
                        "
                    >
                </label>
            </div>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.
                @if ($isEdit)
                    Biarkan kosong jika tidak ingin mengganti gambar.
                @endif
            </p>
            @error('image')
                <p id="image-error" role="alert" class="font-body text-body-sm text-light-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Tombol aksi --}}
        <div class="md:col-span-2 flex flex-wrap items-center justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
            <a href="{{ $cancelUrl }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm rounded border border-light-outline font-label text-label-lg text-light-on-surface-variant hover:bg-light-surface-container-low transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $submitLabel }}</span>
            </button>
        </div>
    </form>
</section>
