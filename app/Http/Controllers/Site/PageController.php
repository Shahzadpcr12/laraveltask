<?php
namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function home()
    {

        return view('site.home');
    }

    public function about()
    {
        return view('site.about');
    }
    public function services()
    {
        return view('site.services');
    }


}
