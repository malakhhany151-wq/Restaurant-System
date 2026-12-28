<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title' , 'students')</title>
</head>

<body>
    <nav>

        <a href="{{ route('restuarant.index') }}">all</a>
        <a href="">meals</a>
        <a href="">contact</a>
        <a href="">About</a>

    </nav>
    <hr>
    <div>
        <main>
            @yield('content')
        </main>

        <aside>
            @section('sidebar')
            <h3>welcome to our restaurant</h3>
            @show
        </aside>
    </div>


    <footer>
        <p>Copyright &copy; 2026 ShopEase. All rights reserved.</p>
    </footer>

</body>

</html>