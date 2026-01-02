@extends('welcome')

@section('content')

<div>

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
        <h2>Assign Services to Clients</h2>
        <p>Manage client services in a simple and clean interface</p>
    </div>

    @foreach($clients as $index => $client)

    <div>

        <div>

            <div>
                <h3>{{ $client->name }}</h3>
                <small>{{ $client->email }}</small>
            </div>

            <div>
                Client #{{ $index + 1 }}
            </div>

        </div>

        <div>
            <h4>Assigned Services</h4>

            @if($client->services->isEmpty())
                <p>No services assigned yet</p>
            @else
                <div>
                    @foreach($client->services as $service)
                    <form method="POST"
                          action="{{ route('assignments.remove', [$client->id, $service->id]) }}">
                        @csrf
                        @method('DELETE')

                        <span>
                            <strong>{{ $service->name }}</strong>
                            <small>({{ $service->pivot->start_date }})</small>
                            <button type="submit" title="Remove">×</button>
                        </span>
                    </form>
                    @endforeach
                </div>
            @endif
        </div>

        <div>

            <h4>➕ Assign New Service</h4>

            <form action="{{ route('assignments.assign', $client->id) }}" method="POST">
                @csrf

                <table cellspacing="10">
                    <tr>
                        <td>
                            <select name="service_id" required>
                                <option value="">Select Service</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </td>

                        <td>
                            <input type="date" name="start_date" required>
                        </td>

                        <td>
                            <button type="submit">Assign Service</button>
                        </td>
                    </tr>
                </table>

            </form>
        </div>

    </div>

    @endforeach

</div>

@endsection
