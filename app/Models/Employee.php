<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
     use HasFactory;

    protected $table = 'employes';
    
    protected $primaryKey = 'id';
    
    protected $fillable = [
        'matricule',
        'cin',
        'nom',
        'prenom',
        'email',
        'date_embauche',
        'salaire'
    ];
}
