@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.aspirasi.index') }}">Dashboard Admin</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Detail Aspirasi #{{ $aspirasi->id }}
                    </li>
                </ol>
            </nav>

            <!-- Tombol Kembali -->
            <div class="mb-3">
                <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-secondary">
                    ← Kembali ke Daftar Aspirasi
                </a>
            </div>

            <div class="row">
                <!-- Kolom Kiri: Detail Aspirasi -->
                <div class="col-md-7">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Detail Aspirasi</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="150">ID Aspirasi</th>
                                    <td>: #{{ str_pad($aspirasi->id, 6, '0', STR_PAD_LEFT) }}</td>
                                </tr>
                                <tr>
                                    <th>Nama Siswa</th>
                                    <td>: {{ $aspirasi->user->name }}</td>
                                </tr>
                                <tr>
                                    <th>Email Siswa</th>
                                    <td>: {{ $aspirasi->user->email }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Pengaduan</th>
                                    <td>: {{ $aspirasi->created_at->format('d F Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td>:
                                        <span class="badge bg-secondary">
                                            {{ $aspirasi->kategori->nama }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status Saat Ini</th>
                                    <td>:
                                        @if($aspirasi->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($aspirasi->status == 'proses')
                                            <span class="badge bg-info">Diproses</span>
                                        @elseif($aspirasi->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>

                            <hr>

                            <h6>Judul Pengaduan:</h6>
                            <div class="alert alert-light border">
                                <strong>{{ $aspirasi->judul }}</strong>
                            </div>

                            <h6>Deskripsi Pengaduan:</h6>
                            <div class="alert alert-light border" style="white-space: pre-line;">
                                {{ $aspirasi->deskripsi }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Form Respon -->
                <div class="col-md-5">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Beri Respon & Update Status</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.aspirasi.update-status', $aspirasi->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label class="form-label">Status Pengaduan</label>
                                    <select name="status" class="form-control" required>
                                        <option value="pending" {{ $aspirasi->status == 'pending' ? 'selected' : '' }}>
                                            ⏳ Pending (Menunggu)
                                        </option>
                                        <option value="proses" {{ $aspirasi->status == 'proses' ? 'selected' : '' }}>
                                            🔄 Diproses
                                        </option>
                                        <option value="selesai" {{ $aspirasi->status == 'selesai' ? 'selected' : '' }}>
                                            ✅ Selesai
                                        </option>
                                        <option value="ditolak" {{ $aspirasi->status == 'ditolak' ? 'selected' : '' }}>
                                            ❌ Ditolak
                                        </option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Progres Perbaikan (%)</label>
                                    <input type="range" name="progres" min="0" max="100" value="{{ $aspirasi->progres }}"
                                           class="form-range" id="progresSlider" oninput="updateProgresValue(this.value)">
                                    <div class="text-center mt-2">
                                        <span class="badge bg-info" id="progresValue">{{ $aspirasi->progres }}%</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Umpan Balik untuk Siswa</label>
                                    <textarea name="umpan_balik" rows="6" class="form-control"
                                              placeholder="Berikan umpan balik atau tanggapan untuk siswa...">{{ $aspirasi->umpan_balik }}</textarea>
                                    <small class="text-muted">Umpan balik akan terlihat oleh siswa</small>
                                </div>

                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Informasi Umpan Balik Sebelumnya -->
                    @if($aspirasi->umpan_balik)
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">Umpan Balik Sebelumnya</h6>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-light">
                                {{ $aspirasi->umpan_balik }}
                            </div>
                            <small class="text-muted">
                                Terakhir update: {{ $aspirasi->updated_at->format('d F Y H:i:s') }}
                            </small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateProgresValue(value) {
        document.getElementById('progresValue').innerHTML = value + '%';

        // Update warna berdasarkan nilai
        const badge = document.getElementById('progresValue');
        if (value < 30) {
            badge.className = 'badge bg-danger';
        } else if (value < 70) {
            badge.className = 'badge bg-warning';
        } else {
            badge.className = 'badge bg-success';
        }
    }
</script>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush
@endsection
