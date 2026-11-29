<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\RoleAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Halaman profil KHUSUS akun Administrator (super admin).
 * Akun ini terkunci di menu Akun dan Role, jadi username, nama, email, foto,
 * dan password-nya diubah dari sini.
 *
 * Foto lama disimpan sebagai riwayat (folder storage/app/profil) sehingga bisa
 * dipakai lagi tanpa unggah ulang.
 */
class ProfilController extends Controller
{
    /** Jumlah foto yang disimpan di riwayat. Yang lebih lama dihapus saat unggah baru. */
    private const MAKS_RIWAYAT = 12;

    private const EKSTENSI = ['jpg', 'jpeg', 'png', 'webp'];

    public function show(Request $request)
    {
        $user = $this->admin($request);

        $riwayat = array_map(fn (array $f) => [
            'berkas'  => $f['berkas'],
            'tanggal' => Carbon::createFromTimestamp($f['waktu'])->translatedFormat('d M Y H:i'),
            'dipakai' => $user->foto === $f['path'],
        ], $this->daftarFoto());

        return view('profil', ['user' => $user, 'riwayat' => $riwayat]);
    }

    public function update(Request $request)
    {
        $user = $this->admin($request);

        $data = $request->validateWithBag('profil', [
            'name'     => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 3 karakter.',
            'username.regex'    => 'Username hanya boleh huruf, angka, titik, garis bawah, dan strip.',
            'username.unique'   => 'Username sudah dipakai akun lain.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah dipakai akun lain.',
        ]);

        $user->update([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'] ?? null,
        ]);

        return redirect()->route('profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $user = $this->admin($request);

        $data = $request->validateWithBag('password', [
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
        ], [
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user->update(['password' => $data['password']]);

        $request->session()->regenerate();

        return redirect()->route('profil')->with('success', 'Password berhasil diganti.');
    }

    // ------------------------------------------------------------------
    // Foto profil + riwayat
    // ------------------------------------------------------------------

    /** Foto yang sedang dipakai (disajikan lewat route, tidak bergantung pada storage:link). */
    public function foto(Request $request)
    {
        $user = $this->admin($request);

        abort_unless($user->foto && Storage::disk('local')->exists($user->foto), 404);

        return response()->file(Storage::disk('local')->path($user->foto), [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    /** Gambar mini untuk daftar riwayat. */
    public function fotoRiwayat(Request $request, string $berkas)
    {
        $this->admin($request);

        $f = $this->cariFoto($berkas);
        abort_unless($f, 404);

        return response()->file(Storage::disk('local')->path($f['path']), [
            'Cache-Control' => 'private, max-age=86400',
        ]);
    }

    /** Unggah foto baru: langsung dipakai, foto sebelumnya tetap ada di riwayat. */
    public function simpanFoto(Request $request)
    {
        $user = $this->admin($request);

        $request->validateWithBag('foto', [
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'foto.required' => 'Pilih foto terlebih dahulu.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Ukuran maksimal 2 MB.',
        ]);

        $path = $request->file('foto')->store('profil', 'local');

        $this->pakai($user, $path);

        // Rapikan: simpan hanya foto terbaru sesuai batas riwayat
        $disk = Storage::disk('local');
        foreach (array_slice($this->daftarFoto(), self::MAKS_RIWAYAT) as $f) {
            if ($f['path'] !== $path) {
                $disk->delete($f['path']);
            }
        }

        return redirect()->route('profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /** Pakai kembali foto dari riwayat. */
    public function pilihFoto(Request $request)
    {
        $user = $this->admin($request);

        $request->validate(['berkas' => ['required', 'string', 'max:255']]);

        $f = $this->cariFoto((string) $request->input('berkas'));

        if (! $f) {
            return redirect()->route('profil')->with('error', 'Foto tidak ditemukan di riwayat.');
        }

        $this->pakai($user, $f['path']);

        return redirect()->route('profil')->with('success', 'Foto profil diganti dari riwayat.');
    }

    /** Lepas foto dari profil (kembali ke inisial). Filenya tetap ada di riwayat. */
    public function hapusFoto(Request $request)
    {
        $user = $this->admin($request);

        $this->pakai($user, null);

        return redirect()->route('profil')->with('success', 'Foto dilepas dari profil. Masih tersimpan di riwayat.');
    }

    /** Hapus permanen satu foto dari riwayat. */
    public function hapusRiwayat(Request $request)
    {
        $user = $this->admin($request);

        $request->validate(['berkas' => ['required', 'string', 'max:255']]);

        $f = $this->cariFoto((string) $request->input('berkas'));

        if (! $f) {
            return redirect()->route('profil')->with('error', 'Foto tidak ditemukan di riwayat.');
        }

        // Kalau yang dihapus sedang dipakai, lepas dulu dari profil
        if ($user->foto === $f['path']) {
            $this->pakai($user, null);
        }

        Storage::disk('local')->delete($f['path']);

        return redirect()->route('profil')->with('success', 'Foto dihapus dari riwayat.');
    }

    // ------------------------------------------------------------------
    // Pembantu
    // ------------------------------------------------------------------

    /** Atur foto aktif (null = tanpa foto). */
    private function pakai(User $user, ?string $path): void
    {
        DB::table('users')->where('id', $user->id)->update([
            'foto'       => $path,
            'updated_at' => now(),
        ]);
    }

    /** Semua foto di folder profil, terbaru dulu. */
    private function daftarFoto(): array
    {
        $disk  = Storage::disk('local');
        $hasil = [];

        foreach ($disk->files('profil') as $path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

            if (! in_array($ext, self::EKSTENSI, true)) {
                continue;
            }

            $hasil[] = [
                'berkas' => basename($path),
                'path'   => $path,
                'waktu'  => $disk->lastModified($path),
            ];
        }

        usort($hasil, fn ($a, $b) => $b['waktu'] <=> $a['waktu']);

        return $hasil;
    }

    /**
     * Cari foto berdasarkan nama berkas. Hanya berkas yang ada di daftar yang diterima,
     * jadi nama sembarang (misal ../.env) otomatis ditolak.
     */
    private function cariFoto(string $berkas): ?array
    {
        foreach ($this->daftarFoto() as $f) {
            if ($f['berkas'] === $berkas) {
                return $f;
            }
        }

        return null;
    }

    /** Hanya akun Administrator yang boleh memakai halaman ini. */
    private function admin(Request $request): User
    {
        $user = $request->user();

        abort_unless(RoleAktif::adalahSuperAdmin($user), 403, 'Halaman ini khusus akun Administrator.');

        return $user;
    }
}