<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use App\Services\AmpliferRssGenerator;
use Illuminate\Http\Request;

class AmpliferController extends Controller
{
    public function index(CategoryRepository $categoryRepository)
    {
        $news=$categoryRepository->getAmpliferNews();
        $rssGenerator=new AmpliferRssGenerator($news);
        $rss=$rssGenerator->getRss();

        return response($rss)->header('Content-Type', 'text/xml');
    }
}