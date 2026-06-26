<!DOCTYPE html>
<html>
<head>
    <title>Data Pembayaran</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9, #f8f9fa);
            font-family: 'Segoe UI', sans-serif;
        }

        .main-card {
            border: none;
            border-radius: 18px;
            overflow: hidden;
        }

        .header-gradient {
            background: linear-gradient(135deg, #0d6efd, #084298);
            padding: 28px;
        }

        .stat-card, .rw-card {
            border: none;
            border-radius: 16px;
            transition: 0.3s;
        }

        .stat-card:hover, .rw-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .btn {
            border-radius: 10px;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
        }

        .rw-title {
            border-left: 6px solid #0d6efd;
            padding-left: 12px;
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">

    <div class="card shadow-lg main-card">

        <div class="header-gradient text-white d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">Data Pembayaran Iuran Sampah</h2>
                <p class="mb-0">Monitoring pembayaran iuran sampah per RW</p>
            </div>

            <div>
                <a href="{{ route('tempat-sampah.index') }}" class="btn btn-light">
                    Dashboard
                </a>
            </div>
        </div>

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold">Rekap Pembayaran</h4>
                    <p class="text-muted mb-0">Setiap RW memiliki 15 KK dan pembayaran dilakukan setiap bulan.</p>
                </div>

                <a href="{{ route('pembayaran.create') }}" class="btn btn-success">
                    + Tambah Pembayaran
                </a>
            </div>

            <div class="row mb-4">

                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <h5>Total Pembayaran</h5>
                            <h1 class="fw-bold">{{ $total }}</h1>
                            <small>Jumlah data pembayaran</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-success text-white">
                        <div class="card-body">
                            <h5>Lunas</h5>
                            <h1 class="fw-bold">{{ $lunas }}</h1>
                            <small>KK yang sudah membayar</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-danger text-white">
                        <div class="card-body">
                            <h5>Belum Lunas</h5>
                            <h1 class="fw-bold">{{ $belumLunas }}</h1>
                            <small>KK yang belum membayar</small>
                        </div>
                    </div>
                </div>

            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            @php
                $daftarRw = ['RW 01', 'RW 02', 'RW 03'];
            @endphp

            <div class="row mb-4">
                @foreach($daftarRw as $rw)
                    @php
                        $dataRw = $pembayarans->where('rw', $rw);
                        $lunasRw = $dataRw->where('status', 'Lunas')->count();
                        $belumRw = $dataRw->where('status', 'Belum Lunas')->count();
                    @endphp

                    <div class="col-md-4 mb-3">
                        <div class="card rw-card shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-bold">{{ $rw }}</h5>
                                <p class="mb-1">Jumlah KK: <strong>15 KK</strong></p>
                                <p class="mb-1">Lunas: <strong>{{ $lunasRw }}</strong></p>
                                <p class="mb-1">Belum Lunas: <strong>{{ $belumRw }}</strong></p>

                                <div class="progress mt-2">
                                    <div class="progress-bar bg-success"
                                         style="width: {{ ($lunasRw / 15) * 100 }}%">
                                        {{ $lunasRw }}/15
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @foreach($daftarRw as $rw)
                @php
                    $dataRw = $pembayarans->where('rw', $rw);
                    $lunasRw = $dataRw->where('status', 'Lunas')->count();
                    $belumRw = $dataRw->where('status', 'Belum Lunas')->count();
                @endphp

                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                        <div class="mb-3">
                            <h4 class="fw-bold rw-title">{{ $rw }}</h4>
                            <p class="text-muted mb-0">
                                Jumlah KK: 15 |
                                Lunas: {{ $lunasRw }} |
                                Belum Lunas: {{ $belumRw }}
                            </p>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama KK</th>
                                        <th>RW</th>
                                        <th>Bulan</th>
                                        <th>Tahun</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                        <th width="180">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($dataRw as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $item->nama_kk }}</td>
                                        <td>{{ $item->rw }}</td>
                                        <td>{{ $item->bulan }}</td>
                                        <td>{{ $item->tahun }}</td>
                                        <td>Rp {{ number_format($item->jumlah,0,',','.') }}</td>
                                        <td>
                                            @if($item->status == 'Lunas')
                                                <span class="badge bg-success">Lunas</span>
                                            @else
                                                <span class="badge bg-danger">Belum Lunas</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('pembayaran.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('pembayaran.destroy', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data pembayaran ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            Belum ada data pembayaran untuk {{ $rw }}.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>

</div>

</body>
</html>