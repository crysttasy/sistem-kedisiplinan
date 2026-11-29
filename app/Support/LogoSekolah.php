<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Logo sekolah untuk kop surat, cetak, dan form identitas.
 *
 * Logo dibaca langsung oleh server lalu disematkan ke halaman (data URI), sehingga tampil tanpa
 * bergantung pada "php artisan storage:link", alamat file, atau route tambahan. Bila file tidak ada atau
 * bukan gambar yang valid, hasilnya null (tidak ada gambar pecah).
 */
final class LogoSekolah
{
    /** Batas ukuran yang disematkan. Logo yang diunggah dibatasi 2 MB oleh form identitas. */
    private const MAKS_BYTE = 2_500_000;

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        try {
            $isi = null;

            $disk = Storage::disk('public');
            if ($disk->exists($path)) {
                $isi = $disk->get($path);
            } elseif (is_file(public_path($path))) {
                $isi = file_get_contents(public_path($path));
            }

            if (! is_string($isi) || $isi === '' || strlen($isi) > self::MAKS_BYTE) {
                return null;
            }

            $info = @getimagesizefromstring($isi);
            if ($info === false || empty($info['mime']) || ! str_starts_with($info['mime'], 'image/')) {
                return null;
            }

            return 'data:' . $info['mime'] . ';base64,' . base64_encode($isi);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}
