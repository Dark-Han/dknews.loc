<?php

namespace App\Http\Controllers;

use App\Services\Parsers\Commands\CurrencyParseCommand;
use App\Services\Parsers\Commands\WeatherParseCommand;

class ParserController extends Controller
{
    public function parse()
    {
//        $weatherParserCommand=new WeatherParseCommand();
//        $weatherParserCommand->writeParsedDataToCache();

        $currencyParserCommand=new CurrencyParseCommand();
        $currencyParserCommand->writeParsedDataToCache();
    }
}