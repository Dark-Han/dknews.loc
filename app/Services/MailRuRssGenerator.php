<?php

namespace App\Services;

class MailRuRssGenerator {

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
                <rss version="2.0" xmlns:mailru="https://news.mail.ru/">
                    <channel>
                        <title>DKNews.kz</title>
                        <description>Последние новости</description>
                        <link>https://dknews.kz</link>
                        <language>ru</language>
                        <generator>rss generator</generator>
                        <managingEditor>oleg.almaty@gmail.com</managingEditor>
                        <webMaster>oleg.almaty@gmail.com</webMaster>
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

        $item='<item>
                    <guid>dk-'.$news->id.'</guid>
                    <title><![CDATA['.$newsTitle.']]></title>
                    <description><![CDATA['.getTruncatedText($newsFormattedText).']]></description>
                    <link>'.$link.'</link>
                    <pubDate>'.date(DATE_RFC7231, strtotime($news->date_st)).'</pubDate>
                    <mailru:full-text><![CDATA['.$newsFormattedText.']]></mailru:full-text>
                    <enclosure url="'.$news->cover2.'" type="image/jpeg" header=""/>
                </item>
                ';
        
        return $item;
    }
}

?>