<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use Translatable;

    protected $fillable = [
        'question',
        'question_my',
        'answer',
        'answer_my',
        'sort_order',
    ];
}
