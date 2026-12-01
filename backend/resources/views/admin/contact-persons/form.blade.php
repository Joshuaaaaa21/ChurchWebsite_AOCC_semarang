@extends('admin.layouts.app')

@section('title', ($contactPerson->exists ? 'Ubah' : 'Tambah').' Narahubung — Admin AOCC')
@section('page_title', ($contactPerson->exists ? 'Ubah' : 'Tambah').' Narahubung')

@section('content')
    <div class="card">
        <form
            method="POST"
            action="{{ $contactPerson->exists ? route('admin.contact-persons.update', $contactPerson) : route('admin.contact-persons.store') }}"
            class="form-grid"
        >
            @csrf
            @if ($contactPerson->exists)
                @method('PUT')
            @endif

            <div class="form-row-2">
                <div class="field">
                    <label for="name">Nama Narahubung</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $contactPerson->name) }}" required>
                </div>
                <div class="field">
                    <label for="role_label">Peran / Jabatan</label>
                    <input type="text" id="role_label" name="role_label" value="{{ old('role_label', $contactPerson->role_label) }}" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="whatsapp_number">Nomor WhatsApp</label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $contactPerson->whatsapp_number) }}" placeholder="082226604645" required>
                </div>
                <div class="field">
                    <label for="whatsapp_url">Tautan WhatsApp (Opsional)</label>
                    <input type="url" id="whatsapp_url" name="whatsapp_url" value="{{ old('whatsapp_url', $contactPerson->whatsapp_url) }}" placeholder="https://wa.me/6282226604645">
                </div>
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="category">Kategori</label>
                    <select id="category" name="category" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->value }}" {{ old('category', $contactPerson->category?->value) === $category->value ? 'selected' : '' }}>
                                {{ $category->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="display_order">Urutan Tampil</label>
                    <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $contactPerson->display_order ?? 1) }}" min="0" required>
                </div>
            </div>

            <label class="checkbox-field">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $contactPerson->is_active ?? true) ? 'checked' : '' }}>
                <span>Aktif ditampilkan</span>
            </label>

            <div class="actions-cell">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.contact-persons.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
