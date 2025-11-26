<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    // Mass assignable fields for Doctor
    protected $fillable = [
        'name',
        'specialization',
        'phone',
        'email',
    ];

    /**
     * Get the patients for the doctor (One Doctor has Many Patients).
     */
    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }
}