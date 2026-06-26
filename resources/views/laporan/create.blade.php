<!DOCTYPE html>
<html>
<head>
    <title>Tambah Laporan Sampah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3>Laporan Sampah Penuh</h3>
            <p class="mb-0">Upload foto sebagai bukti kondisi tempat sampah</p>
        </div>

        <div class="card-body">
            <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Nama Pelapor</label>
                    <input type="text" name="nama_pelapor" class="form-control" required>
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
                    <label>Lokasi Tempat Sampah</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Pos Ronda RT 01" required>
                </div>

                <div class="mb-3">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Tempat sampah sudah penuh dan perlu diangkut."></textarea>
                </div>

                <div class="mb-3">
                    <label>Foto Bukti</label>
                   <input type="file"
       name="foto"
       class="form-control"
       accept="image/*"
       capture="environment"
       required>
                    <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 5 MB.</small>
                </div>
                <div class="mb-3">
    <label>Latitude</label>
    <input type="text" name="latitude" id="latitude" class="form-control" readonly>
</div>

<div class="mb-3">
    <label>Longitude</label>
    <input type="text" name="longitude" id="longitude" class="form-control" readonly>
</div>

<button type="button" onclick="ambilLokasi()" class="btn btn-primary mb-3">
    Ambil Lokasi GPS
</button>
                <button class="btn btn-success">
                    Kirim Laporan
                </button>

                <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
<script>
function ambilLokasi() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById("latitude").value = position.coords.latitude;
            document.getElementById("longitude").value = position.coords.longitude;
        });
    } else {
        alert("GPS tidak didukung di perangkat ini.");
    }
}
</script>
</body>
</html>