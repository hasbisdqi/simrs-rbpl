<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_rm',
        'nik',
        'name',
        'birth_date',
        'gender',
        'address_details',
        'allergies',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
}