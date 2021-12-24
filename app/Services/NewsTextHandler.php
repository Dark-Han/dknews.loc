<?php

namespace App\Services;

class NewsTextHandler {

    public function deleteCoverFromText(string $text):string{
        $patterns=['/<img id="cover"[^>]+\>/i','/<img id="img_cover"[^>]+\>/i'];
        $text = preg_replace($patterns, "", $text);
        return $text;
    }

    public function deleteEmptyHtmlTags(string $text):string{
        $emptyHtmlTags=['<p></p>','<p>&nbsp;</p>'];
        return trim(str_replace($emptyHtmlTags,'',$text));
    }

    public function addLazyLoadingTagForAllImages($text){
        return str_replace('<img','<img loading="lazy" ',$text);
    }

    public function addBannerAfterFirstParagraph(string $text){
        $banner=$this->getBannerForAfterFirstParagraph();
        return preg_replace('/\<\/p>/',"</p>$banner",$text, 1);
    }

    public function replaceSymbolsToRssSupportedSymbols($text){
        $symbols=['&','>','<','"','\''];
        $rssSymbols=['&amp;','&gt;','&lt;','&quot;','&apos;'];
        return trim(str_replace($symbols,$rssSymbols,$text));
    }

    private function getBannerForAfterFirstParagraph(){
        return "<div class=rm1>
                <div id='adfox_16358395880225478'></div>
                <script>
                window.yaContextCb.push(()=>{
                    Ya.adfoxCode.createScroll({
                    ownerId: 392397,
                    containerId: 'adfox_16358395880225478',
                    params: {
                        pp: 'btuv',
                        ps: 'fftk',
                        p2: 'hkaw'
                    }
                    },
                    ['tablet','phone'], // states
                    {
                    tabletWidth: 1024,
                    phoneWidth: 650,
                    isAutoReloads: false
                    })
                })
                </script>
                </div>";
    }

}

?>