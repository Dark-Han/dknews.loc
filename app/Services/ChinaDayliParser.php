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
                $this->parsedData['logo'] = (string)$rssData->channel->image->url;
                $this->parsedData['logoLink'] = (string)$rssData->channel->link;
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
            $this->parsedData['news'][$key]['link'] = (string)$items[0]->link;
            $this->parsedData['news'][$key]['image'] = (string)$items[0]->thumbnails->image;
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
}

?>