@extends('welcome')

@section('content')
<div style="min-height:80vh; display:flex; align-items:center; justify-content:center;">

    <div style="width:100%; max-width:500px;">

        
        <h2 style="text-align:center; margin-bottom:25px; color:#1A1A1A;">Edit Client</h2>

        <form action="{{ route('clients.update', $client) }}" method="POST" style="background:#FFF; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
            @method('PUT')
            @include('admin.clients.form')
        </form>

    </div>

</div>
@endsection
