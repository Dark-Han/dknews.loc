<?php

namespace App\Services\Parsers\Receivers\StockIndicesParsers;

use App\Contracts\iParserFromHtml;
use PHPHtmlParser\Dom;

class TraidingviewLinkParser implements iParserFromHtml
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
        $this->setDowIndex();
        $this->setFtseIndex();
        $this->setSseIndex();
    }

    private function setFtseIndex()
    {
        $index = (float)$this->dom->find('[data-symbol="TVC:UKX"] td')[3]->innerHtml;
        $value = (float)$this->dom->find('[data-symbol="TVC:UKX"] td')[1]->innerHtml;
        $value = number_format($value, 2, '.', '');
        $this->parsedData['ftse'] = [
            'index' => $this->getIconFromIndexValue($index),
            'value' => $value
        ];
    }

    private function setDowIndex()
    {
        $index = (float)$this->dom->find('[data-symbol="DJ:DJI"] td')[3]->innerHtml;
        $value = (float)$this->dom->find('[data-symbol="DJ:DJI"] td')[1]->innerHtml;
        $value = number_format($value, 2, '.', '');
        $this->parsedData['dow'] = [
            'index' => $this->getIconFromIndexValue($index),
            'value' => $value
        ];
    }

    private function setSseIndex()
    {
        $index = (float)$this->dom->find('[data-symbol="TVC:SHCOMP"] td')[3]->innerHtml;
        $value = (float)$this->dom->find('[data-symbol="TVC:SHCOMP"] td')[1]->innerHtml;
        $value = number_format($value, 2, '.', '');
        $this->parsedData['sse'] = [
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