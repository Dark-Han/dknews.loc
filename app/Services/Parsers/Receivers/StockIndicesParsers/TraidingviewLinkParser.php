<?php

namespace App\Services\Parsers\Receivers\StockIndicesParsers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class TraidingviewLinkParser implements iParserFromHtml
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
        $this->setDowIndex();
        $this->setFtseIndex();
        $this->setSseIndex();
    }

    private function setFtseIndex()
    {
        $index = $this->dom->find('[data-symbol="TVC:UKX"] td')[3]->innerHtml;
        $value = (float)$this->dom->find('[data-symbol="TVC:UKX"] td')[1]->innerHtml;
        $value = number_format($value, 2, '.', '');
        $this->parsedData['ftse'] = [
            'index' => $index,
            'value' => $value
        ];
    }

    private function setDowIndex()
    {
        $index = $this->dom->find('[data-symbol="DJ:DJI"] td')[3]->innerHtml;
        $value = (float)$this->dom->find('[data-symbol="DJ:DJI"] td')[1]->innerHtml;
        $value = number_format($value, 2, '.', '');
        $this->parsedData['dow'] = [
            'index' => $index,
            'value' => $value
        ];
    }

    private function setSseIndex()
    {
        $index = $this->dom->find('[data-symbol="TVC:SHCOMP"] td')[3]->innerHtml;
        $value = (float)$this->dom->find('[data-symbol="TVC:SHCOMP"] td')[1]->innerHtml;
        $value = number_format($value, 2, '.', '');
        $this->parsedData['sse'] = [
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