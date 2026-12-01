<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Services\HomePageService;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function __invoke(HomePageService $homePage): View
    {
        return view('public.artikel', $homePage->getArtikelData());
    }
}
