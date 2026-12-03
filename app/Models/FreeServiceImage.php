<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreeServiceImage extends Model
{
    use HasCuidId;

    protected $table = 'free_service_images';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'freeServiceId',
        'imageUrl',
    ];

    public function freeService(): BelongsTo
    {
        return $this->belongsTo(FreeService::class, 'freeServiceId');
    }
}
