<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FreeService extends Model
{
    use HasCuidId;

    protected $table = 'free_services';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'id',
        'title',
        'description',
        'icon',
        'imageUrl',
        'driveFileId',
    ];

    public function images(): HasMany
    {
        return $this->hasMany(FreeServiceImage::class, 'freeServiceId');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(FreeServiceReview::class, 'freeServiceId')->orderByDesc('createdAt');
    }
}
