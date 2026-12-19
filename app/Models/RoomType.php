<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'deskripsi', 'kapasitas', 'harga_dasar', 'fasilitas', 'foto', 'jumlah_unit'])]
class RoomType extends Model
{
    public $timestamps = false;

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
