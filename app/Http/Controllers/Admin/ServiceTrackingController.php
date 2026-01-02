<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ServiceTracking;
use Illuminate\Http\Request;

class ServiceTrackingController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::with('services')->get();

        $trackings = ServiceTracking::with(['client','service'])
            ->when($request->month, fn($q) => $q->where('month', $request->month))
            ->when($request->year, fn($q) => $q->where('year', $request->year))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderBy('year','desc')
            ->orderBy('month','desc')
            ->get();

        return view('admin.tracking.index', compact('clients','trackings'));
    }

    public function createEntry(Request $request)
    {
        $request->validate([
            'client_id'  => 'required|exists:clients,id',
            'service_id' => 'required|exists:services,id',
            'month'      => 'required|integer|min:1|max:12',
            'year'       => 'required|integer|min:2000|max:2100',
            'status'     => 'required|string',
        ]);

        $exists = ServiceTracking::where([
            'client_id'  => $request->client_id,
            'service_id' => $request->service_id,
            'month'      => $request->month,
            'year'       => $request->year,
        ])->exists();

        if ($exists) {
            return back()->with('error', 'Tracking already exists for this client, service & month');
        }

        ServiceTracking::create($request->only(
            'client_id','service_id','month','year','status'
        ));

        return back()->with('success', 'Tracking entry added successfully');
    }

    public function updateStatus(Request $request, ServiceTracking $tracking)
    {
        $request->validate([
            'status' => 'required|string'
        ]);

        $tracking->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status updated');
    }

    public function destroy(ServiceTracking $tracking)
    {
        $tracking->delete();
        return back()->with('success', 'Tracking deleted');
    }
}
