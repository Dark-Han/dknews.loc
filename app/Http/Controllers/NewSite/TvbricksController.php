<?php

namespace App\Http\Controllers\NewSite;

use App\Services\tvbricks\XmlParser;

class TvbricksController
{
    public function parse(XmlParser $xmlParser)
    {
        cache(['tvbrickNews' => $xmlParser->parse()], now()->addMinutes(65));
    }
}
