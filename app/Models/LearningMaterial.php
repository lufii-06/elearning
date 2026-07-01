<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LearningMaterial extends Model
{
    protected $table = 'learning_materials';

    protected $fillable = [
        'title',
        'description',
        'kategori',
        'video',
        'audio',
        'pdf',
        'learning_guide',
        'package_id',
    ];

    protected $appends = [
        'video_url',
        'audio_url',
        'pdf_url',
        'learning_guide_url',
    ];

    public function getVideoUrlAttribute(): ?string
    {
        return $this->video ? asset('storage/' . $this->video) : null;
    }

    public function getAudioUrlAttribute(): ?string
    {
        return $this->audio ? asset('storage/' . $this->audio) : null;
    }

    public function getPdfUrlAttribute(): ?string
    {
        return $this->pdf ? asset('storage/' . $this->pdf) : null;
    }

    public function getLearningGuideUrlAttribute(): ?string
    {
        return $this->learning_guide ? asset('storage/' . $this->learning_guide) : null;
    }

    /**
     * Relasi ke Package (many-to-one)
     */
    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Relasi ke UserProgress (one-to-many)
     */
    public function progress(): HasMany
    {
        return $this->hasMany(UserProgress::class, 'material_id');
    }
}
