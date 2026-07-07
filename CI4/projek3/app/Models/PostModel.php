<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table      = 'posts';
    protected $primaryKey = 'id';

    protected $returnType = 'array';

    // 🔥 WAJIB TAMBAH FIELD INI
    protected $allowedFields = [
        'title',
        'slug',
        'content',
        'image',
        'status',           // ✅ tambah
        'tanggal_acara',    // ✅ tambah
        'created_at'
    ];

    protected $useTimestamps = false;

    protected $validationRules = [
        'title' => 'required|min_length[3]',
        'content' => 'required'
    ];
}