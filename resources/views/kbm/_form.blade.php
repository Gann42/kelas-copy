@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if($walasList->isEmpty())
    <div class="alert alert-warning">
        Belum ada data kelas. Silakan <a href="{{ route('kelas.create') }}">tambah kelas</a> terlebih dahulu.
    </div>
@endif

@if($guruList->isEmpty())
    <div class="alert alert-warning">
        Belum ada data guru.
    </div>
@endif

<div class="mb-3">
    <label for="idguru" class="form-label">Guru & Mata Pelajaran</label>
    <select name="idguru" id="idguru" class="form-select" required {{ $guruList->isEmpty() ? 'disabled' : '' }}>
        <option value="">-- Pilih Guru --</option>
        @foreach($guruList as $guru)
            <option value="{{ $guru->idguru }}" {{ (string) old('idguru', $jadwal->idguru ?? '') === (string) $guru->idguru ? 'selected' : '' }}>
                {{ $guru->nama }} - {{ $guru->mapel }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="idwalas" class="form-label">Kelas</label>
    <select name="idwalas" id="idwalas" class="form-select" required {{ $walasList->isEmpty() ? 'disabled' : '' }}>
        <option value="">-- Pilih Kelas --</option>
        @foreach($walasList as $walas)
            <option value="{{ $walas->idwalas }}" {{ (string) old('idwalas', $jadwal->idwalas ?? '') === (string) $walas->idwalas ? 'selected' : '' }}>
                {{ $walas->display_nama }} ({{ $walas->tahunajaran }}) - Wali: {{ $walas->guru->nama ?? '-' }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label for="hari" class="form-label">Hari</label>
    <select name="hari" id="hari" class="form-select" required>
        <option value="">-- Pilih Hari --</option>
        @foreach($hariList as $hari)
            <option value="{{ $hari }}" {{ old('hari', $jadwal->hari ?? '') === $hari ? 'selected' : '' }}>
                {{ $hari }}
            </option>
        @endforeach
    </select>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="mulai" class="form-label">Jam Mulai</label>
        <input type="time" name="mulai" id="mulai" class="form-control" value="{{ old('mulai', $jadwal->mulai ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label for="selesai" class="form-label">Jam Selesai</label>
        <input type="time" name="selesai" id="selesai" class="form-control" value="{{ old('selesai', $jadwal->selesai ?? '') }}" required>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary" {{ ($guruList->isEmpty() || $walasList->isEmpty()) ? 'disabled' : '' }}>
        {{ $submitLabel }}
    </button>
    <a href="{{ route('kbm.index') }}" class="btn btn-secondary">Kembali</a>
</div>
