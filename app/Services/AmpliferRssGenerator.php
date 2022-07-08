<?php

namespace App\Services;

class AmpliferRssGenerator
{

    private $dom;
    private $rss;
    private $channelTag;

    public function __construct($lastNews)
    {
        $this->dom = new \domDocument('1.0', 'utf-8');
        $this->createRss();
        $this->createChannelTag();
        $this->setNewsToChannel($lastNews);
    }

    private function createRss()
    {
        $this->rss = $this->dom->createElement('rss');
        $this->rss->setAttribute('version', '2.0');
        $this->rss->setAttribute('xmlns:atom', 'http://www.w3.org/2005/Atom');
        $this->dom->appendChild($this->rss);
    }

    private function createChannelTag()
    {
        $channelTag = $this->dom->createElement('channel');
        
        $atomLink=$this->dom->createElement('atom:link');
        $atomLink->setAttribute('href','https://dknews.kz/amplifer');
        $atomLink->setAttribute('rel','self');
        $atomLink->setAttribute('type','application/rss+xml');
        
        $channelTag->appendChild($atomLink);
        $channelTag->appendChild($this->dom->createElement('title', 'DK NEWS'));
        $channelTag->appendChild($this->dom->createElement('description', 'Новостной портал'));
        $channelTag->appendChild($this->dom->createElement('link', 'https://dknews.kz'));
        $this->channelTag = $channelTag;
        $this->rss->appendChild($this->channelTag);
    }

    private function setNewsToChannel($lastNews)
    {
        foreach ($lastNews as $key => $news) {
            $item = $this->dom->createElement('item');
            $item->appendChild($this->dom->createElement('title', $news->title));
            $item->appendChild($this->dom->createElement('link'
                , "https://dknews.kz/" . $news->language_id . "/" . $news->categorySlug . "/" . $news->slug
            ));
            $text=$this->dom->createElement('description');
            $text->appendChild($this->dom->createCDATASection($news->text));
            $item->appendChild($text);
            $item->appendChild($this->dom->createElement('pubDate', date('r',strtotime($news->date_st))));
            $item->appendChild($this->dom->createElement('guid'
                , "https://dknews.kz/" . $news->language_id . "/" . $news->categorySlug . "/" . $news->slug
            ));
            $this->channelTag->appendChild($item);
        }
    }

    public function getRss()
    {
        return $this->dom->saveXML();
    }

}

?>