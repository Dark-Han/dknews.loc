<?php

namespace App\Http\Controllers;

use App\Services\Parsers\Commands\CurrencyParseCommand;
use App\Services\Parsers\Commands\GoldParseCommand;
use App\Services\Parsers\Commands\OilParseCommand;
use App\Services\Parsers\Commands\StockIndicesParseCommand;
use App\Services\Parsers\Commands\WeatherParseCommand;

class ParserController extends Controller
{
    public function parseWeather(){
        $weatherParserCommand = new WeatherParseCommand();
        cache(['weather'=>$weatherParserCommand->getParsedData()],now()->addMinutes(30));
    }

    public function parseStockIndices(){
        $stockIndicesParserCommand = new StockIndicesParseCommand();
        cache(['stockIndices'=>$stockIndicesParserCommand->getParsedData()],now()->addMinutes(30));
    }

    public function parseCurrency(){
        $currencyParserCommand = new CurrencyParseCommand();
        cache(['currency'=>$currencyParserCommand->getParsedData()],now()->addMinutes(30));
    }

    public function parseOil(){
        $oilParserCommand = new OilParseCommand();
        cache(['oil'=>$oilParserCommand->getParsedData()],now()->addMinutes(30));
    }

    public function parseGold(){
        $goldParserCommand=new GoldParseCommand();
        cache(['gold'=>$goldParserCommand->getParsedData()],now()->addMinutes(30));
    }
}