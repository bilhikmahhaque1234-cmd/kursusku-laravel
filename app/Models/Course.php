<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    use Auditable;

    protected $fillable = [
        'code',
        'name',
        'description',
        'photo',
        'icon',
        'video',
        'instructor',
        'duration',
        'syllabus',
        'fee',
        'quota',
        'start_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'fee'        => 'integer',
            'quota'      => 'integer',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function participants()
    {
        return $this->belongsToMany(Participant::class, 'enrollments')->withPivot('status')->withTimestamps();
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . $this->photo);
        }

        $label = urlencode($this->code ?: 'KURSUS');
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="320" viewBox="0 0 600 320">'
             . '<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
             . '<stop offset="0%" stop-color="#0d6efd"/><stop offset="100%" stop-color="#0a2540"/>'
             . '</linearGradient></defs>'
             . '<rect width="600" height="320" fill="url(#g)"/>'
             . '<text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" '
             . 'fill="#ffffff" font-family="Arial, sans-serif" font-size="36" font-weight="bold">'
             . $label . '</text></svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
    }
}