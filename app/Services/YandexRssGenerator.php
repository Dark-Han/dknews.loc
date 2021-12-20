<?php

namespace App\Services;
use App\Services\NewsTextHandler;

class YandexRssGenerator
{

    private $dom;
    private $rss;
    private $channelTag;

    private $newsTextHandler;

    public function __construct($lastNews)
    {
        $this->newsTextHandler=new NewsTextHandler();

        $this->dom = new \domDocument('1.0', 'utf-8');
        $this->createRss();
        $this->createChannelTag();
        $this->setNewsToChannel($lastNews);
    }

    private function createRss()
    {
        $this->rss = $this->dom->createElement('rss');
        $this->rss->setAttribute('xmlns:yandex', 'http://news.yandex.ru');
        $this->rss->setAttribute('xmlns:media', 'http://search.yahoo.com/mrss/');
        $this->rss->setAttribute('version', '2.0');
        $this->dom->appendChild($this->rss);
    }

    private function createChannelTag()
    {
        $channelTag = $this->dom->createElement('channel');
        $channelTag->appendChild($this->dom->createElement('title', 'Dknews.kz'));
        $channelTag->appendChild($this->dom->createElement('link', 'https://dknews.kz/'));
        $channelTag->appendChild($this->dom->createElement('description', 'Деловой Казахстан'));
        
        $this->channelTag = $channelTag;
        $this->rss->appendChild($this->channelTag);
    }

    private function setNewsToChannel($lastNews)
    {
        foreach ($lastNews as $key => $news) {
            if(is_null($news->text)){
                continue;
            }
            
            $newsFormattedText=$this->newsTextHandler->replaceSymbolsToRssSupportedSymbols(strip_tags($news->text));

            $item = $this->dom->createElement('item');
            $item->setAttribute('turbo',true);
            $item->appendChild($this->dom->createElement('title', $news->title));
            
            $item->appendChild($this->dom->createElement('link'
                , "https://dknews.kz/" 
                                    . $news->language_id 
                                    . "/" 
                                    . $news->{'categorySlug_'.$news->language_id}
                                    . "/" . $news->slug
            ));
            
            // $item->appendChild($this->dom->createElement('description', getTruncatedText($news->text)));

            $description=$this->dom->createElementNS('description:description', 'description:description');
            $description->appendChild($this->dom->createCDATASection(getTruncatedText($news->text)));
            $item->appendChild($description);

            $item->appendChild($this->dom->createElement('category', $news->{'categoryName_'.$news->language_id}));
            
            $enclosure = $this->dom->createElement('enclosure');
            $enclosure->setAttribute('url',$news->cover2);
            $item->appendChild($enclosure);

            $item->appendChild($this->dom->createElement('pubDate', date(DATE_RFC822, strtotime($news->date_st))));

            $initialText=$this->dom->createElementNS('yandex:full-text', 'yandex:full-text');
            $initialText->appendChild($this->dom->createCDATASection($newsFormattedText));
            $item->appendChild($initialText);

            $formattedText=$this->dom->createElementNS('turbo:content', 'turbo:content');
            $formattedText->appendChild($this->dom->createCDATASection($news->text));
            $item->appendChild($formattedText);

            $formattedText=$this->dom->createElementNS('content:encoded', 'content:encoded');
            $formattedText->appendChild($this->dom->createCDATASection($news->text));
            $item->appendChild($formattedText);

            $this->channelTag->appendChild($item);
        }
    }

    public function getRss()
    {
        return $this->dom->saveXML();
    }

}

?>