<?php

namespace App\Services\Parsers\Receivers;

use App\Contracts\iParserFromApi;
use Illuminate\Support\Facades\Http;

class GismeteoWeatherParser implements iParserFromApi
{

    const URL='https://api.gismeteo.net/v2/weather/current/4368';
    const PARAMS=['query'=>'алматы'];
    const HEADERS=[
        'X-Gismeteo-Token' => '56b30cb255.3443075',
        'Accept-Encoding' => 'deflate, gzip'
    ];

    private $parsedData;

    public function __construct()
    {
        $this->parse();
    }

    private function parse()
    {
        $response = Http::withHeaders(self::HEADERS)->get(self::URL,self::PARAMS);
        $this->parsedData = $response;
    }

    public function getParsedData(): array
    {
        return [$this->parsedData];
    }
}

?>