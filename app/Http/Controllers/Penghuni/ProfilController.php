<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $penghuni = Auth::guard('penghuni')->user();

        return view('penghuni.profil', compact('penghuni'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request): RedirectResponse
    {
        $penghuni = Auth::guard('penghuni')->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', "unique:tb_penghuni,email,{$penghuni->id_penghuni},id_penghuni"],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $penghuni->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
