<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    const NAMA_BULAN = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    protected $fillable = ['category_id', 'type', 'amount', 'description', 'date'];

    protected $casts = [
        'date' => 'date',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
