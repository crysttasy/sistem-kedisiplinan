<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\FormatNama;
use App\Support\RoleAktif;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AkunController extends Controller
{
    public function index(Request $request)
    {
        $cari   = trim((string) $request->query('cari'));
        $roleId = (int) $request->query('role');
        $status = $request->query('status');

        $users = User::with('roles')
            ->when($cari, fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$cari}%")
                ->orWhere('username', 'like', "%{$cari}%")))
            ->when($roleId, fn ($q) => $q->whereHas('roles', fn ($r) => $r->where('roles.id', $roleId)))
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.akun.index', [
            'users'    => $users,
            'roleList' => DB::table('roles')->orderBy('id')->get(['id', 'nama_role']),
            'cari'     => $cari,
            'roleId'   => $roleId,
            'status'   => $status,
        ]);
    }

    public function create()
    {
        return view('admin.akun.form', [
            'user'      => null,
            'roleList'  => DB::table('roles')->orderBy('id')->get(['id', 'nama_role']),
            'kandidat'  => $this->kandidat(),
            'saranRole' => [],
            'tertaut'   => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'username' => $data['username'],
                'email'    => $data['email'] ?? null,
                'password' => $data['password'],
                'status'   => $data['status'],
            ]);
            $user->roles()->sync($data['roles']);

            // Tautkan ke data guru atau siswa yang dipilih
            if (! empty($data['sumber'])) {
                [$tipe, $id] = explode(':', $data['sumber']);
                $tabel = $tipe === 'guru' ? 'guru' : 'siswa';

                $row = DB::table($tabel)->where('id', (int) $id)
                    ->whereNull('deleted_at')->lockForUpdate()->first();

                if (! $row || $row->user_id) {
                    throw ValidationException::withMessages([
                        'sumber' => 'Data ini sudah punya akun atau tidak ditemukan.',
                    ]);
                }

                $set = ['user_id' => $user->id];
                if ($tabel === 'siswa') {
                    $set['updated_at'] = now();
                }
                DB::table($tabel)->where('id', $row->id)->update($set);
            }
        });

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(User $user)
    {
        $this->tolakSuperAdmin($user);

        $roles = $this->roleMap();
        $saran = [];
        $tertaut = null;

        $guru = DB::table('guru')->where('user_id', $user->id)->first();
        if ($guru) {
            $tertaut = 'Guru: ' . FormatNama::guru($guru);
            $saran = $this->saranGuru((int) $guru->id, $roles, $this->tugasGuru());
        } else {
            $siswa = DB::table('siswa')->where('user_id', $user->id)->first();
            if ($siswa) {
                $tertaut = 'Siswa: ' . $siswa->nama_siswa;
                $saran = $this->saranSiswa((int) $siswa->id, $roles);
            }
        }

        return view('admin.akun.form', [
            'user'      => $user->load('roles'),
            'roleList'  => DB::table('roles')->orderBy('id')->get(['id', 'nama_role']),
            'kandidat'  => [],
            'saranRole' => $saran,
            'tertaut'   => $tertaut,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $this->tolakSuperAdmin($user);

        $data = $this->validasi($request, $user);

        $adminRoleId = (int) DB::table('roles')->where('nama_role', 'Admin')->value('id');
        $tetapAdmin  = in_array($adminRoleId, $data['roles'], true);
        $tetapAktif  = $data['status'] === 'aktif';

        // Cegah Admin mengunci dirinya sendiri
        if ($user->id === $request->user()->id && (! $tetapAktif || ! $tetapAdmin)) {
            return back()->withInput()->withErrors([
                'aksi' => 'Anda tidak dapat menonaktifkan akun sendiri atau mencabut role Admin dari akun sendiri.',
            ]);
        }

        DB::transaction(function () use ($user, $data) {
            $payload = [
                'name'     => $data['name'],
                'username' => $data['username'],
                'email'    => $data['email'] ?? null,
                'status'   => $data['status'],
            ];

            if (! empty($data['password'])) {
                $payload['password'] = $data['password'];
            }

            $user->update($payload);
            $user->roles()->sync($data['roles']);
        });

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        $this->tolakSuperAdmin($user);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $adminRoleId = (int) DB::table('roles')->where('nama_role', 'Admin')->value('id');

        if ($user->roles()->where('roles.id', $adminRoleId)->exists()) {
            $adminLain = User::where('status', 'aktif')
                ->where('id', '!=', $user->id)
                ->whereHas('roles', fn ($r) => $r->where('roles.id', $adminRoleId))
                ->count();

            if ($adminLain === 0) {
                return back()->with('error', 'Tidak bisa menghapus Admin aktif terakhir.');
            }
        }

        try {
            DB::transaction(function () use ($user) {
                DB::table('guru')->where('user_id', $user->id)->update(['user_id' => null]);
                DB::table('siswa')->where('user_id', $user->id)->update(['user_id' => null]);
                $user->roles()->detach();
                $user->delete();
            });
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            return back()->with('error', \App\Support\DataBerantai::pesanTerpakai($e));
        }

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    /** Akun Administrator terkunci: tidak bisa dibuka form ubah, diubah, atau dihapus (walau URL diketik manual). */
    private function tolakSuperAdmin(User $user): void
    {
        abort_if(
            RoleAktif::adalahSuperAdmin($user),
            403,
            'Akun Administrator terkunci dan tidak dapat diubah atau dihapus.'
        );
    }

    // ------------------------------------------------------------------
    // Deteksi role dari data yang sudah ada
    // ------------------------------------------------------------------

    private function roleMap(): array
    {
        return DB::table('roles')->pluck('id', 'nama_role')
            ->map(fn ($v) => (int) $v)->all();
    }

    /** ID guru yang sedang menjadi wali kelas atau bertugas piket. */
    private function tugasGuru(): array
    {
        $wali = DB::table('penugasan_wali_kelas')
            ->where('status', 'aktif')
            ->where(fn ($q) => $q->whereNull('tanggal_selesai')
                ->orWhereDate('tanggal_selesai', '>=', today()))
            ->pluck('guru_id')->map(fn ($v) => (int) $v)->all();

        // Piket: hanya jadwal aktif untuk hari ini dan seterusnya
        $piket = DB::table('detail_piket_guru as d')
            ->join('jadwal_piket_guru as j', 'j.id', '=', 'd.jadwal_piket_guru_id')
            ->where('j.status', 'aktif')
            ->whereDate('j.tanggal_piket', '>=', today())
            ->pluck('d.guru_id')->map(fn ($v) => (int) $v)->all();

        return ['wali' => $wali, 'piket' => $piket];
    }

    private function saranGuru(int $guruId, array $roles, array $tugas): array
    {
        $ids = [];

        if (isset($roles['Guru Mata Pelajaran'])) {
            $ids[] = $roles['Guru Mata Pelajaran'];
        }
        if (isset($roles['Wali Kelas']) && in_array($guruId, $tugas['wali'], true)) {
            $ids[] = $roles['Wali Kelas'];
        }
        if (isset($roles['Guru Piket/Kesiswaan']) && in_array($guruId, $tugas['piket'], true)) {
            $ids[] = $roles['Guru Piket/Kesiswaan'];
        }

        return $ids;
    }

    private function saranSiswa(int $siswaId, array $roles): array
    {
        $anggota = DB::table('anggota_osis')
            ->where('siswa_id', $siswaId)
            ->where('status', 'aktif')
            ->exists();

        return ($anggota && isset($roles['OSIS'])) ? [$roles['OSIS']] : [];
    }

    /** Guru aktif dan anggota OSIS aktif yang belum punya akun. */
    private function kandidat(): array
    {
        $roles  = $this->roleMap();
        $tugas  = $this->tugasGuru();
        $dipakai = User::pluck('username')->map(fn ($u) => strtolower($u))->flip()->all();
        $hasil  = [];

        $guru = DB::table('guru')
            ->whereNull('deleted_at')->whereNull('user_id')->where('status', 'aktif')
            ->orderBy('nama_guru')->get();

        foreach ($guru as $g) {
            $hasil[] = [
                'key'      => 'guru:' . $g->id,
                'label'    => 'Guru - ' . FormatNama::guru($g),
                'name'     => FormatNama::guru($g),
                'username' => $this->usernameUnik(Str::slug($g->nama_guru, '.'), $dipakai),
                'email'    => $g->email ?? '',
                'roles'    => $this->saranGuru((int) $g->id, $roles, $tugas),
            ];
        }

        $siswa = DB::table('anggota_osis as a')
            ->join('siswa as s', 's.id', '=', 'a.siswa_id')
            ->where('a.status', 'aktif')
            ->whereNull('s.deleted_at')->whereNull('s.user_id')
            ->select('s.id', 's.nis', 's.nama_siswa')
            ->distinct()->orderBy('s.nama_siswa')->get();

        foreach ($siswa as $s) {
            $nis = preg_replace('/[^A-Za-z0-9._-]/', '', (string) $s->nis);
            $hasil[] = [
                'key'      => 'siswa:' . $s->id,
                'label'    => 'OSIS - ' . $s->nama_siswa . ' (' . $s->nis . ')',
                'name'     => $s->nama_siswa,
                'username' => $this->usernameUnik('osis.' . strtolower($nis), $dipakai),
                'email'    => '',
                'roles'    => $this->saranSiswa((int) $s->id, $roles),
            ];
        }

        return $hasil;
    }

    private function usernameUnik(string $dasar, array &$dipakai): string
    {
        $dasar = $dasar !== '' ? $dasar : 'user';
        $nama  = $dasar;
        $i     = 2;

        while (isset($dipakai[strtolower($nama)])) {
            $nama = $dasar . $i++;
        }

        $dipakai[strtolower($nama)] = true;

        return $nama;
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'sumber'   => ['nullable', 'regex:/^(guru|siswa):\d+$/'],
            'name'     => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user?->id)],
            'email'    => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => $user
                ? ['nullable', 'string', 'min:8', 'max:100']
                : ['required', 'string', 'min:8', 'max:100'],
            'status'   => ['required', 'in:aktif,nonaktif'],
            'roles'    => ['required', 'array', 'min:1'],
            'roles.*'  => ['integer', 'exists:roles,id'],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.min'      => 'Username minimal 3 karakter.',
            'username.regex'    => 'Username hanya boleh huruf, angka, titik, garis bawah, dan strip.',
            'username.unique'   => 'Username sudah dipakai.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah dipakai.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal 8 karakter.',
            'roles.required'    => 'Pilih minimal satu role.',
            'roles.min'         => 'Pilih minimal satu role.',
        ]);

        $data['roles'] = array_map('intval', $data['roles']);

        return $data;
    }
}