<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $table = 'about';

    protected $casts = [
        'intro_paragraphs' => 'array',
        'commitments' => 'array',
    ];
}
