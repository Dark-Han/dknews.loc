<?php

namespace App\Services;

class YandexRssGenerator{

    private $dom;

    private $rss;

    private $newsTextHandler;

    public function __construct()
    {
        $this->newsTextHandler=new NewsTextHandler();

        $this->dom = new \domDocument('1.0', 'utf-8');
    }

    public function createRss($lastNews)
    {
        $items='';

        foreach($lastNews as $i=>$news){
            $items.=$this->createItem($news);
        }

        $this->rss='<rss 
                        xmlns:yandex="http://news.yandex.ru" 
                        xmlns:dc="http://purl.org/dc/elements/1.1/" 
                        xmlns:content="http://purl.org/rss/1.0/modules/content/" 
                        xmlns:media="http://search.yahoo.com/mrss/" 
                        xmlns:turbo="http://turbo.yandex.ru" 
                        version="2.0">
                    <channel>
                        <title>Dknews.kz</title>
                        <link>https://dknews.kz/</link>
                        <description>Деловой Казахстан</description>
                        '.$items.'
                    </channel>
                    </rss>';
                    
        $this->dom->loadXML($this->rss);
        $xml=$this->dom->saveXML();
        return $xml;
    }

    private function createItem($news){
        $newsFormattedText=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols(strip_tags($news->text));
        
        $link="https://dknews.kz/" 
                                . $news->language_id 
                                . "/" 
                                . $news->{'categorySlug_'.$news->language_id}
                                . "/" . $news->slug;

        $link=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols($link);
        
        $newsTitle=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols($news->title);

        $item='<item turbo="true">
                    <title>'.$newsTitle.'</title>
                    <link>'.$link.'</link>
                    <description>'.getTruncatedText($newsFormattedText).'</description>
                    <category>'.$news->{'categoryName_'.$news->language_id}.'</category>
                    <enclosure url="'.$news->cover2.'" type="image/webp"/>     
                    <pubDate>'.date(DATE_RFC822, strtotime($news->date_st)).'</pubDate>
                    <yandex:full-text>
                            '.$newsFormattedText.'
                    </yandex:full-text>
                    <turbo:content>
                    <![CDATA[ '.$news->text.' ]]>
                    </turbo:content>
                    <content:encoded>
                    <![CDATA[ '.$news->text.' ]]>
                    </content:encoded>
                </item>';
        
        return $item;
    }
}

?>