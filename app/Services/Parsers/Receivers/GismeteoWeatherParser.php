<?php

namespace App\Services\Parsers\Receivers;

use App\Contracts\iParserFromHtml;
use Illuminate\Support\Facades\Http;
use PHPHtmlParser\Dom;

class GismeteoWeatherParser implements iParserFromHtml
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

        $svg = $this->dom->find('.tab .img')[0]->innerHtml;
        $degree = $this->dom->find('.tab .js_value ')[0]->firstChild()->text;

        $this->parsedData = [
            'svg' => $svg,
            'degree' => $degree
        ];
    }

    public function getParsedData(): array
    {
        return $this->parsedData;
    }
}

?>