@extends('welcome')

@section('content')

<div>

    <h3>Service Tracking</h3>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div>
            {{ session('error') }}
        </div>
    @endif

    <div>
        <h4>Add Monthly Tracking</h4>

        <form method="POST" action="{{ route('tracking.create') }}">
            @csrf

            <table width="100%" cellspacing="10">
                <tr>
                    <td>
                        <label>Client</label><br>
                        <select name="client_id" required>
                            <option value="">Select Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <label>Service</label><br>
                        <select name="service_id" required>
                            <option value="">Select Service</option>
                            @foreach($clients as $client)
                                @foreach($client->services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <label>Month</label><br>
                        <select name="month">
                            @for($m=1;$m<=12;$m++)
                                <option value="{{ $m }}">{{ $m }}</option>
                            @endfor
                        </select>
                    </td>

                    <td>
                        <label>Year</label><br>
                        <input type="number" name="year" value="{{ date('Y') }}">
                    </td>

                    <td>
                        <label>Status</label><br>
                        <select name="status">
                            <option>Pending</option>
                            <option>DocsRequested</option>
                            <option>DocsReceived</option>
                            <option>Submitted</option>
                            <option>Filed</option>
                        </select>
                    </td>
                </tr>
            </table>

            <button type="submit">Add Tracking</button>
        </form>
    </div>

    <form method="GET">
        <table cellspacing="10">
            <tr>
                <td><input name="month" placeholder="Month"></td>
                <td><input name="year" placeholder="Year"></td>
                <td>
                    <select name="status">
                        <option value="">Status</option>
                        @foreach(['Pending','DocsRequested','DocsReceived','Submitted','Filed'] as $st)
                            <option value="{{ $st }}">{{ $st }}</option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <button>Filter</button>
                </td>
            </tr>
        </table>
    </form>

    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Service</th>
            <th>Month</th>
            <th>Year</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        @forelse($trackings as $i => $t)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $t->client->name }}</td>
            <td>{{ $t->service->name }}</td>
            <td>{{ $t->month }}</td>
            <td>{{ $t->year }}</td>
            <td>
                <form method="POST" action="{{ route('tracking.update', $t->id) }}">
                    @csrf
                    @method('PUT')
                    <select name="status" onchange="this.form.submit()">
                        @foreach(['Pending','DocsRequested','DocsReceived','Submitted','Filed'] as $st)
                            <option value="{{ $st }}" @selected($t->status==$st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </form>
            </td>
            <td>
                <form method="POST" action="{{ route('tracking.destroy', $t->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="7" align="center">No records</td>
        </tr>
        @endforelse
    </table>

</div>

@endsection
