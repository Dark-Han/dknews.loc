<?php

namespace App\Contracts;

interface iParserFromApi {

    public function __construct();
    public function getParsedData():array;

}
?>