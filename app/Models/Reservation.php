<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;

    protected $table='reservation';

    protected $primaryKey = 'id';

    protected $fillable = ['nom','type_chambre','options','Date_depart','Date_arrivee'];
    
}
