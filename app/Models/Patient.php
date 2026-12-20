<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'name_kana',
        'birth_date',
        'gender',
        'phone',
        'email',
        'allergy_notes',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
