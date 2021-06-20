<?php

namespace App\Services\Parsers\Commands;

use App\Contracts\iParserCommand;
use App\Services\Parsers\Receivers\NationalBankGoldParser;

class GoldParseCommand implements iParserCommand{

    public function getParsedData(): array
    {
        try{
            $parser=new NationalBankGoldParser('https://nationalbank.kz/ru/gold/zoloto');
            $parsedData=$parser->getParsedData();
            return $parsedData;
        }
        catch (\Exception $exception){
            return [
                'index'=>'',
                'value'=>''
            ];
        }
    }

}

?>