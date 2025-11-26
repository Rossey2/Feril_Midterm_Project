<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Patient extends Model
{
    use HasFactory;

    // Mass assignable fields for Patient
    protected $fillable = [
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'condition',
        'doctor_id', // Foreign key
    ];

    // Cast the date_of_birth to a Date object automatically
    protected $casts = [
        'date_of_birth' => 'date',
    ];

    /**
     * Get the doctor that is assigned to the patient (Patient belongs To One Doctor).
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}