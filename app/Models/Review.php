<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasCuidId;

    protected $table = 'reviews';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'productId',
        'customerName',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
        'createdAt' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'productId');
    }
}
