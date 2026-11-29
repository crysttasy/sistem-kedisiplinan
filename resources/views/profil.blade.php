@extends('layouts.app')

@php
    $roleHalaman = \App\Support\RoleAktif::aktif(auth()->user());
    $fotoUrl = $user->foto
        ? route('profil.foto') . '?v=' . ($user->updated_at?->timestamp ?? 0)
        : null;
@endphp

@section('title', 'Profil Administrator')
@section('role', $roleHalaman)
@section('heading', 'Profil Administrator')
@section('subheading', 'Kelola foto, data, dan password akun Administrator.')

@section('content')

{{-- ============ FOTO PROFIL ============ --}}
<section class="section">
    <div class="section-heading">
        <h2>Foto Profil</h2>
    </div>

    <div class="panel" style="padding:22px;">
        <div style="display:flex;align-items:center;gap:22px;flex-wrap:wrap;">

            <div id="fotoWadah"
                 style="width:104px;height:104px;border-radius:50%;overflow:hidden;flex-shrink:0;
                        display:flex;align-items:center;justify-content:center;
                        background:#2f5aa8;color:#fff;font-size:40px;font-weight:700;">
                @if ($fotoUrl)
                    <img id="fotoPreview" src="{{ $fotoUrl }}" alt="Foto profil"
                         style="width:100%;height:100%;object-fit:cover;display:block;">
                @else
                    <span id="fotoInisial">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                @endif
            </div>

            <div style="flex:1;min-width:240px;">
                <form method="POST" action="{{ route('profil.foto.simpan') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="foto" id="foto" accept="image/png,image/jpeg,image/webp" class="form-control" required>
                    <div class="form-hint">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    @error('foto', 'foto') <div class="form-error">{{ $message }}</div> @enderror

                    <div class="form-actions" style="margin-top:12px;">
                        <button type="submit" class="btn-solid">Unggah Foto</button>
                    </div>
                </form>

                @if ($fotoUrl)
                    <form method="POST" action="{{ route('profil.foto.hapus') }}" style="margin-top:10px;"
                          onsubmit="return confirm('Lepas foto dari profil? Foto tetap tersimpan di riwayat.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-secondary">Lepas Foto</button>
                    </form>
                @endif
            </div>

        </div>
    </div>
</section>

{{-- ============ RIWAYAT FOTO ============ --}}
@if (count($riwayat) > 0)
<section class="section">
    <div class="section-heading">
        <h2>Riwayat Foto</h2>
    </div>

    <div class="panel" style="padding:20px;">
        <div class="form-hint" style="margin-bottom:16px;">
            Pilih foto lama untuk dipakai lagi tanpa unggah ulang. Riwayat menyimpan maksimal 12 foto terakhir.
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:18px;">
            @foreach ($riwayat as $f)
                <div>
                    <div style="position:relative;aspect-ratio:1/1;border-radius:14px;overflow:hidden;background:#eef2f9;
                                border:2px solid {{ $f['dipakai'] ? '#2f5aa8' : 'transparent' }};">
                        <img src="{{ route('profil.foto.riwayat', $f['berkas']) }}" alt="Foto {{ $f['tanggal'] }}"
                             loading="lazy" style="width:100%;height:100%;object-fit:cover;display:block;">
                        @if ($f['dipakai'])
                            <span class="badge badge-disetujui" style="position:absolute;top:8px;left:8px;">Dipakai</span>
                        @endif
                    </div>

                    <div class="form-hint" style="margin:7px 0;">{{ $f['tanggal'] }}</div>

                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        @unless ($f['dipakai'])
                            <form method="POST" action="{{ route('profil.foto.pilih') }}">
                                @csrf
                                <input type="hidden" name="berkas" value="{{ $f['berkas'] }}">
                                <button type="submit" class="btn-solid" style="padding:6px 14px;font-size:12px;">Pakai</button>
                            </form>
                        @endunless

                        <form method="POST" action="{{ route('profil.foto.riwayat.hapus') }}"
                              onsubmit="return confirm('Hapus foto ini dari riwayat? Tidak bisa dibatalkan.');">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="berkas" value="{{ $f['berkas'] }}">
                            <button type="submit" class="btn-secondary" style="padding:6px 14px;font-size:12px;">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ INFORMASI ============ --}}
<section class="section">
    <div class="section-heading">
        <h2>Informasi Akun</h2>
    </div>

    <div class="panel" style="padding:20px;">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px;">
            <div>
                <div class="form-hint">Username</div>
                <strong>{{ $user->username }}</strong>
            </div>
            <div>
                <div class="form-hint">Role</div>
                <strong>Semua role (otomatis)</strong>
            </div>
            <div>
                <div class="form-hint">Status</div>
                <strong>{{ ucfirst($user->status) }}</strong>
            </div>
            <div>
                <div class="form-hint">Login terakhir</div>
                <strong>{{ $user->last_login_at?->translatedFormat('d M Y H:i') ?? '-' }}</strong>
            </div>
        </div>
    </div>
</section>

{{-- ============ UBAH DATA ============ --}}
<section class="section">
    <div class="section-heading">
        <h2>Ubah Data Profil</h2>
    </div>

    <form method="POST" action="{{ route('profil.update') }}" class="form-card" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            @error('name', 'profil') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" class="form-control" required>
            <div class="form-hint">Dipakai untuk login. Setelah diganti, masuk dengan username yang baru.</div>
            @error('username', 'profil') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control">
            @error('email', 'profil') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">Simpan Profil</button>
        </div>
    </form>
</section>

{{-- ============ GANTI PASSWORD ============ --}}
<section class="section">
    <div class="section-heading">
        <h2>Ganti Password</h2>
    </div>

    <form method="POST" action="{{ route('profil.password') }}" class="form-card" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="password">Password baru</label>
            <input type="password" id="password" name="password" class="form-control" autocomplete="new-password" required>
            <div class="form-hint">Minimal 8 karakter.</div>
            @error('password', 'password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Ulangi password baru</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-solid">Ganti Password</button>
        </div>
    </form>
</section>

<script>
    // Pratinjau foto sebelum diunggah
    (function () {
        var input = document.getElementById('foto');
        var wadah = document.getElementById('fotoWadah');
        if (!input || !wadah) return;

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file || !file.type.startsWith('image/')) return;

            var img = document.getElementById('fotoPreview');
            if (!img) {
                wadah.innerHTML = '';
                img = document.createElement('img');
                img.id = 'fotoPreview';
                img.alt = 'Pratinjau foto';
                img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
                wadah.appendChild(img);
            }
            img.src = URL.createObjectURL(file);
        });
    })();
</script>
@endsection