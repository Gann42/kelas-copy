<!DOCTYPE html>
<html>

<head>
    <title>Kelola Kelas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Kelas</h2>
            <div>
                <a href="{{ route('kelas.create') }}" class="btn btn-primary">+ Tambah Kelas</a>
                <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Home</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>No</th>
                            <th>Jenjang</th>
                            <th>Nama Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th>Wali Kelas</th>
                            <th>Jumlah Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kelasList as $i => $kelas)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td class="text-center">{{ $kelas->jenjang }}</td>
                                <td>{{ $kelas->namakelas }}</td>
                                <td class="text-center">{{ $kelas->tahunajaran }}</td>
                                <td>{{ $kelas->guru->nama ?? '-' }} ({{ $kelas->guru->mapel ?? '-' }})</td>
                                <td class="text-center">{{ $kelas->kelas->count() }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kelas.show', $kelas->idwalas) }}" class="btn btn-sm btn-info">Detail & Siswa</a>
                                    <a href="{{ route('kelas.edit', $kelas->idwalas) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('kelas.destroy', $kelas->idwalas) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kelas ini? Data anggota kelas dan jadwal terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Belum ada data kelas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
