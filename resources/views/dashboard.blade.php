@extends('welcome')

@section('content')

<table width="100%" cellspacing="20">
    <tr>
        <td colspan="4">
            <h2>Client_Service_Management_System</h2>
            <p>Admin Dashboard Overview</p>
        </td>
    </tr>

    <tr>
        <td width="25%" align="center">
            <a href="{{ route('clients.index') }}">
                <h4>Clients</h4>
                <p>{{ $totalClients }}</p>
            </a>
        </td>

        <td width="25%" align="center">
            <a href="{{ route('services.index') }}">
                <h4>Services</h4>
                <p>{{ $totalServices }}</p>
            </a>
        </td>

        <td width="25%" align="center">
            <a href="{{ route('assignments.index') }}">
                <h4>Assignments</h4>
                <p>{{ $totalAssignments }}</p>
            </a>
        </td>

        <td width="25%" align="center">
            <a href="{{ route('tracking.index') }}">
                <h4>Pending Items</h4>
                <p>{{ $pendingItems }}</p>
            </a>
        </td>
    </tr>

    <tr>
        <td colspan="4" align="center">
            <a href="{{ route('reports.index') }}">
                <h4>Reports</h4>
                <p>View Reports</p>
            </a>
        </td>
    </tr>
</table>

@endsection
