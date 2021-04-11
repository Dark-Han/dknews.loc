<?php

namespace App\Http\Controllers;

use App\Services\ChinaDayliParser;

class ChinaDayliController extends Controller
{
    public function parse(ChinaDayliParser $rssParser)
    {
        cache(['china_dayli_rss_parsed_news' => $rssParser->getParsedData()], now()->addMinutes(30));
    }

    public function getParsedNews()
    {
        $parsedData = cache('china_dayli_rss_parsed_news');
        if (!empty($parsedData)) {
            $view = view('chinaDayliRssView', ['data'=>$parsedData])->render();
        } else {
            $view = '';
        }

        return response()->json(['view' => $view]);
    }
}