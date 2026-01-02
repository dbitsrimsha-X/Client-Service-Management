@extends('welcome')

@section('content')

<div>

    <div>
        <h2>Service Reports</h2>
        <p>View and export monthly service reports</p>
    </div>

    <form method="GET">

        <table cellspacing="10">
            <tr>
                <td>
                    <select name="month">
                        <option value="">Month</option>
                        @for($m=1;$m<=12;$m++)
                            <option value="{{ $m }}" @selected(request('month') == $m)>
                                {{ $m }}
                            </option>
                        @endfor
                    </select>
                </td>

                <td>
                    <input type="number" name="year" placeholder="Year" value="{{ request('year') }}">
                </td>

                <td>
                    <button type="submit">Filter</button>
                </td>

                <td>
                    <a href="{{ route('reports.export', request()->all()) }}">Export CSV</a>
                </td>
            </tr>
        </table>
    </form>

    <table width="100%" border="1" cellspacing="0" cellpadding="10">

        <tr>
            <th>#</th>
            <th>Client</th>
            <th>Service</th>
            <th>Month</th>
            <th>Year</th>
            <th>Status</th>
        </tr>

        @forelse($trackings as $i => $t)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $t->client->name }}</td>
            <td>{{ $t->service->name }}</td>
            <td>{{ $t->month }}</td>
            <td>{{ $t->year }}</td>
            <td>{{ $t->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" align="center">
                No records found
            </td>
        </tr>
        @endforelse

    </table>

    <div>

        <h4>Summary Counts</h4>

        @php
            $statuses = ['Pending','DocsRequested','DocsReceived','Submitted','Filed'];
        @endphp

        @foreach($statuses as $status)
            <span>
                {{ $status }}:
                <b>{{ $trackings->where('status',$status)->count() }}</b>
            </span>
        @endforeach
    </div>

</div>

@endsection
