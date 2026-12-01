@extends('admin.layouts.app')

@section('title', 'Profil & Konten Situs — Admin AOCC')
@section('page_title', 'Profil & Konten Situs')

@section('content')
    @foreach ($groupedContents as $section => $items)
        <section class="card">
            <div class="card-header">
                <h2 class="card-title" style="text-transform: capitalize;">Bagian: {{ $section }}</h2>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>Key</th>
                            <th>Tipe</th>
                            <th>Nilai Saat Ini</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td><strong>{{ $item->label }}</strong></td>
                                <td><code>{{ $item->content_key }}</code></td>
                                <td>{{ $item->content_type->label() }}</td>
                                <td>{{ \Illuminate\Support\Str::limit((string) $item->content_value, 90) }}</td>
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
