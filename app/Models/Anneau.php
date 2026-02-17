<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anneau extends Model
{
    use HasFactory;

    protected $table = 'anneaux';

    protected $fillable = [
        'id_service',
        'nom_anneau',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'id_service', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailAnneau::class, 'id_anneau', 'id');
    }
}
