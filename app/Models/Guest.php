<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;


#[Table('guests', key: 'id', keyType: 'int', incrementing: true, timestamps: false)]
#[Fillable('nama', 'email', 'no_hp')]

class Guest extends Model
{
    // protected $table
}
