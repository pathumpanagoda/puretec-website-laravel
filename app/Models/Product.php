<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasCuidId;

    protected $table = 'products';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'id',
        'name',
        'description',
        'category',
        'price',
        'imageUrl',
        'driveFileId',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'productId');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'productId')->orderByDesc('createdAt');
    }
}
