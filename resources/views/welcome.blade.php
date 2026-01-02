<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Service Management</title>
</head>

<body>

    <table width="100%">
        <tr>
            
            <td align="left">
                <a href="/">Client-Service System</a>
            </td>

            
            <td align="right">
                @guest
                    <a href="{{ route('login') }}">Login</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span>{{ auth()->user()->name }}</span>

                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">Logout</button>
                    </form>
                @endauth
            </td>
        </tr>
    </table>

    <div>
        @yield('content')
    </div>

</body>
</html>
