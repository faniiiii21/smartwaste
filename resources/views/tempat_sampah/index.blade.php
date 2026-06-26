<!DOCTYPE html>
<html>
<head>
    <title>Smart Waste Management</title>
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

        .nav-btn {
            margin-left: 8px;
        }

        .rw-title {
            border-left: 6px solid #198754;
            padding-left: 12px;
        }
    </style>
</head>

<body>

<div class="container mt-5 mb-5">

    <div class="card shadow-lg main-card">

        <div class="header-gradient text-white d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">Smart Waste Management System</h2>
                <p class="mb-0">Dashboard monitoring tempat sampah berdasarkan RW</p>
            </div>

            <div>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-light nav-btn">
                    Pembayaran
                </a>

                <a href="{{ route('logout') }}" class="btn btn-dark nav-btn">
                    Logout
                </a>
            </div>
        </div>

        <div class="card-body p-4">

            <div class="row mb-4">

                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <h5>Total Tempat Sampah</h5>
                            <h1 class="fw-bold">{{ $total }}</h1>
                            <small>Jumlah seluruh tempat sampah</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-danger text-white">
                        <div class="card-body">
                            <h5>Tempat Sampah Penuh</h5>
                            <h1 class="fw-bold">{{ $penuh }}</h1>
                            <small>Perlu segera diangkut</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card stat-card bg-success text-white">
                        <div class="card-body">
                            <h5>Tempat Sampah Kosong</h5>
                            <h1 class="fw-bold">{{ $kosong }}</h1>
                            <small>Kondisi masih aman</small>
                        </div>
                    </div>
                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold">Data Tempat Sampah Per RW</h4>
                    <p class="text-muted mb-0">Setiap RW memiliki 15 KK dan maksimal 5 tempat sampah.</p>
                </div>

                <a href="{{ route('tempat-sampah.create') }}" class="btn btn-success">
                    + Tambah Data
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger rounded-3">
                    {{ session('error') }}
                </div>
            @endif

            @php
                $daftarRw = ['RW 01', 'RW 02', 'RW 03'];
            @endphp

            <div class="row mb-4">
                @foreach($daftarRw as $rw)
                    @php
                        $jumlahRw = $tempatSampahs->where('rw', $rw)->count();
                    @endphp

                    <div class="col-md-4 mb-3">
                        <div class="card rw-card shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-bold">{{ $rw }}</h5>
                                <p class="mb-1">Jumlah KK: <strong>15 KK</strong></p>
                                <p class="mb-1">Tempat Sampah: <strong>{{ $jumlahRw }} / 5</strong></p>

                                <div class="progress mt-2">
                                    <div class="progress-bar bg-success"
                                         style="width: {{ ($jumlahRw / 5) * 100 }}%">
                                        {{ $jumlahRw }}/5
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @foreach($daftarRw as $rw)
                @php
                    $dataRw = $tempatSampahs->where('rw', $rw);
                @endphp

                <div class="card shadow-sm mb-4">
                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h4 class="fw-bold rw-title">{{ $rw }}</h4>
                                <p class="text-muted mb-0">
                                    Jumlah KK: 15 | Tempat Sampah: {{ $dataRw->count() }} / 5
                                </p>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-success">
                                    <tr>
                                        <th>No</th>
                                        <th>RW</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th width="190">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($dataRw as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-semibold">{{ $item->rw }}</td>
                                        <td class="fw-semibold">{{ $item->lokasi }}</td>
                                        <td>
                                            @if($item->status == 'Penuh')
                                                <span class="badge bg-danger">Penuh</span>
                                            @elseif($item->status == 'Hampir Penuh')
                                                <span class="badge bg-warning text-dark">Hampir Penuh</span>
                                            @else
                                                <span class="badge bg-success">Kosong</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('tempat-sampah.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('tempat-sampah.destroy', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Belum ada tempat sampah untuk {{ $rw }}.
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