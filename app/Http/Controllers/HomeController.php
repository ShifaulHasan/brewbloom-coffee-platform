<?php

namespace App\Http\Controllers;

use App\Services\LandingPageService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(LandingPageService $landing): View
    {
        return view('home', $landing->data());
    }
}