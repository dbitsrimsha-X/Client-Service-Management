<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Service;
use App\Models\ServiceTracking;
use Illuminate\Support\Facades\DB; 

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients = Client::count();
        $totalServices = Service::count();
        $totalAssignments = DB::table('client_service')->count();
        $pendingItems = ServiceTracking::where('status','Pending')->count();

        return view('dashboard', compact('totalClients','totalServices','totalAssignments','pendingItems'));
    }
}
