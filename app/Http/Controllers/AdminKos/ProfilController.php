<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $adminKos = Auth::guard('admin_kos')->user();

        return view('admin-kos.profil', compact('adminKos'));
    }

    public function update(Request $request): RedirectResponse
    {
        $adminKos = Auth::guard('admin_kos')->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', "unique:tb_admin_kos,email,{$adminKos->id_admin_kos},id_admin_kos"],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $adminKos->update($validated);

        return back()->with('success', 'Profil Admin Kos berhasil diperbarui.');
    }
}
