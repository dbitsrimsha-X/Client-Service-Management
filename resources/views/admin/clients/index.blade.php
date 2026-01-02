@extends('welcome')

@section('content')

<div>

    <div>
        <h2>Client Directory</h2>
        <p>Manage all registered clients in one place</p>
    </div>

    <div>
        <a href="{{ route('clients.create') }}">➕ New Client</a>
    </div>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    <div>

        <div>
            Clients List
        </div>

        <div>
            <table width="100%" cellpadding="0" cellspacing="0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($clients as $index => $client)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $client->name }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->contact }}</td>
                        <td>
                            {{ $client->registration_date
                                ? $client->registration_date->format('d M, Y')
                                : '-' }}
                        </td>

                        <td>

                            <a href="{{ route('clients.show', $client) }}">👁️</a>
                            <a href="{{ route('clients.edit', $client) }}">✏️</a>

                            <form action="{{ route('clients.destroy', $client) }}"
                                  method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit">🗑️</button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</div>
@endsection
