<?php

namespace App\Http\Controllers;

use App\Support\RoleAktif;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class GantiRoleController extends Controller
{
    public function __invoke(Request $request)
    {
        $role = (string) $request->input('role');

        // Hanya boleh pindah ke role yang benar-benar dimiliki
        abort_unless(in_array($role, RoleAktif::daftar($request->user()), true), 403);

        session([RoleAktif::SESSION_KEY => $role]);

        // Arahkan ke menu pertama (yang route-nya ada) milik role tujuan
        foreach (config('menu')[$role] ?? [] as $group) {
            foreach ($group['items'] ?? [] as $item) {
                if (! empty($item['route']) && Route::has($item['route'])) {
                    return redirect()->route($item['route'])
                        ->with('success', 'Beralih ke mode ' . $role . '.');
                }
            }
        }

        return redirect('/')->with('success', 'Beralih ke mode ' . $role . '.');
    }
}