<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceAssignmentController extends Controller
{
    public function index()
    {
        $clients = Client::with('services')->get();
        $services = Service::all();

        return view('admin.assignments.index', compact('clients', 'services'));
    }
         
    public function assign(Request $request, Client $client)
    {
        $request->validate([
            'service_id'  => 'required|exists:services,id',
            'start_date'  => 'required|date',
        ]);

        if ($client->services()->where('service_id', $request->service_id)->exists()) {
            return back()->with('error', 'Service already assigned to this client.');
        }

        $client->services()->attach($request->service_id, [
            'start_date' => $request->start_date,
        ]);

        return back()->with('success', 'Service assigned successfully!');
    }

    public function remove(Client $client, Service $service)
    {
        $client->services()->detach($service->id);

        return back()->with('success', 'Service removed successfully!');
    }
}
