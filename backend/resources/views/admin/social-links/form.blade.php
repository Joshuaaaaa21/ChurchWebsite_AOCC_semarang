@extends('admin.layouts.app')

@section('title', ($socialLink->exists ? 'Ubah' : 'Tambah').' Media Sosial — Admin AOCC')
@section('page_title', ($socialLink->exists ? 'Ubah' : 'Tambah').' Media Sosial')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $socialLink->exists ? route('admin.social-links.update', $socialLink) : route('admin.social-links.store') }}"
            class="form-grid"
        >
            @csrf
            @if ($socialLink->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="platform">Platform</label>
                    <select id="platform" name="platform" required>
                        @foreach ($platforms as $platform)
                            <option value="{{ $platform->value }}" {{ old('platform', $socialLink->platform?->value) === $platform->value ? 'selected' : '' }}>
                                {{ $platform->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="label">Label Tampil</label>
                    <input type="text" id="label" name="label" value="{{ old('label', $socialLink->label) }}" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="handle">Handle (Opsional)</label>
                    <input type="text" id="handle" name="handle" value="{{ old('handle', $socialLink->handle) }}">
                </div>
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $socialLink->display_order ?? 1) }}" min="0" required>
                </div>
            </div>

            <div class="field">
                <label for="url">URL Lengkap</label>
                <input type="url" id="url" name="url" value="{{ old('url', $socialLink->url) }}" placeholder="https://www.instagram.com/aoccsemarang" required>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $socialLink->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.social-links.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
