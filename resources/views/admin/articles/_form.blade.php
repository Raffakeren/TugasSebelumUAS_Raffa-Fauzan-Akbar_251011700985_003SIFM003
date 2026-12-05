@php($isEdit = $article->exists)

<form action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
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
                        <label for="title" class="form-label">Judul <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Ringkasan</label>
                        <textarea id="excerpt" name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article->excerpt) }}</textarea>
                        <div class="form-text">Opsional, maksimal 300 karakter. Jika kosong, diambil dari isi artikel.</div>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label for="content" class="form-label">Isi Artikel <span class="text-danger">*</span></label>
                        <textarea id="content" name="content" rows="12" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content) }}</textarea>
                        <div class="form-text">Pisahkan paragraf dengan baris kosong.</div>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-body">
                    <label for="published_at" class="form-label">Tanggal Publikasi <span class="text-danger">*</span></label>
                    <input type="date" id="published_at" name="published_at"
                           value="{{ old('published_at', optional($article->published_at)->format('Y-m-d')) }}"
                           class="form-control @error('published_at') is-invalid @enderror">
                    <div class="form-text">Tanggal di masa depan = artikel belum tampil di website.</div>
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <label for="image" class="form-label">Gambar</label>
                    <div class="mb-2">
                        <img id="imagePreview" src="{{ $article->image_url }}" alt="Pratinjau" class="thumb-lg {{ $article->image_url ? '' : 'd-none' }}">
                    </div>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview="#imagePreview"
                           class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">
                        JPEG, PNG, JPG, atau WEBP. Maksimal 2 MB.
                        @if ($isEdit && $article->image) Kosongkan jika tidak ingin mengganti gambar. @endif
                    </div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-dark"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Artikel' }}</button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
