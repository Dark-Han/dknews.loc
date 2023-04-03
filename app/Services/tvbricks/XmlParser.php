<?php

namespace App\Services\tvbricks;

class XmlParser
{
    const URL = 'https://tvbrics.com/turbo.xml';

    private $dom;

    public function parse(): array
    {
        $data = [];
        try {
            $xmlArray = new \SimpleXMLElement(file_get_contents(self::URL));

            foreach ($xmlArray->channel->item as $i => $item) {
                $data[] = [
                    'link' => (string)$item->link,
                    'image' => (string)$item->enclosure['url'],
                    'title' => (string)$item->title
                ];
                if (count($data) === 4) {
                    return $data;
                }
            }
            return $data;

        } catch (\Exception $exception) {
            return [];
        }
    }
}
