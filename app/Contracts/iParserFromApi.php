<?php

namespace App\Contracts;

interface iParserFromApi {

    public function __construct(string $url,array $params=[]);
    public function getParsedData():array;

}
?>