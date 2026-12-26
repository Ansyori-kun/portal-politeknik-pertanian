<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'category',
    'description',
    'price',
    'stock',
    'unit',
    'image',
    'status',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public const STATUS_AVAILABLE = 'Tersedia';

    public const STATUS_OUT_OF_STOCK = 'Stok Habis';

    /**
     * Kategori produk yang tersedia pada formulir pengelolaan.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Tanaman Pangan',
        'Perkebunan',
        'Hasil Olahan',
        'Sarana Tani',
    ];

    /**
     * Status ketersediaan yang sah.
     *
     * @var list<string>
     */
    public const STATUSES = [
        self::STATUS_AVAILABLE,
        self::STATUS_OUT_OF_STOCK,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    /**
     * Slug selalu dibuat otomatis dan unik dari nama produk.
     */
    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug($product->name);
            }
        });

        static::updating(function (Product $product): void {
            if ($product->isDirty('name') && ! $product->isDirty('slug')) {
                $product->slug = static::uniqueSlug($product->name, $product->getKey());
            }
        });
    }

    /**
     * Buat slug unik dari nama produk; tambahkan akhiran -2, -3, ... bila bentrok.
     */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'produk';
        $slug = $base;
        $suffix = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn (Builder $query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }

    /**
     * Nama disk Storage yang dipakai untuk menyimpan gambar produk.
     */
    public static function imageDisk(): string
    {
        return (string) config('filesystems.product_disk', 'public');
    }

    /**
     * Apakah gambar produk tersimpan di disk Storage aplikasi (bukan aset desain lama).
     */
    public function hasStoredImage(): bool
    {
        return filled($this->image)
            && ! Str::startsWith($this->image, ['images/', 'http://', 'https://']);
    }

    /**
     * URL publik gambar produk dari disk Storage; data lama (images/...) tetap didukung.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://'])) {
            return $this->image;
        }

        if (Str::startsWith($this->image, 'images/')) {
            return asset($this->image);
        }

        $disk = static::imageDisk();
        $url = Storage::disk($disk)->url($this->image);
        $urlHost = parse_url($url, PHP_URL_HOST);
        $configuredHost = parse_url((string) config("filesystems.disks.{$disk}.url"), PHP_URL_HOST);

        // Untuk disk lokal, pakai path relatif agar URL mengikuti host request berjalan.
        if (is_string($urlHost) && is_string($configuredHost) && $urlHost === $configuredHost) {
            return asset(ltrim((string) parse_url($url, PHP_URL_PATH), '/'));
        }

        return $url;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Produk dianggap tersedia bila berstatus Tersedia dan stoknya masih ada.
     */
    public function isAvailable(): bool
    {
        return $this->status === self::STATUS_AVAILABLE && $this->stock > 0;
    }

    /**
     * Produk yang dapat dipesan.
     */
    public function scopeAvailable(Builder $query): void
    {
        $query->where('status', self::STATUS_AVAILABLE)->where('stock', '>', 0);
    }
}
