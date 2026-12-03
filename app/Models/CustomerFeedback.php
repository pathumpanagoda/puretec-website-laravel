<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;

class CustomerFeedback extends Model
{
    use HasCuidId;

    protected $table = 'customer_feedbacks';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'id',
        'customerName',
        'feedback',
        'rating',
        'company',
        'imageUrl',
        'driveFileId',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];
}
