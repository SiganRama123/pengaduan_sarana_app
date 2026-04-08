@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar Filter -->
        <div class="col-md-3">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">Filter Aspirasi</h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.aspirasi.index') }}">
                        <div class="mb-2">
                            <label class="form-label">Filter Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Filter Bulan</label>
                            <input type="month" name="bulan" class="form-control" value="{{ request('bulan') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Filter Siswa</label>
                            <select name="siswa_id" class="form-control">
                                <option value="">Semua Siswa</option>
                                @foreach($siswas as $siswa)
                                    <option value="{{ $siswa->id }}" {{ request('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                        {{ $siswa->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Filter Kategori</label>
                            <select name="kategori_id" class="form-control">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                        <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-secondary w-100 mt-2">Reset</a>
                    </form>
                </div>
            </div>

            <!-- Manajemen Kategori -->
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">Manajemen Kategori</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.kategori.store') }}" method="POST">
                        @csrf
                        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Kategori" required>
                        <textarea name="deskripsi" class="form-control mb-2" rows="2" placeholder="Deskripsi"></textarea>
                        <button type="submit" class="btn btn-success w-100">Tambah Kategori</button>
                    </form>
                    <hr>
                    <div style="max-height: 300px; overflow-y: auto;">
                        @foreach($kategoris as $kategori)
                            <div class="mb-2 p-2 border rounded">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $kategori->nama }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $kategori->aspirasis_count }} aspirasi</small>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editKategori{{ $kategori->id }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus kategori ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Edit Kategori -->
                            <div class="modal fade" id="editKategori{{ $kategori->id }}">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5>Edit Kategori</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <label>Nama Kategori</label>
                                                <input type="text" name="nama" value="{{ $kategori->nama }}" class="form-control" required>
                                                <label class="mt-2">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control mt-2">{{ $kategori->deskripsi }}</textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Aspirasi -->
        <div class="col-md-9">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Aspirasi Siswa</h5>
                    <span class="badge bg-light text-dark">Total: {{ $aspirasis->total() }}</span>
                </div>
                <div class="card-body">
                    @if($aspirasis->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p>Tidak ada data aspirasi</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Siswa</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Status</th>
                                        <th>Progres</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($aspirasis as $aspirasi)
                                    <tr>
                                        <td>#{{ $aspirasi->id }}</td>
                                        <td>{{ $aspirasi->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $aspirasi->user->name }}</td>
                                        <td>{{ Str::limit($aspirasi->judul, 40) }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $aspirasi->kategori->nama }}</span>
                                        </td>
                                        <td>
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
                                        <td>
                                            <div class="progress" style="width: 80px;">
                                                <div class="progress-bar
                                                    @if($aspirasi->progres < 30) bg-danger
                                                    @elseif($aspirasi->progres < 70) bg-warning
                                                    @else bg-success
                                                    @endif"
                                                    style="width: {{ $aspirasi->progres }}%">
                                                    {{ $aspirasi->progres }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.aspirasi.detail', $aspirasi->id) }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i> Detail & Respon
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $aspirasis->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush
@endsection
