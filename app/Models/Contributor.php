<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contributor extends Model
{
    protected $primaryKey = 'contribution_id';

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function charity(): BelongsTo
    {
        return $this->belongsTo(Charity::class, 'charity_id', 'charity_id');
    }
}
