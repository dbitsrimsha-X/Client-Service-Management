<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->month;
        $year  = $request->year;

        $trackings = ServiceTracking::with(['client','service'])
            ->when($month, fn($q)=>$q->where('month', $month))
            ->when($year, fn($q)=>$q->where('year', $year))
            ->orderBy('client_id') 
            ->orderBy('service_id')
            ->get();

        return view('admin.reports.index', compact('trackings','month','year'));
    }

    public function summary(Request $request)
    {
        $month = $request->month;
        $year  = $request->year;

        $summary = ServiceTracking::when($month, fn($q)=>$q->where('month',$month))
            ->when($year, fn($q)=>$q->where('year',$year))
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total','status');

        return view('admin.reports.summary', compact('summary','month','year'));
    }

    public function export(Request $request)
    {
        $month = $request->month;
        $year  = $request->year;

        $trackings = ServiceTracking::with(['client','service'])
            ->when($month, fn($q)=>$q->where('month', $month))
            ->when($year, fn($q)=>$q->where('year', $year))
            ->orderBy('client_id')
            ->orderBy('service_id')
            ->get();

        $csvHeader = ['Client','Service','Month','Year','Status'];
        $csvData = $trackings->map(function($t){
            return [
                $t->client->name,
                $t->service->name,
                $t->month,
                $t->year,
                $t->status,
            ];
        });

        $filename = 'service_report.csv';
        $handle = fopen($filename, 'w+');
        fputcsv($handle, $csvHeader);

        foreach($csvData as $row){
            fputcsv($handle, $row);
        }
        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }
}
