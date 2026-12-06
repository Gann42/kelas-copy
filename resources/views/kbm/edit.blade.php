<!DOCTYPE html>
<html>

<head>
    <title>Edit Jadwal KBM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5" style="max-width: 720px;">
        <h2 class="mb-4">Edit Jadwal KBM</h2>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('kbm.update', $jadwal->idkbm) }}">
                    @csrf
                    @method('PUT')
                    @include('kbm._form', ['submitLabel' => 'Update'])
                </form>
            </div>
        </div>
    </div>
</body>

</html>
