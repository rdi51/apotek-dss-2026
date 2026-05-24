<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criteria extends Model
{
    protected $table = 'criterias'; // <-- WAJIB DICANTUMKAN
    
    protected $fillable = [
        'nama_kriteria',
        'bobot',
        'jenis',
    ];

    public function ratings(): HasMany
    {
        return $this->hasMany(PharmacyCriteria::class, 'criteria_id');
    }
}