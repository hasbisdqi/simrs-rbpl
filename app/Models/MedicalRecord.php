<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'visit_id',
        'triage_esi',
        'vitals',
        'subjective',
        'objective',
        'assessment',
        'plan',
        'icd10_code',
        'is_locked',
    ];

    protected $casts = [
        'vitals' => 'json',
        'is_locked' => 'boolean',
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }
}