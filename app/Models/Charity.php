<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charity extends Model
{
    protected $primaryKey = 'charity_id';
    protected $casts = [
        'charity_date_start' => 'date',
        'charity_date_end' => 'date',
    ];

    protected $fillable = [
        'organization_id',
        'charity_name',
        'charity_type',
        'charity_desc',
        'charity_date_start',
        'charity_date_end',
        'charity_hero',
        'charity_target_fund',
        'charity_total_fund',
    ];

    // $charity->hero_url -> banner image URL, or null if there is no image
    public function getHeroUrlAttribute(): ?string
    {
        return ImageUrl::for($this->charity_hero);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'organization_id');
    }

    public function contributors(): HasMany
    {
        return $this->hasMany(Contributor::class, 'charity_id', 'charity_id');
    }
}