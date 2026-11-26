<?php

namespace App\Support;

class FormatNama
{
    /** Contoh: Melannie Natasya Crystal, S.Tr.Kom., M.Kom. */
    public static function guru(object $g): string
    {
        $sarjana  = trim((string) ($g->gelar_depan ?? ''));
        $magister = trim((string) ($g->gelar_belakang ?? ''));

        $teks = trim((string) $g->nama_guru);

        if ($sarjana !== '') {
            $teks .= ', ' . $sarjana;
        }
        if ($magister !== '') {
            $teks .= ', ' . $magister;
        }

        return $teks;
    }

    /** NIP kosong tampil --- (di database tetap NULL). */
    public static function nip(?string $nip): string
    {
        return filled($nip) ? $nip : '---';
    }
}