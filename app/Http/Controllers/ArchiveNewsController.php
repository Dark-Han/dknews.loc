<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;

class ArchiveNewsController extends Controller
{
    public function index(Request $request)
    {
        $categoryRepository = new CategoryRepository();
        $archiveNews = $categoryRepository->getArchiveNewsByDate($request->date);
        return view('archiveNews', compact('archiveNews'));
    }
}