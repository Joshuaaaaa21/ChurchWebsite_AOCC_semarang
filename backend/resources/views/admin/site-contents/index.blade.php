@extends('admin.layouts.app')

@section('title', 'Profil & Konten Situs — Admin AOCC')
@section('page_title', 'Profil & Konten Situs')

@section('content')
    <div class="info-banner">
        <strong>Panduan Edit Konten:</strong> Semua teks, gambar latar Hero, dan daftar poin (seperti Prinsip Pelayanan &amp; Gerakan Gereja) bisa diubah langsung dengan formulir biasa — tanpa perlu menyentuh kode sama sekali.
    </div>

    @foreach ($groupedContents as $section => $items)
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">{{ $sectionLabels[$section] ?? ucfirst($section) }}</h2>
                </div>
            </div>
            <div class="table-wrap" tabindex="0" role="region" aria-label="Daftar konten bagian {{ $sectionLabels[$section] ?? $section }}">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 26%;">Nama Bagian</th>
                            <th scope="col" style="width: 16%;">Jenis Konten</th>
                            <th scope="col">Isi Saat Ini</th>
                            <th scope="col" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td><strong>{{ $item->label }}</strong></td>
                                <td><span class="badge badge-muted">{{ $item->content_type->label() }}</span></td>
                                <td>
                                    @if ($item->content_type === \App\Enums\SiteContentType::Image)
                                        @php
                                            $raw = trim((string) $item->content_value);
                                            $imgUrl = str_starts_with($raw, 'uploads/')
                                                ? '/media/'.$raw
                                                : ($raw !== '' ? '/'.ltrim($raw, '/') : null);
                                        @endphp
                                        <div style="display:flex;align-items:center;gap:12px;">
                                            @if ($imgUrl)
                                                <img src="{{ $imgUrl }}" alt="{{ $item->label }}" class="thumb-preview" style="width:88px;height:52px;">
                                            @endif
                                            <span class="field-hint">{{ $item->humanReadablePreview() }}</span>
                                        </div>
                                    @else
                                        {{ \Illuminate\Support\Str::limit($item->humanReadablePreview(), 110) }}
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.site-contents.edit', $item) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
@endsection
