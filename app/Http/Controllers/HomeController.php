<?php

namespace App\Http\Controllers;

use App\Services\LandingService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(LandingService $landing): View
    {
        $landingView = $landing->view();

        return view('pages.home', [
            'landing' => $landingView,
            'restaurant' => $landingView->restaurant,
        ]);
    }
}
