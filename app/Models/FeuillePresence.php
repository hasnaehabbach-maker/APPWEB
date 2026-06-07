<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeuillePresence extends Model
{
    use HasFactory;

    protected $table = 'feuilles_presence';
    protected $fillable = ['employe_id', 'date_jour', 'slot_heures', 'statut', 'note'];

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }
}