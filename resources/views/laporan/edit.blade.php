<!DOCTYPE html>
<html>
<head>
    <title>Edit Status Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-warning">
            <h3>Ubah Status Laporan</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.update', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Pelapor</label>
                    <input type="text" class="form-control" value="{{ $laporan->nama_pelapor }}" readonly>
                </div>

                <div class="mb-3">
                    <label>Lokasi</label>
                    <input type="text" class="form-control" value="{{ $laporan->lokasi }}" readonly>
                </div>

                <div class="mb-3">
                    <label>Status Laporan</label>
                    <select name="status" class="form-control">
                        <option value="Menunggu" {{ $laporan->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="Diproses" {{ $laporan->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                <button class="btn btn-warning">
                    Simpan Perubahan
                </button>

                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>