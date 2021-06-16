<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\App;

/**
 * Class CategoryService
 * @package App\Services
 */
class CategoryService
{

    /**
     * @var CategoryRepository
     */
    private $categoryRepository;

    /**
     * CategoryService constructor.
     */
    public function __construct()
    {
        $this->categoryRepository=new CategoryRepository();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getHeaderCategories()
    {
        $nameColumn = CategoryColumnGenerater::getNameColumn();
        $slugColumn = CategoryColumnGenerater::getSlugColumn();
        $categories = Category::select("id", "$nameColumn as name", "$slugColumn as slug")
            ->orderBy('serial_number_web', 'ASC')
            ->get();

        foreach ($categories as $i => $category) {
            $category->load(['news' => function ($query) {
                return $query
                    ->where('language_id', App::getLocale())
                    ->limit(1);
            }]);

            if ($category->news->isEmpty()) {
                $categories->forget($i);
            }
        }

        return $categories;
    }


    /**
     * @param $slug
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|object|null
     */
    public function getCategoryBySlug($slug){
        $category=$this->categoryRepository->getCategoryBySlug($slug);
        return $category;
    }

    public function getById($slug){
        $category=$this->categoryRepository->getById($slug);
        return $category;
    }

    /**
     * @param $slug
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNewsBySlug($slug){
        $news=$this->categoryRepository->getNewsBySlug($slug);
        return $news;
    }

    /**
     * @param $slug
     * @return \Illuminate\Support\Collection
     */
    public function getTopNewsBySlug($slug){
        $news = $this->categoryRepository
            ->getTopNewsBySlug($slug);
        return $news;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getCategoriesWithMostPopularNews(){
        $categoryWithMostPopularNews = $this->categoryRepository
            ->getCategoriesWithMostPopularNews();
        return $categoryWithMostPopularNews;
    }

}

?>