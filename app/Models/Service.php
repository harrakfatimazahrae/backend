<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'nom_service',
        'color',
    ];

    public function anneaux()
    {
        return $this->hasMany(Anneau::class, 'id_service', 'id');
    }
}
