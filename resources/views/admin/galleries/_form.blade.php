@php($isEdit = $gallery->exists)

<form action="{{ $isEdit ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
      method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($isEdit) @method('PUT') @endif

    @if ($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali isian Anda ({{ $errors->count() }} kesalahan).</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Foto <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}" class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label">Keterangan</label>
                        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <label for="image" class="form-label">Gambar @unless ($isEdit)<span class="text-danger">*</span>@endunless</label>
                    <div class="mb-2">
                        <img id="imagePreview" src="{{ $gallery->image_url }}" alt="Pratinjau" class="thumb-lg {{ $gallery->image_url ? '' : 'd-none' }}">
                    </div>
                    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview="#imagePreview"
                           class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">
                        JPEG, PNG, JPG, atau WEBP. Maksimal 2 MB.
                        @if ($isEdit) Kosongkan jika tidak ingin mengganti gambar. @endif
                    </div>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-dark"><i class="bi bi-save me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Foto' }}</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
