<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PharmacyCriteria extends Model
{
    protected $table = 'pharmacy_criteria'; // <-- WAJIB DICANTUMKAN
    
    protected $fillable = [
        'apotek_id',
        'criteria_id',
        'nilai',
    ];

    public function apotek(): BelongsTo
    {
        return $this->belongsTo(Apotek::class, 'apotek_id');
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(Criteria::class, 'criteria_id');
    }
}