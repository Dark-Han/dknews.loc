<?php

namespace App\Services;

class NewsTextHandler {

    public function deleteCoverFromText(string $text):string{
        $text = preg_replace('/<img id="cover"[^>]+\>/i', "", $text);
        return $text;
    }

    public function deleteEmptyHtmlTags(string $text):string{
        $emptyHtmlTags=['<p></p>','<p>&nbsp;</p>'];
        return trim(str_replace($emptyHtmlTags,'',$text));
    }

}

?>