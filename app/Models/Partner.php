<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    use HasCuidId;

    protected $table = 'partners';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'name',
        'imageUrl',
    ];
}
