@extends('admin.layouts.app')

@section('title', 'Narahubung — Admin AOCC')
@section('page_title', 'Narahubung')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Daftar Narahubung</h2>
            <a href="{{ route('admin.contact-persons.create') }}" class="btn btn-primary btn-sm">+ Tambah Narahubung</a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Peran</th>
                        <th>WhatsApp</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($contactPersons as $person)
                        <tr>
                            <td><strong>{{ $person->name }}</strong></td>
                            <td>{{ $person->role_label }}</td>
                            <td><a href="{{ $person->resolvedWhatsappUrl() }}" target="_blank" rel="noopener noreferrer">{{ $person->whatsapp_number }}</a></td>
                            <td>{{ $person->category->label() }}</td>
                            <td>
                                <span class="badge {{ $person->is_active ? 'badge-success' : 'badge-muted' }}">
                                    {{ $person->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="actions-cell">
                                <a href="{{ route('admin.contact-persons.edit', $person) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.contact-persons.destroy', $person) }}" onsubmit="return confirm('Hapus narahubung ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada data narahubung.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
