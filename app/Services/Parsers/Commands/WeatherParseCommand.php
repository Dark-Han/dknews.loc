<?php
namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\GismeteoWeatherParser;

class WeatherParseCommand implements iParserCommand {

    public function writeParsedDataToCache(): void
    {
        $weather=[];
        $almatyWeather=new GismeteoWeatherParser();
        $weather['almaty']=$almatyWeather->getParsedData();
        dd($weather);
    }
}

?>