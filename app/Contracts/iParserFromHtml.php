<?php

namespace App\Contracts;

interface iParserFromHtml{

    public function __construct(string $url);
    public function getParsedData():array;

}

?>