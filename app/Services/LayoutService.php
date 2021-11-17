<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Language;
use App\Models\Link;
use App\Models\Newspaper;
use App;

class LayoutService {

    public function getAllData(){
        $data=$this->getHeaderData();
        return $data;
    }

    private function getHeaderData(){

        $data['languages'] = cache()->remember("layoutLanguages", now()->addMinutes(90), function () {
            return Language::orderBy('serial_number', 'ASC')->get();
        });

        $data['links'] = cache()->remember("layoutLinks", now()->addMinutes(90), function () {
            return Link::with('linkTypes')->get();
        });

        $data['categories'] = cache()->remember("layoutCategories111-".App::getLocale(), now()->addMinutes(90), function () {
            $categoryService=new CategoryService();
            return $categoryService->getHeaderCategories();
        });

        $data['readInIssueLink'] = cache()->remember("readInIssueCategory-" . App::getLocale(), now()->addMinutes(90), function () {
            $nameColumn = CategoryColumnGenerater::getNameColumn();
            $slugColumn = CategoryColumnGenerater::getSlugColumn();
            $category = Category::select("id", "$nameColumn as name", "$slugColumn as slug")
                ->where('id', 27)
                ->firstOrFail();
            return asset(App::getLocale().'/'.$category->slug);
        });

        $newspaper=Newspaper::orderBy('id','DESC')->first();
        $data['lastNewspaperLink']="newspapers-archive/".$newspaper->for_all_time_serial_number."/".$newspaper->for_year_serial_number;

        $data['parsedData']['weather']=cache('weather');
        $data['parsedData']['stockIndices']=cache('stockIndices');
        $data['parsedData']['currency']=cache('currency');
        $data['parsedData']['oil']=cache('oil');
        $data['parsedData']['gold']=cache('gold');

        return $data;
    }

}

?>