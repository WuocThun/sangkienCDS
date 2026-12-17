<?php
namespace App\Http\Controllers;
use App\Services\TgsxReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TgsxMonthlyComparisonController extends Controller
{
    public function index(Request $request, TgsxReportService $service): View
    {
        abort_unless(in_array($request->user()->role, ['admin','c25'], true), 403);
        $v = $request->validate([
            'sheet'=>'nullable|in:c25,b1,b2',
            'year'=>'nullable|integer|min:1900|max:2100',
            'year2'=>'nullable|integer|min:1900|max:2100',
            'month1'=>'nullable|integer|min:1|max:12',
            'month2'=>'nullable|integer|min:1|max:12',
            'legacy_year'=>'nullable|integer|min:1900|max:2100',
        ]);
        $sheet=$v['sheet']??'c25';
        $year=(int)($v['year']??now()->year); $year2=(int)($v['year2']??$year);
        $month1=(int)($v['month1']??1); $month2=(int)($v['month2']??2);
        $legacyYear=(int)($v['legacy_year']??0);
        $sheets=TgsxReportService::SHEETS;
        $a=$service->build($sheet,$year,$legacyYear);
        $b=$year===$year2?$a:$service->build($sheet,$year2,$legacyYear);
        $first=$a['months'][$month1]; $second=$b['months'][$month2];
        $products=[];
        foreach(array_unique(array_merge(array_keys($a['products']),array_keys($b['products']))) as $key){
            $p=$a['products'][$key]??$b['products'][$key];
            $x=$a['products'][$key]['months'][$month1]??0;
            $y=$b['products'][$key]['months'][$month2]??0;
            if($x==0 && $y==0)continue;
            $products[]=['name'=>$p['name'],'unit'=>$p['unit'],'first'=>$x,'second'=>$y];
        }
        return view('google-sheets.monthly-comparison',compact('sheet','sheets','year','year2','month1','month2','legacyYear','a','b','first','second','products'));
    }
}
