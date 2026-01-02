@extends('welcome')

@section('content')
<div>

    <div>
        <h3>Service Details</h3>
        <small>Overview of service information</small>
    </div>

    <div>
        <div>
            <span>Name</span>
            <span>{{ $service->name }}</span>
        </div>
        <div>
            <span>Description</span>
            <p>{{ $service->description }}</p>
        </div>
        <div>
            <span>Price</span>
            <span>${{ number_format($service->price,2) }}</span>
        </div>
    </div>

    <div>
        <a href="{{ route('services.index') }}">← Back</a>
    </div>

</div>
@endsection
