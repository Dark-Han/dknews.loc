<?php

namespace App\Services\Api\ImageHandlers;

use App\Contracts\iImageHandler;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class NewsWebpImageHandler implements iImageHandler
{
    const SIZES = [
        'small' => [
            'width' => 460,
            'height' => 260
        ]
        , 'large' => [
            'width' => 1280,
            'height' => 720
        ]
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
        $todayDate=date('d-m-Y');
        $basePath = "$folder/$todayDate/$hash-";
        foreach (self::SIZES as $type => $size) {
            $webpImage = Image::make($image)
                ->resize($size['width'], $size['height'])
                ->encode('webp', 80);

            $path = $basePath . $size['width'] . 'px.webp';
            $allPathes[$type] = asset('storage/'.$path);
            Storage::put($path, (string)$webpImage);
        }

        return $allPathes;
    }

    public function delete($path): void
    {
        // TODO: Implement delete() method.
    }
}

?>