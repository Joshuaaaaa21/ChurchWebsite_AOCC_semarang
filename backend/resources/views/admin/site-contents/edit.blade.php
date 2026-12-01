@extends('admin.layouts.app')

@section('title', 'Ubah Konten Situs — Admin AOCC')
@section('page_title', 'Ubah Konten: '.$siteContent->label)

@section('content')
    <div class="card">
        <form method="POST" action="{{ route('admin.site-contents.update', $siteContent) }}" enctype="multipart/form-data" class="form-grid">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="label">Label</label>
                <input type="text" id="label" name="label" value="{{ old('label', $siteContent->label) }}" required>
            </div>

            <div class="field">
                <label for="display_order">Urutan Tampil</label>
                <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $siteContent->display_order) }}" min="0">
            </div>

            @if ($siteContent->content_type === \App\Enums\SiteContentType::Image)
                @php
                    $rawImage = trim((string) $siteContent->content_value);
                    $previewUrl = str_starts_with($rawImage, 'uploads/')
                        ? asset('storage/'.$rawImage)
                        : ($rawImage !== '' ? asset(ltrim($rawImage, '/')) : null);
                @endphp
                <div class="field">
                    <label for="image">Unggah Gambar Baru (Opsional)</label>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
                    <span class="field-hint">Maksimal 4 MB (JPG, PNG, WebP). Path saat ini: <code>{{ $siteContent->content_value }}</code></span>
                    @if ($previewUrl)
                        <img src="{{ $previewUrl }}" alt="{{ $siteContent->label }}" class="thumb-preview" style="margin-top:8px;">
                    @endif
                </div>
            @endif

            <div class="field">
                <label for="content_value">Isi Konten</label>
                <textarea id="content_value" name="content_value" rows="6">{{ old('content_value', $siteContent->content_value) }}</textarea>
                @if ($siteContent->content_type === \App\Enums\SiteContentType::List)
                    <span class="field-hint">Untuk format daftar, gunakan JSON array ([{"label":"...","text":"..."}]) atau satu poin per baris dengan pemisah "|".</span>
                @endif
            </div>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.site-contents.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
