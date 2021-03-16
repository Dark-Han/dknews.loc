<?php

namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\NationalBankCurrencyParser;

class CurrencyParseCommand implements iParserCommand {

    public function writeParsedDataToCache(): void
    {
        $currencyParser=new NationalBankCurrencyParser();
        $parsedData=$currencyParser->getParsedData();
        dd($parsedData);
    }
}


?>