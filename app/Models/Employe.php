<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    use HasFactory;

    protected $fillable = ['chef_equipe_id', 'nom', 'prenom', 'poste', 'taux_horaire', 'type_affectation', 'actif'];

    public function chefEquipe()
    {
        return $this->belongsTo(ChefsEquipe::class, 'chef_equipe_id');
    }

    public function pointages()
    {
        return $this->hasMany(PointageMensuel::class);
    }

    public function presences()
    {
        return $this->hasMany(FeuillePresence::class);
    }
}