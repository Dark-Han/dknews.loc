<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Repositories\IndexPageRepository;
use App\Services\CategoryColumnGenerater;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    private $indexPageRepository;

    public function __construct(IndexPageRepository $indexPageRepository)
    {
        $this->indexPageRepository = $indexPageRepository;
    }

    public function index(Request $request)
    {
        $authorNews = $this->getNewsByAuthorQuery($request->authorName)
            ->paginate(102);

        if ($authorNews->isEmpty()) {
            abort(404);
        }

        $showMoreNewsButton = count($authorNews->items()) > 102;

        $author = Author::where('full_name',$request->authorName)
            ->with(['position'])
            ->firstOrFail();
        $topNews = $this->indexPageRepository->getTopNews();

        return view('newSite.author', compact('author', 'authorNews', 'topNews', 'showMoreNewsButton'));
    }

    private function getNewsByAuthorQuery(string $authorName)
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoryNameColumn = CategoryColumnGenerater::getNameColumn();
        return DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->join('authors', 'news.author_id', '=', 'authors.id')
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
            )
            ->where('news.language_id', App::getLocale())
            ->where('news.date_st', '<=', now())
            ->where('authors.full_name', $authorName)
            ->orderBy('news.date_st', 'desc');
    }

    public function getNewsByPage(Request $request)
    {
        $offset = 102 + ($request->page * $request->perPage);
        $authorNews = $this->getNewsByAuthorQuery($request->authorId)
            ->offset($offset)
            ->limit($request->perPage)
            ->get();
        $viewWithNews = view('newSite.authorPagePaginateNews', compact('authorNews'))->render();
        return response()->json([
            'view' => $viewWithNews,
            'nextPage' => $request->page + 1
        ]);
    }
}
