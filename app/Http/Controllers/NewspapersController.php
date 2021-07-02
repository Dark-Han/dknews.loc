<?php

namespace App\Http\Controllers;

use App\Models\Newspaper;
use Illuminate\Http\Request;

class NewspapersController extends Controller
{
    public function index()
    {
        $newspapers=Newspaper::orderBy('id','DESC')->paginate(18);
        return view('newspapers',compact('newspapers'));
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