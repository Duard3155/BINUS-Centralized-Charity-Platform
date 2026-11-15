<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Charity extends Model
{
    protected $primaryKey = 'charity_id';

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'organization_id');
    }

    public function contributors(): HasMany
    {
        return $this->hasMany(Contributor::class, 'charity_id', 'charity_id');
    }
}
