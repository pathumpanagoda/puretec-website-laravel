<?php

namespace App\Models;

use App\Models\Concerns\HasCuidId;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasCuidId;

    protected $table = 'contact_messages';

    public const CREATED_AT = 'createdAt';
    public const UPDATED_AT = null;

    protected $fillable = [
        'id',
        'name',
        'email',
        'subject',
        'message',
        'isRead',
    ];

    protected $casts = [
        'isRead' => 'boolean',
        'createdAt' => 'datetime',
    ];
}
