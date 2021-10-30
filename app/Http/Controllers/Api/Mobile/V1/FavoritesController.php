<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\News;
use App\Services\CategoryColumnGenerater;
use Illuminate\Http\Request;

class FavoritesController extends Controller
{
    public function addNewsToFavorites(Request $request){
        Favorite::create([
            'news_id'=>$request->news_id,
            'device_token'=>$request->device_token
        ]);

        return response()->json([],200);
    }

    public function getFavoriteNewsByDeviceToken(Request $request){
        $favoriteNewsIds=Favorite::select('news_id as id')->where('device_token',$request->device_token)->get();

        $newsIds=[];

        foreach($favoriteNewsIds as $news){
            $newsIds[]=$news->id;
        }

        $favoriteNews=News::select('id','title','cover2','seen','language_id','slug','date_st','category_id')
                    ->whereIn('id',$newsIds)
                    ->get();
        
        
        foreach($favoriteNews as $news){
            $news->load(['category'=>function($query) use ($news){
                $name=CategoryColumnGenerater::getNameColumnByLngId($news->language_id);
                $slug=CategoryColumnGenerater::getSlugColumnByLngId($news->language_id);
                return $query->select('id',"$name","$slug");
            }]);
        }   

        return response()->json(['news'=>$favoriteNews]);
    }
}
