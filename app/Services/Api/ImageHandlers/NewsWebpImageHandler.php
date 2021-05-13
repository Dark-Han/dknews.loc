<?php

namespace App\Services\Api\ImageHandlers;

use App\Contracts\iImageHandler;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class NewsWebpImageHandler implements iImageHandler
{
    const WIDTH_ARR = [
        'small' => 460
        , 'large' => 1280
    ];

    public function put($folder, $image): array
    {
        $allPathes = $this->saveImageToGivenFolderInAllSizes($image, $folder);
        return $allPathes;
    }

    private function saveImageToGivenFolderInAllSizes($image, string $folder): array
    {
        $allPathes = [];
        $hash = md5(uniqid() . time());
        $basePath = $folder . '/' . $hash . '-';
        foreach (self::WIDTH_ARR as $type => $width) {
            $webpImage = Image::make($image)
                ->resize($width,$this->calculateHeightFrom($width),function($img){
                    $img->aspectRatio();
                    $img->upsize();
            })
                ->encode('webp', 80);

            $path = $basePath . $width . 'px.webp';
            $allPathes[$type] = asset('storage/'.$path);
            Storage::put($path, (string)$webpImage);
        }

        return $allPathes;
    }

    private function calculateHeightFrom($width){
        return $width*9/16;
    }

    public function delete($path): void
    {
        // TODO: Implement delete() method.
    }
}

?>