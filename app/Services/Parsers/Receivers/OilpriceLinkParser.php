<?php

namespace App\Services\Parsers\Receivers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class OilpriceLinkParser implements iParserFromHtml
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
        $this->parseBrent();
        $this->parseWti();
    }

    private function parseBrent()
    {
        $index = $this->dom->find('[data-spread="Crude Oil Brent"] .change_amount')[0]->innerHtml;
        $value = $this->dom->find('[data-spread="Crude Oil Brent"] .value')[0]->innerHtml;
        $this->parsedData['brent'] = [
            'index' => (float)$index,
            'value' => (float)$value
        ];
    }

    private function parseWti()
    {
        $index = $this->dom->find('[data-spread="Crude Oil WTI"] .change_amount')[0]->innerHtml;
        $value = $this->dom->find('[data-spread="Crude Oil WTI"] .value')[0]->innerHtml;
        $this->parsedData['wti'] = [
            'index' => (float)$index,
            'value' => (float)$value
        ];
    }

    public function getParsedData(): array
    {
        return $this->parsedData;
    }
}

?>