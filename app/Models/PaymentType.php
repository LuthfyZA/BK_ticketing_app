<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentType extends Model
{
    use HasFactory;

    // Nama tabel (opsional, tapi aman)
    protected $table = 'payment_types';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama'
    ];
}
