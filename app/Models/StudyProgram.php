<?php

namespace App\Models;

use Database\Factories\StudyProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'slug',
    'degree',
    'accreditation',
    'duration_semesters',
    'description',
    'image',
    'icon',
    'is_featured',
    'sort_order',
])]
class StudyProgram extends Model
{
    /** @use HasFactory<StudyProgramFactory> */
    use HasFactory;

    public const DEGREE_D3 = 'D3';

    public const DEGREE_D4 = 'D4';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duration_semesters' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Label durasi studi, misalnya "6 Semester".
     */
    protected function duration(): Attribute
    {
        return Attribute::get(fn (): string => $this->duration_semesters.' Semester');
    }

    /**
     * Program studi unggulan untuk beranda.
     */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Urutan tampil pada halaman daftar program studi.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('id');
    }
}
