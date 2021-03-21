<?php

namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\OilpriceLinkParser;

class OilParseCommand implements iParserCommand
{
    public function getParsedData(): array
    {
        $linkToOilParse = 'https://oilprice.com/ru/%D0%9D%D0%B5%D1%84%D1%82%D1%8F%D0%BD%D1%8B%D0%B5-%D0%BA%D0%BE%D1%82%D0%B8%D1%80%D0%BE%D0%B2%D0%BA%D0%B8';
        $oilpriceLinkParser = new OilpriceLinkParser($linkToOilParse);
        $parsedData = $oilpriceLinkParser->getParsedData();
        return $parsedData;
    }
}


?>