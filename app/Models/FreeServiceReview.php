<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreeServiceReview extends Model
{
    use HasCuidId;

    protected $table = 'free_service_reviews';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'freeServiceId',
        'customerName',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
        'createdAt' => 'datetime',
    ];

    public function freeService(): BelongsTo
    {
        return $this->belongsTo(FreeService::class, 'freeServiceId');
    }
}
