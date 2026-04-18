<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['headline'])]
class HomeForWho extends Model
{
    protected function casts(): array
    {
        return [
            'headline' => 'array',
        ];
    }
}
