<?php

namespace App\Services\Parsers\Receivers;

use App\Contracts\iParserFromApi;
use Illuminate\Support\Facades\Http;

/**
 * Class NationalBankCurrencyParser
 * @package App\Services\Parsers\Receivers
 */
class NationalBankCurrencyParser implements iParserFromApi
{
    /**
     *
     */
    const URL = 'https://nationalbank.kz/rss/get_rates.cfm';
    /**
     * @var
     */
    private $params;

    /**
     * NationalBankCurrencyParser constructor.
     */
    public function __construct()
    {
        $this->setParams();
        $this->parse();
    }


    /**
     *
     */
    private function setParams():void{
        $this->params=[
            'fdate' => date('d.m.Y'),
            'switch' => 'russian'
        ];
    }

    /**
     *
     */
    private function parse()
    {
        $response = Http::get(self::URL,$this->params);
        $this->parsedData = $response;
    }

    /**
     * @return array
     */
    public function getParsedData(): array
    {
        return [$this->parsedData->getBody()];
    }

}

?>