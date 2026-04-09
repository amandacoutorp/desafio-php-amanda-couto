<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Importante para o desafio!

class Transaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'description',
        'amount',
        'type',
        'cpf',
        'document_path',
        'status'
    ];

    // Isso garante que as datas sejam tratadas corretamente
    protected $casts = [
        'created_at' => 'datetime',
    ];
}
