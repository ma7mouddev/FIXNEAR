<?php

namespace App\Http\Controllers\Web;

use App\Models\Report;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function __invoke()
    {
        $latest = Report::latestFirst()
            ->with('category', 'user:id,name')
            ->limit(config('fixnear.home_latest_count'))
            ->get();

        return view('pages.home', compact('latest'));
    }
}
