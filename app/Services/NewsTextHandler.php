<?php

namespace App\Services;

class NewsTextHandler {

    public function deleteCoverFromText(string $text):string{
        $text = preg_replace('/<img id="cover"[^>]+\>/i', "", $text);
        return $text;
    }

}

?>