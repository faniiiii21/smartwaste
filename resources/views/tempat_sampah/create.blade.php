<!DOCTYPE html>
<html>
<head>
    <title>Tambah Tempat Sampah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h3>Tambah Data Tempat Sampah</h3>
        </div>

        <div class="card-body">
            @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
            <form action="{{ route('tempat-sampah.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control"
                        placeholder="Masukkan lokasi tempat sampah"
                        required>
                </div>
                <div class="mb-3">
    <label class="form-label">RW</label>
    <select name="rw" class="form-control">
        <option value="RW 01">RW 01</option>
        <option value="RW 02">RW 02</option>
        <option value="RW 03">RW 03</option>
    </select>
</div>

                <div class="mb-3">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-control">

                        <option value="Kosong">Kosong</option>

                        <option value="Hampir Penuh">
                            Hampir Penuh
                        </option>

                        <option value="Penuh">
                            Penuh
                        </option>

                    </select>
                </div>

                <button class="btn btn-success">
                    Simpan
                </button>

                <a href="{{ route('tempat-sampah.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>