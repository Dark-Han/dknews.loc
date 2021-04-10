<?php

use App\Models\BannerWeb;
use Jenssegers\Date\Date;

//Форматирование даты
function formatDate($date)
{
    //Данный фасад форматирует дату с учётом локализации
    return Date::parse($date)->format('j F Y, H:i');
}

function showCover($path)
{
    if (strpos($path, 'http') !== false) {
        return $path;
    } else {
        return asset("storage/$path");
    }
}

function bannerBySerialNumber(int $serialNumber)
{
    $banners = cache()->remember('banners', now()->addMinutes(30), function () {
        $banners = BannerWeb::all();
        return $banners;
    });

    $banner = $banners
        ->where('disposition_id', 1)
        ->where('serial_number_id', $serialNumber)
        ->first();
    if (!empty($banner)) {
        if ($banner->limit_id === 1 OR $banner->limit_id === 3) {
            if ($banner->date_st > now() OR $banner->date_en < now()) {
                return;
            }
        }

        if ($banner->limit_id === 2 OR $banner->limit_id === 3) {
            if ($banner->seen > $banner->must_seen) {
                return;
            }
        }

        if (!boolval($banner->old)) {
            $banner->cover = asset("storage/" . $banner->cover);
        }

        return $banner;
    }
    return;
}

function categoryBlockIndexPageBanner($row, $col)
{
    if ($col === 3) {
        if ($row === 0) {
            return bannerBySerialNumber(3);
        }

        if ($row === 1) {
            return bannerBySerialNumber(4);
        }

        if ($row === 2) {
            return bannerBySerialNumber(5);
        }

        return false;
    }
}

?>