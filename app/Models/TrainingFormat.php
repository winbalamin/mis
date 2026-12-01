<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;

class TrainingFormat extends Model
{
    use Translatable;

    protected $fillable = [
        'name',
        'name_my',
        'slug',
        'summary',
        'summary_my',
        'sort_order',
    ];
}
