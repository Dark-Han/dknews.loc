<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Jenssegers\Date\Date;

class MailRuJsonGenerator {
    
    public function createDataForJson($news){
        $data['logo']='https://dknews.kz/images/logo4mailru.png';

        foreach($news as $i=>$item){
            $link="https://dknews.kz/" 
                                . $item->language_id 
                                . "/" 
                                . $item->categorySlug
                                . "/" . $item->slug;
            
            if($i<2){
                $truncatedImagePath=$this->truncateImage($item->cover1,'image'.($i+1));
                $data['news'][$i]['img_retina']=$truncatedImagePath.'?id='.$item->id;
            }

            // $data['news'][$i]['title']=truncateTextByLength($item->title,75);
            $data['news'][$i]['title']=$item->title;
            $data['news'][$i]['datetime']=Date::parse($item->date_st)->format('j F');
            $data['news'][$i]['url']=$link;
        }

        return $data;
    }

    private function truncateImage($imagePath,$truncatedImageName){
        $imagePath=str_replace(['http://dknews.loc/storage/','https://dknews.kz/storage/'],'',$imagePath);
        $image=Storage::get($imagePath);
        $truncatedImage = Image::make($image)
        ->fit(320, 240)
        ->encode('jpg', 80);

        $path = 'mail-ru/'.$truncatedImageName.'.jpg';
        Storage::put($path, (string)$truncatedImage);

        return 'https://dknews.kz/storage/'.$path;
    }

}

?>