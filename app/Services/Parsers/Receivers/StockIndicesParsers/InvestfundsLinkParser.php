<?php

namespace App\Services\Parsers\Receivers\StockIndicesParsers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class InvestfundsLinkParser implements iParserFromHtml
{

    private $url;
    private $dom;
    private $parsedData;

    public function __construct(string $url)
    {
        $this->url = $url;
        $this->dom = new Dom();
        $this->parse();
    }

    private function parse()
    {
        $this->dom->loadFromUrl($this->url);
        $index = $this->dom->find('ul.switch_graph_position li .rght_info .differ')[1]->text;
        $value = $this->dom->find('ul.switch_graph_position li .rght_info .price')[1]->text;
        $this->parsedData['ptc'] = [
            'index' => $index,
            'value' => $value
        ];
    }

    public function getParsedData(): array
    {
        return $this->parsedData;
    }

}

?>