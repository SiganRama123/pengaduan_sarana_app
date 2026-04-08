<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'kategori_id', 'judul', 'deskripsi',
        'status', 'umpan_balik', 'progres'
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // Scope untuk filter
    public function scopeFilter($query, array $filters)
    {
        // Filter tanggal
        if (isset($filters['tanggal'])) {
            $query->whereDate('created_at', $filters['tanggal']);
        }

        // Filter bulan
        if (isset($filters['bulan'])) {
            $query->whereMonth('created_at', $filters['bulan']);
        }

        // Filter siswa
        if (isset($filters['siswa_id'])) {
            $query->where('user_id', $filters['siswa_id']);
        }

        // Filter kategori
        if (isset($filters['kategori_id'])) {
            $query->where('kategori_id', $filters['kategori_id']);
        }

        return $query;
    }

    // Helper untuk badge status
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'proses' => '<span class="badge bg-info">Diproses</span>',
            'selesai' => '<span class="badge bg-success">Selesai</span>',
            'ditolak' => '<span class="badge bg-danger">Ditolak</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }
}
