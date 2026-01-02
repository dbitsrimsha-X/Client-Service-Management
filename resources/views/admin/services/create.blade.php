@extends('welcome')

@section('content')
<div style="display:flex; justify-content:center; align-items:center; min-height:100vh; background:#f5f5f5;">
    <div style="width:100%; max-width:500px; background:white; padding:30px; border-radius:15px; box-shadow:0 8px 25px rgba(0,0,0,0.1);">
        <h2 style="text-align:center; margin-bottom:25px; color:#333;">Add Service</h2>
        <form action="{{ route('services.store') }}" method="POST">
            @include('admin.services.form')
        </form>
    </div>
</div>
@endsection
