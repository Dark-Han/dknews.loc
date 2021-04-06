<?php

namespace App\Repositories;

use App\Models\Language;
use App\Models\Link;
use App\Services\CategoryService;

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
        $categories = cache()->remember("layoutCategories", now()->addMinutes(90), function () {
            $categoryService=new CategoryService();
            return $categoryService->getHeaderCategories();
        });
        return $categories;
    }
}


?>