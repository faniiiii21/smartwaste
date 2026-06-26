<!DOCTYPE html>
<html>
<head>
    <title>Cek Pembayaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3>Cek Status Pembayaran Iuran Sampah</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('cek.pembayaran.hasil') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Nama KK</label>
                    <input type="text" name="nama_kk" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>RW</label>
                    <select name="rw" class="form-control">
                        <option value="RW 01">RW 01</option>
                        <option value="RW 02">RW 02</option>
                        <option value="RW 03">RW 03</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Bulan</label>
                    <select name="bulan" class="form-control">
                        <option>Januari</option>
                        <option>Februari</option>
                        <option>Maret</option>
                        <option>April</option>
                        <option>Mei</option>
                        <option>Juni</option>
                        <option>Juli</option>
                        <option>Agustus</option>
                        <option>September</option>
                        <option>Oktober</option>
                        <option>November</option>
                        <option>Desember</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="2026" class="form-control">
                </div>

                <button class="btn btn-success">
                    Cek Pembayaran
                </button>

                <a href="{{ route('login') }}" class="btn btn-secondary">
                    Login Admin
                </a>
            </form>

            @if(isset($pembayaran))
                <hr>

                <div class="alert {{ $pembayaran->status == 'Lunas' ? 'alert-success' : 'alert-danger' }}">
                    <h4>Status Pembayaran: {{ $pembayaran->status }}</h4>
                    <p>Nama KK: {{ $pembayaran->nama_kk }}</p>
                    <p>RW: {{ $pembayaran->rw }}</p>
                    <p>Bulan: {{ $pembayaran->bulan }} {{ $pembayaran->tahun }}</p>
                    <p>Jumlah: Rp {{ number_format($pembayaran->jumlah,0,',','.') }}</p>
                </div>
            @elseif(request()->isMethod('post'))
                <hr>
                <div class="alert alert-warning">
                    Data pembayaran tidak ditemukan.
                </div>
            @endif
        </div>
    </div>
</div>

</body>
</html>