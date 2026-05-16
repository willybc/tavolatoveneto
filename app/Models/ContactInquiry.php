<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'name', 'email', 'company', 'role', 'project_details', 'locale', 'ip_address', 'user_agent', 'reviewed_at'])]
class ContactInquiry extends Model
{
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }
}
