<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use App\Repositories\NotRussianNewsCategoryRepository;
use phpDocumentor\Reflection\Utils;

class NotRussianNewsController extends Controller
{

    private $categoryRepository;

    public function __construct()
    {
        $this->categoryRepository = new NotRussianNewsCategoryRepository();
    }

    public function index()
    {
        $notRussianNews = $this->categoryRepository->getNews();
        return view('notRussianNews', compact('notRussianNews'));
    }
}