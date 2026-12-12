<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attibutes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('room_types', key:'id', keyType:'int', incrementing: true, timestamps: false )]
#[Fillable('nama', 'deskripsi', 'kapasitas', 'harga_dasar', 'fasilitas', 'foto', 'jumlah_unit')]
class RoomType extends Model
{
    public $timestamps = false;
}
