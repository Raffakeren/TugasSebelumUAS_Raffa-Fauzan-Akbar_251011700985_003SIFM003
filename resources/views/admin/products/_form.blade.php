@php($isEdit = $product->exists)

<form action="{{ $isEdit ? route('admin.products.update', $product) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali isian Anda ({{ $errors->count() }} kesalahan).</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="summary" class="form-label">Ringkasan Singkat <span class="text-danger">*</span></label>
                        <input type="text" id="summary" name="summary" value="{{ old('summary', $product->summary) }}" class="form-control @error('summary') is-invalid @enderror">
                        <div class="form-text">Tampil di kartu produk. Maksimal 255 karakter.</div>
                        @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label for="features" class="form-label">Keunggulan / Catatan Kondisi</label>
                        <textarea id="features" name="features" rows="4" class="form-control @error('features') is-invalid @enderror">{{ old('features', implode("\n", $product->features ?? [])) }}</textarea>
                        <div class="form-text">Satu poin per baris. Tampil sebagai daftar centang di pop-up detail produk.</div>
                        @error('features')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="category" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                            <option value="">— Pilih kategori —</option>
                            @foreach (\App\Models\Product::CATEGORIES as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $product->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group @error('price') has-validation @enderror">
                            <span class="input-group-text">Rp</span>
                            <input type="number" id="price" name="price" min="1000" step="500" value="{{ old('price', $product->price) }}" class="form-control @error('price') is-invalid @enderror">
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="grade" class="form-label">Kondisi <span class="text-danger">*</span></label>
                            <select id="grade" name="grade" class="form-select @error('grade') is-invalid @enderror">
                                @foreach ($grades as $g)
                                    <option value="{{ $g }}" @selected(old('grade', $product->grade) === $g)>Grade {{ $g }}</option>
                                @endforeach
                            </select>
                            @error('grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label for="size" class="form-label">Ukuran <span class="text-danger">*</span></label>
                            <input type="text" id="size" name="size" value="{{ old('size', $product->size) }}" class="form-control @error('size') is-invalid @enderror">
                            @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" value="1" @checked($errors->any() ? old('is_featured') : $product->is_featured)>
                        <label class="form-check-label" for="is_featured">Produk pilihan (tampil di Beranda)</label>
                    </div>
                    <div class="form-text">Beranda menampilkan maksimal 5 produk pilihan.</div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <label for="image" class="form-label">Foto Produk</label>
                    <div class="mb-2">
                        <img id="imagePreview" src="{{ $product->image_url }}" alt="Pratinjau" class="thumb-lg {{ $product->image_url ? '' : 'd-none' }}">
                    </div>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview="#imagePreview"
                           class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">
                        JPEG, PNG, JPG, atau WEBP. Maksimal 2 MB.
                        @if ($isEdit) Kosongkan jika tidak ingin mengganti foto. @endif
                    </div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-dark"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' }}</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
