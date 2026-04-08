{{-- resources/views/aspirasi/create.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Form Aspirasi Siswa</div>
            <div class="card-body">
                <form action="{{ route('aspirasi.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Kategori Pengaduan</label>
                        <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Judul Pengaduan</label>
                        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Deskripsi Pengaduan</label>
                        <textarea name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror" required></textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Kirim Aspirasi</button>
                    <a href="{{ route('aspirasi.histori') }}" class="btn btn-secondary">Lihat Histori</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
