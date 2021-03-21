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
        $index = (float)$this->dom->find('ul.switch_graph_position li .rght_info .differ')[1]->text;
        $value = $this->dom->find('ul.switch_graph_position li .rght_info .price')[1]->text;
        $this->parsedData['ptc'] = [
            'index' => $this->getIconFromIndexValue($index),
            'value' => $value
        ];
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