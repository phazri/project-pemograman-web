<?php

namespace App\Http\Controllers;

use App\Http\Requests\BiodataRequest;
use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    /**
     * Daftar/kartu biodata mahasiswa.
     */
    public function index(Request $request)
    {
        $query = Biodata::query();

        if ($request->filled('q')) {
            $search = $request->string('q')->trim();
            $query->where(function ($w) use ($search) {
                $w->where('nim', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('program_studi', 'like', "%{$search}%");
            });
        }

        $biodatas = $query->latest()->paginate(9)->withQueryString();

        return view('biodata.index', compact('biodatas'));
    }

    public function create()
    {
        return view('biodata.create', ['programStudi' => $this->programStudi()]);
    }

    /**
     * Simpan biodata baru. Hanya field hasil validasi yang dipakai.
     */
    public function store(BiodataRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        Biodata::create($data);

        return redirect()->route('biodata.index')->with('success', 'Data biodata berhasil disimpan.');
    }

    public function show(Biodata $biodata)
    {
        return view('biodata.show', compact('biodata'));
    }

    public function edit(Biodata $biodata)
    {
        return view('biodata.edit', [
            'biodata' => $biodata,
            'programStudi' => $this->programStudi(),
        ]);
    }

    /**
     * Ubah biodata. Foto lama dihapus hanya jika foto baru diunggah.
     */
    public function update(BiodataRequest $request, Biodata $biodata)
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
                Storage::disk('public')->delete($biodata->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($data);

        return redirect()->route('biodata.index')->with('success', 'Data biodata berhasil diubah.');
    }

    public function destroy(Biodata $biodata)
    {
        if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
            Storage::disk('public')->delete($biodata->foto);
        }

        $biodata->delete();

        return redirect()->route('biodata.index')->with('success', 'Data biodata berhasil dihapus.');
    }

    private function programStudi(): array
    {
        return [
            'TI' => 'Teknik Informatika',
            'SI' => 'Sistem Informasi',
            'MI' => 'Manajemen Informatika',
        ];
    }
}
