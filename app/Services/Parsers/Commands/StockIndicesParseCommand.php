<?php

namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\StockIndicesParsers\InvestfundsLinkParser;
use App\Services\Parsers\Receivers\StockIndicesParsers\KaseLinkParser;
use App\Services\Parsers\Receivers\StockIndicesParsers\TraidingviewLinkParser;

class StockIndicesParseCommand implements iParserCommand
{

    public function getParsedData(): array
    {
        $traidingLinkParser = new TraidingviewLinkParser('https://ru.tradingview.com/markets/indices/quotes-major/');
        $traidingLinkParsedData = $traidingLinkParser->getParsedData();

        $investfundsLinkParser = new InvestfundsLinkParser('https://investfunds.ru/');
        $investfundsLinkParsedData = $investfundsLinkParser->getParsedData();

        $kaseLinkParser = new KaseLinkParser('https://kase.kz/ru/stock_market/index_kase/');
        $kaseLinkParsedData = $kaseLinkParser->getParsedData();

        $stockIndicesData=array_merge($traidingLinkParsedData,$investfundsLinkParsedData,$kaseLinkParsedData);
        return $stockIndicesData;
    }
}


?>