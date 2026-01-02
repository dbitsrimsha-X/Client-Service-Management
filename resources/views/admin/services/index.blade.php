@extends('welcome')

@section('content')
<div>

    <div>
        <h2>Service Directory</h2>
        <p>Manage all services in a clean and modern interface</p>
    </div>

    @if(session('success'))
        <div>
            {{ session('success') }}
        </div>
    @endif

    <div>

        <div>
            <h4>Services List</h4>
            <a href="{{ route('services.create') }}">➕ New Service</a>
        </div>

        <div>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $index => $service)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $service->name }}</td>
                        <td>{{ $service->description }}</td>
                        <td>${{ number_format($service->price,2) }}</td>
                        <td>
                            <a href="{{ route('services.show', $service) }}">👁️</a>
                            <a href="{{ route('services.edit', $service) }}">✏️</a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" style="display:inline;">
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
