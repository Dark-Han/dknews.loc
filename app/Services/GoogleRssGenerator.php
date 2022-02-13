<?php

namespace App\Services;

class GoogleRssGenerator{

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
                <urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
                        xmlns:news="http://www.google.com/schemas/sitemap-news/0.9"
                        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
                        >
                        '.$items.'
                </urlset>';
                    
        return $rss;
    }

    private function createItem($news){
        // $newsFormattedText=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols(strip_tags($news->text));
        
        $link="https://dknews.kz/" 
                                . $news->language_id 
                                . "/" 
                                . $news->{'categorySlug_'.$news->language_id}
                                . "/" . $news->slug;

        $link=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols($link);
        
        $newsTitle=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols($news->title);

        $item='<url>
                    <loc>'.$link.'</loc>
                    <image:image>
                        <image:loc>'.$news->cover2.'</image:loc>
                    </image:image>
                    <news:news>
                        <news:publication>
                        <news:name>Деловой Казахстан</news:name>
                        <news:language>'.$news->language_id.'</news:language>
                        </news:publication>
                        <news:publication_date>'.date('c', strtotime($news->date_st)).'</news:publication_date>
                        <news:title>'.$newsTitle.'</news:title>
                    </news:news>
                </url>';
        
        return $item;
    }
}

?>