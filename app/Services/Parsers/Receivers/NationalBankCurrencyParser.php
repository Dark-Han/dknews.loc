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
        foreach ($xmlArray as $item) {
            if (in_array($item->title, self::NEEDED_CURRENCY)) {
                $this->writeToParsedData($item);
            }
            if ($this->isCountOfParsedDataEqualToNeededCurrencyCount()) {
                break;
            }
        }
    }

    /**
     * @param $item
     */
    private function writeToParsedData($item)
    {
        $currencyName = (string)$item->title;
        $this->parsedData[$currencyName]['index'] = (string)$item->index;
        $this->parsedData[$currencyName]['title'] = $currencyName;
        $this->parsedData[$currencyName]['description'] = (float)$item->description;
    }

    /**
     * @return bool
     */
    private function isCountOfParsedDataEqualToNeededCurrencyCount()
    {
        return count($this->parsedData) === count(self::NEEDED_CURRENCY);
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