<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Concerns\HasUuids; 

class Time extends Model
{
    use HasFactory, HasUuids;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nome',
        'pais',
        'estadio',
        'data_fundacao',
        'is_campeao_mundial',
        'quantidade_titulos_nacionais',
        'valor_mercado',
    ];

    protected $casts = [
        'data_fundacao' => 'date',
        'is_campeao_mundial' => 'boolean',
        'quantidade_titulos_nacionais' => 'integer',
        'valor_mercado' => 'decimal:2',
    ];
}
