<?php
namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\GismeteoWeatherParser;

class WeatherParseCommand implements iParserCommand {

    public function execute(): void
    {
        $almatyWeather=new GismeteoWeatherParser('https://www.gismeteo.kz/weather-almaty-5205/');
        $nurSultanWeather=new GismeteoWeatherParser('https://www.gismeteo.kz/weather-nur-sultan-5164/');

        $weather=[
            'almaty'=>$almatyWeather->getParsedData(),
            'nurSultan'=>$nurSultanWeather->getParsedData()
        ];

    }
}

?>