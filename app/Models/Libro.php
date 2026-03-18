<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    //variable que el usuario puede llenar
    protected $fillable = ['nombre', 'autor', 'editorial', 'precio'];
}