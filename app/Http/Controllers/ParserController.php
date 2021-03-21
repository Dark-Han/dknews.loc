<?php

namespace App\Http\Controllers;

use App\Services\Parsers\Commands\CurrencyParseCommand;
use App\Services\Parsers\Commands\OilParseCommand;
use App\Services\Parsers\Commands\StockIndicesParseCommand;
use App\Services\Parsers\Commands\WeatherParseCommand;

class ParserController extends Controller
{
    public function parse()
    {
        $weatherParserCommand = new WeatherParseCommand();
        $weatherParserCommand->execute();

        $stockIndicesParserCommand = new StockIndicesParseCommand();
        $stockIndicesParserCommand->execute();

        $currencyParserCommand = new CurrencyParseCommand();
        $currencyParserCommand->execute();

        $oilParserCommand = new OilParseCommand();
        $oilParserCommand->execute();
    }
}