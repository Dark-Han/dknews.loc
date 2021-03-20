<?php

namespace App\Services\Parsers\Receivers\StockIndicesParsers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class KaseLinkParser implements iParserFromHtml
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
        $index = $this->dom->find('.h1-block .h1-block__indicator')[1]->text;
        $value = $this->dom->find('.h1-block .h1-block__indicator')[0]->text;
        $this->parsedData['kase'] = [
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