<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'judul_tugas',
        'deskripsi_tugas',
        'mata_kuliah',
        'tanggal_deadline',
        'link_tugas',
        'link_pengumpulan',
    ];
}