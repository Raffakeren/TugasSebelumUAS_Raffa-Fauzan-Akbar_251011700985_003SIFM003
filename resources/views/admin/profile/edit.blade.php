@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('subtitle', 'Data ini otomatis tampil di halaman Tentang Kami, header, footer, dan kontak website.')

@section('content')

<form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i> Mohon periksa kembali isian Anda ({{ $errors->count() }} kesalahan).</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header bg-white"><strong>Identitas Usaha</strong></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Toko / Usaha <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $profile->name) }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="tagline" class="form-label">Slogan</label>
                        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="form-control @error('tagline') is-invalid @enderror">
                        @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi Usaha <span class="text-danger">*</span></label>
                        <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror">{{ old('description', $profile->description) }}</textarea>
                        <div class="form-text">Pisahkan paragraf dengan baris kosong.</div>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="vision" class="form-label">Visi</label>
                        <textarea id="vision" name="vision" rows="2" class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $profile->vision) }}</textarea>
                        @error('vision')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-0">
                        <label for="mission" class="form-label">Misi</label>
                        <textarea id="mission" name="mission" rows="5" class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $profile->mission) }}</textarea>
                        <div class="form-text">Satu poin misi per baris.</div>
                        @error('mission')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white"><strong>Kontak & Lokasi</strong></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <input type="text" id="address" name="address" value="{{ old('address', $profile->address) }}" class="form-control @error('address') is-invalid @enderror">
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="whatsapp" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $profile->whatsapp) }}" placeholder="0882-1202-5096" class="form-control @error('whatsapp') is-invalid @enderror">
                            @error('whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $profile->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="hours" class="form-label">Jam Buka</label>
                            <input type="text" id="hours" name="hours" value="{{ old('hours', $profile->hours) }}" class="form-control @error('hours') is-invalid @enderror">
                            @error('hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tiktok_handle" class="form-label">Username TikTok</label>
                            <input type="text" id="tiktok_handle" name="tiktok_handle" value="{{ old('tiktok_handle', $profile->tiktok_handle) }}" placeholder="@humoncylus" class="form-control @error('tiktok_handle') is-invalid @enderror">
                            @error('tiktok_handle')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white"><strong>Logo</strong></div>
                <div class="card-body">
                    <div class="mb-3 text-center">
                        <img id="logoPreview" src="{{ $profile->logo_url }}" alt="Logo" class="thumb-lg {{ $profile->logo_url ? '' : 'd-none' }}" style="object-fit:contain;">
                        @unless ($profile->logo_url)
                            <p class="text-secondary small mb-0" id="logoEmpty">Belum ada logo. Website memakai logo bawaan.</p>
                        @endunless
                    </div>
                    <label for="logo" class="form-label">Unggah logo baru</label>
                    <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png,.webp" data-preview="#logoPreview" class="form-control @error('logo') is-invalid @enderror">
                    <div class="form-text">JPEG, PNG, JPG, atau WEBP. Maksimal 2 MB.</div>
                    @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-dark"><i class="bi bi-save me-1"></i> Simpan Perubahan</button>
    </div>
</form>

@endsection
