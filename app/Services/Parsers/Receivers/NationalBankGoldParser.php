<?php

namespace App\Services\Parsers\Receivers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class NationalBankGoldParser implements iParserFromHtml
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
        $this->parseIndex();
        $this->parseValue();
    }

    public function getParsedData(): array
    {
        return $this->parsedData;
    }

    private function parseIndex()
    {
        $index = trim($this->dom->find('table tr')[1]
            ->find('td')[1]
            ->find('span')
            ->innerHtml);
        $this->parsedData['index']=strpos($index,'down')?self::DOWN_ICON_PATH : self::UP_ICON_PATH;
    }

    private function parseValue()
    {
        $this->parsedData['value'] = trim($this->dom->find('table tr')[1]
            ->find('td')[3]
            ->innerHtml);
    }

}

?>