<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChefsEquipe extends Model
{
    use HasFactory;

    protected $table = 'chefs_equipe';
    protected $fillable = ['nom', 'prenom', 'poste', 'type_affectation', 'taux_horaire'];

    public function employes()
    {
        return $this->hasMany(Employe::class, 'chef_equipe_id');
    }
}