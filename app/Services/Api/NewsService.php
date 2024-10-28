<?php

namespace App\Services\Api;

use App\Contracts\iImageHandler;
use App\Models\Category;
use App\Models\News;
use App\Models\NewsImage;
use App\Services\NewsTextHandler;
use App\Services\RssGenerator;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsService
{

    /**
     * @var iImageHandler
     */
    private $coverImageHandler;

    private $simpleImageHandler;

    private $jpgCoverHandler;

    private $newsTextHandler;

    private $rssGenerator;

    /**
     * NewsService constructor.
     * @param  iImageHandler  $imageHandler
     */
    public function __construct(
        iImageHandler $coverImageHandler
        ,
        iImageHandler $simpleImageHandler
        ,
        iImageHandler $jpgCoverHandler
        ,
        RssGenerator $rssGenerator
    ) {
        $this->coverImageHandler = $coverImageHandler;
        $this->simpleImageHandler = $simpleImageHandler;
        $this->jpgCoverHandler = $jpgCoverHandler;
        $this->newsTextHandler = new NewsTextHandler();
        $this->rssGenerator = $rssGenerator;
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function all($searched)
    {
        $news = News::with([
            'disposition',
            'limit',
            'category' => function ($query) {
                return $query->select('id', 'name_ru');
            },
            'author',
            'tags'
        ])
            ->orderBy('id', 'DESC');
        if (!empty($searched)) {
            $news = $news->where('title', 'like', "$searched%")->paginate(15);
            return $news;
        }
        return $news->paginate(15);
    }

    public function getCategoriesList()
    {
        $categories = Category::orderBy('serial_number_web', 'ASC')->get();
        $categoriesList = [];

        foreach ($categories as $category) {
            if ($this->isNotEmpty($category->name_ru)) {
                $categoriesList[] = [
                    'id' => $category->id
                    ,
                    'name_ru' => $category->name_ru
                ];
                continue;
            }
            if ($this->isNotEmpty($category->name_kz)) {
                $categoriesList[] = [
                    'id' => $category->id
                    ,
                    'name_ru' => $category->name_kz
                ];
                continue;
            }
            if ($this->isNotEmpty($category->name_en)) {
                $categoriesList[] = [
                    'id' => $category->id
                    ,
                    'name_ru' => $category->name_en
                ];
                continue;
            }
            if ($this->isNotEmpty($category->name_cn)) {
                $categoriesList[] = [
                    'id' => $category->id
                    ,
                    'name_ru' => $category->name_cn
                ];
                continue;
            }
        }
        return $categoriesList;
    }

    private function isNotEmpty($name)
    {
        return !empty($name) and $name !== 'null';
    }

    //подсветка искоемого текста в админке в разделе новостей
    public function highlightSearchedText($allNews, $searched)
    {
        $searched = mb_strtolower($searched);
        $ucSearched = ucfirst($searched);
        foreach ($allNews as $news) {
            $replace = "<span style='color: #4caf50'>$searched</span>";
            $ucReplace = "<span style='color: #4caf50'>$ucSearched</span>";
            $news->title = str_replace($searched, $replace, $news->title);
            $news->title = str_replace($ucSearched, $ucReplace, $news->title);
        }
        return $allNews;
    }

    /**
     * @param  array  $data
     * @return News
     */
    public function create(array $data): News
    {
        $textWithoutCover = $this->newsTextHandler->deleteCoverFromText($data['text']);
        $textWithoutCover = $this->newsTextHandler->deleteEmptyHtmlTags($textWithoutCover);
        $textWithoutCover = $this->newsTextHandler->addLazyLoadingTagForAllImages($textWithoutCover);

        DB::beginTransaction();

        $news = News::create([
            'title' => $data['title'],
            'text' => $data['text'],
            'text_without_cover' => $textWithoutCover,
            'language_id' => $data['language_id'],
            'disposition_id' => $data['disposition_id'],
            'limit_id' => $data['limit_id'],
            'seen' => $data['seen'],
            'must_seen' => $data['must_seen'],
            'category_id' => $data['category_id'],
            'forever' => true,
            'cover1' => $data['cover']['small'],
            'cover2' => $data['cover']['large'],
            'cover_initial' => $data['cover']['cover_initial'],
            'cover_jpg' => isset($data['cover']['cover_jpg']) ? $data['cover']['cover_jpg'] : null,
            'cover_signature' => $data['cover_signature'],
            'date_st' => $data['timestampSt']['date'].' '.$data['timestampSt']['time'],
            'date_en' => $data['timestampEn']['date'].' '.$data['timestampEn']['time'],
            'creator_id' => Auth::user()->id,
            'author_id' => $data['author_id'],
            'cover_signature_required' => $data['cover_signature_required']
        ]);

        $this->addToSlugIdColumnFor($news);

        if (!empty($data['tags'])){
            $news->tags()->createMany($this->prepareTagsToSaving($data['tags']));
        }

        DB::commit();

        $news->images()->createMany($data['uploadedImages']);

        if ($data['language_id'] === 'ru') {
            $this->rssGenerator->generate();
        }

        return $this->getWithRelations($news);
    }

    /**
     *Используемый пакет для генерации slug
     *не имеет возможности сразу же добавлять в slug ID только что созданной записи
     *поэтому после добавления записи нужно ещё раз обновить ранее созданную строку
     *тогда ID записи будет добавлена в конец SLUG
     */
    private function addToSlugIdColumnFor($news)
    {
        $newsForRefreshSlug = News::find($news->id);
        $newsForRefreshSlug->title = $news->title;
        $newsForRefreshSlug->save();
    }

    /**
     * @param $news
     */

    private function prepareTagsToSaving(array $tags)
    {
        $data = [];
        foreach ($tags as $tag) {
            $data[] = ['tag' => $tag];
        }
        return $data;
    }

    /**
     * @param $news
     * @return News
     */
    private function getWithRelations($news): News
    {
        return $news->load(
            [
                'disposition',
                'limit',
                'category' => function ($query) {
                    return $query->select('id', 'name_ru');
                },
                'tags'
            ]
        );
    }

    /**
     * @param  array  $data
     * @param  int  $id
     * @return News
     */
    public function update(array $data, int $id): News
    {
        $textWithoutCover = $this->newsTextHandler->deleteCoverFromText($data['text']);
        $textWithoutCover = $this->newsTextHandler->deleteEmptyHtmlTags($textWithoutCover);
        $textWithoutCover = $this->newsTextHandler->addLazyLoadingTagForAllImages($textWithoutCover);

        $news = News::find($id);
        $news->title = $data['title'];
        $news->text = $data['text'];
        $news->text_without_cover = $textWithoutCover;
        $news->language_id = $data['language_id'];
        $news->disposition_id = $data['disposition_id'];
        $news->limit_id = $data['limit_id'];
        $news->must_seen = $data['must_seen'];
        $news->category_id = $data['category_id'];
        $news->forever = true;
        $news->cover1 = $data['cover']['small'];
        $news->cover2 = $data['cover']['large'];
        $news->cover_initial = isset($data['cover']['cover_initial']) ? $data['cover']['cover_initial'] : null;
        $news->cover_jpg = isset($data['cover']['cover_jpg']) ? $data['cover']['cover_jpg'] : null;
        $news->cover_signature = $data['cover_signature'];
        $news->date_st = $data['timestampSt']['date'].' '.$data['timestampSt']['time'];
        $news->date_en = $data['timestampEn']['date'].' '.$data['timestampEn']['time'];
        $news->images()->createMany($data['uploadedImages']);
        $news->cover_signature_required = $data['cover_signature_required'];
        $news->author_id = $data['author_id'];
        $news->save();

        $news->tags()->delete();
        if (!empty($data['tags'])){
            $news->tags()->createMany($this->prepareTagsToSaving($data['tags']));
        }

        if ($data['language_id'] === 'ru') {
            $this->rssGenerator->generate();
        }

        return $this->getWithRelations($news);
    }

    /**
     * @param $image
     * @return string
     */
    public function uploadCover($image): array
    {
        return $this->coverImageHandler->put('news', $image);
    }

    public function uploadJpgCover($image): string
    {
        return $this->jpgCoverHandler->put('news', $image);
    }

    public function uploadSimpleImage($image): string
    {
        return $this->simpleImageHandler->put('news', $image);
    }

    /**
     * @param $images
     */
    public function deleteUploadedImagesOfNotCreatedNews($images)
    {
        if (!empty($images->uploadedImages)) {
            $images = $images->uploadedImages;
            foreach ($images as $image) {
                $this->coverImageHandler->delete($image->path);
            }
        }
    }

}


?>
