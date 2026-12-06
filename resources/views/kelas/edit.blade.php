<!DOCTYPE html>
<html>

<head>
    <title>Edit Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5" style="max-width: 720px;">
        <h2 class="mb-4">Edit Kelas</h2>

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
                <form method="POST" action="{{ route('kelas.update', $kelas->idwalas) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="jenjang" class="form-label">Jenjang</label>
                        <select name="jenjang" id="jenjang" class="form-select" required>
                            @foreach(['X', 'XI', 'XII'] as $j)
                                <option value="{{ $j }}" {{ old('jenjang', $kelas->jenjang) === $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="namakelas" class="form-label">Nama Kelas</label>
                        <input type="text" name="namakelas" id="namakelas" class="form-control" value="{{ old('namakelas', $kelas->namakelas) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tahunajaran" class="form-label">Tahun Ajaran</label>
                        <input type="text" name="tahunajaran" id="tahunajaran" class="form-control" value="{{ old('tahunajaran', $kelas->tahunajaran) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="idguru" class="form-label">Wali Kelas</label>
                        <select name="idguru" id="idguru" class="form-select" required>
                            @foreach($guruList as $guru)
                                <option value="{{ $guru->idguru }}" {{ (string) old('idguru', $kelas->idguru) === (string) $guru->idguru ? 'selected' : '' }}>
                                    {{ $guru->nama }} ({{ $guru->mapel }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
