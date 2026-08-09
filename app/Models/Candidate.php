<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'campus',
        'nomor_urut',
        'nim',
        'faculty',
        'vision',
        'mission',
        'photo',
        'slogan',
    ];

    protected $appends = [
        'photo_url',
    ];

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function getPhotoUrlAttribute()
    {
        if (!$this->photo) {
            $seed = urlencode($this->name);
            return "https://api.dicebear.com/7.x/avataaars/svg?seed={$seed}&backgroundColor=0a2540";
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        return asset('storage/' . $this->photo);
    }

    public function getCampusLabelAttribute()
    {
        return match (strtolower($this->campus ?? '')) {
            'uinam' => 'UIN Alauddin Makassar (UINAM)',
            'unm' => 'Universitas Negeri Makassar (UNM)',
            'unhas' => 'Universitas Hasanuddin (UNHAS)',
            default => 'Wilayah Sulsel',
        };
    }

    public function getTypeLabelAttribute()
    {
        return $this->type === 'wilayah' ? 'Ketua Wilayah GenBI Sulsel' : 'Ketua Komisariat ' . strtoupper($this->campus ?? '');
    }
}
