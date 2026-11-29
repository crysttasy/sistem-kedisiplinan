@extends('layouts.app')

@section('title', 'Aturan Konsekuensi')
@section('role', 'Admin')
@section('heading', 'Aturan Konsekuensi')
@section('subheading', 'Konsekuensi yang berlaku berdasarkan rentang total poin siswa pada suatu periode.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Aturan Konsekuensi</h2>
        <a href="{{ route('admin.aturan-konsekuensi.create') }}" class="btn-solid">+ Tambah Aturan</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <select name="periode" class="form-control">
            <option value="0">Semua periode</option>
            @foreach ($periodeList as $p)
                <option value="{{ $p->id }}" @selected($periodeId === (int) $p->id)>{{ $p->nama_tahun_ajaran }} - {{ $p->nama_periode }}</option>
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
                <div class="empty-state-icon"><x-ikon name="book" :size="30" /></div>
                <h3>Belum Ada Aturan Konsekuensi</h3>
                <p>Tidak ada data yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Aturan</th><th>Periode</th><th>Rentang Poin</th><th>Konsekuensi</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $a)
                            <tr>
                                <td>{{ $a->nama_aturan }}</td>
                                <td>{{ $a->nama_tahun_ajaran }} - {{ $a->nama_periode }}</td>
                                <td>{{ $a->poin_minimum }}{{ $a->poin_maksimum !== null ? ' - ' . $a->poin_maksimum : ' ke atas' }}</td>
                                <td>
                                    @forelse ($detail->get($a->id, collect()) as $d)
                                        <div>{{ $d->nama_konsekuensi }}{{ $d->is_utama ? ' (utama)' : '' }}</div>
                                    @empty
                                        -
                                    @endforelse
                                </td>
                                <td><span class="badge {{ $a->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($a->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.aturan-konsekuensi.edit', $a->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.aturan-konsekuensi.destroy', $a->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus aturan {{ e($a->nama_aturan) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:none;border:0;padding:0;margin-left:10px;color:#c0392b;cursor:pointer;font:inherit;">Hapus</button>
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