<?php

namespace App\Repositories;

use App\Models\BannerWeb;
use App\Models\Category;
use App\Models\Language;
use App\Models\Link;
use App\Models\Newspaper;
use App\Services\CategoryColumnGenerater;
use App\Services\CategoryService;
use Illuminate\Support\Facades\App;

/**
 * Class LayoutRepository
 * @package App\Repositories
 */
class LayoutRepository
{

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getLanguages()
    {
        $languages = cache()->remember("layoutLanguages", now()->addMinutes(90), function () {
            return Language::orderBy('serial_number', 'ASC')->get();
        });
        return $languages;
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getLinks()
    {
        $links = cache()->remember("layoutLinks", now()->addMinutes(90), function () {
            return Link::with('linkTypes')->get();
        });
        return $links;
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getCategories()
    {
        $categories = cache()->remember("layoutCategories-".App::getLocale(), now()->addMinutes(90), function () {
            $categoryService=new CategoryService();
            return $categoryService->getHeaderCategories();
        });
        return $categories;
    }

    public function getReadInIssueCategory()
    {
        $category = cache()->remember("readInIssueCategory-" . App::getLocale(), now()->addMinutes(90), function () {
            $nameColumn = CategoryColumnGenerater::getNameColumn();
            $slugColumn = CategoryColumnGenerater::getSlugColumn();
            $category = Category::select("id", "$nameColumn as name", "$slugColumn as slug")
                ->where('id', 27)
                ->firstOrFail();
            return $category;
        });
        return $category;
    }

    public  function  getLastNewspaperLink():string {
        $newspaper=Newspaper::orderBy('id','DESC')->first();
        $link="newspapers-archive/".$newspaper->for_all_time_serial_number."/".$newspaper->for_year_serial_number;
        return $link;
    }
}


?>