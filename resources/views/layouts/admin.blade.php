<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                Restaurant
            </a>

            <div class="navbar-nav">

                @auth

                <a class="nav-link" href="{{ route('home') }}">
                    Dashboard
                </a>

                <a class="nav-link" href="{{ route('restuarant.index') }}">
                    Categories
                </a>

                <a class="nav-link" href="{{ route('meals.index') }}">
                    Meals
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>

                @endauth

                @guest

                <a class="nav-link" href="{{ route('login') }}">
                    Login
                </a>

                <a class="nav-link" href="{{ route('register') }}">
                    Register
                </a>

                @endguest

            </div>

        </div>
    </nav>


    <div class="container mt-4">

        @yield('content')

    </div>

</body>

</html>