<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Veiculo;

class Venda extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'veiculo_id',
        'user_id',
        'vendedor_id',
        'valorVenda',
        'formaPagamento',
        'dataVenda',
        'status',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vendedor()
    {
        return $this->belongsTo(User::class, 'vendedor_id');
    }

    public function veiculo()
    {
        return $this->belongsTo(Veiculo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
