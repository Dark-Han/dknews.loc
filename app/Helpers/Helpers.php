<?php

use Jenssegers\Date\Date;

//Форматирование даты
function formatDate($date)
{
    //Данный фасад форматирует дату с учётом локализации
    return Date::parse($date)->format('j F Y, H:i');
}

function showCover($path){
    if(strpos($path,'http')!==false){
        return $path;
    }else{
        return asset("storage/$path");
    }
}
?>