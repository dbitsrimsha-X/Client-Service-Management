@extends('welcome')

@section('content')

<table width="100%" height="90%">
    <tr>
        <td align="center" valign="middle">
            <table width="360">
                <tr>
                    <td align="center">
                        <h2>Admin Login</h2>
                        <p>Please sign in to continue</p>
                    </td>
                </tr>

                @if(session('error'))
                <tr>
                    <td align="center">
                        {{ session('error') }}
                    </td>
                </tr>
                @endif

                <tr>
                    <td>
                        <form method="POST" action="{{ route('login.submit') }}">
                            @csrf

                            <p>
                                <label>Email</label><br>
                                <input type="email" name="email" required autofocus>
                            </p>

                            <p>
                                <label>Password</label><br>
                                <input type="password" name="password" required>
                            </p>

                            <p align="center">
                                <button type="submit">Login</button>
                            </p>
                        </form>
                    </td>
                </tr>

                <tr>
                    <td align="center">
                        <p>© {{ date('Y') }} Admin Panel — Secure Login</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

@endsection
