<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LogoSekolahController extends Controller
{
    public function __invoke()
    {
        $logo = DB::table('identitas_sekolah')->orderBy('id')->value('logo');
        $disk = Storage::disk('public');

        abort_unless($logo && $disk->exists($logo), 404);

        return response()->file($disk->path($logo), [
            'Cache-Control'          => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
