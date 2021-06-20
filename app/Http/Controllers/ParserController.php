<?php

namespace App\Http\Controllers;

use App\Services\Parsers\Commands\CurrencyParseCommand;
use App\Services\Parsers\Commands\GoldParseCommand;
use App\Services\Parsers\Commands\OilParseCommand;
use App\Services\Parsers\Commands\StockIndicesParseCommand;
use App\Services\Parsers\Commands\WeatherParseCommand;

class ParserController extends Controller
{
    public function parse()
    {
        $parsedData=[];

        $weatherParserCommand = new WeatherParseCommand();
        $parsedData['weather']=$weatherParserCommand->getParsedData();

        $stockIndicesParserCommand = new StockIndicesParseCommand();
        $parsedData['stockIndices']=$stockIndicesParserCommand->getParsedData();

        $currencyParserCommand = new CurrencyParseCommand();
        $parsedData['currency']=$currencyParserCommand->getParsedData();

        $oilParserCommand = new OilParseCommand();
        $parsedData['oil']=$oilParserCommand->getParsedData();

        $goldParserCommand=new GoldParseCommand();
        $parsedData['gold']=$goldParserCommand->getParsedData();

        cache(['indicesAndCurrencyAndWeatherParsedData'=>$parsedData],now()->addMinutes(30));
    }
}