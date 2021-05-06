<?php

namespace App\Services;

/**
 * Class NewsSlugParser
 * @package App\Services
 */
class NewsSlugParser
{

    /**
     * @param string $slug
     * @return int
     */
    public function getIdFromSlug(string $slug): int
    {
        $arrayFromSlug = explode('-', $slug);
        $id = array_shift($arrayFromSlug);
        return (int)$id;
    }

}

?>