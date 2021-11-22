<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;

use App\Models\Preview;
use App\Services\NewsTextHandler;
use Illuminate\Http\Request;

class PreviewController extends Controller
{
    public function index(Request $request)
    {
        $preview = Preview::findOrFail($request->id);
        return view('newSite.preview', ['innerNews' => $preview]);
    }

    public function store(Request $request,NewsTextHandler $newsTextHandler)
    {
        $text=$newsTextHandler->deleteCoverFromText($request->text);
        $text=$newsTextHandler->deleteEmptyHtmlTags($text);
        $text=$newsTextHandler->addLazyLoadingTagForAllImages($text);

        $preview = Preview::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
                'text' => $text,
                'cover'=>$request->cover,
                'title' => $request->title,
                'date_st' => $request->timestampSt['date'] . ' ' . $request->timestampSt['time']
            ]);
            
        return response()->json(['id' => $preview->id]);
    }
}