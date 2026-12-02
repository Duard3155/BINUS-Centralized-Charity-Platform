<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charity extends Model
{
    protected $primaryKey = 'charity_id';

    protected $fillable = [
        'organization_id',
        'charity_name',
        'charity_type',
        'charity_desc',
        'charity_date',
        'charity_hero',
        'charity_target_fund',
        'charity_total_fund',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'organization_id');
    }

    public function contributors(): HasMany
    {
        return $this->hasMany(Contributor::class, 'charity_id', 'charity_id');
    }
}
