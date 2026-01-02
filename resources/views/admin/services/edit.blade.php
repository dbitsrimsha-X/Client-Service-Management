@extends('welcome')

@section('content')
<div style="display:flex; justify-content:center; align-items:center; min-height:100vh; background:#f5f5f5; flex-direction:column; text-align:center;">

    <h2 style="margin-bottom:25px; color:#333;">Edit Service</h2>

    <form action="{{ route('services.update', $service) }}" method="POST" style="width:100%; max-width:500px;">
        @method('PUT')
        @include('admin.services.form')
    </form>

</div>
@endsection
