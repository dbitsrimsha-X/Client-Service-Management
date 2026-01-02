@extends('welcome')

@section('content')
<div>

    <div>

        <div>

            <div>
                <h4>Client Details</h4>
                <small>Overview of registered client</small>
            </div>

            <div>
                <div>
                    <span>Name</span>
                    <span>{{ $client->name }}</span>
                </div>
                <div>
                    <span>Email</span>
                    <span>{{ $client->email }}</span>
                </div>
                <div>
                    <span>Contact</span>
                    <span>{{ $client->contact }}</span>
                </div>
                <div>
                    <span>Registration Date</span>
                    <span>{{ $client->registration_date ? $client->registration_date->format('Y-m-d') : '-' }}</span>
                </div>
            </div>

            <div>
                <a href="{{ route('clients.index') }}">← Back</a>
            </div>

        </div>

    </div>

</div>
@endsection
