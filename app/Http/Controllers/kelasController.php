<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKelasRequest;
use App\Http\Requests\UpdateKelasRequest;
use App\Services\KelasService;
use Illuminate\Http\Request;

class kelasController extends Controller
{
    protected $kelasService;

    public function __construct(KelasService $kelasService)
    {
        $this->kelasService = $kelasService;
    }

    public function index()
    {
        $kelasList = $this->kelasService->getAllKelas();
        return view('kelas.index', compact('kelasList'));
    }

    public function create()
    {
        $guruList = $this->kelasService->getAvailableGuru();
        $siswaList = $this->kelasService->getUnassignedSiswa();
        return view('kelas.create', compact('guruList', 'siswaList'));
    }

    public function store(StoreKelasRequest $request)
    {
        $this->kelasService->createKelas($request->validated());
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function show($id)
    {
        $kelas = $this->kelasService->getKelasById((int) $id);
        $unassignedSiswa = $this->kelasService->getUnassignedSiswa();
        return view('kelas.show', compact('kelas', 'unassignedSiswa'));
    }

    public function edit($id)
    {
        $kelas = $this->kelasService->getKelasById((int) $id);
        $guruList = $this->kelasService->getAvailableGuru($kelas->idguru);
        return view('kelas.edit', compact('kelas', 'guruList'));
    }

    public function update(UpdateKelasRequest $request, $id)
    {
        $this->kelasService->updateKelas((int) $id, $request->validated());
        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $this->kelasService->deleteKelas((int) $id);
        return redirect()->route('kelas.index')->with('success', 'Kelas berhasil dihapus!');
    }

    public function addSiswa(Request $request, $id)
    {
        $validated = $request->validate([
            'siswa_ids' => 'required|array|min:1',
            'siswa_ids.*' => 'integer|exists:datasiswa,idsiswa|unique:datakelas,idsiswa',
        ], [
            'siswa_ids.required' => 'Pilih minimal satu siswa untuk ditambahkan.',
            'siswa_ids.*.unique' => 'Salah satu siswa yang dipilih sudah terdaftar di kelas lain.',
        ]);

        $this->kelasService->addSiswaToKelas((int) $id, $validated['siswa_ids']);
        return redirect()->route('kelas.show', $id)->with('success', 'Siswa berhasil ditambahkan ke kelas!');
    }

    public function removeSiswa($id, $idkelas)
    {
        $this->kelasService->removeSiswaFromKelas((int) $id, (int) $idkelas);
        return redirect()->route('kelas.show', $id)->with('success', 'Siswa berhasil dikeluarkan dari kelas.');
    }
}
