<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use App\Repositories\IndexPageRepository;
use App\Services\CategoryColumnGenerater;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TagController extends Controller
{
    private $indexPageRepository;

    public function __construct(IndexPageRepository $indexPageRepository)
    {
        $this->indexPageRepository = $indexPageRepository;
    }

    public function index(Request $request)
    {
        $tagNews = $this->getNewsByTagQuery($request->tag)
            ->paginate(102);

        if ($tagNews->isEmpty()) {
            abort(404);
        }

        $showMoreNewsButton = count($tagNews->items()) > 102;

        $tag = Str::ucfirst($tagNews->items()[0]->tag);
        $topNews = $this->indexPageRepository->getTopNews();

        return view('newSite.tag', compact('tag', 'tagNews', 'topNews', 'showMoreNewsButton'));
    }

    private function getNewsByTagQuery(string $tag)
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoryNameColumn = CategoryColumnGenerater::getNameColumn();
        return DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->join('news_tags', 'news.id', '=', 'news_tags.news_id')
            ->select(
                'news.id',
                'news.cover2',
                'news.cover1',
                'news.title',
                'news.seen',
                'news.slug',
                'news.date_st',
                "categories.$categorySlugColumn as categorySlug",
                "categories.$categoryNameColumn as categoryName",
                "news_tags.tag"
            )
            ->where('news.language_id', App::getLocale())
            ->where('news.date_st', '<=', now())
            ->where('news_tags.tag', $tag)
            ->orderBy('news.date_st', 'desc');
    }

    public function getNewsByPage(Request $request)
    {
        $offset = 102 + ($request->page * $request->perPage);
        $tagNews = $this->getNewsByTagQuery($request->tag)
            ->offset($offset)
            ->limit($request->perPage)
            ->get();
        $viewWithNews = view('newSite.tagPagePaginateNews', compact('tagNews'))->render();
        return response()->json([
            'view' => $viewWithNews,
            'nextPage' => $request->page + 1
        ]);
    }
}
