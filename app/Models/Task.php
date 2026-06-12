<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Kolom yang dizinkan untuk diisi
    protected $fillable = [
        'user_id',
        'mata_kuliah',
        'jenis_tugas',
        'deskripsi',
        'deadline',
        'is_selesai',
    ];

    // Fungsi untuk mengubah format is_selesai menjadi tipe boolean secara otomatis
    protected $casts = [
        'is_selesai' => 'boolean',
        'deadline' => 'datetime',
    ];

    // Relasi balik: Satu tugas hanya dimiliki oleh satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}