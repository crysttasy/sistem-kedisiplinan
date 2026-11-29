@extends('layouts.app')

@section('title', 'Template Surat')
@section('role', 'Admin')
@section('heading', 'Template Surat')
@section('subheading', 'Isi surat yang dipakai Kesiswaan saat membuat surat untuk siswa.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Template</h2>
        <a href="{{ route('admin.template-surat.create') }}" class="btn-solid">+ Tambah Template</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama template..." autocomplete="off">
        <select name="jenis" class="form-control">
            <option value="0">Semua jenis surat</option>
            @foreach ($jenisList as $j)
                <option value="{{ $j->id }}" @selected($jenisId === (int) $j->id)>{{ $j->nama_jenis_surat }}</option>
            @endforeach
        </select>
        <select name="status" class="form-control">
            <option value="">Semua status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="btn-secondary" type="submit">Terapkan</button>
    </form>

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="file" :size="30" /></div>
                <h3>Belum Ada Template</h3>
                <p>Tidak ada template yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Template</th><th>Jenis Surat</th><th>Versi</th><th>Berlaku</th><th>Dipakai</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $t)
                            <tr>
                                <td>{{ $t->nama_template }}</td>
                                <td>{{ $t->nama_jenis_surat }}</td>
                                <td>{{ $t->versi }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($t->tanggal_mulai_berlaku)->format('d/m/Y') }}
                                    -
                                    {{ $t->tanggal_selesai_berlaku ? \Carbon\Carbon::parse($t->tanggal_selesai_berlaku)->format('d/m/Y') : 'seterusnya' }}
                                </td>
                                <td>{{ $t->jumlah_surat }} surat</td>
                                <td><span class="badge {{ $t->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($t->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.template-surat.pratinjau', $t->id) }}" class="link-ikon"><x-ikon name="eye" :size="16" /> Pratinjau</a>
                                    <a href="{{ route('admin.template-surat.create', ['dari' => $t->id]) }}" class="link-ikon" style="margin-left:12px;"><x-ikon name="plus" :size="16" /> Versi baru</a>
                                    <a href="{{ route('admin.template-surat.edit', $t->id) }}" class="link-ikon" style="margin-left:12px;"><x-ikon name="edit" :size="16" /> Ubah</a>
                                    <form method="POST" action="{{ route('admin.template-surat.destroy', $t->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus template {{ e($t->nama_template) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="link-ikon link-bahaya"><x-ikon name="trash" :size="16" /> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $data->links('pagination::default') }}
</section>
@endsection