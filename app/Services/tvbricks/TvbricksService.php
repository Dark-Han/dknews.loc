<?php

namespace App\Services\tvbricks;

class TvbricksService
{
    private $xmlParser;

    public function __construct(XmlParser $xmlParser)
    {
        $this->xmlParser = $xmlParser;
    }

    public function parse(): array
    {
        return cache()->remember("tvbrickNews", now()->addMinutes(60), function () {
            return $this->xmlParser->parse();
        });
    }
}
