<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Poll extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'option1',
        'option2',
        'option3',
        'option4',
        'expire_date'
    ];

    protected $casts = [
        'expire_date' => 'date',  // or 'datetime' if you want time as well
    ];
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
