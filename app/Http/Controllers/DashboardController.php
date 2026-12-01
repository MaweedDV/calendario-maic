<?php
namespace App\Http\Controllers;
use App\Models\Activity;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class DashboardController {
 public function index(Request $r){$from=now()->startOfMonth();$to=now()->endOfMonth();$base=Activity::query();
 $stats=['institutions'=>Institution::where('active',true)->count(),'activities'=>Activity::whereBetween('starts_at',[$from,$to])->count(),'articulated'=>Activity::whereBetween('starts_at',[$from,$to])->whereHas('collaborators')->count(),'maic'=>Activity::whereBetween('starts_at',[$from,$to])->where('origin','maic')->count(),'territories'=>Activity::whereBetween('starts_at',[$from,$to])->distinct('sector')->count('sector'),'active_institutions'=>Activity::whereBetween('starts_at',[$from,$to])->distinct('institution_id')->count('institution_id')];
 $upcoming=Activity::with('institution')->where('starts_at','>=',now())->orderBy('starts_at')->limit(8)->get();
 $byStatus=Activity::select('status',DB::raw('COUNT(*) total'))->groupBy('status')->pluck('total','status');
 return view('dashboard',compact('stats','upcoming','byStatus'));}
}
