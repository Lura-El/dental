<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'name',
        'birthdate',
        'phone_number',
        'email',
        'age',
        'address',
        'gender',
        'occupation',
        'status'
    ];
    public function procedures(): HasMany
    {
        return $this->hasMany(Procedure::class);
    }

}
