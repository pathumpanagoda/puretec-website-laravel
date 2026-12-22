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
        'downloadUrl',
        'downloadFile',
        'downloadFileName',
        'driveFileId',
    ];

    public function hasDownload(): bool
    {
        return filled($this->downloadFile) || filled($this->downloadUrl);
    }

    public function isExternalDownload(): bool
    {
        return blank($this->downloadFile) && filled($this->downloadUrl);
    }

    public function downloadHref(): ?string
    {
        if (filled($this->downloadFile)) {
            return route('free-services.download', $this->id);
        }

        if (filled($this->downloadUrl)) {
            return $this->downloadUrl;
        }

        return null;
    }

    public function downloadLabel(): string
    {
        if (filled($this->downloadFileName)) {
            return $this->downloadFileName;
        }

        if (filled($this->downloadFile)) {
            return basename($this->downloadFile);
        }

        return 'External Link';
    }

    public function images(): HasMany
    {
        return $this->hasMany(FreeServiceImage::class, 'freeServiceId');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(FreeServiceReview::class, 'freeServiceId')->orderByDesc('createdAt');
    }
}
