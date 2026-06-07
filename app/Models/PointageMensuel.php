<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointageMensuel extends Model
{
    use HasFactory;

    protected $table = 'pointages_mensuels';
    protected $fillable = ['employe_id', 'mois', 'total_heures_sans_dimanche', 'heures_dimanche', 'heures_dejeuner', 'total_payer'];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}
