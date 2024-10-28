<?php

namespace App\Http\Controllers\Api\Admin\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Author\UpdateRequest;
use App\Models\Author;
use App\Http\Requests\V1\Author\StoreRequest;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = Author::orderByDesc('created_at')->get();
        return response()->json(compact('authors'));
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['avatar'] = Storage::put('/authors/avatars', $request->avatar);
        $author = Author::create($data);
        return response()->json(compact('author'));
    }

    public function update(UpdateRequest $request, $id)
    {
        $author = Author::findOrFail($id);
        $author->full_name = $request->full_name;
        $author->biography = $request->biography;
        $author->education = $request->education;
        $author->certificates_and_awards = $request->certificates_and_awards;

        if ($request->has('avatar')){
            $author->avatar = Storage::put('/authors/avatars', $request->avatar);
        }

        $author->save();

        return response()->json(compact('author'));
    }

    public function destroy($id)
    {
        Author::destroy($id);
        return response()->json([], 204);
    }
}
