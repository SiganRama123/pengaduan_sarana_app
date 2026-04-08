{{-- resources/views/aspirasi/histori.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">Histori Aspirasi Saya</div>
    <div class="card-body">
        @if($aspirasis->isEmpty())
            <p class="text-muted">Belum ada aspirasi yang dikirim</p>
        @else
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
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
                            <td>{{ $aspirasi->created_at->format('d/m/Y') }}</td>
                            <td>{{ $aspirasi->judul }}</td>
                            <td>{{ $aspirasi->kategori->nama }}</td>
                            <td>{!! $aspirasi->status_badge !!}</td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar" style="width: {{ $aspirasi->progres }}%">
                                        {{ $aspirasi->progres }}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="{{ route('aspirasi.show', $aspirasi->id) }}" class="btn btn-sm btn-info">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $aspirasis->links() }}
        @endif
    </div>
</div>
@endsection
