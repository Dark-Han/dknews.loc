<?php

namespace App\Services;

class ChinaDayliRssGenerator
{

    private $dom;
    private $rss;
    private $channelTag;
    private $news;

    public function __construct($news)
    {
        $this->news = $news;
        $this->dom = new \domDocument('1.0', 'utf-8');
        $this->createRss();
        $this->makeChanneltag();
        $this->setNewsToChannel();
    }

    private function createRss()
    {
        $this->rss = $this->dom->createElement('rss');
        $this->rss->setAttribute('version', '1.0');
        $this->dom->appendChild($this->rss);
    }

    private function makeChanneltag()
    {
        $channelTag = $this->dom->createElement('channel');
        $channelTag->appendChild($this->dom->createElement('title', 'DK NEWS'));
        $channelTag->appendChild($this->dom->createElement('description', 'World News'));
        $channelTag->appendChild($this->dom->createElement('link', 'https://dknews.kz'));
        $channelTag->appendChild($this->getImageTag());
        $this->channelTag = $channelTag;
        $this->rss->appendChild($this->channelTag);
    }

    private function getImageTag()
    {
        $image = $this->dom->createElement('image');
        $image->appendChild($this->dom->createElement('url', 'https://dknews.kz/images/logo.png'));
        $image->appendChild($this->dom->createElement('title', 'DK NEWS logo image'));
        return $image;
    }

    private function setNewsToChannel(): void
    {
        foreach ($this->news as $key => $value) {
            $item = $this->dom->createElement('item');
            $item->appendChild($this->dom->createElement('type', 'Dow Jones news'));
            $item->appendChild($this->dom->createElement('title', $value->title));
            $item->appendChild($this->dom->createElement('cover', $value->cover_jpg));
            $item->appendChild($this->dom->createElement('date', $value->date_st));

            $item->appendChild($this->getCDataSectionFrom($value->text));

            $item->appendChild($this->dom->createElement('link'
                , "https://dknews.kz/" . $value->language_id . "/" . $value->categorySlug . "/" . $value->slug
            ));
            $this->channelTag->appendChild($item);
        }
    }

    private function getCDataSectionFrom($text)
    {
        $cData = $this->dom->createElement('full-text');
        $cData->appendChild($this->dom->createCDATASection($text));
        return $cData;
    }

    public function getRss()
    {
        return $this->dom->saveXML();
    }
}

?>