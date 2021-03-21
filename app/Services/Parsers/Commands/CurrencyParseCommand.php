<?php

namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\NationalBankCurrencyParser;

class CurrencyParseCommand implements iParserCommand
{

    public function getParsedData(): array
    {
        $currencyParser = new NationalBankCurrencyParser(
            'https://nationalbank.kz/rss/get_rates.cfm',
            [
                'fdate' => date('d.m.Y')
                , 'switch' => 'russian'
            ]
        );
        $parsedData = $currencyParser->getParsedData();
        return $parsedData;
    }
}


?>