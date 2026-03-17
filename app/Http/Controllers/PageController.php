<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function certificates()
    {
        $certificates = Certificate::orderBy('sort_order')->get();
        return view('pages.certificates', compact('certificates'));
    }
}
