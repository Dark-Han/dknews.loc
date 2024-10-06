<?php

namespace App\Http\Controllers\Api\Admin\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Author\UpdateRequest;
use App\Models\Author;
use App\Http\Requests\V1\Author\StoreRequest;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::orderByDesc('created_at')->get();
        return response()->json(compact('authors'));
    }

    public function store(StoreRequest $request)
    {
        $author = Author::create($request->validated());
        return response()->json(compact('author'));
    }

    public function update(UpdateRequest $request, $id)
    {
        $author = Author::findOrFail($id);
        $author->full_name = $request->full_name;
        $author->save();

        return response()->json(compact('author'));
    }

    public function destroy($id)
    {
        Author::destroy($id);
        return response()->json([], 204);
    }
}
