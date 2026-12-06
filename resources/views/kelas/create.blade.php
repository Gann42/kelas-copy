<!DOCTYPE html>
<html>

<head>
    <title>Tambah Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5" style="max-width: 720px;">
        <h2 class="mb-4">Tambah Kelas Baru</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('kelas.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="jenjang" class="form-label">Jenjang</label>
                        <select name="jenjang" id="jenjang" class="form-select" required>
                            <option value="">-- Pilih Jenjang --</option>
                            @foreach(['X', 'XI', 'XII'] as $j)
                                <option value="{{ $j }}" {{ old('jenjang') === $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="namakelas" class="form-label">Nama Kelas</label>
                        <input type="text" name="namakelas" id="namakelas" class="form-control" placeholder="Contoh: A atau IPA 1" value="{{ old('namakelas') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tahunajaran" class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahunajaran" id="tahunajaran" class="form-control" placeholder="Contoh: 2025/2026" value="{{ old('tahunajaran', '2025/2026') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="idguru" class="form-label">Wali Kelas</label>
                        @if($guruList->isEmpty())
                            <div class="alert alert-warning mb-0">
                                Semua guru sudah menjadi wali kelas, atau belum ada data guru.
                            </div>
                        @else
                            <select name="idguru" id="idguru" class="form-select" required>
                                <option value="">-- Pilih Wali Kelas --</option>
                                @foreach($guruList as $guru)
                                    <option value="{{ $guru->idguru }}" {{ (string) old('idguru') === (string) $guru->idguru ? 'selected' : '' }}>
                                        {{ $guru->nama }} ({{ $guru->mapel }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Anggota Siswa (Opsional)</label>
                        @if($siswaList->isEmpty())
                            <p class="text-muted mb-0">Tidak ada siswa yang belum memiliki kelas.</p>
                        @else
                            <div class="border rounded p-2" style="max-height: 220px; overflow-y: auto;">
                                @foreach($siswaList as $siswa)
                                    <div class="form-check">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="siswa_ids[]"
                                            value="{{ $siswa->idsiswa }}"
                                            id="siswa_{{ $siswa->idsiswa }}"
                                            {{ in_array($siswa->idsiswa, old('siswa_ids', [])) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="siswa_{{ $siswa->idsiswa }}">
                                            {{ $siswa->nama }} (TB: {{ $siswa->tb }} cm, BB: {{ $siswa->bb }} kg)
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" {{ $guruList->isEmpty() ? 'disabled' : '' }}>Simpan</button>
                        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
