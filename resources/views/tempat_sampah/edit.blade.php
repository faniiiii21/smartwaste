<!DOCTYPE html>
<html>
<head>
    <title>Edit Tempat Sampah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Edit Data Tempat Sampah</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('tempat-sampah.update', $tempatSampah->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Lokasi</label>

                    <input
                        type="text"
                        name="lokasi"
                        class="form-control"
                        value="{{ $tempatSampah->lokasi }}">
                </div>
                <div class="mb-3">
    <label>RW</label>

    <select name="rw" class="form-control">
        <option value="RW 01" {{ $tempatSampah->rw == 'RW 01' ? 'selected' : '' }}>RW 01</option>
        <option value="RW 02" {{ $tempatSampah->rw == 'RW 02' ? 'selected' : '' }}>RW 02</option>
        <option value="RW 03" {{ $tempatSampah->rw == 'RW 03' ? 'selected' : '' }}>RW 03</option>
    </select>
</div>
                <div class="mb-3">
                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="Kosong"
                            {{ $tempatSampah->status == 'Kosong' ? 'selected' : '' }}>
                            Kosong
                        </option>

                        <option value="Hampir Penuh"
                            {{ $tempatSampah->status == 'Hampir Penuh' ? 'selected' : '' }}>
                            Hampir Penuh
                        </option>

                        <option value="Penuh"
                            {{ $tempatSampah->status == 'Penuh' ? 'selected' : '' }}>
                            Penuh
                        </option>

                    </select>
                </div>

                <button class="btn btn-success">
                    Update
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