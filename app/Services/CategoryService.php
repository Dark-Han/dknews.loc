<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;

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
        $category = Category::select("id","$nameColumn as name", "$slugColumn as slug")
            ->orderBy('serial_number_web', 'ASC')
            ->get();
        return $category;
    }


    /**
     * @param $slug
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|object|null
     */
    public function getCategoryBySlug($slug){
        $category=$this->categoryRepository->getCategoryBySlug($slug);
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