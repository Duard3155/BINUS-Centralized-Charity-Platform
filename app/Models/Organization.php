<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $primaryKey = 'organization_id';

    public function charities(): HasMany
    {
        return $this->hasMany(Charity::class, 'organization_id', 'organization_id');
    }
}
