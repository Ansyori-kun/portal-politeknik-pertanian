<?php

namespace App\Models;

use Database\Factories\SiteLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'label',
    'url',
    'type',
    'icon',
    'sort_order',
    'is_active',
])]
class SiteLink extends Model
{
    /** @use HasFactory<SiteLinkFactory> */
    use HasFactory;

    public const TYPE_NAVIGATION = 'navigation';

    public const TYPE_CONTACT = 'contact';

    public const TYPE_SOCIAL = 'social';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeOfType(Builder $query, string $type): void
    {
        $query->where('type', $type);
    }
}
