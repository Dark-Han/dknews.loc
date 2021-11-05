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
     * @var string
     */
    private $url;
    /**
     * @var array
     */
    private $params;
    /**
     * @var array
     */
    private $parsedData = [];

    const UP_ICON_PATH = '/images/st_up.svg';
    const DOWN_ICON_PATH = '/images/st_down.svg';

    /**
     *
     */
    const NEEDED_CURRENCY = ['EUR', 'USD', 'RUB', 'CNY'];
    /**
     * NationalBankCurrencyParser constructor.
     */
    public function __construct(string $url, array $params = [])
    {
        $this->url = $url;
        $this->params = $params;
        $this->parse();
    }

    /**
     *
     */
    private function parse()
    {
        $response = Http::get($this->url, $this->params);
        $xmlTextResult = $response->body();
        $xmlArray = new \SimpleXMLElement($xmlTextResult);
        if(is_array($xmlArray)){
            foreach ($xmlArray as $item) {
                if (in_array($item->title, self::NEEDED_CURRENCY)) {
                    $this->writeToParsedData($item);
                }
                if ($this->isCountOfParsedDataEqualToNeededCurrencyCount()) {
                    break;
                }
            }
        }else{
            $this->setDefaultData();
        }
        
    }

    /**
     * @param $item
     */
    private function writeToParsedData($item)
    {
        $currencyName = (string)$item->title;
        $this->parsedData[$currencyName]['index'] = $this->getIconFromIndexValue((string)$item->index);
        $this->parsedData[$currencyName]['title'] = $currencyName;
        $this->parsedData[$currencyName]['description'] = (float)$item->description;
    }

    private function setDefaultData(){
        $currencies=['USD','RUB','EUR','CNY'];
        foreach($currencies as $currency){
            $this->parsedData[$currency]['index'] = '';
            $this->parsedData[$currency]['title'] = $currency;
            $this->parsedData[$currency]['description'] = '';
        }
    }
    /**
     * @return bool
     */
    private function isCountOfParsedDataEqualToNeededCurrencyCount()
    {
        return count($this->parsedData) === count(self::NEEDED_CURRENCY);
    }

    private function getIconFromIndexValue($index)
    {
        if ($index === 'UP') {
            return self::UP_ICON_PATH;
        }
        if ($index === 'DOWN') {
            return self::DOWN_ICON_PATH;
        }

        return '';
    }

    /**
     * @return array
     */
    public function getParsedData(): array
    {
        return $this->parsedData;
    }

}

?>