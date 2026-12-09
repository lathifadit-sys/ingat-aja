<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['school_class_id', 'created_by', 'title', 'description', 'category', 'location', 'starts_at', 'ends_at', 'is_all_day'])]
class Activity extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'akademik' => 'Akademik',
        'kesehatan' => 'Kesehatan',
        'ekstrakurikuler' => 'Ekstrakurikuler',
        'sosial' => 'Sosial',
        'lainnya' => 'Lainnya',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_all_day' => 'boolean',
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeForClass($query, ?int $classId)
    {
        return $query->where(function ($q) use ($classId) {
            $q->whereNull('school_class_id')->orWhere('school_class_id', $classId);
        });
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? 'Lainnya';
    }
}
