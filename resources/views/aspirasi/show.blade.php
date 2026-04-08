@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('aspirasi.create') }}">Form Aspirasi</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('aspirasi.histori') }}">Histori Aspirasi</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Detail Aspirasi #{{ $aspirasi->id }}
                    </li>
                </ol>
            </nav>

            <!-- Tombol Kembali -->
            <div class="mb-3">
                <a href="{{ route('aspirasi.histori') }}" class="btn btn-secondary">
                    ← Kembali ke Histori
                </a>
                @if($aspirasi->status == 'pending')
                    <a href="{{ route('aspirasi.create') }}" class="btn btn-primary">
                        + Buat Aspirasi Baru
                    </a>
                @endif
            </div>

            <!-- Kartu Detail Aspirasi -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detail Aspirasi</h5>
                        <span class="badge {{ $aspirasi->status == 'pending' ? 'bg-warning' : ($aspirasi->status == 'proses' ? 'bg-info' : ($aspirasi->status == 'selesai' ? 'bg-success' : 'bg-danger')) }} fs-6">
                            {{ ucfirst($aspirasi->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informasi Dasar -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Nomor Pengaduan</th>
                                    <td>: #{{ str_pad($aspirasi->id, 6, '0', STR_PAD_LEFT) }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pengaduan</th>
                                    <td>: {{ $aspirasi->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Terakhir Update</th>
                                    <td>: {{ $aspirasi->updated_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td>:
                                        <span class="badge bg-secondary">
                                            {{ $aspirasi->kategori->nama }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">Nama Siswa</th>
                                    <td>: {{ $aspirasi->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>: {{ $aspirasi->user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Status Saat Ini</th>
                                    <td>:
                                        @if($aspirasi->status == 'pending')
                                            <span class="text-warning">⏳ Menunggu Respon Admin</span>
                                        @elseif($aspirasi->status == 'proses')
                                            <span class="text-info">🔄 Sedang Diproses</span>
                                        @elseif($aspirasi->status == 'selesai')
                                            <span class="text-success">✅ Selesai</span>
                                        @else
                                            <span class="text-danger">❌ Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Judul dan Deskripsi -->
                    <div class="mb-4">
                        <h5>Judul Pengaduan</h5>
                        <div class="alert alert-light border">
                            <strong>{{ $aspirasi->judul }}</strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>Deskripsi Lengkap</h5>
                        <div class="alert alert-light border" style="white-space: pre-line;">
                            {{ $aspirasi->deskripsi }}
                        </div>
                    </div>

                    <!-- Progres Perbaikan -->
                    <div class="mb-4">
                        <h5>Progres Perbaikan</h5>
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Status Pengerjaan:</span>
                                    <strong>{{ $aspirasi->progres }}%</strong>
                                </div>
                                <div class="progress mb-3" style="height: 25px;">
                                    <div class="progress-bar
                                        @if($aspirasi->progres < 30) bg-danger
                                        @elseif($aspirasi->progres < 70) bg-warning
                                        @else bg-success
                                        @endif
                                        progress-bar-striped progress-bar-animated"
                                        role="progressbar"
                                        style="width: {{ $aspirasi->progres }}%;"
                                        aria-valuenow="{{ $aspirasi->progres }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100">
                                        {{ $aspirasi->progres }}%
                                    </div>
                                </div>
                                <small class="text-muted">
                                    @if($aspirasi->progres == 0)
                                        Belum ada progres perbaikan
                                    @elseif($aspirasi->progres == 100)
                                        Perbaikan telah selesai 100%
                                    @else
                                        Sedang dalam proses perbaikan
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kartu Umpan Balik Admin -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">📝 Umpan Balik dari Admin</h5>
                </div>
                <div class="card-body">
                    @if($aspirasi->umpan_balik)
                        <div class="alert alert-info">
                            <i class="fas fa-quote-left"></i>
                            <p class="mb-0 mt-2" style="white-space: pre-line;">
                                {{ $aspirasi->umpan_balik }}
                            </p>
                            <hr>
                            <small class="text-muted">
                                Diberikan pada: {{ $aspirasi->updated_at->format('d F Y H:i') }}
                            </small>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-comment-slash fa-3x mb-3"></i>
                            <p>Belum ada umpan balik dari admin.</p>
                            <p class="small">Admin akan memberikan umpan balik setelah memproses aspirasi Anda.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Timeline Status -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">📅 Timeline Pengaduan</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <!-- Status Pengiriman -->
                        <div class="timeline-item">
                            <div class="timeline-badge bg-success">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Pengaduan Dikirim</h6>
                                <p>{{ $aspirasi->created_at->format('d F Y H:i:s') }}</p>
                                <small class="text-muted">Aspirasi telah berhasil dikirim ke sistem</small>
                            </div>
                        </div>

                        <!-- Status Diproses -->
                        @if($aspirasi->status != 'pending')
                        <div class="timeline-item">
                            <div class="timeline-badge bg-info">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Diproses oleh Admin</h6>
                                <p>{{ $aspirasi->updated_at->format('d F Y H:i:s') }}</p>
                                <small class="text-muted">Admin sedang memproses aspirasi Anda</small>
                            </div>
                        </div>
                        @endif

                        <!-- Status Selesai -->
                        @if($aspirasi->status == 'selesai')
                        <div class="timeline-item">
                            <div class="timeline-badge bg-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Selesai</h6>
                                <p>{{ $aspirasi->updated_at->format('d F Y H:i:s') }}</p>
                                <small class="text-muted">Pengaduan telah selesai diproses</small>
                            </div>
                        </div>
                        @endif

                        <!-- Status Ditolak -->
                        @if($aspirasi->status == 'ditolak')
                        <div class="timeline-item">
                            <div class="timeline-badge bg-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="timeline-content">
                                <h6>Ditolak</h6>
                                <p>{{ $aspirasi->updated_at->format('d F Y H:i:s') }}</p>
                                <small class="text-muted">Pengaduan ditolak, silakan lihat umpan balik</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-4 text-center">
                @if($aspirasi->status == 'ditolak')
                    <a href="{{ route('aspirasi.create') }}" class="btn btn-primary btn-lg">
                        Buat Pengaduan Baru
                    </a>
                @endif

                @if($aspirasi->status == 'pending')
                    <div class="alert alert-warning">
                        <i class="fas fa-clock"></i>
                        Aspirasi Anda sedang menunggu diproses oleh admin. Mohon bersabar.
                    </div>
                @endif

                @if($aspirasi->status == 'proses')
                    <div class="alert alert-info">
                        <i class="fas fa-spinner fa-spin"></i>
                        Aspirasi Anda sedang diproses. Pantau terus progresnya di sini.
                    </div>
                @endif

                @if($aspirasi->status == 'selesai')
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        Terima kasih atas aspirasinya! Pengaduan Anda telah selesai.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    /* Timeline Styling */
    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 30px;
        display: flex;
        align-items: flex-start;
    }

    .timeline-badge {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .timeline-content {
        flex: 1;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .timeline-content h6 {
        margin-bottom: 5px;
        color: #333;
    }

    .timeline-content p {
        margin-bottom: 5px;
        color: #666;
    }

    .timeline-item:last-child .timeline-content {
        border-bottom: none;
    }
</style>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush

@endsection
