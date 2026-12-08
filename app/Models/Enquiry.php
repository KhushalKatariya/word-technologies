<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'phone',
    'company_name',
    'interested_in',
    'message',
    'status',
    'handled_at',
])]
class Enquiry extends Model
{
    protected function casts(): array
    {
        return ['handled_at' => 'datetime'];
    }
}
