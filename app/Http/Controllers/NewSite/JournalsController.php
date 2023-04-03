<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use App\Models\Journal;
use App\Repositories\CategoryRepository;
use Exception;
use Illuminate\Http\Request;

class JournalsController extends Controller
{
    public function index(Request $request,CategoryRepository $categoryRepository){
        if($request->type=='silk-and-road')
        {
            $title = 'Архив журнала «Шёлковый путь. Здоровье»';
            $journals = Journal::where('journal_type_id', 2)
            ->orderBy('id', 'DESC')
            ->paginate(18);
        }
        
        else if($request->type=='belt-and-road')
        {
            $title = 'Архив журнала «Belt and Road На Шёлковом пути»';
            $journals = Journal::where('journal_type_id', 1)
            ->orderBy('id', 'DESC')
            ->paginate(18);
        }
        else if($request->type=='one-belt-one-way'){
            $title='Архив журнала';
            $journals=Journal::where('journal_type_id',3)
            ->orderBy('id','DESC')
            ->paginate(18);
        }
        else{
            abort('Запрашиваемая страница не найдена!');
        }

        $type=$request->type;
        $topNews=$categoryRepository->getTopNewsBySlug('all');
        
        return view('newSite.journals', compact(
                'journals',
                'title',
                'type',
                'topNews',
            )
        );
    }

    public function showSelectedJournal(Request $request)
    {
        if ($request->type === 'silk-and-road') {
            $type = 2;
        } else if ($request->type === 'belt-and-road') {
            $type = 1;
        } 
        else if($request->type==='one-belt-one-way'){
            $type=3;
        }
        else {
            abort(404);
        }

        $journal = Journal::where('journal_type_id', $type)
            ->where('for_year_serial_number', $request->forYearSerialNumber)
            ->where('for_all_time_serial_number', $request->forAllTimeSerialNumber)
            ->firstOrFail();

        try{
            $response=response()->file(
                storage_path("app/public/$journal->journal")
                , [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'filename="' . $journal->name . '.pdf"'
                ]
            );
        }catch(\Exception $e){
            abort(404);
        }

        return $response;
    }
}
