<?php
namespace App\Http\Controllers;
use App\Services\TgsxReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;
class TgsxReportController extends Controller
{
    public function index(Request $request,TgsxReportService $service): View
    {
        abort_unless(in_array($request->user()->role,['admin','c25'],true),403);
        $v=$request->validate(['sheet'=>'nullable|in:c25,b1,b2','year'=>'nullable|integer|min:1900|max:2100','legacy_year'=>'nullable|integer|min:1900|max:2100']);
        $sheet=$v['sheet']??'c25';$year=(int)($v['year']??now()->year);$legacyYear=(int)($v['legacy_year']??0);
        $sheets=TgsxReportService::SHEETS;
        return view('google-sheets.reports',array_merge(compact('sheet','year','legacyYear','sheets'),$service->build($sheet,$year,$legacyYear)));
    }
}
