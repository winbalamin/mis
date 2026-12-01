<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;

class Pathway extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'name_my',
        'slug',
        'duration',
        'duration_my',
        'certification',
        'certification_my',
        'summary',
        'summary_my',
        'highlight',
        'highlight_my',
        'sort_order',
    ];
}
