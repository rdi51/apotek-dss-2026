<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apotek extends Model
{
    protected $table = 'apothekes'; // <-- WAJIB DICANTUMKAN
    
    protected $fillable = [
        'name',
        'alamat',
        'no_telp',
    ];

    public function criteriaRatings(): HasMany
    {
        return $this->hasMany(PharmacyCriteria::class, 'apotek_id');
    }
}