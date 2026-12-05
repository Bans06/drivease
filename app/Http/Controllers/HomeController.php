<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'categories' => Category::query()->orderBy('name')->get(),
            'vehicles' => Vehicle::query()
                ->where('status', 'available')
                ->where('is_featured', true)
                ->with(['category', 'location'])
                ->withAvg('reviews', 'rating')
                ->limit(3)
                ->get(),
        ]);
    }
}
