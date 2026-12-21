<?php

namespace App\Http\Controllers\AdminSuper;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfilController extends Controller
{
    /** Tampilkan daftar data utama pada halaman ini. */
    public function index(): View
    {
        $adminSuper = Auth::guard('admin_super')->user();

        return view('admin-super.profil', compact('adminSuper'));
    }

    /** Validasi dan perbarui data di database. */
    public function update(Request $request): RedirectResponse
    {
        $adminSuper = Auth::guard('admin_super')->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', "unique:tb_admin_super,email,{$adminSuper->id_admin_super},id_admin_super"],
            'current_password' => ['nullable', 'required_with:password', 'current_password:admin_super'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        unset($validated['current_password']);

        $adminSuper->update($validated);

        return back()->with('success', 'Profil Admin Super berhasil diperbarui.');
    }
}
