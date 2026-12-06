<!DOCTYPE html>
<html>

<head>
    <title>Detail Kelas - {{ $kelas->namakelas }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Detail Kelas: {{ $kelas->display_nama }}</h2>
            <div>
                <a href="{{ route('kelas.edit', $kelas->idwalas) }}" class="btn btn-warning">Edit Kelas</a>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali ke Daftar Kelas</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Informasi Kelas</h5>
                <p class="mb-1"><strong>Jenjang:</strong> {{ $kelas->jenjang }}</p>
                <p class="mb-1"><strong>Nama Kelas:</strong> {{ $kelas->namakelas }}</p>
                <p class="mb-1"><strong>Tahun Ajaran:</strong> {{ $kelas->tahunajaran }}</p>
                <p class="mb-0"><strong>Wali Kelas:</strong> {{ $kelas->guru->nama ?? '-' }} ({{ $kelas->guru->mapel ?? '-' }})</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <strong>Daftar Anggota Siswa ({{ $kelas->kelas->count() }})</strong>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-striped align-middle mb-0">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>TB (cm)</th>
                                    <th>BB (kg)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kelas->kelas as $i => $anggota)
                                    <tr>
                                        <td class="text-center">{{ $i + 1 }}</td>
                                        <td>{{ $anggota->siswa->nama ?? '-' }}</td>
                                        <td class="text-center">{{ $anggota->siswa->tb ?? '-' }}</td>
                                        <td class="text-center">{{ $anggota->siswa->bb ?? '-' }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('kelas.siswa.destroy', [$kelas->idwalas, $anggota->idkelas]) }}" method="POST" onsubmit="return confirm('Keluarkan siswa ini dari kelas?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Keluarkan</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada siswa di kelas ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <strong>Tambah Siswa ke Kelas</strong>
                    </div>
                    <div class="card-body">
                        @if($unassignedSiswa->isEmpty())
                            <p class="text-muted mb-0">Semua siswa sudah terdaftar di kelas.</p>
                        @else
                            <form method="POST" action="{{ route('kelas.siswa.store', $kelas->idwalas) }}">
                                @csrf
                                <div class="mb-3 border rounded p-2" style="max-height: 260px; overflow-y: auto;">
                                    @foreach($unassignedSiswa as $siswa)
                                        <div class="form-check">
                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                name="siswa_ids[]"
                                                value="{{ $siswa->idsiswa }}"
                                                id="add_siswa_{{ $siswa->idsiswa }}"
                                            >
                                            <label class="form-check-label" for="add_siswa_{{ $siswa->idsiswa }}">
                                                {{ $siswa->nama }} (TB: {{ $siswa->tb }}, BB: {{ $siswa->bb }})
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Tambahkan Siswa Terpilih</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
