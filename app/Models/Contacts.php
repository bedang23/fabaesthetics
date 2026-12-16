<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contacts extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'treatment',
        'page_url',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'status',
        'notes',
    ];
}
