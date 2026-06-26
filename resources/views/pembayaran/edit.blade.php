<!DOCTYPE html>
<html>
<head>
    <title>Edit Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h3>Edit Pembayaran Iuran Sampah</h3>
        </div>

        <div class="card-body">

            <form action="{{ route('pembayaran.update', $pembayaran->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama KK</label>
                    <input type="text"
                           name="nama_kk"
                           class="form-control"
                           value="{{ $pembayaran->nama_kk }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>RW</label>
                    <select name="rw" class="form-control">

                        <option value="RW 01" {{ $pembayaran->rw == 'RW 01' ? 'selected' : '' }}>RW 01</option>

                        <option value="RW 02" {{ $pembayaran->rw == 'RW 02' ? 'selected' : '' }}>RW 02</option>

                        <option value="RW 03" {{ $pembayaran->rw == 'RW 03' ? 'selected' : '' }}>RW 03</option>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">

                        @foreach([
                        'Januari','Februari','Maret','April','Mei','Juni',
                        'Juli','Agustus','September','Oktober','November','Desember'
                        ] as $bulan)

                        <option value="{{ $bulan }}"
                            {{ $pembayaran->bulan == $bulan ? 'selected' : '' }}>
                            {{ $bulan }}
                        </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label>Tahun</label>
                    <input type="number"
                           name="tahun"
                           class="form-control"
                           value="{{ $pembayaran->tahun }}">
                </div>

                <div class="mb-3">
                    <label>Jumlah Iuran</label>
                    <input type="number"
                           name="jumlah"
                           class="form-control"
                           value="{{ $pembayaran->jumlah }}">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">

                        <option value="Lunas"
                            {{ $pembayaran->status == 'Lunas' ? 'selected' : '' }}>
                            Lunas
                        </option>

                        <option value="Belum Lunas"
                            {{ $pembayaran->status == 'Belum Lunas' ? 'selected' : '' }}>
                            Belum Lunas
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update
                </button>

                <a href="{{ route('pembayaran.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>