<?php

namespace App\Services\Parsers\Receivers\StockIndicesParsers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class InvestfundsLinkParser implements iParserFromHtml
{

    private $url;
    private $dom;
    private $parsedData;

    const UP_ICON_PATH = '/images/st_up.svg';
    const DOWN_ICON_PATH = '/images/st_down.svg';

    public function __construct(string $url)
    {
        $this->url = $url;
        $this->dom = new Dom();
        $this->parse();
    }

    private function parse()
    {
        $this->dom->loadFromUrl($this->url);
        $ptcStr=$this->dom->find('.indicators ul li .price')[1]->text;
        $index = (float)$this->getIndexFrom($ptcStr);
        $value = $this->getValueFrom($ptcStr);
        $this->parsedData['ptc'] = [
            'index' => $this->getIconFromIndexValue($index),
            'value' => $value
        ];
    }

    private function getValueFrom(string $ptc){
        $arr=explode('(',$ptc);
        $value=substr($arr[0],0,-1);
        return $value;
    }

    private function getIndexFrom(string $ptc){
        $arr=explode('(',$ptc);
        $index=str_replace(['%',')'],'',$arr[1]);
        return $index;
    }

    private function getIconFromIndexValue($index)
    {
        if ($index > 0) {
            return self::UP_ICON_PATH;
        }
        if ($index < 0) {
            return self::DOWN_ICON_PATH;
        }

        return '';
    }

    public function getParsedData(): array
    {
        return $this->parsedData;
    }

}

?>