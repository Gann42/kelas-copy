<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Walas;
use App\Models\guru;
use App\Models\siswa;
use Illuminate\Support\Facades\DB;

class KelasService
{
    public function getAllKelas()
    {
        return Walas::with(['guru', 'kelas.siswa'])
            ->orderBy('jenjang')
            ->orderBy('namakelas')
            ->get();
    }

    public function getKelasById(int $idwalas): Walas
    {
        return Walas::with(['guru', 'kelas.siswa'])->findOrFail($idwalas);
    }

    /**
     * Ambil daftar guru yang belum menjadi wali kelas (kecuali guru milik kelas yang sedang diedit).
     */
    public function getAvailableGuru(?int $currentGuruId = null)
    {
        $query = guru::whereDoesntHave('walas');

        if ($currentGuruId !== null) {
            $query->orWhere('idguru', $currentGuruId);
        }

        return $query->orderBy('nama')->get();
    }

    /**
     * Ambil daftar siswa yang belum terdaftar di kelas manapun.
     */
    public function getUnassignedSiswa()
    {
        return siswa::whereDoesntHave('kelas')->orderBy('nama')->get();
    }

    public function createKelas(array $data): Walas
    {
        return DB::transaction(function () use ($data) {
            $walas = Walas::create([
                'jenjang' => $data['jenjang'],
                'namakelas' => $data['namakelas'],
                'tahunajaran' => $data['tahunajaran'],
                'idguru' => $data['idguru'],
            ]);

            if (!empty($data['siswa_ids'])) {
                foreach (array_unique($data['siswa_ids']) as $idsiswa) {
                    Kelas::create([
                        'idwalas' => $walas->idwalas,
                        'idsiswa' => $idsiswa,
                    ]);
                }
            }

            return $walas;
        });
    }

    public function updateKelas(int $idwalas, array $data): Walas
    {
        $walas = Walas::findOrFail($idwalas);

        $walas->update([
            'jenjang' => $data['jenjang'],
            'namakelas' => $data['namakelas'],
            'tahunajaran' => $data['tahunajaran'],
            'idguru' => $data['idguru'],
        ]);

        return $walas;
    }

    public function deleteKelas(int $idwalas): void
    {
        $walas = Walas::findOrFail($idwalas);
        $walas->delete();
    }

    public function addSiswaToKelas(int $idwalas, array $siswaIds): void
    {
        $walas = Walas::findOrFail($idwalas);

        DB::transaction(function () use ($walas, $siswaIds) {
            foreach (array_unique($siswaIds) as $idsiswa) {
                Kelas::firstOrCreate([
                    'idsiswa' => $idsiswa,
                ], [
                    'idwalas' => $walas->idwalas,
                ]);
            }
        });
    }

    public function removeSiswaFromKelas(int $idwalas, int $idkelas): void
    {
        $anggota = Kelas::where('idwalas', $idwalas)
            ->where('idkelas', $idkelas)
            ->firstOrFail();

        $anggota->delete();
    }
}
