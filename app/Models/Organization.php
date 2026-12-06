<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $primaryKey = 'organization_id';

    protected $fillable = [
        'organization_name',
        'organization_logo',
        'organization_desc',
    ];

    // $organization->logo_url -> logo image URL, or null if there is no image
    public function getLogoUrlAttribute(): ?string
    {
        return ImageUrl::for($this->organization_logo);
    }

    public function charities(): HasMany
    {
        return $this->hasMany(Charity::class, 'organization_id', 'organization_id');
    }
}