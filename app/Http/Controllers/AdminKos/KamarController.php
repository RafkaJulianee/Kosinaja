<?php

namespace App\Http\Controllers\AdminKos;

use App\Http\Controllers\Controller;
use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Langganan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KamarController extends Controller
{
    public function index(Request $request): View
    {
        $adminKosId = Auth::guard('admin_kos')->id();
        $kosList = Kos::where('id_admin_kos', $adminKosId)->get();
        $kosIds = $kosList->pluck('id_kos');

        $query = Kamar::with('kos')->whereIn('id_kos', $kosIds);

        if ($request->filled('id_kos')) {
            $query->where('id_kos', $request->integer('id_kos'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $kamarList = $query->latest()->paginate(15);

        return view('admin-kos.kamar.index', compact('kamarList', 'kosList'));
    }

    public function create(): View
    {
        $kosList = Kos::where('id_admin_kos', Auth::guard('admin_kos')->id())->get();

        return view('admin-kos.kamar.create', compact('kosList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $adminKosId = Auth::guard('admin_kos')->id();

        $validated = $request->validate([
            'id_kos' => ['required', 'exists:tb_kos,id_kos'],
            'nama_kamar' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
        ]);

        $kos = Kos::where('id_kos', $validated['id_kos'])
            ->where('id_admin_kos', $adminKosId)
            ->firstOrFail();

        $langgananAktif = Langganan::with('paket')
            ->where('id_admin_kos', $adminKosId)
            ->where('status', 'aktif')
            ->latest()
            ->first();

        if ($langgananAktif && $langgananAktif->paket) {
            $totalKamar = Kamar::whereHas('kos', fn ($q) => $q->where('id_admin_kos', $adminKosId))->count();
            if ($totalKamar >= $langgananAktif->paket->batas_kamar) {
                return back()->withInput()->with('error', 'Jumlah kamar sudah mencapai batas maksimal paket langganan Anda.');
            }
        }

        $kos->kamar()->create($validated);

        return redirect()->route('admin-kos.kamar.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar): View
    {
        $this->authorizeOwner($kamar);
        $kosList = Kos::where('id_admin_kos', Auth::guard('admin_kos')->id())->get();

        return view('admin-kos.kamar.edit', compact('kamar', 'kosList'));
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        $this->authorizeOwner($kamar);

        $validated = $request->validate([
            'id_kos' => ['required', 'exists:tb_kos,id_kos'],
            'nama_kamar' => ['required', 'string', 'max:100'],
            'harga' => ['required', 'numeric', 'min:0'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:tersedia,terisi,perbaikan'],
        ]);

        Kos::where('id_kos', $validated['id_kos'])
            ->where('id_admin_kos', Auth::guard('admin_kos')->id())
            ->firstOrFail();

        $kamar->update($validated);

        return redirect()->route('admin-kos.kamar.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Kamar $kamar): RedirectResponse
    {
        $this->authorizeOwner($kamar);
        $kamar->delete();

        return redirect()->route('admin-kos.kamar.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }

    private function authorizeOwner(Kamar $kamar): void
    {
        abort_if($kamar->kos->id_admin_kos !== Auth::guard('admin_kos')->id(), 403);
    }
}
