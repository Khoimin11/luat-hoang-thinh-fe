<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PracticeAreaGroup extends Model
{
    public function areas(): HasMany
    {
        return $this->hasMany(PracticeArea::class);
    }
}
