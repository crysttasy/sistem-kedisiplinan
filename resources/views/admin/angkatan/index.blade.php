@extends('layouts.app')

@section('title', 'Angkatan')
@section('role', 'Admin')
@section('heading', 'Angkatan')
@section('subheading', 'Daftar angkatan siswa. Dipakai sebagai pilihan di Data Kelas.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Angkatan</h2>
        <a href="{{ route('admin.angkatan.create') }}" class="btn-solid">+ Tambah Angkatan</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <div class="panel">
        @if ($data->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="layers" :size="30" /></div>
                <h3>Belum Ada Angkatan</h3>
                <p>Tambahkan angkatan dulu supaya bisa dipilih di Data Kelas.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Angkatan Ke</th><th>Tahun Masuk</th><th>Jumlah Kelas</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $a)
                            <tr>
                                <td>{{ $a->nomor_angkatan }}</td>
                                <td>{{ $a->tahun_masuk }}</td>
                                <td>{{ $a->jumlah_kelas }}</td>
                                <td><span class="badge {{ $a->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($a->status) }}</span></td>
                                <td style="white-space:nowrap;">
                                    <a href="{{ route('admin.angkatan.edit', $a->id) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.angkatan.destroy', $a->id) }}" style="display:inline;"
                                          onsubmit="return confirm('Hapus angkatan {{ $a->nomor_angkatan }}?');">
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