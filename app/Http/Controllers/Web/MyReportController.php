<?php

namespace App\Http\Controllers\Web;

use Illuminate\Routing\Controller;

class MyReportController extends Controller
{
    public function __invoke()
    {
        return view('pages.reports.my');
    }
}
