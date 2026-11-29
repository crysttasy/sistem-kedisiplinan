@extends('layouts.app')

@section('title', 'Akun dan Role')
@section('role', 'Admin')
@section('heading', 'Akun dan Role')
@section('subheading', 'Kelola akun pengguna dan role akses sistem.')

@section('content')
<section class="section">
    <div class="section-heading">
        <h2>Daftar Akun</h2>
        <a href="{{ route('admin.akun.create') }}" class="btn-solid">+ Tambah Akun</a>
    </div>

    @if (session('error'))
        <div class="form-error" style="margin-bottom:12px;">{{ session('error') }}</div>
    @endif

    <form method="GET" class="filter-bar">
        <input type="text" name="cari" value="{{ $cari }}" class="form-control" placeholder="Cari nama atau username..." autocomplete="off">
        <select name="role" class="form-control">
            <option value="">Semua role</option>
            @foreach ($roleList as $r)
                <option value="{{ $r->id }}" @selected($roleId === (int) $r->id)>{{ $r->nama_role }}</option>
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
        @if ($users->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><x-ikon name="shield" :size="30" /></div>
                <h3>Tidak Ada Akun</h3>
                <p>Tidak ada akun yang cocok dengan filter.</p>
            </div>
        @else
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            @php $super = \App\Support\RoleAktif::adalahSuperAdmin($u); @endphp
                            <tr>
                                <td>{{ $u->name }}</td>
                                <td>{{ $u->username }}</td>
                                <td>{{ $super ? 'Semua role' : ($u->roles->pluck('nama_role')->join(', ') ?: '-') }}</td>
                                <td><span class="badge {{ $u->status === 'aktif' ? 'badge-disetujui' : 'badge-dibatalkan' }}">{{ ucfirst($u->status) }}</span></td>
                                <td>{{ $u->last_login_at?->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                <td style="white-space:nowrap;">
                                    @if ($super)
                                        <span class="badge badge-disetujui">Terkunci</span>
                                    @else
                                        <a href="{{ route('admin.akun.edit', $u->id) }}">Ubah</a>
                                        @if ($u->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.akun.destroy', $u->id) }}" style="display:inline;"
                                                  onsubmit="return confirm('Hapus akun {{ e($u->username) }}? Tindakan ini tidak bisa dibatalkan.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background:none;border:0;padding:0;margin-left:10px;color:#c0392b;cursor:pointer;font:inherit;">Hapus</button>
                                            </form>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    {{ $users->links('pagination::default') }}
</section>
@endsection