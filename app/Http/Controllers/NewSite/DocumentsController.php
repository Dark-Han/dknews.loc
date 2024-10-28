<?php

namespace App\Http\Controllers\NewSite;

use App\Exports\WindowToChina2024;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;

class DocumentsController extends Controller
{
    public function generateWindowToChinaDocument()
    {
        return Excel::download(new WindowToChina2024(), 'window_to_china_2024.xlsx');
    }
}
