<?php

namespace App\Services\Parsers\Receivers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class OilpriceLinkParser implements iParserFromHtml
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
        $this->parseBrent();
        $this->parseWti();
    }

    private function parseBrent()
    {
        $index = (float)$this->dom->find('[data-spread="Crude Oil Brent"] .change_amount')[0]->innerHtml;
        $value = $this->dom->find('[data-spread="Crude Oil Brent"] .value')[0]->innerHtml;
        $this->parsedData['brent'] = [
            'index' => $this->getIconFromIndexValue($index),
            'value' => (float)$value
        ];
    }

    private function parseWti()
    {
        $index = (float)$this->dom->find('[data-spread="Crude Oil WTI"] .change_amount')[0]->innerHtml;
        $value = $this->dom->find('[data-spread="Crude Oil WTI"] .value')[0]->innerHtml;
        $this->parsedData['wti'] = [
            'index' => $this->getIconFromIndexValue($index),
            'value' => (float)$value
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