<?php

namespace App\Http\Controllers\Api\Admin\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteInfo;
use Illuminate\Http\Request;

class SiteInfoController extends Controller
{
    public function index()
    {
        $siteInfo = SiteInfo::with(['siteInfoType'])->get();
        return response()->json(compact('siteInfo'));
    }

    public function store(Request $request)
    {
        $siteInfo=SiteInfo::where('site_info_type_id',$request->site_info_type_id)->first();
        if(!is_null($siteInfo)){
            return response()->json(['msg'=>'Страница с таким разделом уже существует в системе!'],406);
        }
        $siteInfo = SiteInfo::create([
            'site_info_type_id' => $request->site_info_type_id,
            'text' => $request->text
        ]);
        $siteInfo->load('siteInfoType');
        return response()->json(compact('siteInfo'));
    }

    public function update(Request $request)
    {
        $siteInfo=SiteInfo::where('site_info_type_id',$request->site_info_type_id)
            ->where('id','!=',$request->id)
            ->first();
        if(!is_null($siteInfo)){
            return response()->json(['msg'=>'Страница с таким разделом уже существует в системе!'],406);
        }
        SiteInfo::where('id', $request->id)
            ->update([
                'site_info_type_id' => $request->site_info_type_id,
                'text' => $request->text
            ]);
        $siteInfo = SiteInfo::where('id', $request->id)
            ->with(['siteInfoType'])
            ->first();
        return response()->json(compact('siteInfo'));
    }
}