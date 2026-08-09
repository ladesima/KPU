<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'voter_token',
        'candidate_id',
        'category',
        'campus',
        'ip_address',
    ];

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }
}
