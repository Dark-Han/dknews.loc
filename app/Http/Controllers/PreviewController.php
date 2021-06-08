<?php

namespace App\Http\Controllers;

use App\Models\Preview;
use Illuminate\Http\Request;

class PreviewController extends Controller
{
    public function index(Request $request)
    {
        $preview = Preview::findOrFail($request->id);
        return view('preview', ['news' => $preview]);
    }

    public function store(Request $request)
    {
        $preview = Preview::updateOrCreate(
            [
                'id' => $request->id
            ],
            [
                'text' => $request->text,
                'title' => $request->title,
                'date_st' => $request->timestampSt['date'] . ' ' . $request->timestampSt['time']
            ]);
        return response()->json(['id' => $preview->id]);
    }
}