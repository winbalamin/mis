<?php

namespace App\Http\Controllers;

use App\Models\Pathway;
use App\Models\TrainingFormat;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('about', [
            'pathways' => Pathway::query()->orderBy('sort_order')->get(),
            'formats' => TrainingFormat::query()->orderBy('sort_order')->get(),
        ]);
    }
}
