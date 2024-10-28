<?php

namespace App\Http\Controllers\Api\Admin\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\News\CreateRequest;
use App\Http\Requests\V1\News\DeleteUploadedImagesRequest;
use App\Http\Requests\V1\News\ImageUploadRequest;
use App\Http\Requests\V1\News\UpdateRequest;
use App\Http\Resources\Api\V1\NewsResource;
use App\Models\News;
use App\Models\NewsTag;
use App\Services\Api\NewspaperService;
use App\Services\Api\NewsService;
use App\Services\RssGenerator;
use Illuminate\Http\Request;


/**
 * Class NewsController
 * @package App\Http\Controllers\Api\Admin\V1
 */
class NewsController extends Controller
{

    /**
     * @param NewsService $newsService
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function index(NewsService $newsService,Request $request)
    {
        $news=$newsService->all($request->searched);
        return NewsResource::collection($news);
    }

    /**
     * @param CreateRequest $request
     * @param NewsService $newsService
     * @return NewsResource
     */
    public function store(CreateRequest $request, NewsService $newsService)
    {
        $news=$newsService->create($request->validated());
        return new NewsResource($news);
    }

    /**
     * @param UpdateRequest $request
     * @param $id
     * @param NewsService $newsService
     * @return NewsResource
     */
    public function update(UpdateRequest $request, $id, NewsService $newsService)
    {
        $news=$newsService->update($request->validated(),$id);
        return new NewsResource($news);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id,RssGenerator $rssGenerator)
    {
        $news=News::select('language_id')->where('id',$id)->first();

        if($news->language_id==='ru'){
            $rssGenerator->generate();
        }

        NewsTag::where('news_id',$id)->delete();

        News::destroy($id);
        return response()->json([]);
    }

    /**
     * @param ImageUploadRequest $request
     * @param NewsService $newsService
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadCover(ImageUploadRequest $request, NewsService $newsService)
    {
        //Если это обложка раздела ИНФОГРАФИКИ
        //то не обрабатываем её
        if((int)$request->category_id===64){
            $allSizePath['large']=asset('storage/'.$newsService->uploadSimpleImage($request->file));
            $allSizePath['small']=asset('storage/'.$newsService->uploadSimpleImage($request->file));
        }else{
            $allSizePath=$newsService->uploadCover($request->file);
        }

        if($request->has('language_id') AND $request->language_id==='en'){
            $allSizePath['cover_jpg']=$newsService->uploadJpgCover($request->file);
        }

        //сохраняем и исходный формат картинки
        $allSizePath['cover_initial']=asset('storage/'.$newsService->uploadSimpleImage($request->file));

        return response()->json(['allSizePath'=>$allSizePath]);
    }


    public function uploadSimpleImage(ImageUploadRequest $request, NewsService $newsService){
        $path=$newsService->uploadSimpleImage($request->file);
        return response()->json(['path'=>asset("storage/$path")]);
    }

    /**
     * @param DeleteUploadedImagesRequest $request
     * @param NewsService $newsService
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteImage(DeleteUploadedImagesRequest $request, NewsService $newsService){
        $newsService->deleteUploadedImagesOfNotCreatedNews($request->validated());
        return response()->json([]);
    }

    public function getCategoriesList(NewsService $newsService){
        $categories=$newsService->getCategoriesList();
        return response()->json(['data'=>$categories]);
    }
}
