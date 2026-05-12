<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articulo extends Model
{
    protected $fillable = [
        'titulo',
        'descripcion',
        'precio',
        'lugar',
        'fecha_compra'
    ];

    static $centrosTuristicosLanzarote = [
        '' => '',
        "01" => "Arrecife",
        "02" => "Puerto del Carmen",
        "03" => "Playa Blanca",
        "04" => "Costa Teguise",
        "05" => "Puerto Calero",
        "06" => "Playa Honda",
        "07" => "Famara",
        "08" => "Órzola",
        "09" => "Yaiza"
    ];
}
