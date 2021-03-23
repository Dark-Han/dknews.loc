<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class RealDataTransferController extends Controller
{
    public function transfer()
    {
        $data=DB::connection('DB_REAL_DATA_CONNECTION')
            ->table('news')
            ->get();

        dd($data);
    }
}