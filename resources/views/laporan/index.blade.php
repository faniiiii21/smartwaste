<!DOCTYPE html>
<html>
<head>
    <title>Data Laporan Sampah</title>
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
            background: linear-gradient(135deg, #198754, #0f5132);
            padding: 28px;
        }

        .laporan-card {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            transition: 0.3s;
        }

        .laporan-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.15);
        }

        .foto-laporan {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .badge {
            padding: 8px 12px;
            border-radius: 20px;
        }

        .btn {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">

    <div class="card shadow-lg main-card">

        <div class="header-gradient text-white d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">Data Laporan Sampah Penuh</h2>
                <p class="mb-0">Laporan warga dengan foto bukti kondisi tempat sampah</p>
            </div>

            <div>
                <a href="{{ route('laporan.create') }}" class="btn btn-light">
                    + Tambah Laporan
                </a>

                <a href="{{ route('tempat-sampah.index') }}" class="btn btn-dark">
                    Dashboard
                </a>
            </div>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">

                @forelse($laporans as $item)

                    <div class="col-md-4 mb-4">
                        <div class="card laporan-card shadow-sm">

                            <a href="{{ asset('storage/'.$item->foto) }}" target="_blank">
                                <img src="{{ asset('storage/'.$item->foto) }}"
                                     class="foto-laporan"
                                     alt="Foto Laporan">
                            </a>

                            <div class="card-body">

                                <div class="mb-2">
                                    @if($item->status == 'Menunggu')
                                        <span class="badge bg-warning text-dark">Menunggu</span>
                                    @elseif($item->status == 'Diproses')
                                        <span class="badge bg-primary">Diproses</span>
                                    @else
                                        <span class="badge bg-success">Selesai</span>
                                    @endif
                                </div>

                                <h5 class="fw-bold">{{ $item->lokasi }}</h5>

                                <p class="mb-1">
                                    <strong>Pelapor:</strong> {{ $item->nama_pelapor }}
                                </p>

                                <p class="mb-1">
                                    <strong>RW:</strong> {{ $item->rw }}
                                </p>

                                <p class="mb-1">
                                    <strong>Keterangan:</strong><br>
                                    {{ $item->keterangan ?? '-' }}
                                </p>

                                <p class="text-muted small mb-3">
                                    Dilaporkan pada:
                                    {{ $item->created_at->format('d-m-Y H:i') }}
                                </p>

                               <div class="d-flex flex-wrap gap-2">

    <a href="{{ asset('storage/'.$item->foto) }}"
       target="_blank"
       class="btn btn-primary btn-sm">
        📷 Lihat Foto
    </a>

    @if($item->latitude && $item->longitude)
    <a href="https://www.google.com/maps?q={{ $item->latitude }},{{ $item->longitude }}"
       target="_blank"
       class="btn btn-success btn-sm">
        📍 Lihat Lokasi
    </a>
    @endif

    <a href="{{ route('laporan.edit', $item->id) }}"
       class="btn btn-warning btn-sm">
        Ubah Status
    </a>

</div>

                            </div>

                        </div>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="alert alert-warning text-center">
                            Belum ada laporan sampah.
                        </div>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

</div>

</body>
</html>