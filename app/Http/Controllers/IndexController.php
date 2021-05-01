<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Repositories\IndexPageRepository;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(Request $request, IndexPageRepository $indexPageRepository)
    {
        $topNews = $indexPageRepository->getTopNews();
        $newsFeedSectionNews = $indexPageRepository->getNewsFeedSectionNews();
        $categories = $indexPageRepository->getAllCategories();
        $specificCategories = $indexPageRepository->getSpecificCategories();
        $mediaCategories = $indexPageRepository->getMediaCategoriesWithNews();
        $infographicsNews = $indexPageRepository->getInfographicsNews();
        $mediaPartners = $indexPageRepository->getMediaPartners();
        $silkAndRoadNews = $indexPageRepository->getSilkRoadNews();
        $silkAndRoadJournal = $indexPageRepository->getSilkAndRoadJournal();
        $beltAndRoadJournal = $indexPageRepository->getBeltAndRoadJournal();
        return view('index', compact(
                'topNews'
                , 'newsFeedSectionNews'
                , 'categories'
                , 'specificCategories'
                , 'mediaCategories'
                , 'infographicsNews'
                , 'mediaPartners'
                , 'silkAndRoadNews'
                , 'silkAndRoadJournal'
                , 'beltAndRoadJournal'
            )
        );
    }
}