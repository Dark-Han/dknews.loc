<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use App\Models\Newspaper;
use App\Repositories\CategoryRepository;
use Illuminate\Http\Request;

class NewspapersController extends Controller
{
    public function index(CategoryRepository $categoryRepository)
    {
        $newspapers=Newspaper::orderBy('id','DESC')->paginate(18);
        $title='Архив газеты';
        $topNews=$categoryRepository->getTopNewsBySlug('all');
        return view('newSite.newspapers',compact('newspapers','topNews','title'));
    }

    public function showSelectedNewspaper(Request $request)
    {
        $newspaper = Newspaper::where('for_year_serial_number', $request->forYearSerialNumber)
            ->where('for_all_time_serial_number', $request->forAllTimeSerialNumber)
            ->first();

        return response()->file(
            storage_path("app/public/$newspaper->newspaper")
            , [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'filename="' . $newspaper->name . '.pdf"'
            ]
        );
    }

    public function showLastNewspaper()
    {
        $newspaper = Newspaper::orderBy('id', 'DESC')->first();
        return response()->file(
            storage_path("app/public/$newspaper->newspaper")
            , [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'filename="'.$newspaper->name.'.pdf"'
            ]
        );
    }
}
