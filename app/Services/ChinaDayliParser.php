<?php

namespace App\Services;
/**
 * Class ChinaDayliRss
 */
class ChinaDayliParser
{

    /**
     * @var array
     */
    private $links = [
        'http://ex.chinadaily.com.cn/exchange/partners/86/rss/channel/www/columns/x1ci7g/stories.xml',
        'http://ex.chinadaily.com.cn/exchange/partners/86/rss/channel/www/columns/96pake/stories.xml',
        'http://ex.chinadaily.com.cn/exchange/partners/86/rss/channel/www/columns/6mi518/stories.xml',
        'http://ex.chinadaily.com.cn/exchange/partners/86/rss/channel/www/columns/p742ui/stories.xml'
    ];

    /**
     * @var array
     */
    private $parsedData = [];

    /**
     * ChinaDayliRss constructor.
     */
    public function __construct()
    {
        $this->parseLinks();
    }

    /**
     *
     */
    private function parseLinks()
    {
        foreach ($this->links as $key => $value) {
            $rssData = simplexml_load_file($value);
            if ($key === 0) {
                $this->parsedData['logo'] = $this->replaceHttpToHttps($rssData->channel->image->url);
                $this->parsedData['logoLink'] = $this->replaceHttpToHttps($rssData->channel->link);
            }
            $i = 0;
            foreach ($rssData->channel->item as $value) {
                $items[] = $value;
                if ($i > 100) {
                    break;
                }
                ++$i;
            }
            shuffle($items);
            $this->parsedData['news'][$key]['title'] = (string)$items[0]->title;
            $this->parsedData['news'][$key]['link'] = $this->replaceHttpToHttps($items[0]->link);
            $this->parsedData['news'][$key]['image'] = $this->replaceHttpToHttps($items[0]->thumbnails->image);
        }
        shuffle($this->parsedData['news']);
    }

    /**
     * @return array
     */
    public function getParsedData()
    {
        return $this->parsedData;
    }

    private function replaceHttpToHttps($link){
        $link=(string)$link;
        if(strpos($link,'https://')===false){
            $link=str_replace('http://','https://',$link);
        }
        return $link;
    }
}

?>