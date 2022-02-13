<?php

namespace App\Services;

class YandexRssGenerator{

    private $newsTextHandler;

    public function __construct()
    {
        $this->newsTextHandler=new NewsTextHandler();
    }

    public function createRss($lastNews)
    {
        $items='';

        foreach($lastNews as $i=>$news){
            $items.=$this->createItem($news);
        }

        $rss='<?xml version="1.0" encoding="UTF-8"?>
                    <rss 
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
                    
        return $rss;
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