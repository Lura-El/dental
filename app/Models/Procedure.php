<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Procedure extends Model
{
    protected $fillable = [
        'patient_id',
        'date',
        'treatment',
        'amount',
        'next_appointment',
        'notes',
        'assign_dentist'
    ];
    public function patient():BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

}
