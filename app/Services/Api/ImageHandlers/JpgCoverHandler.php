<?php

namespace App\Services\Api\ImageHandlers;

use App\Contracts\iImageHandler;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class JpgCoverHandler implements iImageHandler
{
    private $width=460;
    private $height=260;

    public function put($folder, $image): string
    {
        $path = $this->putImageToGivenFolder($image, $folder);
        return $path;
    }

    private function putImageToGivenFolder($image, string $folder): string
    {
        $image = Image::make($image)
            ->fit($this->width, $this->height)
            ->encode('jpg', 80);

        $path = $this->basePath($folder) . $this->width . 'px.jpg';
        Storage::put($path, (string)$image);
        return asset('storage/'.$path);
    }

    private function basePath($folder){
        $hash = md5(uniqid() . time());
        $todayDate=date('Y-m');
        $basePath = "$folder/$todayDate/$hash-";
        return $basePath;
    }

    public function delete($path): void
    {
        // TODO: Implement delete() method.
    }
}

?>